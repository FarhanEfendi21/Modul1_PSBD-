<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Dashboard - Kelompok 26</title>
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
        }

        .navbar {
            background-color: #0d6efd;
            padding: 10px 20px;
        }

        .navbar-brand {
            color: #fff;
            font-weight: 600;
        }

        .navbar-brand:hover {
            color: #fff;
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.8) !important;
            font-size: 0.9rem;
        }

        .nav-link:hover {
            color: #fff !important;
        }

        .content-container {
            margin-top: 30px;
            padding: 20px;
            background: transparent;
        }

        .action-btn {
            border-radius: 4px;
            padding: 2px 8px;
            margin: 0 2px;
            color: #fff;
        }

        .btn-edit { background-color: #ffc107; border: none; }
        .btn-delete { background-color: #dc3545; border: none; }
        .btn-add { background-color: #198754; color: white; border-radius: 4px; font-weight: 500; }
        .btn-undo { background-color: #198754; border: none; }
        .btn-undo-all { background-color: #ffc107; font-weight: 600; border-radius: 4px; }

        .table-custom {
            background-color: transparent;
        }

        .table-custom thead {
            background-color: #fff;
        }

        .table-custom thead th {
            border-bottom: 2px solid #f1f3f5;
            color: #212529;
            font-weight: 600;
            font-size: 0.9rem;
            padding: 15px;
        }
        
        .table-custom tbody tr {
            background-color: #fff;
            border-bottom: 2px solid #f8f9fa;
        }

        .table-custom tbody tr:nth-of-type(odd) {
            background-color: #f1f3f5;
        }
        
        .table-custom td {
            padding: 15px;
            vertical-align: middle;
            font-size: 0.9rem;
            color: #495057;
        }

        .header-title {
            font-size: 1.25rem;
            font-weight: 600;
            color: #212529;
        }
        
        .header-title.text-danger {
            color: #dc3545 !important;
        }

        .card-custom {
            background: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
            padding: 20px;
            margin-bottom: 20px;
        }
    </style>
</head>

<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg border-bottom">
        <div class="container d-flex justify-content-between">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.index') }}">
                <i class="fa-solid fa-users me-2"></i> Modul1_Kelompok 26
            </a>
            <div class="d-flex">
                <a class="nav-link d-flex align-items-center me-3" href="{{ route('admin.index') }}">
                    <i class="fa-solid fa-list-ul me-1"></i> Data Admin
                </a>
                <a class="nav-link d-flex align-items-center" href="{{ route('admin.trash') }}">
                    <i class="fa-solid fa-trash-can me-1"></i> Trash
                </a>
            </div>
        </div>
    </nav>

    <!-- Page Content -->
    <div class="container content-container">
        @if ($message = Session::get('success'))
            <div class="alert alert-success alert-dismissible fade show shadow-sm border-0 d-flex align-items-center" role="alert" style="background-color: #d1e7dd; color: #0f5132;">
                <i class="fa-solid fa-circle-check me-2"></i> {{ $message }}
                <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.1/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
