@extends('layouts.admin')

@section('title', 'Kelola Pengguna · CostumeRent Admin')
@section('page-title', 'Kelola Data Pengguna')

@section('content')
    @if(session('status'))
        <div class="mb-6 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
            <i class="ri-checkbox-circle-fill mt-0.5 text-emerald-500"></i>
            <span>{{ session('status') }}</span>
        </div>
    @endif
    @if(session('error'))
        <div class="mb-6 flex items-start gap-2 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
            <i class="ri-error-warning-fill mt-0.5 text-rose-500"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <div class="mb-7 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h2 class="font-display text-2xl font-extrabold tracking-tight text-zinc-900">Kelola Pengguna</h2>
            <p class="mt-1 text-sm text-stone-500">Kelola akun Customer, Staff, dan Admin.</p>
        </div>
        <a href="{{ route('admin.users.create') }}"
           class="inline-flex items-center gap-1.5 rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
            <i class="ri-user-add-line"></i> Tambah Pengguna
        </a>
    </div>

    {{-- Search + role filter --}}
    <form method="GET" action="{{ route('admin.users.index') }}" class="mb-6 rounded-2xl border border-stone-200 bg-white p-3 shadow-soft">
        <div class="grid gap-2.5 sm:grid-cols-[1fr_auto_auto]">
            <div class="relative">
                <i class="ri-search-line pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-stone-400"></i>
                <input type="text" name="search" value="{{ $filters['search'] }}" placeholder="Cari nama atau email..."
                       class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-3 text-sm text-stone-700 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200">
            </div>
            <select name="role" class="rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 px-4 text-sm text-stone-700 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200">
                <option value="">Semua Peran</option>
                @foreach($roles as $role)
                    <option value="{{ $role }}" @selected($filters['role'] === $role)>{{ ucfirst($role) }}</option>
                @endforeach
            </select>
            <button type="submit" class="inline-flex items-center justify-center gap-1.5 rounded-xl bg-zinc-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-zinc-800">
                <i class="ri-filter-3-line"></i> Terapkan
            </button>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-stone-200 bg-white shadow-soft">
        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-stone-50 text-left text-[11px] font-semibold uppercase tracking-wider text-stone-500">
                    <tr>
                        <th class="px-5 py-4">Nama</th>
                        <th class="px-5 py-4">Email</th>
                        <th class="px-5 py-4">No. HP</th>
                        <th class="px-5 py-4">Identitas</th>
                        <th class="px-5 py-4">Peran</th>
                        <th class="px-5 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse($users as $u)
                        <tr class="hover:bg-stone-50/80">
                            <td class="px-5 py-4 font-semibold text-zinc-900">{{ $u->name }}</td>
                            <td class="px-5 py-4 text-stone-600">{{ $u->email }}</td>
                            <td class="px-5 py-4 tabular-nums text-stone-600">{{ $u->phone_number ?: '—' }}</td>
                            <td class="px-5 py-4 text-stone-600">{{ $u->identity_type ? $u->identity_type.' '.$u->identity_number : '—' }}</td>
                            <td class="px-5 py-4">
                                @php
                                    $roleStyle = match($u->role) {
                                        'admin' => 'bg-zinc-900 text-white border-zinc-900',
                                        'staff' => 'bg-amber-50 text-amber-800 border-amber-200/80',
                                        default => 'bg-sky-50 text-sky-800 border-sky-200/80',
                                    };
                                @endphp
                                <span class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1 text-xs font-medium capitalize {{ $roleStyle }}">{{ $u->role }}</span>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $u) }}"
                                       class="inline-flex items-center gap-1 rounded-full border border-stone-200 px-3 py-1.5 text-xs font-semibold text-stone-700 transition hover:bg-stone-50">
                                        <i class="ri-pencil-line"></i> Edit
                                    </a>
                                    @if($u->id !== auth()->id())
                                        <form method="POST" action="{{ route('admin.users.destroy', $u) }}"
                                              onsubmit="return confirm('Hapus pengguna {{ $u->name }}?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 rounded-full border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50">
                                                <i class="ri-delete-bin-line"></i> Hapus
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-5 py-12 text-center text-sm text-stone-400">Tidak ada pengguna yang cocok.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
