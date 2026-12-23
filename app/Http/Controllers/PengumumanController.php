<?php

namespace App\Http\Controllers;

use App\Enums\RoleUserEnum;
use App\Enums\StatusPengumumanEnum;
use App\Models\Peserta;
use App\Repositories\PengumumanRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class PengumumanController extends Controller
{
    protected PengumumanRepository $pengumumanRepository;

    public function __construct(PengumumanRepository $pengumumanRepository)
    {
        $this->pengumumanRepository = $pengumumanRepository;
    }

    public function index()
    {
        $pengumuman = $this->pengumumanRepository->all();
        $pengumuman->loadCount([
            'penerima' => fn ($query) => $query->whereHas('peserta'),
        ]);
        $pengumuman->load([
            'penerima' => fn ($query) => $query
                ->select('id', 'pengumuman_id', 'peserta_id')
                ->whereHas('peserta'),
        ]);
        $allPesertaCount = Peserta::query()->count();

        return view('pengumuman', compact('pengumuman', 'allPesertaCount'));
    }

    public function searchPeserta(Request $request)
    {
        abort_unless($request->user()?->role === RoleUserEnum::ADMIN->value, 403);

        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:100'],
        ]);
        $searchTerm = '%' . trim($validated['q']) . '%';

        $peserta = Peserta::query()
            ->select('id', 'nama', 'nip', 'email')
            ->where(function ($query) use ($searchTerm) {
                $query->where('nama', 'like', $searchTerm)
                    ->orWhere('nip', 'like', $searchTerm)
                    ->orWhere('email', 'like', $searchTerm);
            })
            ->orderBy('nama')
            ->limit(20)
            ->get();

        return response()->json(['data' => $peserta]);
    }

    public function selectedPeserta(Request $request)
    {
        abort_unless($request->user()?->role === RoleUserEnum::ADMIN->value, 403);

        $validated = $request->validate([
            'ids' => ['required', 'array', 'min:1', 'max:20'],
            'ids.*' => ['integer', 'distinct'],
        ]);

        $peserta = Peserta::query()
            ->select('id', 'nama', 'nip', 'email')
            ->whereIn('id', $validated['ids'])
            ->get()
            ->keyBy('id');

        return response()->json([
            'data' => collect($validated['ids'])
                ->map(fn ($id) => $peserta->get($id))
                ->filter()
                ->values(),
        ]);
    }

    public function store(Request $request){
        $recipientSelection = $this->validateRecipientSelection($request);
        $validatedData = $request->validate([
            'judul'         => 'required|string',
            'konten'        => 'required|string',
            'tgl_terbit'    => 'required|date',
            'tgl_berakhir'  => 'nullable|date|after_or_equal:tgl_terbit',
        ]);

        try {
            $validatedData['judul'] = strtolower($validatedData['judul']);
            $validatedData['status'] = StatusPengumumanEnum::AKTIF->value;

            DB::transaction(function () use ($validatedData, $recipientSelection) {
                $pengumuman = $this->pengumumanRepository->create($validatedData);
                $this->storeRecipients($pengumuman->id, $recipientSelection);
            });

            return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('admin.pengumuman.index')->with('error', 'Pengumuman gagal ditambahkan');
        }
    }

    public function update(Request $request, string $encryptedId)
    {
        $recipientSelection = $this->validateRecipientSelection($request);
        $validatedData = $request->validate([
            'judul' => 'required|string',
            'konten' => 'required|string',
            'tgl_terbit' => 'required|date',
            'tgl_berakhir' => 'nullable|date|after_or_equal:tgl_terbit',
        ]);

        $id = null;
        try {
            $id = Crypt::decrypt($encryptedId);
            $validatedData['judul'] = strtolower($validatedData['judul']);

            DB::transaction(function () use ($validatedData, $recipientSelection, $id) {
                $pengumuman = $this->pengumumanRepository->update($validatedData, $id);
                $pengumuman->penerima()->delete();
                $this->storeRecipients($pengumuman->id, $recipientSelection);
            });

            return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil diubah');
        } catch (\Exception $e) {
            Log::error('Pengumuman update failed.', [
                'pengumuman_id' => $id,
                'exception' => $e,
            ]);

            return redirect()->route('admin.pengumuman.index')->with('error', 'Pengumuman gagal diubah');
        }
    }

    public function destroy(string $encryptedId){
        $id = Crypt::decrypt($encryptedId);
        $this->pengumumanRepository->delete($id);

        return redirect()->route('admin.pengumuman.index')->with('success', 'Pengumuman berhasil dihapus');
    }

    private function validateRecipientSelection(Request $request): array
    {
        $validated = $request->validate([
            'select_all' => ['required', 'boolean'],
            'peserta_ids' => ['sometimes', 'array'],
            'peserta_ids.*' => ['integer', 'distinct', Rule::exists('peserta', 'id')->whereNull('deleted_at')],
            'peserta_exclude_ids' => ['sometimes', 'array'],
            'peserta_exclude_ids.*' => ['integer', 'distinct', Rule::exists('peserta', 'id')->whereNull('deleted_at')],
        ]);

        $selection = [
            'all' => (bool) $validated['select_all'],
            'ids' => $validated['peserta_ids'] ?? [],
            'excluded_ids' => $validated['peserta_exclude_ids'] ?? [],
        ];

        $hasRecipients = $selection['all']
            ? Peserta::query()->whereNotIn('id', $selection['excluded_ids'])->exists()
            : count($selection['ids']) > 0;

        if (!$hasRecipients) {
            throw ValidationException::withMessages([
                'peserta_ids' => 'Pilih setidaknya satu peserta penerima.',
            ]);
        }

        return $selection;
    }

    private function storeRecipients(int $pengumumanId, array $selection): void
    {
        $query = Peserta::query()->select('id');

        if ($selection['all']) {
            if ($selection['excluded_ids']) {
                $query->whereNotIn('id', $selection['excluded_ids']);
            }
        } else {
            $query->whereIn('id', $selection['ids']);
        }

        $query->orderBy('id')->chunkById(500, function ($peserta) use ($pengumumanId) {
            $now = now();
            $rows = $peserta->map(function ($item) use ($pengumumanId, $now) {
                return [
                    'pengumuman_id' => $pengumumanId,
                    'peserta_id' => $item->id,
                    'is_read' => false,
                    'created_at' => $now,
                    'updated_at' => $now,
                ];
            })->all();

            DB::table('pengumuman_peserta')->insert($rows);
        });
    }
}
