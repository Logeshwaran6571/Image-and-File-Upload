<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'ScanX | Answer Sheet Dashboard') ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        :root {
            --bg: #F4F4F4;
            --surface: rgba(255, 255, 255, 0.9);
            --surface-strong: rgba(255, 255, 255, 0.98);
            --border: rgba(1, 135, 144, 0.15);
            --text: #000000;
            --muted: #4b5563;
            --brand: #018790;
            --brand-strong: #005461;
            --accent: #00B7B5;
            --accent-soft: rgba(0, 183, 181, 0.1);
            --success: #15803d;
            --danger: #b42318;
            --info: #018790;
            --shadow-lg: 0 24px 60px rgba(0, 84, 97, 0.12);
            --shadow-md: 0 18px 40px rgba(0, 84, 97, 0.08);
            --radius-xl: 28px;
            --radius-lg: 22px;
            --font-body: 'Manrope', sans-serif;
            --font-display: 'Space Grotesk', sans-serif;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        html {
            color-scheme: light;
            scroll-behavior: smooth;
        }

        body {
            min-height: 100vh;
            font-family: var(--font-body);
            color: var(--text);
            background:
                radial-gradient(circle at top left, rgba(1, 135, 144, 0.12), transparent 30%),
                radial-gradient(circle at bottom right, rgba(0, 183, 181, 0.1), transparent 35%),
                linear-gradient(180deg, #F4F4F4 0%, #E9E9E9 100%);
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 999px;
            filter: blur(80px);
            pointer-events: none;
            z-index: -1;
        }

        body::before {
            width: 280px;
            height: 280px;
            top: 70px;
            right: 8%;
            background: rgba(1, 135, 144, 0.1);
        }

        body::after {
            width: 220px;
            height: 220px;
            left: 6%;
            bottom: 10%;
            background: rgba(0, 183, 181, 0.08);
        }

        a {
            color: inherit;
        }

        img {
            max-width: 100%;
            display: block;
        }

        button,
        input,
        select {
            font: inherit;
        }

        .site-shell {
            min-height: 100vh;
            display: grid;
            grid-template-columns: <?= !session()->get('isLoggedIn') ? '1fr' : 'minmax(250px, 290px) minmax(0, 1fr)' ?>;
            gap: 1rem;
            padding: 1rem;
        }

        .site-sidebar {
            position: sticky;
            top: 1rem;
            align-self: start;
            max-height: calc(100vh - 2rem);
        }

        .sidebar-inner,
        .panel,
        .app-topbar,
        .footer-wrap {
            background: var(--surface);
            backdrop-filter: blur(18px);
            border: 1px solid var(--border);
            box-shadow: var(--shadow-md);
        }

        .sidebar-inner {
            min-height: calc(100vh - 2rem);
            border-radius: 30px;
            padding: 1.2rem;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .app-main {
            min-width: 0;
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }

        .app-topbar {
            border-radius: var(--radius-xl);
            padding: 1.15rem 1.35rem;
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
        }

        .topbar-heading {
            font-family: var(--font-display);
            font-size: clamp(1.25rem, 2vw, 1.75rem);
            line-height: 1.08;
            letter-spacing: -0.03em;
            margin-bottom: 0.35rem;
        }

        .topbar-copy {
            color: var(--muted);
            line-height: 1.6;
        }

        .topbar-right {
            display: grid;
            justify-items: end;
            gap: 0.55rem;
        }

        .topbar-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.45rem 0.8rem;
            background: var(--accent-soft);
            color: #a15d00;
            font-size: 0.82rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .topbar-date {
            font-size: 0.85rem;
            font-weight: 700;
            color: var(--muted);
        }

        .brand {
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.85rem;
            min-width: 0;
        }

        .brand-mark {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            display: grid;
            place-items: center;
            font-family: var(--font-display);
            font-weight: 700;
            font-size: 1rem;
            color: #fff;
            background: linear-gradient(135deg, var(--brand) 0%, #14b8a6 55%, var(--accent) 100%);
            box-shadow: 0 14px 26px rgba(15, 118, 110, 0.28);
        }

        .brand-copy {
            min-width: 0;
        }

        .brand-title {
            display: block;
            font-family: var(--font-display);
            font-size: 1.15rem;
            font-weight: 700;
            letter-spacing: -0.03em;
        }

        .brand-subtitle {
            display: block;
            margin-top: 0.1rem;
            color: var(--muted);
            font-size: 0.9rem;
        }

        .sidebar-nav {
            display: grid;
            gap: 0.95rem;
            overflow: auto;
            padding-right: 0.2rem;
        }

        .sidebar-group {
            display: grid;
            gap: 0.6rem;
        }

        .sidebar-group-label {
            font-size: 0.78rem;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.12em;
            font-weight: 800;
            padding: 0 0.25rem;
        }

        .sidebar-link {
            text-decoration: none;
            display: grid;
            gap: 0.15rem;
            padding: 0.8rem 0.9rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.6);
            border: 1px solid transparent;
            transition: transform 0.2s ease, background 0.2s ease, border-color 0.2s ease;
        }

        .sidebar-link span {
            font-weight: 800;
        }

        .sidebar-link small {
            color: var(--muted);
            line-height: 1.45;
            font-size: 0.85rem;
        }

        .sidebar-link:hover,
        .sidebar-link.active {
            transform: translateX(2px);
            background: rgba(15, 118, 110, 0.09);
            border-color: rgba(15, 118, 110, 0.18);
        }

        .sidebar-user {
            margin-top: auto;
            padding: 0.9rem;
            border-radius: 18px;
            background: rgba(16, 35, 63, 0.05);
            border: 1px solid rgba(148, 163, 184, 0.14);
            display: grid;
            gap: 0.2rem;
        }

        .sidebar-user strong {
            font-weight: 800;
            letter-spacing: -0.02em;
        }

        .sidebar-user span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .nav-button {
            margin-top: 0.75rem;
            display: inline-flex;
            justify-content: center;
            width: 100%;
            text-decoration: none;
            border-radius: 999px;
            padding: 0.78rem 1rem;
            background: var(--brand);
            color: #fff;
            font-weight: 700;
            box-shadow: 0 10px 24px rgba(15, 118, 110, 0.24);
            transition: background 0.2s ease, transform 0.2s ease;
        }

        .nav-button:hover {
            background: var(--brand-strong);
            transform: translateY(-1px);
        }

        .page-content {
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 1.25rem;
            min-width: 0;
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 1.25rem;
            margin-bottom: 1.4rem;
        }

        .page-header h1,
        .page-header h2,
        .auth-copy h1 {
            font-family: var(--font-display);
            font-weight: 700;
            letter-spacing: -0.04em;
            line-height: 1.05;
        }

        .page-header h1,
        .auth-copy h1 {
            font-size: clamp(2rem, 3vw, 3rem);
            margin-bottom: 0.8rem;
        }

        .page-header p,
        .auth-copy p,
        .section-copy,
        .metric-label,
        .note-list,
        .footer-meta {
            color: var(--muted);
            line-height: 1.7;
        }

        .page-kicker,
        .section-kicker {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            margin-bottom: 0.75rem;
            color: var(--brand-strong);
            font-size: 0.82rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.12em;
        }

        .page-kicker::before,
        .section-kicker::before {
            content: '';
            width: 10px;
            height: 10px;
            border-radius: 999px;
            background: linear-gradient(135deg, var(--brand), var(--accent));
            box-shadow: 0 0 0 6px rgba(15, 118, 110, 0.09);
        }

        .page-side-card,
        .metric-card,
        .note-card,
        .auth-highlight,
        .preview-shell,
        .table-shell {
            border-radius: var(--radius-lg);
            background: rgba(255, 255, 255, 0.92);
            border: 1px solid var(--border);
        }

        .page-side-card,
        .note-card,
        .auth-highlight {
            padding: 1.25rem;
        }

        .page-side-card strong,
        .metric-value,
        .section-heading h2,
        .section-heading h3,
        .auth-highlight h3,
        .feature-item strong,
        .cell-title {
            display: block;
            color: var(--text);
            font-weight: 800;
            letter-spacing: -0.03em;
        }

        .page-side-card strong {
            margin-bottom: 0.35rem;
            font-size: 1.05rem;
        }

        .metric-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 1rem;
            margin-bottom: 1.4rem;
        }

        .metric-card {
            padding: 1.1rem 1.15rem;
            box-shadow: 0 18px 35px rgba(15, 23, 42, 0.06);
        }

        .metric-value {
            font-family: var(--font-display);
            font-size: 1.8rem;
            margin-bottom: 0.25rem;
        }

        .metric-label {
            font-size: 0.92rem;
        }

        .content-grid {
            display: grid;
            grid-template-columns: minmax(0, 2fr) minmax(280px, 0.95fr);
            gap: 1.25rem;
            align-items: start;
        }

        .sidebar-stack {
            display: grid;
            gap: 1.25rem;
        }

        .panel,
        .glass-card {
            border-radius: var(--radius-xl);
            padding: 1.5rem;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.4);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.04);
        }

        .section-heading {
            display: flex;
            align-items: flex-start;
            justify-content: space-between;
            gap: 1rem;
            margin-bottom: 1.25rem;
        }

        .section-heading h2,
        .section-heading h3 {
            font-family: var(--font-display);
            font-size: 1.35rem;
            margin-bottom: 0.35rem;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 999px;
            padding: 0.55rem 0.85rem;
            background: var(--accent-soft);
            color: #a15d00;
            font-size: 0.82rem;
            font-weight: 800;
            white-space: nowrap;
        }

        .form-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 1rem;
        }

        .form-group {
            margin-bottom: 1.2rem;
        }

        .form-label {
            display: block;
            margin-bottom: 0.55rem;
            color: var(--text);
            font-weight: 700;
            font-size: 0.95rem;
        }

        .form-control {
            width: 100%;
            padding: 0.9rem 1rem;
            border-radius: 14px;
            border: 1px solid rgba(148, 163, 184, 0.35);
            background: rgba(255, 255, 255, 0.96);
            color: var(--text);
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus {
            outline: none;
            border-color: rgba(15, 118, 110, 0.5);
            box-shadow: 0 0 0 4px rgba(15, 118, 110, 0.12);
        }

        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            border: none;
            border-radius: 999px;
            cursor: pointer;
            text-decoration: none;
            padding: 0.92rem 1.4rem;
            font-weight: 800;
            transition: transform 0.2s ease, box-shadow 0.2s ease, background 0.2s ease, color 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
        }

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
        }

        .btn-primary {
            color: #fff;
            background: linear-gradient(135deg, var(--brand) 0%, #12998d 100%);
            box-shadow: 0 14px 28px rgba(15, 118, 110, 0.22);
        }

        .btn-secondary {
            color: #7a4800;
            background: linear-gradient(135deg, #fde68a 0%, #fdba74 100%);
            box-shadow: 0 14px 28px rgba(245, 158, 11, 0.18);
        }

        .btn-outline {
            color: var(--brand-strong);
            background: rgba(15, 118, 110, 0.08);
            border: 1px solid rgba(15, 118, 110, 0.14);
        }

        .btn-block {
            width: 100%;
        }

        /* Hide browser-native password reveal icons */
        input::-ms-reveal,
        input::-ms-clear {
            display: none;
        }

        /* Remove spinner arrows from numeric inputs */
        input::-webkit-outer-spin-button,
        input::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type=number] {
            -moz-appearance: textfield;
        }

        button#togglePassword:focus {
            outline: none;
        }

        .toolbar {
            display: flex;
            flex-wrap: wrap;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .status-banner,
        .alert-error {
            margin-bottom: 1rem;
            border-radius: 16px;
            padding: 0.95rem 1rem;
            font-weight: 700;
        }

        .alert-error {
            background: var(--danger-soft);
            border: 1px solid rgba(180, 35, 24, 0.16);
            color: var(--danger);
        }

        .status-banner.is-info {
            background: var(--info-soft);
            border: 1px solid rgba(29, 78, 216, 0.14);
            color: var(--info);
        }

        .status-banner.is-success {
            background: var(--success-soft);
            border: 1px solid rgba(21, 128, 61, 0.14);
            color: var(--success);
        }

        .status-banner.is-error {
            background: var(--danger-soft);
            border: 1px solid rgba(180, 35, 24, 0.16);
            color: var(--danger);
        }

        .alert-error ul {
            margin-left: 1.1rem;
        }

        .cropper-container {
            width: 100%;
            min-height: 420px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            border-radius: 20px;
            background:
                linear-gradient(135deg, rgba(15, 118, 110, 0.08), rgba(245, 158, 11, 0.08)),
                #edf3fb;
            border: 1px dashed rgba(15, 118, 110, 0.2);
        }

        .preview-shell {
            padding: 1rem;
            margin-bottom: 1.25rem;
        }

        .preview-image {
            width: 100%;
            border-radius: 18px;
            border: 1px solid rgba(15, 118, 110, 0.14);
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.08);
        }

        .note-list,
        .feature-list {
            display: grid;
            gap: 0.85rem;
            list-style: none;
        }

        .feature-item,
        .note-list li {
            padding: 0.9rem 1rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.76);
            border: 1px solid rgba(148, 163, 184, 0.16);
        }

        .feature-item strong,
        .note-list li strong {
            margin-bottom: 0.25rem;
            font-size: 0.98rem;
        }

        .feature-item span,
        .note-list li span,
        .cell-subtitle {
            color: var(--muted);
            line-height: 1.6;
            font-size: 0.92rem;
        }

        .table-shell {
            overflow: hidden;
        }

        .table-scroll {
            overflow-x: auto;
        }

        .data-table {
            width: 100%;
            min-width: 760px;
            border-collapse: collapse;
        }

        .data-table thead {
            background: rgba(15, 23, 42, 0.03);
        }

        .data-table th,
        .data-table td {
            padding: 1rem 1.1rem;
            text-align: left;
            border-top: 1px solid rgba(148, 163, 184, 0.15);
            vertical-align: middle;
        }

        .data-table thead th {
            border-top: none;
            color: var(--muted);
            font-size: 0.85rem;
            font-weight: 800;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .data-table tbody tr {
            transition: background 0.18s ease;
        }

        .data-table tbody tr:hover {
            background: rgba(255, 255, 255, 0.72);
        }

        .empty-state {
            text-align: center;
            padding: 2.5rem 1rem;
            color: var(--muted);
        }

        .auth-layout {
            min-height: calc(100vh - 225px);
            display: grid;
            grid-template-columns: minmax(0, 1.05fr) minmax(320px, 0.95fr);
            gap: 1.25rem;
            align-items: stretch;
        }

        .auth-panel {
            padding: 1.8rem;
        }

        .auth-panel--feature {
            background:
                linear-gradient(180deg, rgba(255, 255, 255, 0.92), rgba(240, 249, 255, 0.82)),
                var(--surface);
        }

        .auth-copy {
            margin-bottom: 1.6rem;
        }

        .demo-accounts {
            display: grid;
            gap: 0.8rem;
            margin-top: 1.25rem;
        }

        .demo-account {
            display: flex;
            justify-content: space-between;
            gap: 1rem;
            padding: 0.95rem 1rem;
            border-radius: 16px;
            background: rgba(255, 255, 255, 0.8);
            border: 1px solid rgba(148, 163, 184, 0.18);
        }

        .demo-account strong {
            display: block;
            margin-bottom: 0.2rem;
        }

        .demo-account span {
            color: var(--muted);
            font-size: 0.9rem;
        }

        .footer-wrap {
            border-radius: 24px;
            padding: 1rem 1.2rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 1rem;
        }

        .footer-title {
            font-family: var(--font-display);
            font-weight: 700;
        }

        .footer-meta {
            font-size: 0.92rem;
        }

        @media (max-width: 980px) {
            .site-shell {
                grid-template-columns: 1fr;
                padding: 0.75rem;
            }

            .site-sidebar {
                position: static;
                max-height: none;
            }

            .sidebar-inner {
                min-height: auto;
            }

            .content-grid,
            .auth-layout,
            .form-grid {
                grid-template-columns: 1fr;
            }

            .page-header,
            .section-heading,
            .app-topbar,
            .footer-wrap {
                flex-direction: column;
                align-items: flex-start;
            }

            .topbar-right {
                justify-items: start;
            }
        }

        @media (max-width: 760px) {
            .site-shell {
                gap: 0.75rem;
                padding: 0.6rem;
            }

            .sidebar-inner,
            .panel,
            .auth-panel,
            .page-header,
            .app-topbar,
            .footer-wrap {
                padding: 1.15rem;
            }

            .sidebar-inner,
            .app-topbar,
            .footer-wrap {
                border-radius: 20px;
            }

            .brand {
                width: 100%;
            }

            .cropper-container {
                min-height: 300px;
            }

            .toolbar {
                flex-direction: column;
            }

            .toolbar .btn {
                width: 100%;
            }

            .demo-account {
                flex-direction: column;
            }
        }
    </style>
    <?= $this->renderSection('styles') ?>
</head>
<body>
<?php
    $isLoggedIn = (bool) session()->get('isLoggedIn');
    $role = (string) session()->get('role');
    $currentSection = (string) service('uri')->getSegment(1);
    $dashboardUrl = base_url($isLoggedIn ? ($role === 'faculty' ? 'faculty' : 'student') : 'login');
    $pageDate = date('M d, Y');

    if (! $isLoggedIn) {
        $workspaceLabel = 'Guest Workspace';
        $topbarTitle = 'Sign in and explore the system';
        $topbarCopy = 'Use demo accounts or your credentials to access the student upload flow and the faculty review dashboard.';
        $topbarBadge = 'Public Access';
        $sidebarGroups = [
            [
                'label' => 'Access',
                'links' => [
                    ['title' => 'Sign In', 'description' => 'Open the login form.', 'href' => base_url('login'), 'active' => $currentSection === '' || $currentSection === 'login'],
                ],
            ],
        ];
    } elseif ($role === 'faculty') {
        $workspaceLabel = 'Faculty Workspace';
        $topbarTitle = 'Review center for answer sheets';
        $topbarCopy = 'Track metrics and inspect the latest uploads from one full-screen dashboard with quick section jumps.';
        $topbarBadge = 'Faculty';
        $sidebarGroups = [
            [
                'label' => 'Dashboard',
                'links' => [
                    ['title' => 'Faculty Home', 'description' => 'Return to dashboard.', 'href' => base_url('faculty'), 'active' => $currentSection === 'faculty' && service('uri')->getSegment(2) === null],
                    ['title' => 'Upload Marksheet', 'description' => 'Crop and send documents.', 'href' => base_url('faculty/prepareMarksheet'), 'active' => $currentSection === 'faculty' && service('uri')->getSegment(2) === 'prepareMarksheet'],
                ],
            ],
        ];
    } else {
        $workspaceLabel = 'Student Workspace';
        $topbarTitle = 'Upload and align answer sheets';
        $topbarCopy = 'Prepare pages in the crop workspace, preview the result, and submit with guided checklist sections.';
        $topbarBadge = 'Student';
        $sidebarGroups = [
            [
                'label' => 'Upload Flow',
                'links' => [
                    ['title' => 'Student Home', 'description' => 'Return to upload page.', 'href' => base_url('student'), 'active' => $currentSection === 'student'],
                ],
            ],
        ];
    }
?>
    <div class="site-shell">
        <?php if ($isLoggedIn): ?>
        <aside class="site-sidebar">
            <div class="sidebar-inner">
                <a href="<?= $dashboardUrl ?>" class="brand">
                    <span class="brand-mark">SX</span>
                    <span class="brand-copy">
                        <span class="brand-title">ScanX Dashboard</span>
                        <span class="brand-subtitle">
                            <?= ucfirst($role) . ' answer sheet workspace' ?>
                        </span>
                    </span>
                </a>

                <nav class="sidebar-nav" aria-label="Sidebar sections">
                    <?php foreach ($sidebarGroups as $group): ?>
                        <div class="sidebar-group">
                            <div class="sidebar-group-label"><?= esc($group['label']) ?></div>
                            <?php foreach ($group['links'] as $link): ?>
                                <a href="<?= esc($link['href']) ?>" class="sidebar-link <?= ! empty($link['active']) ? 'active' : '' ?>">
                                    <span><?= esc($link['title']) ?></span>
                                    <small><?= esc($link['description']) ?></small>
                                </a>
                            <?php endforeach; ?>
                        </div>
                    <?php endforeach; ?>
                </nav>

                <div class="sidebar-user">
                    <strong><?= esc((string) session()->get('name')) ?></strong>
                    <span><?= esc((string) session()->get('email')) ?></span>
                    <span><?= esc(ucfirst($role)) ?> access</span>
                </div>

                <a href="<?= base_url('logout') ?>" class="nav-button">Logout</a>
            </div>
        </aside>
        <?php endif; ?>

        <div class="app-main" style="<?= ! $isLoggedIn ? 'display: flex; flex-direction: column; justify-content: center;' : '' ?>">
            <?php if ($isLoggedIn): ?>
            <header class="app-topbar">
                <div>
                    <span class="page-kicker"><?= esc($workspaceLabel) ?></span>
                    <h1 class="topbar-heading"><?= esc($topbarTitle) ?></h1>
                    <p class="topbar-copy"><?= esc($topbarCopy) ?></p>
                </div>
                <div class="topbar-right">
                    <span class="topbar-badge"><?= esc($topbarBadge) ?></span>
                    <span class="topbar-date"><?= esc($pageDate) ?></span>
                </div>
            </header>
            <?php endif; ?>

            <main class="page-content">
                <?= $this->renderSection('content') ?>
            </main>

            <?php if ($isLoggedIn): ?>
            <footer class="footer-wrap">
                <div>
                    <div class="footer-title">ScanX</div>
                    <div class="footer-meta">Streamlined upload, alignment, and review for academic answer sheets.</div>
                </div>
                <div class="footer-meta">Built for students and faculty workflows. <?= date('Y') ?></div>
            </footer>
            <?php endif; ?>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/cropperjs/1.5.13/cropper.min.js"></script>
    <script>
        // Global SweetAlert2 configurations
        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        // Handle Session Flash Messages
        <?php if (session()->getFlashdata('success')): ?>
            Swal.fire({
                icon: 'success',
                title: 'Success!',
                text: '<?= session()->getFlashdata('success') ?>',
                confirmButtonColor: 'var(--brand)'
            });
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            Swal.fire({
                icon: 'error',
                title: 'Error!',
                text: '<?= session()->getFlashdata('error') ?>',
                confirmButtonColor: 'var(--danger)'
            });
        <?php endif; ?>
    </script>
    <?= $this->renderSection('scripts') ?>
</body>
</html>
