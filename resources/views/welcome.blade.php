<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Tiket Konser - Festival Musik Nusantara 2026</title>
<style>
*{margin:0;padding:0;box-sizing:border-box}
html{scroll-behavior:smooth}
body{font-family:system-ui,-apple-system,sans-serif;background:#0a0a0a;color:#fff;line-height:1.6}

.hero{min-height:90vh;display:flex;flex-direction:column;align-items:center;justify-content:center;text-align:center;padding:40px 20px;background:linear-gradient(135deg,#0a0a0a 0%,#1a0a0a 50%,#0a0a0a 100%)}
.hero h1{font-size:clamp(2rem,6vw,4.5rem);font-weight:800;letter-spacing:-1px}
.hero .accent{color:#f44}
.hero .meta{margin:20px 0 30px;font-size:1.1rem;color:#aaa}
.hero .meta span{margin:0 12px}
.btn{display:inline-block;padding:14px 40px;background:#f44;color:#fff;text-decoration:none;font-weight:700;border-radius:8px;transition:.2s;border:0;cursor:pointer;font-size:1rem}
.btn:hover{background:#d33;transform:translateY(-2px)}
.btn-outline{background:0 0;border:2px solid #f44;color:#f44;padding:12px 36px;border-radius:8px;cursor:pointer;font-weight:600;font-size:.95rem;transition:.2s}
.btn-outline:hover{background:#f44;color:#fff}

.section{padding:80px 20px;max-width:1100px;margin:0 auto}
.section h2{font-size:2rem;font-weight:700;margin-bottom:20px}
.section .sub{color:#888;margin-bottom:50px}

.about p{color:#ccc;max-width:700px;font-size:1.1rem}
.about .info-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(150px,1fr));gap:20px;margin-top:40px}
.about .info-grid div{background:#151515;padding:20px;border-radius:8px;text-align:center}
.about .info-grid div strong{display:block;color:#f44;font-size:.8rem;text-transform:uppercase;margin-bottom:6px}
.about .info-grid div span{font-size:1.1rem}

.guests .guest-list{display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:16px}
.guests .guest-list div{background:#151515;padding:20px;text-align:center;border-radius:8px;border:1px solid #222}
.guests .guest-list div span{color:#aaa;font-size:.85rem}

.tickets .ticket-grid{display:grid;grid-template-columns:repeat(auto-fit,minmax(200px,1fr));gap:20px}
.tickets .ticket-grid .card{background:linear-gradient(145deg,#151515,#1a1a1a);border:1px solid #222;border-radius:12px;padding:30px 24px;text-align:center;transition:.2s;cursor:pointer}
.tickets .ticket-grid .card:hover{border-color:#f44;transform:translateY(-4px)}
.tickets .ticket-grid .card h3{font-size:1.1rem;margin-bottom:8px}
.tickets .ticket-grid .card .price{font-size:1.5rem;font-weight:700;color:#f44;margin:12px 0}
.tickets .ticket-grid .card .price small{font-size:.9rem;color:#888;font-weight:400}

#form{scroll-margin-top:40px}
#form form{display:grid;grid-template-columns:1fr 1fr;gap:16px;max-width:700px}
#form form .full{grid-column:1/-1}
#form form label{display:block;font-weight:600;margin-bottom:4px;font-size:.9rem}
#form form input,#form form select{width:100%;padding:12px 14px;background:#151515;border:1px solid #333;border-radius:8px;color:#fff;font-size:1rem;outline:0;transition:.2s}
#form form input:focus,#form form select:focus{border-color:#f44}
#form form .error{color:#f44;font-size:.85rem;margin-top:4px}
#form form .btn{padding:14px;font-size:1.1rem;margin-top:8px}
#form form .btn:hover{opacity:.9;transform:none}

.success{border:2px solid #090;padding:16px;border-radius:8px;margin-bottom:30px;background:#0a1a0a}
.success strong{color:#4c4}

footer{text-align:center;padding:40px 20px;color:#555;font-size:.9rem;border-top:1px solid #151515}
</style>
</head>
<body>

<section class="hero">
<h1>Festival Musik<br><span class="accent">Nusantara 2026</span></h1>
<p class="meta">
<span>🗓 20 Desember 2026</span>
<span>📍 Istora Senayan, Jakarta</span>
</p>
<a href="#form" class="btn">Pesan Tiket</a>
</section>

<section class="section about">
<h2>Tentang Konser</h2>
<p>Festival Musik Nusantara 2026 menghadirkan perpaduan musik tradisional dan kontemporer dari seluruh Nusantara. Nikmati pengalaman musik yang tak terlupakan dengan konsep panggung spektakuler dan tata cahaya kelas dunia.</p>
<div class="info-grid">
<div><strong>Jam Mulai</strong><span>19.00 WIB</span></div>
<div><strong>Durasi</strong><span>~4 Jam</span></div>
<div><strong>Kapasitas</strong><span>5.000</span></div>
<div><strong>Usia</strong><span>17+</span></div>
</div>
</section>

<section class="section guests">
<h2>Guest Star</h2>
<p class="sub">Akan diumumkan segera</p>
<div class="guest-list">
<div><span>TBA</span></div>
<div><span>TBA</span></div>
<div><span>TBA</span></div>
<div><span>TBA</span></div>
</div>
</section>

<section class="section tickets">
<h2>Pilih Kategori Tiket</h2>
<p class="sub">Klik kartu untuk memilih kategori, lalu lengkapi data di formulir pemesanan</p>
<div class="ticket-grid">
<div class="card" onclick="document.getElementById('category').value='VIP';document.getElementById('form').scrollIntoView({behavior:'smooth'})">
<h3>VIP</h3>
<div class="price">Rp500.000</div>
<p style="color:#888;font-size:.9rem">Akses eksklusif, merchandise</p>
</div>
<div class="card" onclick="document.getElementById('category').value='Festival';document.getElementById('form').scrollIntoView({behavior:'smooth'})">
<h3>Bawah Panggung</h3>
<p style="color:#888;font-size:.85rem">(Festival)</p>
<div class="price">Rp350.000</div>
</div>
<div class="card" onclick="document.getElementById('category').value='Reguler Tengah';document.getElementById('form').scrollIntoView({behavior:'smooth'})">
<h3>Reguler Tengah</h3>
<div class="price">Rp200.000</div>
</div>
<div class="card" onclick="document.getElementById('category').value='Reguler Kanan';document.getElementById('form').scrollIntoView({behavior:'smooth'})">
<h3>Reguler Kanan</h3>
<div class="price">Rp150.000</div>
</div>
<div class="card" onclick="document.getElementById('category').value='Reguler Kiri';document.getElementById('form').scrollIntoView({behavior:'smooth'})">
<h3>Reguler Kiri</h3>
<div class="price">Rp150.000</div>
</div>
</div>
</section>

<section class="section" id="form">
<h2>Formulir Pemesanan</h2>
<p class="sub">Isi data diri Anda untuk melanjutkan pemesanan</p>

@if (session('ticket_id'))
<div class="success">
<strong>✓ Pemesanan Berhasil!</strong><br>
ID Tiket Anda: <strong>{{ session('ticket_id') }}</strong><br>
<span style="color:#888;font-size:.9rem">Simpan ID tiket sebagai bukti pemesanan.</span>
</div>
@endif

<form method="POST" action="/tickets">
@csrf
<div>
<label for="name">Nama Lengkap</label>
<input type="text" id="name" name="name" value="{{ old('name') }}" required>
@error('name') <div class="error">{{ $message }}</div> @enderror
</div>
<div>
<label for="phone">No. Telepon / WA</label>
<input type="tel" id="phone" name="phone" value="{{ old('phone') }}" required>
@error('phone') <div class="error">{{ $message }}</div> @enderror
</div>
<div>
<label for="email">Alamat Email</label>
<input type="email" id="email" name="email" value="{{ old('email') }}" required>
@error('email') <div class="error">{{ $message }}</div> @enderror
</div>
<div>
<label for="category">Kategori Tempat Duduk</label>
<select id="category" name="category" required>
<option value="">-- Pilih --</option>
@foreach (\App\Models\Ticket::CATEGORIES as $cat => $price)
<option value="{{ $cat }}" @selected(old('category') === $cat)>{{ $cat }} - Rp{{ number_format($price, 0, ',', '.') }}</option>
@endforeach
</select>
@error('category') <div class="error">{{ $message }}</div> @enderror
</div>
<button type="submit" class="btn full">Pesan Tiket</button>
</form>
</section>

<footer>
Festival Musik Nusantara 2026 &mdash; Tiket Konser
</footer>

</body>
</html>
