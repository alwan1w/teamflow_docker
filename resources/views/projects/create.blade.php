@extends('layouts.app')

@section('content')
    <div class="mx-auto max-w-2xl">
        <div class="mb-6">
            <a href="{{ route('projects.index') }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">
                ← Back to Projects
            </a>

            <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">
                Create Project
            </h1>

            <p class="mt-1 text-sm text-slate-500">
                Buat project baru untuk dikelola di TeamFlow.
            </p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <form action="{{ route('projects.store') }}" method="POST" class="space-y-6">
                @csrf

                @include('projects._form')

                <div class="flex items-center justify-end gap-3 border-t border-slate-200 pt-6">
                    <a
                        href="{{ route('projects.index') }}"
                        class="rounded-lg px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100"
                    >
                        Cancel
                    </a>

                    <button
                        type="submit"
                        class="rounded-lg bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-slate-700"
                    >
                        Save Project
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
