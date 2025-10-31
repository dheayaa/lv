<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Diri</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>
    @include('layouts.header')

    <div class="container mt-5">
        <h1 class="mb-4">Data Diri</h1>

        <!-- Foto Profil -->
        <img src="{{ asset('images/profil.jpg.jpg') }}" alt="Foto Profil" class="foto-profil">

        <ul>
            <li>Nama: Dhea Anggrestyn</li>
            <li>NIM: 2023150044</li>
            <li>Umur: 20th</li>
            <li>Alamat: Wonosobo, Jawa Tengah</li>
        </ul>
    </div>

    @include('layouts.footer')
</body>
</html>


