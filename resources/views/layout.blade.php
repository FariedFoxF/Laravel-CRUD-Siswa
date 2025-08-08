<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Manajemen Siswa</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f9f7f3; /* krem pucat natural */
            font-family: 'Segoe UI', sans-serif;
            min-height: 100vh;
        }
        .container-box {
            background: linear-gradient(135deg, #a8dadc, #f1faee); /* biru pastel ke putih */
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            color: #1d3557; /* biru tua untuk teks */
        }
        table {
            background-color: white;
            border-radius: 8px;
            overflow: hidden;
        }
        table th {
            background-color: #457b9d;
            color: white;
        }
        table td {
            background-color: #f8f9fa;
            color: #333;
        }
        .btn-primary {
            background-color: #457b9d;
            border-color: #457b9d;
        }
        .btn-primary:hover {
            background-color: #365d77;
            border-color: #365d77;
        }
        .btn-warning {
            background-color: #f4a261;
            border-color: #f4a261;
            color: white;
        }
        .btn-danger {
            background-color: #e63946;
            border-color: #e63946;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <div class="container-box">
            @yield('content')
        </div>
    </div>
</body>
</html>
