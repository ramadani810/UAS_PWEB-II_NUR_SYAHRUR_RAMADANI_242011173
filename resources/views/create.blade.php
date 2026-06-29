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
                <a href="{{ route('admin') }}">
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

            <li class="active">
                <a href="{{ route('projects.create') }}">
                    <i class="fa-solid fa-plus"></i>
                    Tambah Project
                </a>
            </li>

        </ul>

    </aside>

    <!-- Content -->

    <main class="content">

        <div class="page-header">

            <h2>Tambah Portfolio</h2>

            <p>Tambahkan project baru ke portfolio.</p>

        </div>

        <div class="form-card">

            <form action="{{ route('projects.store') }}"
                method="POST"
                enctype="multipart/form-data">

                @csrf

                <div class="mb-4">

                    <label class="form-label">

                        Judul Project

                    </label>

                    <input
                        type="text"
                        name="title"
                        class="form-control"
                        required>

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Deskripsi

                    </label>

                    <textarea
                        name="description"
                        rows="5"
                        class="form-control"
                        required></textarea>

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Link Project

                    </label>

                    <input
                        type="text"
                        name="link"
                        class="form-control">

                </div>

                <div class="mb-4">

                    <label class="form-label">

                        Gambar

                    </label>

                    <input
                        type="file"
                        name="image"
                        class="form-control">

                </div>

                <div class="d-flex gap-3">

                    <button
                        type="submit"
                        class="btn btn-warning">

                        <i class="fa-solid fa-floppy-disk"></i>

                        Simpan

                    </button>

                    <a href="{{ route('admin') }}"
                        class="btn btn-secondary">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </main>

</div>

@endsection