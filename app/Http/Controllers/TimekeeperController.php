<?php

namespace App\Http\Controllers;

use App\Enums\RoleUserEnum;
use App\Repositories\TimekeeperRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TimekeeperController extends Controller
{
    protected TimekeeperRepository $timekeeperRepository;
    protected UserRepository $userRepository;

    public function __construct(TimekeeperRepository $timekeeperRepository,
        UserRepository $userRepository)
    {
        $this->timekeeperRepository = $timekeeperRepository;
        $this->userRepository = $userRepository;
    }

    public function index()
    {
        $timekeeper = $this->timekeeperRepository->all();

        return view('/admin/timekeeper', compact('timekeeper'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => [
                'required',
                'string',
                'max:20',
                Rule::unique('timekeeper', 'nip')->whereNull('deleted_at'),
            ],
            'unit' => 'required|string|max:100',
            'instansi' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:15',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
        ]);

        try {
            DB::transaction(function () use ($validatedData) {
                $userData = [
                    'name' => $validatedData['nama'],
                    'email' => $validatedData['email'],
                    'password' => bcrypt('Timekeeper123'),
                    'nip' => $validatedData['nip'],
                    'role' => RoleUserEnum::TIMEKEEPER->value,
                ];
                $user = $this->userRepository->create($userData);

                $this->timekeeperRepository->create(array_merge(
                    $validatedData,
                    ['user_id' => $user->id]
                ));
            });
                
            return redirect()->route('admin.timekeeper.index')->with('success', 'Data Timekeeper berhasil ditambahkan');
        } catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }
    }

    public function update(Request $request, string $cryptedId)
    {
        $validatedData = $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|string|max:20',
            'unit' => 'required|string|max:100',
            'instansi' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:15',
            'email' => 'nullable|email|max:255',
        ]);

        try {
            $id = Crypt::decrypt($cryptedId);
        
            $this->timekeeperRepository->update($validatedData, $id);
        }catch (\Throwable $e) {
            return back()->withInput()->withErrors([
                'error' => $e->getMessage()
            ]);
        }

        return redirect()->route('admin.timekeeper.index')->with('success', 'Data Timekeeper berhasil diperbarui');
    }

    public function destroy(string $cryptedId)
    {
        $id = Crypt::decrypt($cryptedId);
        
        $timekeeper = $this->timekeeperRepository->find($id);
        
        $this->userRepository->delete($timekeeper->user_id);
        $this->timekeeperRepository->delete($id);

        return redirect()->route('admin.timekeeper.index')->with('success', 'Data Timekeeper berhasil dihapus');
    }
}
