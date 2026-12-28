<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Fakultas Kedokteran')</title>
    <style>
        :root {
            color-scheme: light;
            --primary: #0f766e;
            --primary-dark: #115e59;
            --border: #dbe4ea;
            --muted: #64748b;
            --danger: #b91c1c;
            --danger-bg: #fef2f2;
            --success: #166534;
            --success-bg: #f0fdf4;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, sans-serif;
            color: #0f172a;
            background: #f1f5f9;
            line-height: 1.5;
        }

        a {
            color: var(--primary);
        }

        .auth-page {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }

        .card {
            width: 100%;
            max-width: 420px;
            padding: 28px;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(15, 23, 42, 0.08);
        }

        .card-wide {
            max-width: 900px;
        }

        .brand {
            margin-bottom: 6px;
            font-size: 13px;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--primary);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 24px;
            line-height: 1.25;
        }

        .muted {
            margin: 0 0 20px;
            color: var(--muted);
            font-size: 14px;
        }

        .field {
            margin-bottom: 16px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-size: 14px;
            font-weight: 600;
        }

        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 10px 12px;
            font-size: 16px;
            border: 1px solid #cbd5e1;
            border-radius: 10px;
            outline: none;
            background: #ffffff;
        }

        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(15, 118, 110, 0.15);
        }

        .input-error {
            border-color: var(--danger) !important;
        }

        .error {
            margin: 6px 0 0;
            font-size: 13px;
            color: var(--danger);
        }

        .checkbox {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 18px;
            font-size: 14px;
            font-weight: 400;
        }

        .checkbox input {
            width: 16px;
            height: 16px;
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 100%;
            padding: 11px 16px;
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
            background: var(--primary);
            border: 0;
            border-radius: 10px;
            cursor: pointer;
        }

        .btn:hover {
            background: var(--primary-dark);
        }

        .btn-secondary {
            width: auto;
            color: #0f172a;
            background: #ffffff;
            border: 1px solid #cbd5e1;
        }

        .btn-secondary:hover {
            background: #f8fafc;
        }

        .btn-small {
            padding: 7px 12px;
            font-size: 13px;
        }

        .alert {
            margin-bottom: 16px;
            padding: 10px 12px;
            border-radius: 10px;
            font-size: 14px;
        }

        .alert-success {
            color: var(--success);
            background: var(--success-bg);
            border: 1px solid #bbf7d0;
        }

        .back {
            margin: 18px 0 0;
            font-size: 14px;
            text-align: center;
        }

        .topbar {
            background: #ffffff;
            border-bottom: 1px solid var(--border);
        }

        .topbar-inner {
            max-width: 1100px;
            margin: 0 auto;
            padding: 14px 16px;
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .brand-small {
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--primary);
        }

        .user-area {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 10px;
            font-size: 14px;
        }

        .page {
            max-width: 1100px;
            margin: 0 auto;
            padding: 24px 16px;
        }

        @media (min-width: 768px) {
            .card {
                padding: 36px;
            }

            .page {
                padding: 36px 24px;
            }
        }
    </style>
</head>
<body>
    @yield('content')
</body>
</html>
