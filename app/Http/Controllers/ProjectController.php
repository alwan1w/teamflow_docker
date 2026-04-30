<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    // 1. Ambil semua project dari database, urutkan berdasarkan terbaru, dan paginasi 10 per halaman
    // 2. Kembalikan view 'projects.index' dengan data projects yang sudah diambil
    public function index(): View
    {
        $projects = Project::latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('projects.create');
    }

    /**
     * Store a newly created resource in storage.
     */

    // 1. Validasi input dari request
    // 2. Buat project baru menggunakan data yang sudah divalidasi
    // 3. Redirect ke halaman index dengan pesan sukses atau error
    // Catatan: Pastikan untuk menambahkan validasi yang sesuai dengan kebutuhan aplikasi Anda, seperti memastikan nama project tidak kosong dan status hanya boleh 'active' atau 'inactive'.
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => ['required', 'in:active,completed,archived'],
        ]);

        Project::create($validated);

        return redirect()->route('projects.index')->with('success', 'Project created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project): View
    {
        return view('projects.show', compact('project'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project): View
    {
        return view('projects.edit', compact('project'));
    }

    /**
     * Update the specified resource in storage.
     */

    // 1. Validasi input dari request
    // 2. Update project yang sudah ada dengan data yang sudah divalidasi
    // 3. Redirect ke halaman index dengan pesan sukses atau error
    public function update(Request $request, Project $project): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,completed,archived'],
        ]);

        $project->update($validated);

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project berhasil diperbarui.');
        }

    /**
     * Remove the specified resource from storage.
     */

    // 1. Hapus project yang sudah ada
    // 2. Redirect ke halaman index dengan pesan sukses atau error
    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('projects.index')->with('success', 'Project deleted successfully.');
    }
}
