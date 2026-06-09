<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $nama }}</title>
        <style>
            body {
                margin: 0;
                padding: 20px;
                font-family: Arial, sans-serif;
                background: #f4efe8;
                color: #222;
            }
            .container {
                max-width: 760px;
                margin: 0 auto;
                background: #fff;
                padding: 20px;
                border: 1px solid #ddd;
                border-radius: 12px;
            }
            h1 {
                margin-top: 0;
                font-size: 32px;
            }
            h2 {
                font-size: 20px;
                margin-bottom: 8px;
            }
            p {
                line-height: 1.6;
                margin: 12px 0;
            }
            .menu-item {
                margin-bottom: 16px;
                padding: 12px;
                border: 1px solid #eee;
                border-radius: 10px;
            }
            .footer {
                margin-top: 24px;
                font-size: 14px;
                color: #555;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>{{ $nama }}</h1>
            <p>Selamat datang di {{ $nama }}. Kami menyediakan kopi hangat dan minuman ringan di lokasi kami di {{ $alamat }}.</p>
            <h2>Menu Unggulan</h2>
            <div class="menu-item">
                <strong>Espresso Classic</strong>
                <p>Kopi hitam dengan rasa kuat dan aroma yang tajam.</p>
            </div>
            <div class="menu-item">
                <strong>Latte Gulung</strong>
                <p>Espresso dengan susu hangat untuk rasa yang lembut.</p>
            </div>
            <div class="menu-item">
                <strong>Cold Brew</strong>
                <p>Kopi dingin dengan rasa segar dan ringan.</p>
            </div>
            <div class="footer">
                <p>Alamat: {{ $alamat }}</p>
                <p>Email: hello@cafeqey.com</p>
                <p>Telepon: {{ $nomor_telepon }}</p>
            </div>
        </div>
    </body>
</html>
