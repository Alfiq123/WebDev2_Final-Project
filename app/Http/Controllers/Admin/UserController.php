<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $role = trim((string) $request->string('role'));

        $users = User::query()
            ->withCount(['galleries', 'articles'])
            ->when(in_array($role, ['admin', 'user'], true), fn ($query) => $query->where('role', $role))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($q) use ($search): void {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('npm', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search', 'role'));
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'npm' => ['required', 'string', 'max:30', 'unique:users,npm'],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'phone' => ['required', 'regex:/^\d{4}-\d{4}-\d{4}$/'],
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:150',
                'unique:users,email',
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap belum diisi.',
            'npm.required' => 'NPM / Member ID belum diisi.',
            'npm.unique' => 'NPM / Member ID sudah terdaftar.',
            'address.required' => 'Alamat belum diisi.',
            'phone.required' => 'Nomor telepon belum diisi.',
            'phone.regex' => 'Nomor telepon harus 12 angka dengan format xxxx-xxxx-xxxx.',
            'email.required' => 'Email belum diisi.',
            'email.email' => 'Format email salah.',
            'email.regex' => 'Tulis email seperti nama@domain.com.',
            'email.unique' => 'Email ini sudah terdaftar.',
            'role.required' => 'Pilih role dulu.',
            'password.required' => 'Password belum diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'photo.image' => 'File yang dipilih harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('avatars', 'public')
            : null;

        User::query()->create([
            'name' => $validated['name'],
            'npm' => $validated['npm'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'role' => $validated['role'],
            'password' => Hash::make($validated['password']),
            'photo' => $photoPath,
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:3', 'max:100'],
            'npm' => ['required', 'string', 'max:30', Rule::unique('users', 'npm')->ignore($user->id)],
            'address' => ['required', 'string', 'min:5', 'max:500'],
            'phone' => ['required', 'regex:/^\d{4}-\d{4}-\d{4}$/'],
            'email' => [
                'required',
                'string',
                'email',
                'regex:/^[^@\s]+@[^@\s]+\.[^@\s]+$/',
                'max:150',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'role' => ['required', Rule::in(['admin', 'user'])],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'name.required' => 'Nama lengkap belum diisi.',
            'npm.required' => 'NPM / Member ID belum diisi.',
            'npm.unique' => 'NPM / Member ID ini sudah dipakai akun lain.',
            'address.required' => 'Alamat belum diisi.',
            'phone.required' => 'Nomor telepon belum diisi.',
            'phone.regex' => 'Nomor telepon harus 12 angka dengan format xxxx-xxxx-xxxx.',
            'email.required' => 'Email belum diisi.',
            'email.regex' => 'Tulis email seperti nama@domain.com.',
            'email.unique' => 'Email ini sudah dipakai akun lain.',
            'role.required' => 'Pilih role dulu.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'photo.image' => 'File yang dipilih harus berupa gambar.',
            'photo.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        if ($user->id === $request->user()->id && $validated['role'] !== 'admin') {
            return back()
                ->withErrors(['role' => 'Kamu tidak bisa menurunkan role akunmu sendiri.'])
                ->withInput();
        }

        $data = [
            'name' => $validated['name'],
            'npm' => $validated['npm'],
            'address' => $validated['address'],
            'phone' => $validated['phone'],
            'email' => $validated['email'],
            'role' => $validated['role'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::disk('public')->exists($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }

            $data['photo'] = $request->file('photo')->store('avatars', 'public');
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return redirect()->route('admin.users.index')
                ->with('error', 'Kamu tidak bisa menghapus akunmu sendiri.');
        }

        // Bersihkan seluruh file gambar milik user sebelum cascade delete DB
        if ($user->photo && Storage::disk('public')->exists($user->photo)) {
            Storage::disk('public')->delete($user->photo);
        }

        $user->galleries()->get(['image'])->each(function ($gallery): void {
            if ($gallery->image && Storage::disk('public')->exists($gallery->image)) {
                Storage::disk('public')->delete($gallery->image);
            }
        });

        $user->articles()->get(['thumbnail'])->each(function ($article): void {
            if ($article->thumbnail && Storage::disk('public')->exists($article->thumbnail)) {
                Storage::disk('public')->delete($article->thumbnail);
            }
        });

        $user->delete();

        return redirect()->route('admin.users.index')
            ->with('success', 'Pengguna beserta semua karyanya berhasil dihapus.');
    }
}
