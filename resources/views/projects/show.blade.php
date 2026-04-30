@extends('layouts.app')

@section('content')
    <h2>{{ $project->name }}</h2>

    <p>
        <strong>Description:</strong><br>
        {{ $project->description ?: 'Tidak ada deskripsi.' }}
    </p>

    <p>
        <strong>Status:</strong> {{ $project->status }}
    </p>

    <p>
        <strong>Created:</strong> {{ $project->created_at->format('d M Y H:i') }}
    </p>

    <a href="{{ route('projects.edit', $project) }}">Edit</a>
    <a href="{{ route('projects.index') }}">Back</a>
@endsection
