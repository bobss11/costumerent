<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar · CostumeRent</title>

    {{-- Tailwind CSS (CDN) --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: { canvas: '#FAFAF9', accent: '#D97706' },
                    fontFamily: {
                        display: ['"Plus Jakarta Sans"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                        sans: ['"Inter"', 'ui-sans-serif', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>

    {{-- Alpine.js (CDN) --}}
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    {{-- Google Fonts: Plus Jakarta Sans (display) + Inter (body) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@500;600;700;800&display=swap" rel="stylesheet">

    {{-- RemixIcon (CDN) --}}
    <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    <style>
        body { font-family: 'Inter', ui-sans-serif, system-ui, sans-serif; }
        .font-display { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; letter-spacing: -0.02em; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="min-h-screen bg-[#FAFAF9] text-stone-700 antialiased">
    <div class="flex min-h-screen flex-col lg:flex-row">
        {{-- Left: editorial showcase (55%) --}}
        <div class="relative hidden overflow-hidden bg-zinc-900 lg:flex lg:w-[55%]">
            <img src="https://upload.wikimedia.org/wikipedia/commons/thumb/c/c8/Gadis_Bugis_memakai_Baju_Bodo..._1920_-_1940.jpg/960px-Gadis_Bugis_memakai_Baju_Bodo..._1920_-_1940.jpg"
                 alt="Busana adat" class="absolute inset-0 h-full w-full object-cover opacity-40"
                 onerror="this.style.display='none'">
            <div class="absolute inset-0 bg-gradient-to-tr from-zinc-900 via-zinc-900/80 to-zinc-900/30"></div>
            <div class="relative z-10 flex h-full w-full flex-col justify-between p-12">
                <div class="flex items-center gap-2.5 text-white">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/10 backdrop-blur">
                        <i class="ri-shirt-line text-xl"></i>
                    </span>
                    <span class="font-display text-lg font-extrabold tracking-tight">CostumeRent</span>
                </div>

                <div class="max-w-lg text-white">
                    <span class="inline-flex items-center gap-1.5 rounded-full border border-white/20 bg-white/10 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-amber-300 backdrop-blur">
                        <i class="ri-user-add-line"></i> Buat Akun
                    </span>
                    <h2 class="font-display mt-6 text-4xl font-extrabold leading-[1.05] tracking-tight xl:text-5xl">
                        Mulai sewa kostum &amp; busana adat favoritmu.
                    </h2>
                    <p class="mt-5 max-w-md leading-relaxed text-stone-300">
                        Daftar sekali, langsung bisa menjelajah katalog, menghitung biaya sewa &amp; deposit otomatis, dan memantau riwayat penyewaanmu.
                    </p>
                    <ul class="mt-8 grid max-w-md gap-3 text-sm text-stone-200">
                        <li class="flex items-center gap-3"><i class="ri-checkbox-circle-line text-amber-300"></i> Reservasi cepat dengan kalkulator biaya</li>
                        <li class="flex items-center gap-3"><i class="ri-checkbox-circle-line text-amber-300"></i> Transparansi deposit &amp; denda</li>
                        <li class="flex items-center gap-3"><i class="ri-checkbox-circle-line text-amber-300"></i> Riwayat sewa &amp; nota siap cetak</li>
                    </ul>
                </div>

                <p class="text-xs text-stone-400">&copy; {{ date('Y') }} CostumeRent. Semua hak dilindungi.</p>
            </div>
        </div>

        {{-- Right: form (45%) --}}
        <div class="flex flex-1 items-center justify-center px-5 py-12 lg:w-[45%]">
            <div class="w-full max-w-md">
                <div class="mb-8 lg:hidden">
                    <div class="flex items-center gap-2.5">
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-zinc-900 text-white"><i class="ri-shirt-line text-xl"></i></span>
                        <span class="font-display text-lg font-extrabold tracking-tight text-zinc-900">CostumeRent</span>
                    </div>
                </div>

                <h1 class="font-display text-3xl font-extrabold tracking-tight text-zinc-900">Buat akun pelanggan</h1>
                <p class="mt-2 text-sm text-stone-500">Lengkapi data berikut untuk mulai menyewa.</p>

                @if ($errors->any())
                    <div class="mt-6 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        <div class="flex items-start gap-2">
                            <i class="ri-error-warning-line mt-0.5"></i>
                            <div>
                                @foreach ($errors->all() as $error)
                                    <p>{{ $error }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="mt-7 space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-semibold text-stone-700">Nama Lengkap</label>
                        <div class="relative">
                            <i class="ri-user-line pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                            <input id="name" name="name" type="text" autocomplete="name" required value="{{ old('name') }}"
                                   class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-3 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                   placeholder="Nama sesuai identitas">
                        </div>
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-semibold text-stone-700">Email</label>
                        <div class="relative">
                            <i class="ri-mail-line pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                            <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                                   class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-3 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                   placeholder="nama@email.com">
                        </div>
                    </div>

                    <div>
                        <label for="phone_number" class="mb-1.5 block text-sm font-semibold text-stone-700">Nomor HP / WhatsApp</label>
                        <div class="relative">
                            <i class="ri-phone-line pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                            <input id="phone_number" name="phone_number" type="tel" autocomplete="tel" required value="{{ old('phone_number') }}"
                                   class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-3 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                   placeholder="08xxxxxxxxxx">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="identity_type" class="mb-1.5 block text-sm font-semibold text-stone-700">Jenis Identitas</label>
                            <select id="identity_type" name="identity_type"
                                    class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 px-3.5 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200">
                                <option value="">— Pilih —</option>
                                @foreach(['KTP', 'SIM', 'Kartu Pelajar'] as $type)
                                    <option value="{{ $type }}" @selected(old('identity_type') === $type)>{{ $type }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="identity_number" class="mb-1.5 block text-sm font-semibold text-stone-700">Nomor Identitas</label>
                            <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number') }}"
                                   class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 px-3.5 text-sm tabular-nums text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                   placeholder="No. kartu identitas">
                        </div>
                    </div>

                    <div>
                        <label for="address" class="mb-1.5 block text-sm font-semibold text-stone-700">Alamat <span class="font-normal text-stone-400">(opsional)</span></label>
                        <input id="address" name="address" type="text" value="{{ old('address') }}"
                               class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 px-3.5 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                               placeholder="Alamat domisili">
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div x-data="{ show: false }">
                            <label for="password" class="mb-1.5 block text-sm font-semibold text-stone-700">Kata Sandi</label>
                            <div class="relative">
                                <i class="ri-lock-2-line pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                                <input id="password" name="password" autocomplete="new-password" required :type="show ? 'text' : 'password'"
                                       class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-11 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                       placeholder="Min. 8 karakter">
                                <button type="button" @click="show = !show" class="absolute right-3.5 top-1/2 -translate-y-1/2 text-stone-400 hover:text-stone-600">
                                    <i :class="show ? 'ri-eye-off-line' : 'ri-eye-line'"></i>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-semibold text-stone-700">Konfirmasi Sandi</label>
                            <div class="relative">
                                <i class="ri-lock-2-line pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-stone-400"></i>
                                <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" required
                                       class="w-full rounded-xl border border-stone-200 bg-[#FAFAF9] py-3 pl-11 pr-3 text-sm text-zinc-900 outline-none transition focus:border-zinc-400 focus:bg-white focus:ring-2 focus:ring-stone-200"
                                       placeholder="Ulangi kata sandi">
                            </div>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-2 flex w-full items-center justify-center gap-2 rounded-xl bg-zinc-900 px-4 py-3.5 text-sm font-semibold text-white transition hover:bg-zinc-800 focus:ring-2 focus:ring-stone-300">
                        <i class="ri-user-add-line"></i> Daftar
                    </button>
                </form>

                <p class="mt-6 text-center text-sm text-stone-500">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-semibold text-zinc-900 underline-offset-4 hover:underline">Masuk di sini</a>
                </p>
            </div>
        </div>
    </div>
</body>
</html>
