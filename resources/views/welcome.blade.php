<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tiket Konser</title>
    @fonts
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <style>
            /*! tailwindcss v4.0.7 | MIT License | https://tailwindcss.com */
            @layer properties{@supports (((-webkit-hyphens:none)) and (not (margin-trim:inline))) or ((-moz-orient:inline) and (not (color:rgb(from red r g b)))){*,:before,:after,::backdrop{--tw-translate-x:0;--tw-translate-y:0;--tw-translate-z:0;--tw-rotate-x:initial;--tw-rotate-y:initial;--tw-rotate-z:initial;--tw-skew-x:initial;--tw-skew-y:initial;--tw-space-x-reverse:0;--tw-border-style:solid;--tw-leading:initial;--tw-font-weight:initial;--tw-tracking:initial;--tw-shadow:0 0 #0000;--tw-shadow-color:initial;--tw-shadow-alpha:100%;--tw-inset-shadow:0 0 #0000;--tw-inset-shadow-color:initial;--tw-inset-shadow-alpha:100%;--tw-ring-color:initial;--tw-ring-shadow:0 0 #0000;--tw-inset-ring-color:initial;--tw-inset-ring-shadow:0 0 #0000;--tw-ring-inset:initial;--tw-ring-offset-width:0px;--tw-ring-offset-color:#fff;--tw-ring-offset-shadow:0 0 #0000;--tw-blur:initial;--tw-brightness:initial;--tw-contrast:initial;--tw-grayscale:initial;--tw-hue-rotate:initial;--tw-invert:initial;--tw-opacity:initial;--tw-saturate:initial;--tw-sepia:initial;--tw-drop-shadow:initial;--tw-drop-shadow-color:initial;--tw-drop-shadow-alpha:100%;--tw-drop-shadow-size:initial;--tw-duration:initial;--tw-ease:initial;--tw-content:""}}}@layer theme{:root,:host{--font-sans:"Instrument Sans", ui-sans-serif, system-ui, sans-serif, "Apple Color Emoji", "Segoe UI Emoji", "Segoe UI Symbol", "Noto Color Emoji";--font-serif:ui-serif, Georgia, Cambria, "Times New Roman", Times, serif;--font-mono:ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, "Liberation Mono", "Courier New", monospace;--color-red-50:oklch(97.1% .013 17.38);--color-red-100:oklch(93.6% .032 17.717);--color-red-200:oklch(88.5% .062 18.334);--color-red-300:oklch(80.8% .114 19.571);--color-red-400:oklch(70.4% .191 22.216);--color-red-500:oklch(63.7% .237 25.331);--color-red-600:oklch(57.7% .245 27.325);--color-red-700:oklch(50.5% .213 27.518);--color-red-800:oklch(44.4% .... (line truncated to 2000 chars)
        </style>
    @endif
</head>
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18]">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-2xl">
            @if (session('ticket_id'))
                <div class="bg-green-100 dark:bg-green-900 border border-green-400 dark:border-green-700 text-green-800 dark:text-green-200 px-6 py-4 rounded-lg mb-6">
                    <strong>Pemesanan Berhasil!</strong>
                    <p class="mt-1">ID Tiket Anda: <span class="font-bold text-lg">{{ session('ticket_id') }}</span></p>
                    <p class="text-sm mt-1">Simpan ID tiket untuk referensi.</p>
                </div>
            @endif

            <div class="bg-white dark:bg-[#161615] shadow-[inset_0px_0px_0px_1px_rgba(26,26,0,0.16)] dark:shadow-[inset_0px_0px_0px_1px_#fffaed2d] rounded-lg p-8">
                <h1 class="text-3xl font-bold mb-2">🎵 Konser Musik</h1>
                <p class="text-[#706f6c] dark:text-[#A1A09A] mb-4">Pesan tiket konser favorit Anda sekarang!</p>

                <div class="border-t border-b dark:border-[#3E3E3A] py-4 mb-6 space-y-1 text-sm">
                    <p><strong>Konser:</strong> Festival Musik Nusantara 2026</p>
                    <p><strong>Tanggal:</strong> 20 Desember 2026</p>
                    <p><strong>Lokasi:</strong> Istora Senayan, Jakarta</p>
                    <p><strong>Guest Star:</strong> TBA</p>
                </div>

                <h2 class="text-xl font-semibold mb-4">Formulir Pemesanan</h2>

                <form method="POST" action="/tickets" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="block text-sm font-medium mb-1">Nama Lengkap</label>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            class="w-full px-4 py-2 border dark:border-[#3E3E3A] dark:bg-[#0a0a0a] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none
                            @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-sm font-medium mb-1">Nomor Telepon / WhatsApp</label>
                        <input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required
                            class="w-full px-4 py-2 border dark:border-[#3E3E3A] dark:bg-[#0a0a0a] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none
                            @error('phone') border-red-500 @enderror">
                        @error('phone') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium mb-1">Alamat Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            class="w-full px-4 py-2 border dark:border-[#3E3E3A] dark:bg-[#0a0a0a] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none
                            @error('email') border-red-500 @enderror">
                        @error('email') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="category" class="block text-sm font-medium mb-1">Kategori Tempat Duduk</label>
                        <select id="category" name="category" required
                            class="w-full px-4 py-2 border dark:border-[#3E3E3A] dark:bg-[#0a0a0a] rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none
                            @error('category') border-red-500 @enderror">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach (\App\Models\Ticket::CATEGORIES as $cat => $price)
                                <option value="{{ $cat }}" @selected(old('category') === $cat)>
                                    {{ $cat }} - Rp{{ number_format($price, 0, ',', '.') }}
                                </option>
                            @endforeach
                        </select>
                        @error('category') <p class="text-red-500 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-3 px-6 rounded-lg transition">
                        Pesan Tiket
                    </button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>
