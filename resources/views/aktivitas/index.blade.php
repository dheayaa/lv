<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Aktivitas</title>
    <link rel="stylesheet" href="{{ asset('style.css') }}"> 
</head>
<body>
    @include('layouts.header')

    <div class="container">
        <h1>Daftar Aktivitas</h1>
        <a href="{{ route('aktivitas.create') }}" class="btn-tambah">+ Tambah Aktivitas</a>

        @if(session('success'))
            <div class="alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="data-table" border="1" cellspacing="0" cellpadding="10" style="margin: 30px auto; border-collapse: collapse; width: 90%; background: white; border-radius: 10px; overflow: hidden; box-shadow: 0 3px 8px rgba(0,0,0,0.1);">
            <thead style="background: #ff9a9e; color: white;">
                <tr>
                    <th>No</th>
                    <th>Nama Aktivitas</th>
                    <th>Deskripsi</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @php $i = 1; @endphp
                @foreach($data as $item)
                <tr style="text-align: center;">
                    <td>{{ $i++ }}</td>
                    <td>{{ $item->nama_aktivitas }}</td>
                    <td>{{ $item->deskripsi }}</td>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal)->format('d-m-Y') }}</td>
                    <td>
                        @if($item->status == 'selesai')
                            <span style="background:#a3f7bf; padding:6px 12px; border-radius:15px;">Selesai</span>
                        @else
                            <span style="background:#ffd6a5; padding:6px 12px; border-radius:15px;">Belum</span>
                        @endif
                    </td>
                    <td>
                        <a href="{{ route('aktivitas.show', $item->id) }}" style="background:#a0c4ff; padding:6px 12px; border-radius:8px; color:white; text-decoration:none;">Detail</a>
                        <a href="{{ route('aktivitas.edit', $item->id) }}" style="background:#ffafcc; padding:6px 12px; border-radius:8px; color:white; text-decoration:none;">Edit</a>
                        <form action="{{ route('aktivitas.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:#ff6f91; color:white; border:none; border-radius:8px; padding:6px 12px; cursor:pointer;" onclick="return confirm('Yakin ingin menghapus aktivitas {{ $item->nama_aktivitas }}?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @endforeach

                @if($data->isEmpty())
                <tr>
                    <td colspan="6" style="text-align:center; padding:20px; color:#ff6f91; font-style:italic;">
                        Belum ada aktivitas, yuk tambah dulu 🌸
                    </td>
                </tr>
                @endif
            </tbody>
        </table>
    </div>

    @include('layouts.footer')
</body>
</html>
