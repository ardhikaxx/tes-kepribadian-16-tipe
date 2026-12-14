<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Gangguan Server (500) — TipeKamu</title>
    <style>
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background-color: #FFF8EE;
            color: #1F1B3A;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
        }
        .card {
            max-width: 520px;
            width: 100%;
            background: #FFFFFF;
            border: 1.5px solid #EAE4F5;
            border-radius: 22px;
            padding: 2.25rem;
            text-align: center;
            box-shadow: 0 12px 32px rgba(31, 27, 58, 0.08);
        }
        .pill {
            display: inline-block;
            background: #FFE6DE;
            color: #8C2E14;
            font-size: 0.78rem;
            font-weight: 700;
            padding: 0.4rem 0.9rem;
            border-radius: 999px;
            margin-bottom: 1rem;
        }
        h1 {
            margin: 0 0 0.75rem;
            font-size: 1.65rem;
            line-height: 1.25;
            color: #1F1B3A;
        }
        p {
            margin: 0 0 1.5rem;
            color: #4A4566;
            font-size: 0.95rem;
            line-height: 1.6;
        }
        .btn {
            display: inline-block;
            background: #6C4CF1;
            color: #FFFFFF;
            text-decoration: none;
            font-weight: 700;
            font-size: 0.92rem;
            padding: 0.75rem 1.4rem;
            border-radius: 999px;
        }
    </style>
</head>
<body>
    <div class="card">
        <div class="pill">Kode 500 &middot; Kendala Teknis Sementara</div>
        <h1>Terjadi Gangguan di Server Kami</h1>
        <p>Maaf atas ketidaknyamanannya. Tim kami sedang memulihkan layanan. Silakan muat ulang halaman dalam beberapa saat atau kembali ke beranda.</p>
        <a href="{{ url('/') }}" class="btn">Kembali ke Beranda</a>
    </div>
</body>
</html>
