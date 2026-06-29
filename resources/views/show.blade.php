<!DOCTYPE html>
<html lang="en" data-bs-theme="dark">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $project->title }} - Project Detail</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <style>
        body {
            background: #0f172a;
        }

        .project-wrapper {
            padding-top: 80px;
            min-height: 100vh;
        }

        .project-card {
            background: rgba(255, 255, 255, 0.05);
            border: 1px solid rgba(255, 255, 255, 0.08);
            border-radius: 20px;
            padding: 25px;
            backdrop-filter: blur(10px);
        }

        .project-img {
            width: 100%;
            max-height: 420px;
            object-fit: cover;
            border-radius: 15px;
        }

        .badge-tech {
            display: inline-block;
            padding: 6px 12px;
            margin: 4px;
            border-radius: 50px;
            background: rgba(255, 193, 7, 0.15);
            color: #ffc107;
            font-size: 13px;
        }

        .back-btn {
            display: inline-block;
            margin-bottom: 20px;
            text-decoration: none;
            color: #ffc107;
            transition: .3s;
        }

        .back-btn:hover {
            transform: translateX(-5px);
            color: #fff;
        }
    </style>
</head>

<body>

    <div class="container project-wrapper">

        <!-- Back Button -->
        <a href="{{ url('/') }}" class="back-btn">
            <i class="fa fa-arrow-left"></i> Kembali ke Portfolio
        </a>

        <div class="project-card">

            <!-- IMAGE -->
            @if($project->image_path)
            <img src="{{ asset('storage/' . $project->image_path) }}"
                class="project-img mb-4">
            @endif

            <!-- TITLE -->
            <h1 class="fw-bold text-warning">
                {{ $project->title }}
            </h1>

            <!-- DESCRIPTION -->
            <p class="text-light mt-3">
                {{ $project->description }}
            </p>

            <hr class="text-secondary">

            <!-- LINK -->
            @if($project->link)
            <a href="{{ $project->link }}"
                target="_blank"
                class="btn btn-warning me-2">

                <i class="fa fa-globe"></i> Live Demo

            </a>
            @endif

            <!-- OPTIONAL GITHUB (kalau ada nanti) -->
            <a href="{{ url('/') }}"
                class="btn btn-outline-light">

                <i class="fa fa-home"></i> Home

            </a>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>