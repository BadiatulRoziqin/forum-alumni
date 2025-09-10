<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hasil Verifikasi Alumni</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px 20px;
            text-align: center;
            border-radius: 10px 10px 0 0;
        }
        .content {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 0 0 10px 10px;
        }
        .success {
            background-color: #d4edda;
            border: 1px solid #c3e6cb;
            color: #155724;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .error {
            background-color: #f8d7da;
            border: 1px solid #f5c6cb;
            color: #721c24;
            padding: 15px;
            border-radius: 5px;
            margin: 20px 0;
        }
        .button {
            display: inline-block;
            background: #667eea;
            color: white;
            padding: 12px 30px;
            text-decoration: none;
            border-radius: 5px;
            margin: 20px 0;
        }
        .footer {
            text-align: center;
            margin-top: 30px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            color: #666;
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Forum Alumni</h1>
        <p>Hasil Verifikasi Akun</p>
    </div>

    <div class="content">
        <h2>Halo, {{ $user->name }}!</h2>

        @if($result === 'approved')
            <div class="success">
                <h3>🎉 Selamat! Akun Anda Telah Disetujui</h3>
                <p>Akun alumni Anda telah berhasil diverifikasi dan disetujui oleh admin. Anda sekarang dapat mengakses semua fitur Forum Alumni.</p>
            </div>

            <p>Anda sekarang dapat:</p>
            <ul>
                <li>Login ke dashboard alumni</li>
                <li>Membuat postingan dan berbagi cerita</li>
                <li>Berinteraksi dengan sesama alumni</li>
                <li>Mengakses semua fitur forum</li>
            </ul>

            <a href="{{ url('/login') }}" class="button">Login Sekarang</a>

        @else
            <div class="error">
                <h3>❌ Verifikasi Akun Ditolak</h3>
                <p>Maaf, akun alumni Anda tidak dapat disetujui pada saat ini.</p>
                
                @if($reason)
                    <p><strong>Alasan:</strong> {{ $reason }}</p>
                @endif
            </div>

            <p>Jika Anda merasa ini adalah kesalahan atau ingin mengajukan ulang, silakan hubungi admin melalui email atau kontak yang tersedia.</p>
        @endif

        <hr style="margin: 30px 0; border: none; border-top: 1px solid #ddd;">

        <h3>Informasi Akun:</h3>
        <ul>
            <li><strong>Nama:</strong> {{ $user->name }}</li>
            <li><strong>Email:</strong> {{ $user->email }}</li>
            <li><strong>Status:</strong> {{ ucfirst($result === 'approved' ? 'Disetujui' : 'Ditolak') }}</li>
            <li><strong>Tanggal:</strong> {{ now()->format('d F Y, H:i') }}</li>
        </ul>
    </div>

    <div class="footer">
        <p>Email ini dikirim secara otomatis dari sistem Forum Alumni.</p>
        <p>Jika Anda memiliki pertanyaan, silakan hubungi admin.</p>
        <p>&copy; {{ date('Y') }} Forum Alumni. All rights reserved.</p>
    </div>
</body>
</html>
