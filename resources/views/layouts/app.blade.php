<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TeamFlow</title>
</head>
<body style="font-family: Arial, sans-serif; max-width: 900px; margin: 40px auto;">

    <header style="margin-bottom: 32px;">
        <h1>TeamFlow</h1>
        <nav>
            {{-- Navigasi utama yang akan muncul di semua halaman --}}
            <a href="{{ route('projects.index') }}">Projects</a>
        </nav>
    </header>

    {{-- Flash Message: Muncul jika ada pesan sukses dari controller (misal: 'Project created successfully!') --}}
    @if (session('success'))
        <div style="padding: 12px; background: #d1fae5; margin-bottom: 20px;">
            {{ session('success') }}
        </div>
    @endif

    {{-- Error Handling: Muncul otomatis jika validasi di controller gagal (misal: input kosong) --}}
    @if ($errors->any())
        <div style="padding: 12px; background: #fee2e2; margin-bottom: 20px;">
            <strong>Validasi gagal:</strong>
            <ul>
                {{-- Melakukan perulangan untuk menampilkan semua daftar error yang ada --}}
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <main>
        {{--
            @yield: Bagian paling krusial.
            Ini adalah 'slot' kosong tempat konten dari file lain (seperti create.blade atau index.blade)
            akan disisipkan melalui @section('content').
        --}}
        @yield('content')
    </main>
</body>
</html>
