<!DOCTYPE html>
<html class="loading" lang="{{ LaravelLocalization::getCurrentLocale() }}"
      data-textdirection="{{ isRtl() ? 'rtl' : 'ltr' }}">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,user-scalable=0,minimal-ui">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ get_application_icon_url() }}">
    <link rel="apple-touch-icon" href="{{ get_application_icon_url() }}">
    <title>@yield('title') — {{ get_application_name() }}</title>

    {{-- Fonts --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Tajawal:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-regular-rounded/css/uicons-regular-rounded.css">

    {{-- Vendor CSS --}}
    <link rel="stylesheet" href="{{ asset('assets/fonts/font-awesome/css/font-awesome.min.css') }}">
    @if(isRtl())
        <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendors-rtl.min.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('assets/vendors/css/vendors.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/charts/apexcharts.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/vendors/css/extensions/toastr.min.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/izitoast/1.4.0/css/iziToast.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote-bs4.min.css">

    {{-- Theme CSS --}}
    @if(isRtl())
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/bootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/bootstrap-extended.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/colors.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/components.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/themes/dark-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/themes/bordered-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/themes/semi-dark-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/core/menu/menu-types/vertical-menu.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css-rtl/custom-rtl.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/style-rtl.css') }}">
    @else
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/bootstrap-extended.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/colors.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/components.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/themes/dark-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/themes/bordered-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/themes/semi-dark-layout.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/core/menu/menu-types/vertical-menu.css') }}">
        <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
    @endif

    <link rel="stylesheet" href="{{ asset('assets/css/pages/dashboard-ecommerce.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/charts/chart-apex.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/plugins/extensions/ext-component-toastr.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/perfect-scroll.css') }}">

    @yield('vendor-style')
    @stack('css')

    <style>
        /* ============================================================
           DENTAL SYSTEM — GLOBAL DESIGN TOKENS
        ============================================================ */
        :root {
            --primary:      {{ setting('primary_color', '#1a6fc4') }};
            --primary-dark: {{ setting('primary_dark_color', '#134f8f') }};
            --primary-rgb:  26, 111, 196;
            --primary-soft: rgba(26,111,196,.08);
            --accent:       #00c7b1;
            --accent-soft:  rgba(0,199,177,.08);
            --sidebar-bg:   #0f1b2d;
            --sidebar-text: rgba(255,255,255,.65);
            --sidebar-hover:#1a2d45;
            --sidebar-active:var(--primary);
            --header-bg:    #ffffff;
            --surface:      #f4f7fb;
            --card-radius:  14px;
            --card-shadow:  0 2px 16px rgba(0,0,0,.07);
            --font-main:    'Plus Jakarta Sans', 'Tajawal', sans-serif;
            --main-color:   {{ setting('primary_color', '#1a6fc4') }};
        }

        /* ── Typography ─────────────────────────────────────────────── */
        body, * { font-family: var(--font-main) !important; }

        /* ── Global layout background ───────────────────────────────── */
        body { background: var(--surface) !important; }
        .app-content.content { background: var(--surface); }

        /* ── Cards ──────────────────────────────────────────────────── */
        .card {
            border: none !important;
            border-radius: var(--card-radius) !important;
            box-shadow: var(--card-shadow) !important;
            overflow: hidden;
            margin-bottom: 1.25rem !important;
            transition: box-shadow .2s ease, transform .15s ease;
        }
        .card:hover { box-shadow: 0 6px 28px rgba(0,0,0,.11) !important; }

        .card-header {
            background: var(--primary) !important;
            color: #fff !important;
            padding: 1rem 1.4rem !important;
            border-bottom: none !important;
            font-weight: 600;
            font-size: .95rem;
            letter-spacing: .2px;
        }
        .card-header .card-title { color: #fff !important; font-weight: 700; }

        /* Stat cards */
        .card-statistics .card-body { padding: 1.4rem 1.25rem !important; }
        .card-statistics .highlight-icon { font-size: 2.6rem; }
        .card-statistics h4 { font-size: 2rem; font-weight: 800; }
        .card-statistics p  { font-size: .78rem; font-weight: 600; letter-spacing: .5px; text-transform: uppercase; opacity: .85; margin-bottom: .3rem; }

        /* Content cards */
        .card-revenue-budget .card-body { padding: .25rem 0; }

        /* ── Bootstrap color overrides ──────────────────────────────── */
        .bg-primary, .btn-primary, .badge-primary { background-color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-primary:hover { background-color: var(--primary-dark) !important; border-color: var(--primary-dark) !important; }
        .text-primary { color: var(--primary) !important; }
        .btn-outline-primary { color: var(--primary) !important; border-color: var(--primary) !important; }
        .btn-outline-primary:hover { background: var(--primary) !important; color: #fff !important; }

        /* ── Tables ─────────────────────────────────────────────────── */
        .table thead th {
            background: var(--surface);
            font-size: .75rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: .6px;
            color: #7a869a;
            border-bottom: 2px solid #e5eaf2;
            padding: .85rem 1rem;
        }
        .table td {
            padding: .85rem 1rem;
            vertical-align: middle;
            border-color: #f0f3f8;
            font-size: .88rem;
        }
        .table-hover tbody tr:hover { background: var(--primary-soft); }

        /* ── Buttons ─────────────────────────────────────────────────  */
        .btn {
            font-weight: 600;
            font-size: .82rem;
            letter-spacing: .3px;
            border-radius: 8px !important;
            transition: all .2s ease;
        }
        .btn-sm { padding: .38rem .85rem; font-size: .78rem; }
        .btn-block { margin-top: .5rem; }
        .btn-success  { background: #22c55e !important; border-color: #22c55e !important; }
        .btn-warning  { background: #f59e0b !important; border-color: #f59e0b !important; }
        .btn-info     { background: #06b6d4 !important; border-color: #06b6d4 !important; }
        .btn-danger   { background: #ef4444 !important; border-color: #ef4444 !important; }
        .btn-flat-secondary { background: transparent; color: #7a869a; }
        .btn-flat-secondary:hover { background: var(--surface); color: var(--primary); }

        /* ── Badges / status pills ──────────────────────────────────── */
        .status-pill {
            display: inline-flex; align-items: center; gap: 5px;
            padding: 4px 12px; border-radius: 20px;
            font-size: .73rem; font-weight: 700; letter-spacing: .4px;
        }
        .status-pill::before { content:''; width:6px; height:6px; border-radius:50%; display:inline-block; }
        .pill-pending   { background:#fef3c7; color:#92400e; } .pill-pending::before   { background:#f59e0b; }
        .pill-confirmed { background:#dbeafe; color:#1e40af; } .pill-confirmed::before { background:#3b82f6; }
        .pill-completed { background:#dcfce7; color:#166534; } .pill-completed::before { background:#22c55e; }
        .pill-cancelled { background:#fee2e2; color:#991b1b; } .pill-cancelled::before { background:#ef4444; }
        .pill-no_show   { background:#f1f5f9; color:#475569; } .pill-no_show::before   { background:#94a3b8; }

        /* ── Breadcrumb ──────────────────────────────────────────────── */
        .breadcrumb { background: transparent; padding: .3rem 0; margin: 0; }
        .breadcrumb-item + .breadcrumb-item::before { color: #adb5bd; }
        .breadcrumb-item a { color: var(--primary); }
        .breadcrumb-item.active { color: #6c757d; font-size: .82rem; }
        .page-title h3 { font-size: 1.35rem; font-weight: 800; color: #1e293b; margin: 0; }

        /* ── Content header spacing ──────────────────────────────────── */
        .content-header { padding: 1.2rem 0 .4rem !important; }

        /* ── List group ─────────────────────────────────────────────── */
        .list-group-item { border-color: #f0f3f8; font-size: .87rem; padding: .85rem 1.25rem; }
        .list-group-item .badge { font-size: .78rem; padding: .35em .65em; }

        /* ── Miscellaneous ──────────────────────────────────────────── */
        .card-default { background: #1e293b !important; }
        .card-primary   { background: var(--primary) !important;   color: #fff; }
        .card-secondary { background: #6861ce !important;           color: #fff; }
        .card-info      { background: #06b6d4 !important;           color: #fff; }
        .card-success   { background: #22c55e !important;           color: #fff; }
        .card-warning   { background: #f59e0b !important;           color: #fff; }
        .card-danger    { background: #ef4444 !important;           color: #fff; }
        .card-custom1   { background: #6861ce !important; color:#fff; }
        .card-custom2   { background: #0d5b90 !important; color:#fff; }
        .card-custom3   { background: #e70e1a !important; color:#fff; }
        .card-custom4   { background: #eb6c09 !important; color:#fff; }
        .card-custom5   { background: #8f0de5 !important; color:#fff; }
        .card-custom6   { background: #ab1ba7 !important; color:#fff; }

        /* ── Scrollbar ──────────────────────────────────────────────── */
        ::-webkit-scrollbar { width: 5px; height: 5px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: #c8d0dc; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #a0aec0; }

        /* ── Animations ─────────────────────────────────────────────── */
        @keyframes fadeInUp {
            from { opacity:0; transform:translateY(16px); }
            to   { opacity:1; transform:translateY(0); }
        }
        .card { animation: fadeInUp .3s ease both; }
        .row .col-xl-2:nth-child(1) .card,
        .row .col-xl-3:nth-child(1) .card { animation-delay: .00s; }
        .row .col-xl-2:nth-child(2) .card,
        .row .col-xl-3:nth-child(2) .card { animation-delay: .05s; }
        .row .col-xl-2:nth-child(3) .card,
        .row .col-xl-3:nth-child(3) .card { animation-delay: .10s; }
        .row .col-xl-2:nth-child(4) .card,
        .row .col-xl-3:nth-child(4) .card { animation-delay: .15s; }
        .row .col-xl-2:nth-child(5) .card { animation-delay: .20s; }
        .row .col-xl-2:nth-child(6) .card { animation-delay: .25s; }

        /* ── Nav pills ──────────────────────────────────────────────── */
        .nav-pills .nav-link.active,
        .nav-pills .show > .nav-link {
            background-color: var(--primary) !important;
            color: #fff !important;
        }
        .clearfix::after { display: none !important; }
        .float-left  { float: left  !important; }
        .float-right { float: right !important; }
    </style>

    @yield('styles')
</head>

<body class="vertical-layout vertical-menu-modern navbar-floating footer-fixed navbar-sticky"
      data-open="click" data-menu="vertical-menu-modern" data-col="">

    @include('layoutes.admin.header')
    @include('layoutes.admin.sidebar')

    <div class="app-content content">
        <div class="content-overlay"></div>
        <div class="header-navbar-shadow"></div>
        <div class="content-wrapper container-xxl p-0">
            <div class="content-header row">
                @yield('bredcrumb')
            </div>
            <div class="content-body">
                @yield('content')
            </div>
        </div>
    </div>

    <div class="sidenav-overlay"></div>
    <div class="drag-target"></div>

    @include('layoutes.admin.footer')
    @include('layoutes.admin.footer_scripts')
    @include('sweetalert::alert', ['cdn' => 'https://cdn.jsdelivr.net/npm/sweetalert2@9'])
    @yield('scripts')
    @stack('vendor-scripts')
</body>
</html>
