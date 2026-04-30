@extends('layouts.app') {{-- Mengambil template induk dari resources/views/layouts/app.blade.php --}}

@section('content') {{-- Menandai bagian konten yang akan dimasukkan ke dalam placeholder @yield('content') di layout utama --}}
    <h2>Create Project</h2>

    {{--
        Atribut action: Menentukan URL tujuan pengiriman data (menggunakan nama route).
        Atribut method: Menggunakan POST karena kita akan menyimpan data baru ke server.
    --}}
    <form action="{{ route('projects.store') }}" method="POST">

        @csrf {{-- WAJIB: Token keamanan untuk mencegah serangan CSRF. Tanpa ini, form akan error 419 --}}

        <div style="margin-bottom: 12px;">
            <label for="name">Name</label><br>
            {{--
                name="name": Nama variabel yang akan dibaca Controller ($request->name).
                value="{{ old('name') }}": Menjaga teks agar tidak hilang jika terjadi error validasi saat submit.
            --}}
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name') }}"
                style="width: 100%; padding: 8px;"
                required
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="description">Description</label><br>
            {{-- Textarea tidak menggunakan atribut value, teks diletakkan di antara tag pembuka dan penutup --}}
            <textarea
                id="description"
                name="description"
                style="width: 100%; padding: 8px;"
            >{{ old('description') }}</textarea>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="status">Status</label><br>
            <select id="status" name="status" style="width: 100%; padding: 8px;">
                {{-- value="...": Data yang masuk ke database. Teks di luarnya: Yang dilihat user di layar --}}
                <option value="active">Active</option>
                <option value="completed">Completed</option>
                <option value="archived">Archived</option>
            </select>
        </div>

        {{-- button type="submit": Tombol untuk memicu pengiriman data dalam form --}}
        <button type="submit">Save</button>

        {{-- Link untuk membatalkan dan kembali ke halaman daftar proyek --}}
        <a href="{{ route('projects.index') }}">Cancel</a>
    </form>
@endsection
