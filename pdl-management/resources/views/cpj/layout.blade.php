<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'CPJ Management System')</title>

    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }

        header {
            background: #0f172a;
            color: white;
            padding: 22px;
        }

        header h2 { margin: 0 0 8px; }
        header p { margin: 0; }

        main {
            max-width: 1200px;
            margin: 30px auto;
            padding: 16px;
        }

        .card {
            background: white;
            border: 1px solid #e2e8f0;
            padding: 24px;
            border-radius: 10px;
        }

        .auth-card {
            max-width: 460px;
            margin: auto;
        }

        label {
            display: block;
            margin: 16px 0 6px;
        }

        input, select {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
        }

        button, .button {
            display: inline-block;
            padding: 10px 16px;
            background: #1e3a5f;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            text-decoration: none;
        }

        .danger { background: #b91c1c; }
        .success-button { background: #166534; }

        .full {
            width: 100%;
            margin-top: 20px;
        }

        .alert {
            padding: 14px;
            margin-bottom: 16px;
            border-radius: 6px;
        }

        .success {
            background: #dcfce7;
            color: #166534;
        }

        .error {
            background: #fee2e2;
            color: #991b1b;
        }

        a { color: #1d4ed8; }

        .table-wrapper { overflow-x: auto; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }

        th { background: #f8fafc; }

        .inline { display: inline-block; }

        nav {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 16px;
            margin-bottom: 24px;
        }
    </style>
</head>

<body>

<header>
    <h2>Cagayan Provincial Jail</h2>
    <p>PDL Management System with Decision Support</p>
</header>

<main>

    @if(session('success'))
        <div class="alert success">
            {{ session('success') }}
        </div>
    @endif

    @if($errors->any())
        <div class="alert error">
            @foreach($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')

</main>

</body>
</html>
