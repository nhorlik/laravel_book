<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Imreah könyvtára')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #6366f1;
            --primary-dark: #4338ca;
            --accent: #22c55e;
        }
        body { background: linear-gradient(135deg, #eef2ff, #f8fafc); }
        h1 { color: #4338ca; letter-spacing: 1px; }
        .card { border-radius: 18px; transition: 0.25s; }
        .card:hover { transform: translateY(-4px); box-shadow: 0 12px 30px rgba(0,0,0,0.08); }
        .card-header { background: linear-gradient(90deg, var(--primary), var(--primary-dark)) !important; color: white; border-radius: 18px 18px 0 0 !important; }
        .btn { border-radius: 10px; }
        .btn-success { background: var(--accent); border: none; }
        .form-control, .form-select { border-radius: 10px; }
        .dropdown-menu { border-radius: 12px; padding: 8px; }
        .dropdown-item { border-radius: 8px; padding: 10px; }
        .dropdown-item:hover { background: #eef2ff; color: #4338ca; }
        .form-box { transition: 0.3s; }
        .text-truncate-3 { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; }
    </style>
</head>
<body>

    @yield('content')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>