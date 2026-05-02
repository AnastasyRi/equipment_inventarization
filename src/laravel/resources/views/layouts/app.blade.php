<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Система инвентаризации</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: Arial, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }
        .container {
            max-width: 1400px;
            margin: 0 auto;
            background: white;
            border-radius: 5px;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }
        .header {
            background: #333;
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-radius: 5px 5px 0 0;
        }
        .header h1 { font-size: 18px; font-weight: normal; }
        .header a { color: white; text-decoration: none; margin-left: 15px; }
        .header a:hover { text-decoration: underline; }
        .content { padding: 20px; }
        .alert {
            padding: 10px 15px;
            margin-bottom: 20px;
            border-radius: 3px;
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
            vertical-align: top;
        }
        th {
            background: #f8f9fa;
            font-weight: bold;
        }
        .btn {
            padding: 5px 10px;
            border: 1px solid #ccc;
            background: #f8f9fa;
            cursor: pointer;
            border-radius: 3px;
            font-size: 12px;
        }
        .btn:hover { background: #e9ecef; }
        .status-red { background: #f8d7da; color: #721c24; }
        .status-green { background: #d4edda; color: #155724; }
        .btn-danger {
            background: #dc3545;
            color: white;
            border: none;
        }
        .btn-danger:hover { background: #c82333; }
        .btn-primary {
            background: #007bff;
            color: white;
            border: none;
        }
        .btn-primary:hover { background: #0056b3; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; margin-bottom: 5px; font-weight: bold; }
        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ccc;
            border-radius: 3px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Система инвентаризации оборудования</h1>
            <div>
                @if(auth()->user()->role === 'admin')
    <a href="{{ route('admin.ocr-templates') }}"> Шаблоны распознавания</a>  <a href="{{ route('admin.tasks.index') }}">📋 Задания</a>
@endif

                @auth
                    <span>{{ auth()->user()->name }} ({{ auth()->user()->role }})</span>
                    <a href="/logout">Выход</a>
                @endauth
            </div>
        </div>
        <div class="content">
            @if(session('success'))
                <div class="alert">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>
    @yield('scripts')
</body>
</html>
