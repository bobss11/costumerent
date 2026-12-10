@extends($user->isCustomer() ? 'layouts.app' : 'layouts.admin')

@section('title', 'Profil Pengguna · CostumeRent')
@section('page-title', 'Profil Pengguna')

@section('content')
    <div class="mx-auto max-w-3xl">
        <div class="mb-7">
            <h2 class="font-display text-2xl font-extrabold tracking-tight text-zinc-900">Profil Pengguna</h2>
            <p class="mt-1 text-sm text-stone-500">Perbarui informasi akun dan kata sandi Anda.</p>
        </div>

        @if(session('status'))
            <div class="mb-6 flex items-start gap-2 rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-800">
                <i class="ri-checkbox-circle-fill mt-0.5 text-emerald-500"></i>
                <span>{{ session('status') }}</span>
            </div>
        @endif
        @if($errors->any())
            <div class="mb-6 rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-800">
                <p class="flex items-center gap-2 font-semibold"><i class="ri-error-warning-fill text-rose-500"></i> Periksa kembali isian berikut:</p>
                <ul class="mt-2 list-inside list-disc space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @php $inputClass = 'mt-1.5 block w-full rounded-xl border border-stone-200 bg-[#FAFAF9] px-3.5 py-2.5 text-sm outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200'; @endphp

        {{-- Account summary --}}
        <div class="mb-6 flex items-center gap-4 rounded-2xl border border-stone-200 bg-white p-5 shadow-soft">
            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-zinc-900 text-xl font-bold text-white">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="font-display text-lg font-bold tracking-tight text-zinc-900">{{ $user->name }}</p>
                <p class="text-sm text-stone-500">{{ $user->email }}</p>
                <span class="mt-1 inline-flex items-center gap-1.5 rounded-full border border-stone-200 bg-stone-100 px-3 py-0.5 text-xs font-medium capitalize text-stone-600">
                    <span class="h-1.5 w-1.5 rounded-full bg-zinc-900"></span> {{ $user->role }}
                </span>
            </div>
        </div>

        {{-- Profile data form --}}
        <div class="rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
            <h3 class="font-display text-lg font-bold tracking-tight text-zinc-900">Data Diri &amp; Identitas</h3>
            <form method="POST" action="{{ route('profile.update') }}" class="mt-5">
                @csrf
                @method('PUT')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-stone-700">Nama Lengkap</label>
                        <input type="text" name="name" required value="{{ old('name', $user->name) }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Email</label>
                        <input type="email" name="email" required value="{{ old('email', $user->email) }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Nomor HP / WhatsApp</label>
                        <input type="tel" name="phone_number" value="{{ old('phone_number', $user->phone_number) }}" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Jenis Identitas</label>
                        <select name="identity_type" class="{{ $inputClass }}">
                            <option value="">— Pilih —</option>
                            @foreach(['KTP', 'SIM', 'Kartu Pelajar'] as $type)
                                <option value="{{ $type }}" @selected(old('identity_type', $user->identity_type) === $type)>{{ $type }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Nomor Identitas</label>
                        <input type="text" name="identity_number" value="{{ old('identity_number', $user->identity_number) }}" class="{{ $inputClass }} tabular-nums">
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-stone-700">Alamat</label>
                        <textarea name="address" rows="3" class="{{ $inputClass }}">{{ old('address', $user->address) }}</textarea>
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
                        <i class="ri-save-3-line"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>

        {{-- Change password form --}}
        <div class="mt-6 rounded-2xl border border-stone-200 bg-white p-6 shadow-soft">
            <h3 class="font-display text-lg font-bold tracking-tight text-zinc-900">Ubah Kata Sandi</h3>
            <p class="mt-1 text-sm text-stone-500">Kosongkan jika tidak ingin mengganti kata sandi.</p>
            <form method="POST" action="{{ route('profile.password') }}" class="mt-5">
                @csrf
                @method('PUT')
                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-semibold text-stone-700">Kata Sandi Saat Ini</label>
                        <input type="password" name="current_password" autocomplete="current-password" class="{{ $inputClass }}">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Kata Sandi Baru</label>
                        <input type="password" name="password" autocomplete="new-password" class="{{ $inputClass }}" placeholder="Min. 8 karakter">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-stone-700">Konfirmasi Kata Sandi Baru</label>
                        <input type="password" name="password_confirmation" autocomplete="new-password" class="{{ $inputClass }}">
                    </div>
                </div>
                <div class="mt-6 flex justify-end">
                    <button type="submit" class="inline-flex items-center gap-2 rounded-xl border border-stone-200 bg-white px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:border-stone-300 hover:text-zinc-900">
                        <i class="ri-lock-password-line"></i> Ubah Kata Sandi
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
