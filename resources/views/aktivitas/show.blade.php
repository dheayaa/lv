<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aktivitas</title>
    <!-- Asumsi Anda memiliki file style.css untuk layout dasar -->
    <link rel="stylesheet" href="{{ asset('style.css') }}"> 
    <style>
        /* Card utama untuk Detail (Menggunakan styling yang konsisten) */
        .detail-card {
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 6px 15px rgba(255, 100, 150, 0.15); /* Bayangan pink */
            padding: 40px;
            max-width: 650px;
            margin: 50px auto;
            font-family: 'Arial', sans-serif;
        }

        .detail-card h2 {
            margin-bottom: 25px;
            color: #ff6f91; /* Warna pink utama */
            text-align: center;
            border-bottom: 2px solid #fce4ec; /* Garis bawah lembut */
            padding-bottom: 10px;
        }

        /* Grup Informasi */
        .info-group {
            margin-bottom: 20px;
        }

        .info-group strong {
            display: block;
            font-weight: bold;
            color: #333;
            margin-bottom: 5px;
            font-size: 16px;
        }

        .info-group p {
            background-color: #fff0f5; /* Latar belakang pink sangat lembut */
            padding: 15px;
            border-radius: 8px;
            color: #555;
            line-height: 1.6;
            font-size: 15px;
            white-space: pre-wrap; /* Mempertahankan format teks (untuk Deskripsi) */
        }
        
        /* Gaya Status Badge (Sama seperti index.blade.php) */
        .badge-status {
            padding: 6px 15px;
            border-radius: 15px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            text-align: center;
            margin-top: 5px;
        }
        .status-belum {
            background-color: #fff0f5; 
            color: #ff6f91; 
            border: 1px solid #ff6f91;
        }
        .status-selesai {
            background-color: #e9f7ef; 
            color: #198754; 
            border: 1px solid #198754;
        }

        /* Gaya Grup Tombol */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
        }

        /* Tombol Edit (Coral) */
        .btn-edit {
            background-color: #fad0c4; /* Warna dari gradient header/edit */
            color: #333;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        .btn-edit:hover {
            background-color: #e6b9a8;
        }
        
        /* Tombol Kembali (Abu-abu Gelap) */
        .btn-back {
            background-color: #555;
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            text-decoration: none;
            font-weight: bold;
            transition: background-color 0.3s;
        }
        
        .btn-back:hover {
            background-color: #333;
        }

        /* Responsif */
        @media (max-width: 650px) {
            .detail-card {
                margin: 20px 10px;
                padding: 20px;
            }
            .button-group {
                flex-direction: column;
                gap: 15px;
            }
            .btn-edit, .btn-back {
                max-width: 100%;
                text-align: center;
            }
        }
    </style>
</head>
<body>
    @include('layouts.header') 

    <div class="detail-card">
        <h2>Detail Aktivitas: {{ $aktivitas->nama_aktivitas }}</h2>
        
        <!-- Pesan Sukses dari Session (misalnya setelah Edit) -->
        @if(session('success'))
            <div class="alert-success" style="background-color: #d4edda; color: #155724; padding: 10px; border-radius: 5px; margin-bottom: 20px; text-align: left;">
                {{ session('success') }}
            </div>
        @endif
        
        <!-- 1. Nama Aktivitas (Biasanya dijadikan Judul) -->
        <div class="info-group">
            <strong>Nama Aktivitas</strong>
            <p>{{ $aktivitas->nama_aktivitas }}</p>
        </div>

        <!-- 2. Deskripsi -->
        <div class="info-group">
            <strong>Deskripsi</strong>
            <p>{{ $aktivitas->deskripsi }}</p>
        </div>
        
        <!-- 3. Tanggal -->
        <div class="info-group">
            <strong>Tanggal</strong>
            <p>{{ $aktivitas->tanggal->format('d F Y') }}</p>
        </div>

        <!-- 4. Status -->
        <div class="info-group" style="text-align: center;">
            <strong>Status</strong>
            @if($aktivitas->status == 'selesai')
                <span class="badge-status status-selesai">Selesai</span>
            @else
                <span class="badge-status status-belum">Belum Selesai</span>
            @endif
        </div>
            
        <!-- Grup Tombol Edit dan Kembali -->
        <div class="button-group">
            <!-- Tombol Edit -->
            <a href="{{ route('aktivitas.edit', $aktivitas) }}" class="btn-edit">
                Edit Aktivitas
            </a>
            <!-- Tombol Kembali ke Index -->
            <a href="{{ route('aktivitas.index') }}" class="btn-back">
                Kembali ke Daftar
            </a>
        </div>
    </div>

    @include('layouts.footer')
</body>
</html>
