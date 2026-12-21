<?php
// GasPrint | Bagian Raisya


namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** CRUD User & akun staf (milik Raisya). */
class UserController extends Controller
{
    public function index(Request $request): View
    {
        $users = User::query()
            ->when($request->filled('role'), fn ($q) => $q->where('role', $request->role))
            ->when($request->filled('q'), function ($q) use ($request) {
                $q->where(fn ($w) => $w->where('name', 'like', '%'.$request->q.'%')
                    ->orWhere('email', 'like', '%'.$request->q.'%'));
            })
            ->orderBy('role')->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.users.index', ['users' => $users, 'roles' => User::ROLES]);
    }

    public function create(): View
    {
        return view('admin.users.form', ['user' => new User(['role' => 'kasir']), 'roles' => User::ROLES]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validasi($request);

        $user = new User($data);
        $user->email_verified_at = now(); // akun buatan admin dianggap sudah terverifikasi
        $user->save();

        return redirect()->route('admin.users.index')->with('sukses', 'Akun '.$user->name.' berhasil dibuat.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.form', ['user' => $user, 'roles' => User::ROLES]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $data = $this->validasi($request, $user);

        if (empty($data['password'])) {
            unset($data['password']);
        }

        // Admin tidak boleh menurunkan role dirinya sendiri (supaya tidak terkunci).
        if ($user->id === $request->user()->id) {
            $data['role'] = 'admin';
        }

        $user->update($data);

        return redirect()->route('admin.users.index')->with('sukses', 'Akun '.$user->name.' berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('gagal', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        if (\App\Models\Order::where('user_id',$user->id)->exists() ||
            \App\Models\Payment::where('diverifikasi_oleh',$user->id)->exists()) {
            return back()->with('gagal','Akun yang memiliki riwayat transaksi tidak dapat dihapus.');
        }
        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.users.index')->with('sukses', 'Akun '.$nama.' dihapus.');
    }

    private function validasi(Request $request, ?User $user = null): array
    {
        if (is_string($request->input('email'))) {
            $request->merge(['email' => strtolower(trim($request->input('email')))]);
        }
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:20'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$user ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ]);
    }
}
