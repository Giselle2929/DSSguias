<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('titulo')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background: #f5f7fa;
        }
        .card {
            border-radius: 15px;
        }
        .btn {
            border-radius: 10px;
        }
        h1, h2 {
            font-weight: bold;
        }
    </style>
</head>
<body class="container mt-5">

    @yield('contenido')

</body>
</html>