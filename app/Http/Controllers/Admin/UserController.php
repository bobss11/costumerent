<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * List all users with optional search and role filter.
     */
    public function index(Request $request): View
    {
        $filters = [
            'search' => trim((string) $request->query('search', '')),
            'role' => (string) $request->query('role', ''),
        ];

        $users = User::query()
            ->when($filters['search'] !== '', function ($query) use ($filters) {
                $query->where(function ($q) use ($filters) {
                    $q->where('name', 'like', '%'.$filters['search'].'%')
                        ->orWhere('email', 'like', '%'.$filters['search'].'%');
                });
            })
            ->when(in_array($filters['role'], ['admin', 'staff', 'customer'], true), function ($query) use ($filters) {
                $query->where('role', $filters['role']);
            })
            ->orderBy('name')
            ->get();

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $filters,
            'roles' => ['admin', 'staff', 'customer'],
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create', ['user' => new User(['role' => 'staff'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        $validated['password'] = $validated['password'];
        User::create($validated);

        return redirect()->route('admin.users.index')->with('status', 'Pengguna baru berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        // Password is optional on update: only change it when provided.
        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->fill($validated)->save();

        return redirect()->route('admin.users.index')->with('status', 'Data pengguna berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        if ($user->id === Auth::id()) {
            return redirect()->route('admin.users.index')->with('error', 'Anda tidak dapat menghapus akun sendiri.');
        }

        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'Pengguna berhasil dihapus.');
    }

    /**
     * Shared validation rules for create/update.
     */
    private function validateUser(Request $request, ?User $user = null): array
    {
        $passwordRule = $user
            ? ['nullable', 'string', 'min:8']
            : ['required', 'string', 'min:8'];

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user?->id)],
            'phone_number' => ['nullable', 'string', 'max:30'],
            'identity_type' => ['nullable', Rule::in(['KTP', 'SIM', 'Kartu Pelajar'])],
            'identity_number' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string', 'max:500'],
            'role' => ['required', Rule::in(['admin', 'staff', 'customer'])],
            'password' => $passwordRule,
        ]);
    }
}
