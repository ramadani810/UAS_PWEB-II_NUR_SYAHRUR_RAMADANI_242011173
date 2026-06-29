@extends('layouts.admin2')

@section('content')

<div class="admin-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            <h3>Portfolio CMS</h3>
            <p>Administrator Panel</p>
        </div>

        <ul class="sidebar-menu">

            <li>
                <a href="{{ route('admin') }}"
                    class="{{ request()->routeIs('admin') ? 'active' : '' }}">
                    <i class="fa-solid fa-house"></i>
                    Dashboard
                </a>
            </li>

            <li>
                <a href="{{ route('projects.index') }}"
                    class="{{ request()->routeIs('projects.*') ? 'active' : '' }}">
                    <i class="fa-solid fa-folder"></i>
                    Projects
                </a>
            </li>

            <li>
                <a href="{{ route('projects.create') }}"
                    class="{{ request()->routeIs('projects.create') ? 'active' : '' }}">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Project
                </a>
            </li>

            <div class="logout">

                <form action="{{ route('logout') }}" method="POST">

                    @csrf

                    <button type="submit">

                        <i class="fa-solid fa-right-from-bracket"></i>

                        Logout

                    </button>

                </form>

            </div>

    </aside>

    <!-- Content -->

    <main class="content">

        <!-- Topbar -->

        <div class="topbar">

            <h2>Dashboard</h2>

            <div class="user-box">

                <div class="user-avatar">

                    {{ strtoupper(substr(Auth::user()->name,0,1)) }}

                </div>

                <div>

                    <strong>{{ Auth::user()->name }}</strong><br>

                    <small>Administrator</small>

                </div>

            </div>

        </div>

        <!-- Card -->

        <div class="card-grid">

            <div class="dashboard-card">

                <i class="fa-solid fa-folder-open"></i>

                <h3>{{ $projects->count() }}</h3>

                <p>Total Project</p>

            </div>

            <div class="dashboard-card">

                <i class="fa-solid fa-user"></i>

                <h3>1</h3>

                <p>Total Admin</p>

            </div>

            <div class="dashboard-card">

                <i class="fa-solid fa-image"></i>

                <h3>{{ $projects->count() }}</h3>

                <p>Portfolio</p>

            </div>

        </div>

        <!-- Table -->

        <div class="table-box" id="projects">

            <div class="d-flex justify-content-between align-items-center mb-4">

                <h3>Daftar Project</h3>

                <a href="{{ route('projects.create') }}" class="btn btn-warning">

                    Tambah Project

                </a>

            </div>

            <table class="table table-hover table-dark align-middle">

                <thead>

                    <tr>

                        <th>Judul</th>

                        <th>Deskripsi</th>

                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($projects as $project)

                    <tr>

                        <td>{{ $project->title }}</td>

                        <td>{{ Str::limit($project->description,60) }}</td>

                        <td>

                            <a href="{{ route('projects.edit',$project->id) }}"
                                class="btn btn-sm btn-warning">

                                Edit

                            </a>

                            <form
                                action="{{ route('projects.destroy',$project->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus project ini?')"
                                    class="btn btn-sm btn-danger">

                                    Hapus

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="3" class="text-center">

                            Belum ada project.

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </main>

</div>

@endsection