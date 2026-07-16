<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tiket Konser</title>
<style>
body{font-family:sans-serif;max-width:600px;margin:40px auto;padding:0 20px;line-height:1.5}
form{display:flex;flex-direction:column;gap:16px}
label{font-weight:600}
input,select{padding:8px;border:1px solid #ccc;font-size:1rem}
button{padding:10px;border:1px solid #000;background:#000;color:#fff;font-size:1rem;cursor:pointer}
button:hover{opacity:.8}
.success{border:2px solid #090;padding:12px;margin-bottom:20px}
.error{color:#c00;font-size:.9rem}
hr{margin:20px 0}
</style>
</head>
<body>

@if (session('ticket_id'))
<div class="success">
<strong>Pemesanan Berhasil!</strong><br>
ID Tiket: <strong>{{ session('ticket_id') }}</strong><br>
<span style="font-size:.9rem">Simpan ID tiket untuk referensi.</span>
</div>
@endif

<h1>Konser Musik</h1>
<p>Pesan tiket konser favorit Anda sekarang.</p>

<hr>

<p><strong>Konser:</strong> Festival Musik Nusantara 2026<br>
<strong>Tanggal:</strong> 20 Desember 2026<br>
<strong>Lokasi:</strong> Istora Senayan, Jakarta<br>
<strong>Guest Star:</strong> TBA</p>

<hr>

<h2>Formulir Pemesanan</h2>

<form method="POST" action="/tickets">
@csrf

<div>
<label for="name">Nama Lengkap</label>
<input type="text" id="name" name="name" value="{{ old('name') }}" required>
@error('name') <span class="error">{{ $message }}</span> @enderror
</div>

<div>
<label for="phone">Nomor Telepon / WhatsApp</label>
<input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
@error('phone') <span class="error">{{ $message }}</span> @enderror
</div>

<div>
<label for="email">Alamat Email</label>
<input type="email" id="email" name="email" value="{{ old('email') }}" required>
@error('email') <span class="error">{{ $message }}</span> @enderror
</div>

<div>
<label for="category">Kategori Tempat Duduk</label>
<select id="category" name="category" required>
<option value="">-- Pilih Kategori --</option>
@foreach (\App\Models\Ticket::CATEGORIES as $cat => $price)
<option value="{{ $cat }}" @selected(old('category') === $cat)>
{{ $cat }} - Rp{{ number_format($price, 0, ',', '.') }}
</option>
@endforeach
</select>
@error('category') <span class="error">{{ $message }}</span> @enderror
</div>

<button type="submit">Pesan Tiket</button>
</form>

</body>
</html>
