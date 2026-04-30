@extends('layouts.app') {{-- Menggunakan template induk (layout utama) --}}

@section('content') {{-- Memulai bagian konten --}}
    <div style="display: flex; justify-content: space-between; align-items: center;">
        <h2>Projects</h2>
        {{-- Link menuju halaman form tambah data (route create) --}}
        <a href="{{ route('projects.create') }}">+ New Project</a>
    </div>

    {{--
        @forelse: Perulangan cerdas Laravel.
        Akan melakukan looping jika ada data, atau menjalankan bagian @empty jika data kosong.
    --}}
    @forelse ($projects as $project)
        <div style="border: 1px solid #ddd; padding: 16px; margin-bottom: 12px;">
            <h3>
                {{-- Link untuk melihat detail satu proyek tertentu (route show) --}}
                <a href="{{ route('projects.show', $project) }}">
                    {{ $project->name }} {{-- Menampilkan kolom 'name' dari database --}}
                </a>
            </h3>

            {{--
                Ternary Operator: Jika deskripsi ada tampilkan,
                jika null/kosong tampilkan 'Tidak ada deskripsi.'
            --}}
            <p>{{ $project->description ?: 'Tidak ada deskripsi.' }}</p>

            <p>
                <strong>Status:</strong> {{ $project->status }}
            </p>

            {{-- Link menuju halaman form edit data (route edit) --}}
            <a href="{{ route('projects.edit', $project) }}">Edit</a>

            {{--
                Form Hapus: Method DELETE tidak didukung HTML murni,
                jadi kita pakai POST lalu ditimpa dengan @method('DELETE')
            --}}
            <form action="{{ route('projects.destroy', $project) }}" method="POST" style="display: inline;">
                @csrf {{-- Keamanan token CSRF --}}
                @method('DELETE') {{-- Memberitahu Laravel bahwa ini adalah request DELETE --}}

                {{-- onclick confirm: Menampilkan pop-up konfirmasi di browser sebelum hapus --}}
                <button type="submit" onclick="return confirm('Hapus project ini?')">
                    Delete
                </button>
            </form>
        </div>
    @empty
        {{-- Bagian ini muncul jika variabel $projects tidak memiliki data --}}
        <p>Belum ada project.</p>
    @endforelse

    {{--
        {{ $projects->links() }}: Otomatis membuat tombol navigasi halaman (Pagination)
        jika data yang ditarik dari Controller menggunakan method ->paginate()
    --}}
    {{ $projects->links() }}
@endsection
