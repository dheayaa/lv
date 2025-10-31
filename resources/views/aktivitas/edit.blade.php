<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aktivitas - Dhea Anggretsy</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style.css') }}">
    
    <style>
        /* Card Edit Aktivitas */
        .edit-activity-card {
            background-color: #fff;
            padding: 40px;
            border-radius: 15px; /* Border radius lembut */
            box-shadow: 0 8px 15px rgba(255, 111, 145, 0.1); /* Shadow pink lembut */
            max-width: 550px; 
            margin: 50px auto 0 auto; /* Tengah di halaman */
            border: 1px solid #ff9a9e; /* Garis tipis pink */
        }

        .card-title-main {
            text-align: center;
            font-size: 24px;
            font-weight: 700;
            color: #ff6f91; /* Pink cerah */
            margin-bottom: 30px;
            text-transform: uppercase;
        }

        /* Form Styling */
        .form-group {
            margin-bottom: 25px;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: 8px;
            font-size: 14px;
            color: #555;
        }

        input[type="text"],
        input[type="date"],
        textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #fad0c4; /* Border warna peach */
            border-radius: 8px; /* Sudut sedikit melengkung */
            box-sizing: border-box;
            font-size: 16px;
            background-color: #fff0f5; /* Background sangat muda */
            transition: border-color 0.3s, box-shadow 0.3s;
        }

        input[type="text"]:focus,
        input[type="date"]:focus,
        textarea:focus {
            border-color: #ff6f91; /* Pink cerah saat fokus */
            box-shadow: 0 0 5px rgba(255, 111, 145, 0.5);
            outline: none;
        }

        textarea {
            resize: vertical;
            min-height: 100px;
        }

        /* Checkbox Selesai */
        .form-checkbox {
            display: flex;
            align-items: center;
            margin-top: 30px;
            color: #333;
            font-weight: bold;
        }
        
        /* Tombol Aksi */
        .form-actions {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 40px;
        }

        .button {
            padding: 12px 30px;
            border: none;
            border-radius: 25px; /* Tombol bulat */
            cursor: pointer;
            font-size: 16px;
            font-weight: bold;
            transition: all 0.3s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        .button.primary-btn {
            background-color: #ff6f91; /* Pink cerah (Perbarui) */
            color: #fff;
        }

        .button.primary-btn:hover {
            background-color: #ff9a9e; 
            box-shadow: 0 5px 10px rgba(255, 111, 145, 0.4);
            transform: translateY(-2px);
        }

        .button.secondary-btn {
            background-color: #fad0c4; /* Peach (Kembali) */
            color: #333;
        }

        .button.secondary-btn:hover {
            background-color: #ff9a9e;
            color: #fff;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>
    @include('layouts.header')

        <div class="edit-activity-card">
            <h3 class="card-title-main">Edit Aktivitas</h3>
            
            <form action="{{ route('aktivitas.update', $aktivitas->id) }}" method="POST" class="activity-form">
                @csrf
                @method('PUT') 
                
                <div class="form-group">
                    <label for="activity-name">Nama Aktivitas</label>
                    <input type="text" id="activity-name" name="nama_aktivitas" 
                           value="{{ old('nama_aktivitas', $aktivitas->nama_aktivitas) }}" 
                           placeholder="Masukkan Nama Aktivitas" required>
                    @error('nama_aktivitas')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="description">Deskripsi</label>
                    <textarea id="description" name="deskripsi" 
                              placeholder="Masukkan Deskripsi Aktivitas" required>{{ old('deskripsi', $aktivitas->deskripsi) }}</textarea>
                    @error('deskripsi')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>
                
                <div class="form-group">
                    <label for="date">Tanggal</label>
                    <input type="date" id="date" name="tanggal" 
                           value="{{ old('tanggal', $aktivitas->tanggal->format('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div style="color: red; font-size: 12px; margin-top: 5px;">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group form-checkbox">
                    <input type="checkbox" id="completed" name="status" value="selesai"
                           {{ old('status', $aktivitas->status) == 'selesai' ? 'checked' : '' }}>
                    <label for="completed">Selesai</label>
                </div>
                
                <div class="form-actions">
                    <button type="submit" class="button primary-btn">Perbarui</button>
                    <a href="{{ route('aktivitas.index') }}" class="button secondary-btn" style="text-decoration: none;">Kembali</a>
                </div>
            </form>
        </div>
    </main>

    @include('layouts.footer')
</body>
</html>