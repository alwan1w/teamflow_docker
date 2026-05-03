@php
    $selectedStatus = old('status', $project->status ?? 'active');
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-slate-700">
            Project Name
        </label>

        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name', $project->name ?? '') }}"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
            placeholder="Contoh: Website Company Profile"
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
            rows="5"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
            placeholder="Jelaskan tujuan project ini..."
        >{{ old('description', $project->description ?? '') }}</textarea>
    </div>

    <div>
        <label for="status" class="mb-1 block text-sm font-medium text-slate-700">
            Status
        </label>

        <select
            id="status"
            name="status"
            class="block w-full rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none focus:border-slate-900 focus:ring-2 focus:ring-slate-200"
        >
            <option value="active" @selected($selectedStatus === 'active')>
                Active
            </option>

            <option value="completed" @selected($selectedStatus === 'completed')>
                Completed
            </option>

            <option value="archived" @selected($selectedStatus === 'archived')>
                Archived
            </option>
        </select>
    </div>
</div>
