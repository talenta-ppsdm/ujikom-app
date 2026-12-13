<?php

namespace App\Http\Controllers;

use Illuminate\Validation\Rule;
use App\Enums\RoleUserEnum;
use App\Repositories\AdminRepository;
use App\Repositories\PengujiRepository;
use App\Repositories\TimekeeperRepository;
use App\Repositories\UserRepository;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ProfilController extends Controller
{
    protected AdminRepository $adminRepository;
    protected PengujiRepository $pengujiRepository;
    protected UserRepository $userRepository;
    protected TimekeeperRepository $timekeeperRepository;

    public function __construct(
        AdminRepository $adminRepository,
        PengujiRepository $pengujiRepository,
        UserRepository $userRepository,
        TimekeeperRepository $timekeeperRepository
    )
    {
        $this->adminRepository = $adminRepository;
        $this->pengujiRepository = $pengujiRepository;
        $this->userRepository = $userRepository;
        $this->timekeeperRepository = $timekeeperRepository;
    }

    public function index()
    {
        $user = Auth::user();

        if($user->role === RoleUserEnum::ADMIN->value) {
            $admin = $this->adminRepository->find($user->id);
            return view('admin.profil', compact('admin'));
        } elseif($user->role === RoleUserEnum::PENGUJI->value) {
            $penguji = $this->pengujiRepository->findByUserId($user->id);
            return view('penguji.profil', compact('penguji'));
        } elseif($user->role === RoleUserEnum::TIMEKEEPER->value) {
            $timekeeper = $this->timekeeperRepository->findByUserId($user->id);
            return view('timekeeper.profil', compact('timekeeper'));
        } else {
            abort(403, 'Unauthorized action.');
        }
    }

    public function update(Request $request, string $encryptedId)
    {
        $id = Crypt::decrypt($encryptedId); //ini id admin/penguji/timekeeper
        $role = Auth::user()?->role;

        $baseRules = [
            'nama'      => ['required', 'string', 'max:255'],
            'nip'       => ['required', 'string', 'max:20'],
            'unit'      => ['required', 'string', 'max:255'],
            'instansi'  => ['required', 'string', 'max:255'],
            'telepon'   => ['required', 'string', 'max:20'],
            'email'     => ['required', 'email', 'max:255'],
        ];

        $baseMessages = [
            'nama.required'     => 'Nama wajib diisi.',
            'nip.required'      => 'NIP wajib diisi.',
            'unit.required'     => 'Unit wajib diisi.',
            'instansi.required' => 'Instansi wajib diisi.',
            'telepon.required'  => 'Telepon wajib diisi.',
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
        ];


       $roleConfig = match($role){
            RoleUserEnum::PENGUJI->value => [
                'repository'    => $this->pengujiRepository,
                'redirectRoute' => 'penguji.profil',
                'rules'         => [
                    'jabatan'           => ['required', 'string', 'max:255'],
                    'golongan'           => ['required', 'string', 'max:255'],
                    'bidang_keahlian'   => ['required', 'string', 'max:255'],
                ],
                'messages'      => [
                    'jabatan.required'          => 'Jabatan wajib diisi.',
                    'golongan.required'         => 'Golongan wajib diisi.',
                    'bidang_keahlian.required'  => 'Bidang keahlian wajib diisi.',
                ],
            ],
            RoleUserEnum::ADMIN->value => [
                'repository'    => $this->adminRepository,
                'redirectRoute' => 'admin.profil',
                'rules'         => [],
                'messages'      => [],
                
            ],
            RoleUserEnum::TIMEKEEPER->value => [
                'repository'    => $this->timekeeperRepository,
                'redirectRoute' => 'timekeeper.profil',
                'rules'         => [],
                'messages'      => [],
                
            ],
            default => abort(403, 'Unauthorized action.'),
        };

        $validatedData = $request->validate(
            array_merge($baseRules, $roleConfig['rules']),
            array_merge($baseMessages, $roleConfig['messages'])
        );

        $userProfile = $roleConfig['repository']->find($id);
        $userModel   = $userProfile->user;

        $uniqueRules = [];
        $userUpdates = [];

        // Update users table
        if ($validatedData['email'] !== $userModel->email) {
            $uniqueRules['email'] = [
                Rule::unique('users', 'email')->ignore($userModel->getKey(), $userModel->getKeyName()),
            ];
            $userUpdates['email'] = $validatedData['email'];
        }
    
        if ($validatedData['nip'] !== $userModel->nip) {
            $uniqueRules['nip'] = [
                Rule::unique('users', 'nip')->ignore($userModel->getKey(), $userModel->getKeyName()),
            ];
            $userUpdates['nip'] = $validatedData['nip'];
        }
    
        if ($validatedData['nama'] !== $userModel->name) {
            $userUpdates['name'] = $validatedData['nama'];
        }
    
        if (! empty($uniqueRules)) {
            $request->validate($uniqueRules, [
                'email.unique' => 'Email sudah digunakan oleh akun lain.',
                'nip.unique'   => 'NIP sudah digunakan oleh akun lain.',
            ]);
        }
    
        if (! empty($userUpdates)) {
            $userModel->update($userUpdates);
        }

        // Update admin/penguji table
        $userProfile->update($validatedData);

        return redirect()->route($roleConfig['redirectRoute'])->with('success', 'Profil berhasil diperbarui.');
    }

    public function updatePhoto(Request $request, string $encryptedId)
    {
        $request->validate([
            'foto' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ], [
            'foto.required' => 'Pilih foto profil terlebih dahulu.',
            'foto.image' => 'File harus berupa gambar.',
            'foto.mimes' => 'Foto harus berformat JPG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $id = Crypt::decrypt($encryptedId);
        $role = Auth::user()?->role;

        $roleConfig = match($role){
            RoleUserEnum::PENGUJI->value => [
                'repository'    => $this->pengujiRepository,
                'redirectRoute' => 'penguji.profil',
                'imagePath'      => 'penguji/profil',
            ],
            RoleUserEnum::ADMIN->value => [
                'repository'    => $this->adminRepository,
                'redirectRoute' => 'admin.profil',
                'imagePath'      => 'admin/profil',
            ],
            RoleUserEnum::TIMEKEEPER->value => [
                'repository'    => $this->timekeeperRepository,
                'redirectRoute' => 'timekeeper.profil',
                'imagePath'      => 'timekeeper/profil',
            ],
            default => abort(403, 'Unauthorized action.'),
        };

        $userProfile = $roleConfig['repository']->find($id);
        $oldPhoto = $userProfile->foto;
        $newPhoto = $request->file('foto')->store($roleConfig['imagePath'], 'public');

        if ($newPhoto === false) {
            throw new RuntimeException('Foto profil gagal disimpan.');
        }

        try {
            $userProfile->update(['foto' => $newPhoto]);
        } catch (Throwable $exception) {
            Storage::disk('public')->delete($newPhoto);
            throw $exception;
        }

        if ($oldPhoto) {
            Storage::disk('public')->delete($oldPhoto);
        }

        return redirect()->route($roleConfig['redirectRoute'])->with('success', 'Foto profil berhasil diperbarui.');
    }
}
