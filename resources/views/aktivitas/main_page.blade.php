<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Personal Website - Dhea</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* General */
        body {
            font-family: 'Poppins', sans-serif;
            margin: 0;
            background: #fdf6f9; /* Background sangat terang */
            color: #333;
            line-height: 1.6; /* Tambahan untuk readability */
        }

        /* Header */
        header {
            background: linear-gradient(90deg, #ff9a9e, #fad0c4); /* Gradien pink */
            padding: 20px;
            text-align: center;
            color: white;
            border-bottom-left-radius: 30px;
            border-bottom-right-radius: 30px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            margin-bottom: 50px; /* Jarak antara header dan konten */
        }

        header h1 {
            margin: 0;
            font-size: 28px;
            font-weight: 700;
            letter-spacing: 1px;
        }

        /* Navbar */
        nav {
            margin-top: 15px;
            /* Flexbox untuk menengahkan dan merapikan nav */
            display: flex;
            justify-content: center;
            gap: 15px; /* Jarak antar tombol */
        }

        nav a {
            display: inline-block;
            padding: 8px 18px;
            background: white;
            color: #ff6f91;
            text-decoration: none;
            font-weight: bold;
            border-radius: 20px;
            transition: all 0.3s;
            box-shadow: 0 3px 6px rgba(0,0,0,0.1);
        }

        /* Tambahan styling untuk tombol yang aktif/berbeda (sesuai screenshot) */
        nav a:nth-child(1) { /* Tombol paling kiri */
            background: #ff6f91;
            color: white;
            box-shadow: 0 4px 10px rgba(255, 111, 145, 0.4);
            /* Anda mungkin ingin membuat tombol ini lebih unik */
            padding: 8px 30px; 
        }

        nav a:hover {
            background: #ff6f91;
            color: white;
            transform: scale(1.05); /* Sedikit membesar saat hover */
        }

        /* Container utama */
        .container {
            padding: 20px;
            text-align: center;
            min-height: 50vh; /* Agar konten tidak terlalu pendek */
        }

        .container h1 {
            font-size: 2.5em;
            margin-bottom: 20px;
            color: #ff6f91; /* Pink accent */
            font-weight: 700;
            text-shadow: 1px 1px 2px rgba(0,0,0,0.1);
        }

        .container p {
            font-size: 1.2em;
            color: #444;
            background: #fff0f5; /* Background teks lembut */
            display: inline-block;
            padding: 12px 25px;
            border-radius: 25px;
            box-shadow: 0 3px 8px rgba(0,0,0,0.1);
        }

        /* Footer */
        footer {
            margin-top: auto; /* Agar footer selalu di bawah */
            padding: 20px;
            text-align: center;
            background: #fad0c4;
            color: #444;
            font-size: 14px;
            border-top-left-radius: 30px;
            border-top-right-radius: 30px;
            box-shadow: 0 -4px 6px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body>
    
    <header>
        <h1>My Personal Website</h1>
        <nav>
            <a href="#"></a> 
            <a href="#">Data Diri</a>
            <a href="#">Aktivitas</a>
            <a href="#">Kontak</a>
        </nav>
    </header>

    <div class="container">
        <h1>Hallo, Saya Dhea Anggresyn ✨</h1>
        <p>saya membuat personal website menggunakan app laravel yg lucu dan menarik ✨</p>
    </div>

    <footer>
        <p>© 2025 Dhea Laravel/Unsiq</p>
    </footer>

</body>
</html>