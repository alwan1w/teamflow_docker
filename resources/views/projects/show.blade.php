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

        <div class="border-b border-slate-200 py-6">
            <h2 class="mb-2 text-sm font-semibold uppercase tracking-wide text-slate-500">
                Description
            </h2>

            <p class="leading-7 text-slate-700">
                {{ $project->description ?: 'Tidak ada deskripsi.' }}
            </p>
        </div>

        <div class="grid gap-8 py-6 lg:grid-cols-[1fr_360px]">
            <div>
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-semibold text-slate-900">
                            Kanban Board
                        </h2>

                        <p class="text-sm text-slate-500">
                            Kelola task berdasarkan status pengerjaan.
                        </p>
                    </div>

                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium text-slate-700">
                        {{ $project->tasks->count() }} tasks
                    </span>
                </div>

                <div class="grid gap-4 xl:grid-cols-4">
                    @foreach ($taskColumns as $status => $label)
                        @php
                            $tasks = $project->tasks->where('status', $status);
                        @endphp

                        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-4">
                            <div class="mb-4 flex items-center justify-between">
                                <h3 class="text-sm font-semibold uppercase tracking-wide text-slate-600">
                                    {{ $label }}
                                </h3>

                                <span class="rounded-full bg-white px-2.5 py-1 text-xs font-medium text-slate-600">
                                    {{ $tasks->count() }}
                                </span>
                            </div>

                            <div class="space-y-3">
                                @forelse ($tasks as $task)
                                    <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
                                        <h4 class="font-semibold text-slate-900">
                                            {{ $task->title }}
                                        </h4>

                                        <p class="mt-2 text-sm leading-6 text-slate-600">
                                            {{ $task->description ?: 'Tidak ada deskripsi.' }}
                                        </p>

                                        <div class="mt-3 flex flex-wrap items-center gap-2">
                                            <span class="rounded-full px-2.5 py-0.5 text-xs font-medium
                                                @class([
                                                    'bg-slate-100 text-slate-700' => $task->priority === 'low',
                                                    'bg-orange-100 text-orange-700' => $task->priority === 'medium',
                                                    'bg-red-100 text-red-700' => $task->priority === 'high',
                                                ])
                                            ">
                                                {{ ucfirst($task->priority) }}
                                            </span>

                                            @if ($task->due_date)
                                                <span class="rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-700">
                                                    Due {{ $task->due_date->format('d M Y') }}
                                                </span>
                                            @endif
                                        </div>

                                        <div class="mt-4 space-y-2">
                                            <form action="{{ route('projects.tasks.update-status', [$project, $task]) }}" method="POST">
                                                @csrf
                                                @method('PATCH')

                                                <select
                                                    name="status"
                                                    onchange="this.form.submit()"
                                                    class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-xs shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                                                >
                                                    <option value="todo" @selected($task->status === 'todo')>Todo</option>
                                                    <option value="in_progress" @selected($task->status === 'in_progress')>In Progress</option>
                                                    <option value="review" @selected($task->status === 'review')>Review</option>
                                                    <option value="done" @selected($task->status === 'done')>Done</option>
                                                </select>
                                            </form>

                                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button
                                                    type="submit"
                                                    onclick="return confirm('Hapus task ini?')"
                                                    class="w-full rounded-lg px-3 py-2 text-xs font-medium text-red-600 hover:bg-red-50"
                                                >
                                                    Delete Task
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                @empty
                                    <div class="rounded-xl border border-dashed border-slate-300 bg-white p-4 text-center">
                                        <p class="text-sm text-slate-500">
                                            Belum ada task.
                                        </p>
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div>
                <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
                    <h2 class="text-lg font-semibold text-slate-900">
                        Add Task
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Buat task baru untuk project ini.
                    </p>

                    <form action="{{ route('projects.tasks.store', $project) }}" method="POST" class="mt-5 space-y-4">
                        @csrf

                        <div>
                            <label for="title" class="mb-1 block text-sm font-medium text-slate-700">
                                Title
                            </label>

                            <input
                                type="text"
                                id="title"
                                name="title"
                                value="{{ old('title') }}"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                                placeholder="Contoh: Design dashboard"
                                required
                            >
                        </div>

                        <div>
                            <label for="description" class="mb-1 block text-sm font-medium text-slate-700">
                                Description
                            </label>

                            <textarea
                                id="description"
                                name="description"
                                rows="4"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                                placeholder="Detail task..."
                            >{{ old('description') }}</textarea>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="status" class="mb-1 block text-sm font-medium text-slate-700">
                                    Status
                                </label>

                                <select
                                    id="status"
                                    name="status"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                                >
                                    <option value="todo">Todo</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="review">Review</option>
                                    <option value="done">Done</option>
                                </select>
                            </div>

                            <div>
                                <label for="priority" class="mb-1 block text-sm font-medium text-slate-700">
                                    Priority
                                </label>

                                <select
                                    id="priority"
                                    name="priority"
                                    class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                                >
                                    <option value="low">Low</option>
                                    <option value="medium" selected>Medium</option>
                                    <option value="high">High</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="due_date" class="mb-1 block text-sm font-medium text-slate-700">
                                Due Date
                            </label>

                            <input
                                type="date"
                                id="due_date"
                                name="due_date"
                                value="{{ old('due_date') }}"
                                class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
                            >
                        </div>

                        <button
                            type="submit"
                            class="w-full rounded-lg bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white hover:bg-slate-700"
                        >
                            Add Task
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
