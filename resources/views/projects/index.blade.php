@extends('layouts.app')

@section('content')
    <div class="mb-8 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-slate-900">
                Projects
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Kelola semua project yang sedang berjalan.
            </p>
        </div>

        <a
            href="{{ route('projects.create') }}"
            class="inline-flex items-center justify-center rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
        >
            + New Project
        </a>
    </div>

    @forelse ($projects as $project)
        <div class="mb-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-start">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <h2 class="text-lg font-semibold text-slate-900">
                            <a href="{{ route('projects.show', $project) }}" class="hover:underline">
                                {{ $project->name }}
                            </a>
                        </h2>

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

                    <p class="max-w-2xl text-sm leading-6 text-slate-600">
                        {{ $project->description ?: 'Tidak ada deskripsi.' }}
                    </p>

                    <p class="mt-3 text-xs text-slate-400">
                        Created {{ $project->created_at->format('d M Y H:i') }}
                    </p>
                </div>

                <div class="flex items-center gap-2">
                    <a
                        href="{{ route('projects.show', $project) }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        View
                    </a>

                    <a
                        href="{{ route('projects.edit', $project) }}"
                        class="rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        Edit
                    </a>

                    <form action="{{ route('projects.destroy', $project) }}" method="POST">
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('Hapus project ini?')"
                            class="rounded-lg px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50"
                        >
                            Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
            <h2 class="text-lg font-semibold text-slate-900">
                Belum ada project
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                Mulai dengan membuat project pertama kamu.
            </p>

            <a
                href="{{ route('projects.create') }}"
                class="mt-5 inline-flex rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
            >
                Create Project
            </a>
        </div>
    @endforelse

    <div class="mt-6">
        {{ $projects->links() }}
    </div>
@endsection
