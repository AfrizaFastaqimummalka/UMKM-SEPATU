<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Login — ShoeMaster POS</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

    <style>
        * { font-family: 'Inter', sans-serif; }
        body {
            min-height: 100vh;
            background: #0f172a;
            background-image: radial-gradient(circle at 20% 80%, rgba(245,158,11,0.08) 0%, transparent 50%),
                              radial-gradient(circle at 80% 20%, rgba(59,130,246,0.06) 0%, transparent 50%);
        }
        .input-auth {
            background: rgba(30,41,59,0.8);
            border: 1px solid #334155;
            color: #e2e8f0;
            border-radius: 10px;
            padding: 12px 14px;
            width: 100%;
            font-size: 14px;
            transition: border-color 0.2s;
        }
        .input-auth:focus { outline: none; border-color: #f59e0b; box-shadow: 0 0 0 3px rgba(245,158,11,0.1); }
        .input-auth::placeholder { color: #475569; }
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #f59e0b, #d97706);
            color: #000;
            font-weight: 700;
            padding: 14px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-size: 15px;
            transition: all 0.2s;
        }
        .btn-login:hover { transform: translateY(-1px); box-shadow: 0 6px 20px rgba(245,158,11,0.4); }
        label { display: block; font-size: 12px; font-weight: 600; color: #94a3b8; margin-bottom: 6px; text-transform: uppercase; letter-spacing: 0.05em; }
    </style>
</head>
<body>
    <div class="font-sans text-slate-200 antialiased">
        {{ $slot }}
    </div>
    @livewireScripts
</body>
</html>
