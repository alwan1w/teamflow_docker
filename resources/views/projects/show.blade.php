@extends('layouts.app')

@section('content')
    <div class="mb-6">
        <a href="{{ route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
            ← Back to Projects
        </a>
    </div>

    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col justify-between gap-4 border-b border-slate-200 pb-6 sm:flex-row sm:items-start">
            <div>
                <div class="mb-3 flex items-center gap-2">
                    <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                        {{ $project->name }}
                    </h1>

                    <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                        @class([
                            'bg-emerald-100 text-emerald-700' => $project->status === 'active',
                            'bg-blue-100 text-blue-700' => $project->status === 'completed',
                            'bg-slate-100 text-slate-700' => $project->status === 'archived',
                        ])
                    ">
                        {{ ucfirst($project->status) }}
                    </span>
                </div>

                <p class="text-sm text-slate-500">
                    Created {{ $project->created_at->format('d M Y H:i') }}
                </p>
            </div>

            <div class="flex items-center gap-2">
                <a
                    href="{{ route('projects.edit', $project) }}"
                    class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                >
                    Edit Project
                </a>

                <form action="{{ route('projects.destroy', $project) }}" method="POST">
                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        onclick="return confirm('Hapus project ini?')"
                        class="rounded-lg px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50"
                    >
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <div class="py-6">
            <h2 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                Description
            </h2>

            <p class="leading-7 text-slate-700">
                {{ $project->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>
    </div>
@endsection
