@extends('layouts.admin2')

@section('content')

<div class="admin-wrapper">

    <!-- Sidebar -->
    <aside class="sidebar">

        <div class="logo">
            <h3>Portfolio CMS</h3>
            <p>Administrator</p>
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
                    class="{{ request()->routeIs('projects.index') ? 'active' : '' }}">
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

        </ul>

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

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2>Projects</h2>
                <p class="text-secondary">Kelola semua project portfolio.</p>
            </div>

            <a href="{{ route('projects.create') }}" class="btn btn-warning">

                <i class="fa-solid fa-plus"></i>

                Tambah Project

            </a>

        </div>

        <div class="table-box">

            <table class="table table-dark table-hover align-middle">

                <thead>

                    <tr>

                        <th width="60">No</th>

                        <th>Gambar</th>

                        <th>Judul</th>

                        <th>Deskripsi</th>

                        <th>Link</th>

                        <th width="180">Aksi</th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($projects as $project)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>

                            @if($project->image_path)

                            <img src="{{ asset('storage/'.$project->image_path) }}"
                                width="90"
                                class="rounded">

                            @else

                            <span class="text-secondary">
                                Tidak ada gambar
                            </span>

                            @endif

                        </td>

                        <td>

                            {{ $project->title }}

                        </td>

                        <td>

                            {{ Str::limit($project->description,70) }}

                        </td>

                        <td>

                            @if($project->link)

                            <a href="{{ $project->link }}"
                                target="_blank">

                                Lihat

                            </a>

                            @else

                            -

                            @endif

                        </td>

                        <td>

                            <a href="{{ route('projects.edit',$project->id) }}"
                                class="btn btn-warning btn-sm">

                                <i class="fa-solid fa-pen"></i>

                            </a>

                            <form action="{{ route('projects.destroy',$project->id) }}"
                                method="POST"
                                class="d-inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Yakin ingin menghapus project ini?')"
                                    class="btn btn-danger btn-sm">

                                    <i class="fa-solid fa-trash"></i>

                                </button>

                            </form>

                        </td>

                    </tr>

                    @empty

                    <tr>

                        <td colspan="6" class="text-center py-5">

                            <i class="fa-solid fa-folder-open fa-3x mb-3"></i>

                            <br>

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