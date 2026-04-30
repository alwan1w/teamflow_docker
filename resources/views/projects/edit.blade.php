@extends('layouts.app') {{-- Menghubungkan ke pondasi layout utama --}}

@section('content')
    <h2>Edit Project</h2>

    {{--
        action: Mengarah ke route update dengan menyertakan ID project ($project).
        method: Tetap POST di tag HTML, karena browser tidak mendukung method PUT secara native.
    --}}
    <form action="{{ route('projects.update', $project) }}" method="POST">
        @csrf {{-- Token keamanan CSRF --}}

        {{--
            @method('PUT'): Memberitahu Laravel untuk menganggap request ini sebagai 'PUT' (update),
            bukan 'POST' (simpan baru).
        --}}
        @method('PUT')

        <div style="margin-bottom: 12px;">
            <label for="name">Name</label><br>
            {{--
                old('name', $project->name):
                Prioritas 1: Ambil data dari ketikan terakhir jika gagal validasi (old).
                Prioritas 2: Jika baru buka halaman, ambil data asli dari database ($project->name).
            --}}
            <input
                type="text"
                id="name"
                name="name"
                value="{{ old('name', $project->name) }}"
                style="width: 100%; padding: 8px;"
                required
            >
        </div>

        <div style="margin-bottom: 12px;">
            <label for="description">Description</label><br>
            <textarea
                id="description"
                name="description"
                style="width: 100%; padding: 8px;"
            >{{ old('description', $project->description) }}</textarea>
        </div>

        <div style="margin-bottom: 12px;">
            <label for="status">Status</label><br>
            <select id="status" name="status" style="width: 100%; padding: 8px;">
                {{--
                    @selected(...): Direktif Laravel untuk otomatis menambahkan atribut 'selected'
                    pada pilihan yang sesuai dengan data di database.
                --}}
                <option value="active" @selected(old('status', $project->status) === 'active')>
                    Active
                </option>

                <option value="completed" @selected(old('status', $project->status) === 'completed')>
                    Completed
                </option>

                <option value="archived" @selected(old('status', $project->status) === 'archived')>
                    Archived
                </option>
            </select>
        </div>

        <button type="submit">Update</button>
        <a href="{{ route('projects.index') }}">Cancel</a>
    </form>
@endsection
