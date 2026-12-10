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

@php
    $inputClass = 'mt-1.5 block w-full rounded-xl border border-stone-200 bg-[#FAFAF9] px-3.5 py-2.5 text-sm outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200';
    $isEdit = $user->exists;
@endphp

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
        <label class="block text-sm font-semibold text-stone-700">Peran (Role)</label>
        <select name="role" class="{{ $inputClass }}">
            @foreach(['admin', 'staff', 'customer'] as $role)
                <option value="{{ $role }}" @selected(old('role', $user->role) === $role)>{{ ucfirst($role) }}</option>
            @endforeach
        </select>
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
        <textarea name="address" rows="2" class="{{ $inputClass }}">{{ old('address', $user->address) }}</textarea>
    </div>

    <div class="sm:col-span-2">
        <label class="block text-sm font-semibold text-stone-700">
            Kata Sandi
            @if($isEdit)<span class="font-normal text-stone-400">(kosongkan jika tidak diubah)</span>@endif
        </label>
        <input type="password" name="password" autocomplete="new-password" {{ $isEdit ? '' : 'required' }} class="{{ $inputClass }}" placeholder="Min. 8 karakter">
    </div>
</div>

<div class="mt-6 flex items-center justify-end gap-3">
    <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-stone-200 px-4 py-2.5 text-sm font-semibold text-stone-700 transition hover:bg-stone-50">Batal</a>
    <button type="submit" class="inline-flex items-center gap-2 rounded-xl bg-zinc-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-zinc-800">
        <i class="ri-save-3-line"></i> Simpan
    </button>
</div>
