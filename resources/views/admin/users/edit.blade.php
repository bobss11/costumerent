@extends('layouts.admin')

@section('title', 'Edit Pengguna · CostumeRent Admin')
@section('page-title', 'Edit Pengguna')

@section('content')
    <div class="mx-auto max-w-3xl">
        <a href="{{ route('admin.users.index') }}" class="mb-5 inline-flex items-center gap-1.5 text-sm font-medium text-stone-500 transition hover:text-zinc-900">
            <i class="ri-arrow-left-line"></i> Kembali ke daftar pengguna
        </a>
        <form method="POST" action="{{ route('admin.users.update', $user) }}" class="rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
            @csrf
            @method('PUT')
            @include('admin.users._form')
        </form>
    </div>
@endsection
