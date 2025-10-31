<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Beranda - My Personal Website</title>

    {{-- Link ke CSS (public/style.css) --}}
    <link rel="stylesheet" href="{{ asset('style.css') }}">
</head>
<body>

    {{-- Header --}}
    @include('layouts.header')

    {{-- Konten Utama --}}
    <div class="container mt-5">
        <h1 class="mb-4">Hallo, Saya Dhea Anggresyn🎉</h1>
        <p>saya membuat personal website menggunakan app laravel yg lucu dan menarik✨</p>
    </div>

    {{-- Footer --}}
    @include('layouts.footer')

</body>
</html>
