<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index()
    {
        // Mengambil semua data dari tabel projects
        $projects = Project::all();
        
        // Mengirim data ke view 'index' (file blade Anda)
        return view('portfolio', compact('projects'));
    }

    public function store(Request $request)
{
    $validated = $request->validate([
        'title' => 'required',
        'description' => 'required',
    ]);

    // Jika ada upload gambar
    $path = $request->file('image') ? $request->file('image')->store('projects', 'public') : null;

    Project::create([
        'title' => $request->title,
        'description' => $request->description,
        'image_path' => $path,
        'link' => $request->link,
    ]);

    return back()->with('success', 'Proyek berhasil ditambahkan!');
}

// Menampilkan form tambah
public function create() {
    return view('create');
}

// Menghapus data
public function destroy($id) {
    \App\Models\Project::destroy($id);
    return back()->with('success', 'Data dihapus!');
}

public function edit(Project $project)
{
    return view('edit', compact('project'));
}

public function update(Request $request, Project $project)
{
    $project->update([
        'title' => $request->title,
        'description' => $request->description,
        'link' => $request->link,
    ]);

    return redirect()->route('admin')
    ->with('success', 'Project berhasil diupdate!');
}

    public function projects()
    {
        $projects = Project::all();

        return view('projects', compact('projects'));
    }

    public function show(Project $project)
    {
        return view('show', compact('project'));
    }
}