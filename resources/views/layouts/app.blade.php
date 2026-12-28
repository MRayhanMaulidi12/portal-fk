<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Portal Fakultas Kedokteran')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;600;700&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    <style>
        :root {
            --primary: #0E4D3A;
            --primary-container: #D6EFE4;
            --on-primary-container: #002116;
            --gold: #D4A017;
            --gold-soft: #FFF4D6;
            --on-gold-soft: #4A3500;
            --gold-bright: #FEC73F;
            --on-gold-bright: #3F2E00;
            --surface: #FFFFFF;
            --surface-low: #F4F7F5;
            --surface-container: #ECF1EE;
            --surface-high: #E3E9E5;
            --outline: #707974;
            --outline-variant: #C4CEC8;
            --text: #191C1A;
            --text-muted: #404944;
            --error: #BA1A1A;
            --error-container: #FFDAD6;
            --on-error-container: #93000A;
            --success: #1B6E47;
        }

        * {
            box-sizing: border-box;
        }

        html,
        body {
            margin: 0;
            padding: 0;
        }

        body {
            min-height: 100vh;
            background: var(--surface-low);
            color: var(--text);
            font-family: "Source Sans 3", system-ui, -apple-system, "Segoe UI", sans-serif;
            font-size: 15px;
            line-height: 1.55;
            -webkit-font-smoothing: antialiased;
        }

        a {
            color: var(--primary);
            text-decoration: none;
        }

        a:hover {
            text-decoration: underline;
        }

        button,
        input,
        select,
        textarea {
            font-family: inherit;
        }

        .material-symbols-outlined {
            font-size: 20px;
            line-height: 1;
            vertical-align: middle;
            display: inline-block;
            overflow: hidden;
        }

        /* ===== Admin shell ===== */
        .admin-shell {
            min-height: 100vh;
            display: flex;
        }

        .admin-sidebar {
            width: 256px;
            flex-shrink: 0;
            background: var(--primary);
            color: #fff;
            border-right: 2px solid var(--gold);
            display: flex;
            flex-direction: column;
            position: sticky;
            top: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 60;
        }

        .sidebar-brand {
            height: 72px;
            padding: 0 24px;
            display: flex;
            align-items: center;
            gap: 8px;
            color: #fff;
            border-bottom: 1px solid rgba(255, 255, 255, 0.15);
            flex-shrink: 0;
        }

        .sidebar-brand:hover {
            text-decoration: none;
        }

        .brand-mark {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            background: var(--gold-soft);
            color: var(--on-gold-soft);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .brand-mark .material-symbols-outlined {
            font-size: 22px;
        }

        .brand-text {
            display: flex;
            flex-direction: column;
            min-width: 0;
        }

        .brand-title {
            font-size: 18px;
            font-weight: 600;
            line-height: 1.2;
        }

        .brand-subtitle {
            font-size: 12px;
            font-weight: 600;
            color: var(--primary-container);
        }

        .sidebar-nav {
            flex: 1;
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 8px;
            padding: 10px 12px;
            border-radius: 8px;
            color: #fff;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.4;
            transition: background 0.15s ease;
        }

        .nav-link:hover {
            background: rgba(255, 255, 255, 0.1);
            text-decoration: none;
        }

        .nav-link.active {
            background: var(--gold-bright);
            color: var(--on-gold-bright);
        }

        .nav-link .material-symbols-outlined {
            font-size: 20px;
        }

        .nav-footer {
            margin-top: auto;
            padding-top: 16px;
            border-top: 1px solid rgba(255, 255, 255, 0.15);
        }

        .nav-logout {
            width: 100%;
            background: transparent;
            border: 0;
            cursor: pointer;
            text-align: left;
            color: var(--gold-bright);
        }

        .admin-main {
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
        }

        .admin-topbar {
            min-height: 72px;
            padding: 12px 24px;
            background: var(--surface);
            border-bottom: 1px solid var(--outline-variant);
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .topbar-left {
            display: flex;
            align-items: center;
            gap: 12px;
            min-width: 0;
        }

        .topbar-title {
            margin: 0;
            font-size: 24px;
            line-height: 32px;
            font-weight: 700;
        }

        .topbar-actions {
            display: flex;
            align-items: center;
            justify-content: flex-end;
            gap: 10px;
            flex-wrap: wrap;
        }

        .topbar-user {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .menu-toggle {
            display: none;
            align-items: center;
            justify-content: center;
            width: 44px;
            height: 44px;
            border-radius: 8px;
            border: 1px solid var(--outline-variant);
            background: var(--surface);
            color: var(--primary);
            cursor: pointer;
        }

        .admin-content {
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        /* ===== Shared components ===== */
        .card {
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 24px;
        }

        .card-narrow {
            max-width: 820px;
        }

        .card-header {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            padding-bottom: 16px;
            margin-bottom: 16px;
            border-bottom: 1px solid var(--outline-variant);
        }

        .card-title {
            margin: 0;
            font-size: 20px;
            line-height: 28px;
            font-weight: 600;
        }

        .muted {
            color: var(--text-muted);
            font-size: 13px;
        }

        .page-intro {
            margin: 0;
            color: var(--text-muted);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }

        .stat-card {
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 4px;
            color: inherit;
            transition: border-color 0.15s ease;
        }

        .stat-card:hover {
            border-color: var(--primary);
            text-decoration: none;
        }

        .stat-label {
            font-size: 12px;
            font-weight: 600;
            color: #795900;
        }

        .stat-value {
            font-size: 44px;
            line-height: 52px;
            font-weight: 700;
            font-variant-numeric: tabular-nums;
        }

        .stat-desc {
            font-size: 13px;
            color: var(--text-muted);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            min-height: 44px;
            padding: 10px 16px;
            border-radius: 8px;
            border: 1px solid transparent;
            font-size: 13px;
            font-weight: 600;
            line-height: 1.25;
            cursor: pointer;
            text-align: center;
            transition: opacity 0.15s ease, background 0.15s ease;
        }

        .btn:hover {
            text-decoration: none;
            opacity: 0.94;
        }

        .btn-primary {
            background: var(--primary);
            color: #fff;
        }

        .btn-gold {
            background: var(--gold-bright);
            color: var(--on-gold-bright);
        }

        .btn-outline {
            background: var(--surface);
            color: var(--primary);
            border-color: var(--outline-variant);
        }

        .btn-outline:hover {
            background: var(--surface-low);
        }

        .btn-danger {
            background: var(--error-container);
            color: var(--on-error-container);
        }

        .btn-sm {
            min-height: 34px;
            padding: 6px 12px;
            font-size: 12px;
        }

        .btn-block {
            width: 100%;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            padding: 4px 12px;
            border-radius: 9999px;
            font-size: 12px;
            font-weight: 600;
            line-height: 1.35;
            white-space: nowrap;
        }

        .badge-gold {
            background: var(--gold-soft);
            color: var(--on-gold-soft);
        }

        .badge-green {
            background: var(--primary-container);
            color: var(--on-primary-container);
        }

        .badge-red {
            background: var(--error-container);
            color: var(--on-error-container);
        }

        .badge-neutral {
            background: var(--surface-container);
            color: var(--text-muted);
        }

        .alert {
            padding: 12px 14px;
            border-radius: 10px;
            border: 1px solid transparent;
            font-size: 14px;
        }

        .alert-success {
            background: var(--primary-container);
            border-color: var(--primary);
            color: var(--on-primary-container);
        }

        .alert-error {
            background: var(--error-container);
            border-color: var(--error);
            color: var(--on-error-container);
        }

        .alert-warning {
            background: var(--gold-soft);
            border-color: var(--gold);
            color: var(--on-gold-soft);
        }

        .alert ul {
            margin: 6px 0 0 18px;
            padding: 0;
        }

        .table-card {
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            overflow: hidden;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            border-collapse: collapse;
            text-align: left;
        }

        .data-table thead tr {
            background: var(--surface-low);
            border-bottom: 1px solid var(--outline-variant);
        }

        .data-table th {
            padding: 12px 16px;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            white-space: nowrap;
        }

        .data-table td {
            padding: 14px 16px;
            border-bottom: 1px solid var(--outline-variant);
            vertical-align: middle;
        }

        .data-table tbody tr:last-child td {
            border-bottom: 0;
        }

        .data-table .align-right {
            text-align: right;
        }

        .table-title {
            font-size: 18px;
            line-height: 26px;
            font-weight: 600;
            color: var(--text);
        }

        .table-sub {
            font-size: 13px;
            color: var(--text-muted);
        }

        .cell-actions {
            display: flex;
            flex-wrap: wrap;
            justify-content: flex-end;
            gap: 6px;
        }

        .table-footer {
            padding: 16px;
            border-top: 1px solid var(--outline-variant);
            background: var(--surface-low);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
        }

        .table-footer-text {
            margin: 0;
            font-size: 13px;
            color: var(--text-muted);
            font-variant-numeric: tabular-nums;
        }

        .pagination {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            list-style: none;
            margin: 0;
            padding: 0;
        }

        .page-link {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid var(--outline-variant);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-size: 13px;
            font-weight: 600;
            font-variant-numeric: tabular-nums;
        }

        .page-link:hover {
            background: var(--surface-low);
            text-decoration: none;
        }

        .page-link.active {
            background: var(--primary);
            border-color: var(--primary);
            color: #fff;
        }

        .page-link.disabled {
            opacity: 0.5;
            pointer-events: none;
        }

        .form-card {
            max-width: 820px;
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .field {
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .field label {
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
        }

        .field input[type="text"],
        .field input[type="email"],
        .field input[type="password"],
        .field input[type="number"],
        .field input[type="date"],
        .field input[type="datetime-local"],
        .field input[type="tel"],
        .field input[type="file"],
        .field select,
        .field textarea {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid var(--outline);
            border-radius: 8px;
            background: var(--surface);
            color: var(--text);
            font-size: 15px;
            line-height: 1.4;
        }

        .field textarea {
            min-height: 120px;
            resize: vertical;
        }

        .field input:focus,
        .field select:focus,
        .field textarea:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(14, 77, 58, 0.15);
        }

        .field-small {
            max-width: 280px;
        }

        .input-error {
            border-color: var(--error) !important;
        }

        .error-text {
            margin: 0;
            color: var(--error);
            font-size: 13px;
        }

        .help-text {
            margin: 0;
            color: var(--text-muted);
            font-size: 13px;
        }

        .form-actions {
            padding-top: 16px;
            border-top: 1px solid var(--outline-variant);
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 12px;
        }

        .current-image {
            display: flex;
            flex-direction: column;
            gap: 4px;
            font-size: 13px;
            color: var(--text-muted);
        }

        .image-preview {
            display: block;
            max-width: 180px;
            max-height: 120px;
            object-fit: cover;
            border-radius: 8px;
            border: 1px solid var(--outline-variant);
        }

        .empty-state {
            padding: 32px 16px;
            text-align: center;
            color: var(--text-muted);
        }

        .detail-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 16px;
        }

        .meta-card {
            padding: 16px;
            border-radius: 12px;
            border: 1px solid var(--outline-variant);
            background: var(--surface-low);
            display: flex;
            flex-direction: column;
            gap: 4px;
        }

        .meta-label {
            font-size: 12px;
            font-weight: 600;
            color: #795900;
        }

        .meta-value {
            font-size: 18px;
            font-weight: 600;
            line-height: 26px;
            font-variant-numeric: tabular-nums;
        }

        .meta-sub {
            font-size: 13px;
            color: var(--text-muted);
        }

        /* ===== Auth layout ===== */
        .auth-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--surface-low);
        }

        .auth-topbar,
        .public-header {
            background: var(--primary);
            color: #fff;
            border-bottom: 2px solid var(--gold);
        }

        .auth-topbar-inner,
        .public-header-inner {
            max-width: 1240px;
            margin: 0 auto;
            min-height: 72px;
            padding: 10px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }

        .auth-topbar .sidebar-brand,
        .public-brand {
            padding: 0;
            border: 0;
            height: auto;
            color: #fff;
        }

        .auth-topbar .sidebar-brand:hover,
        .public-brand:hover {
            text-decoration: none;
        }

        .auth-back-link {
            color: var(--gold-bright);
            font-size: 13px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 4px;
        }

        .auth-main {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 56px 24px;
        }

        .auth-card {
            width: 100%;
            max-width: 440px;
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 32px;
            display: flex;
            flex-direction: column;
            gap: 24px;
        }

        .auth-heading {
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
        }

        .auth-icon {
            width: 48px;
            height: 48px;
            border-radius: 12px;
            background: var(--primary-container);
            color: var(--on-primary-container);
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .auth-heading h1 {
            margin: 0;
            font-size: 24px;
            line-height: 32px;
            font-weight: 700;
        }

        .auth-heading p {
            margin: 0;
            color: var(--text-muted);
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .auth-footer {
            padding: 16px 24px;
            text-align: center;
            color: var(--text-muted);
            font-size: 13px;
            border-top: 1px solid var(--outline-variant);
            background: var(--surface);
        }

        /* ===== Public layout ===== */
        .public-shell {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            background: var(--surface);
        }

        .public-header {
            position: sticky;
            top: 0;
            z-index: 30;
        }

        .public-nav {
            display: none;
            align-items: center;
            gap: 24px;
        }

        .public-nav a {
            color: #fff;
            font-size: 13px;
            font-weight: 600;
        }

        .public-nav a:hover {
            color: var(--gold-bright);
            text-decoration: none;
        }

        .public-main {
            flex: 1;
        }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding-left: 24px;
            padding-right: 24px;
        }

        .public-section {
            padding: 56px 0;
        }

        .webinar-detail-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 32px;
        }

        .detail-title {
            margin: 0;
            font-size: 30px;
            line-height: 36px;
            font-weight: 700;
            letter-spacing: -0.25px;
        }

        .breadcrumb {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            gap: 4px;
            font-size: 12px;
            font-weight: 600;
            color: var(--text-muted);
            margin-bottom: 16px;
        }

        .breadcrumb .material-symbols-outlined {
            font-size: 16px;
        }

        .public-footer {
            background: var(--primary);
            color: #fff;
            border-top: 4px solid var(--gold);
            padding: 32px 0;
        }

        .public-footer p {
            margin: 0;
            color: var(--primary-container);
            font-size: 14px;
        }

        .registration-card {
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .registration-card h2 {
            margin: 0;
            font-size: 20px;
            line-height: 28px;
            font-weight: 600;
        }

        .poster-frame {
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            overflow: hidden;
            background: var(--surface-low);
        }

        .poster-frame img {
            display: block;
            width: 100%;
            max-height: 380px;
            object-fit: cover;
        }

        .poster-placeholder {
            min-height: 240px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            background: linear-gradient(135deg, var(--primary-container), var(--surface-low));
        }

        .poster-placeholder .material-symbols-outlined {
            font-size: 64px;
        }

        .detail-badges {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            margin-bottom: 8px;
        }

        .section-box {
            background: var(--surface);
            border: 1px solid var(--outline-variant);
            border-radius: 12px;
            padding: 24px;
        }

        .section-box h2 {
            margin: 0 0 12px;
            font-size: 20px;
            line-height: 28px;
            font-weight: 600;
        }

        @media (min-width: 768px) {
            .form-card {
                padding: 32px;
            }

            .form-grid-2 {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }

            .detail-grid-3 {
                grid-template-columns: repeat(3, minmax(0, 1fr));
            }

            .btn {
                min-height: 40px;
            }
        }

        @media (min-width: 1024px) {
            .public-nav {
                display: flex;
            }

            .webinar-detail-grid {
                grid-template-columns: minmax(0, 7fr) minmax(0, 5fr);
            }

            .detail-title {
                font-size: 44px;
                line-height: 52px;
                letter-spacing: -0.5px;
            }
        }

        @media (max-width: 1023px) {
            .menu-toggle {
                display: inline-flex;
            }

            .admin-sidebar {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                bottom: 0;
                width: min(280px, 84vw);
                height: 100vh;
                box-shadow: 8px 0 30px rgba(0, 0, 0, 0.18);
            }

            .admin-sidebar.open {
                display: flex;
            }

            .admin-topbar {
                padding: 12px 16px;
                position: sticky;
                top: 0;
                z-index: 40;
            }

            .admin-content {
                padding: 16px;
                gap: 16px;
            }

            .topbar-title {
                font-size: 20px;
                line-height: 28px;
            }
        }

        @media (max-width: 767px) {
            .stats-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 8px;
            }

            .stat-card {
                padding: 16px;
            }

            .stat-value {
                font-size: 24px;
                line-height: 32px;
            }

            .card {
                padding: 16px;
            }

            .form-card {
                padding: 16px;
            }

            .topbar-user {
                display: none;
            }

            .auth-topbar-inner,
            .public-header-inner {
                padding: 10px 16px;
            }

            .container {
                padding-left: 16px;
                padding-right: 16px;
            }

            .auth-main {
                padding: 32px 16px;
            }

            .auth-card {
                padding: 24px 20px;
            }

            .public-section {
                padding: 32px 0;
            }

            .data-table th,
            .data-table td {
                padding: 10px 12px;
            }

            .table-footer {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    @yield('content')
    @stack('scripts')
</body>
</html>
