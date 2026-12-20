<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', '')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon.ico') }}">

    <!-- Early Tabler Theme Initialization to prevent flash -->
    <script>
        (function () {
            var currentTheme = localStorage.getItem('tabler-theme') || 'light';
            document.documentElement.setAttribute('data-bs-theme', currentTheme);
        })();
    </script>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:ital,wght@0,300;0,400;0,500;0,600;0,700;1,400;1,600&display=swap" rel="stylesheet">

    <!-- Tabler Core CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/css/tabler.min.css">
    <!-- Tabler Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@2.47.0/tabler-icons.min.css">

    <!-- Legacy & Complementary Icons (Compatibility) -->
    <link href="{{ asset('assets/plugins/line-awesome/css/line-awesome.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/flaticon/flaticon.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/flaticon2/flaticon.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css" />

    <!-- External Plugins CSS -->
    <link href="{{ asset('assets/plugins/sweetalert2/dist/sweetalert2.min.css') }}" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
        :root {
            --tblr-font-sans-serif: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
            --bs-font-sans-serif: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, San Francisco, Segoe UI, Roboto, Helvetica Neue, sans-serif;
        }
        body {
            font-family: var(--tblr-font-sans-serif);
        }
        /* Metronic to Tabler CSS Bridge */
        .kt-portlet {
            background-color: var(--tblr-card-bg, #ffffff);
            border: 1px solid var(--tblr-card-border-color, rgba(4, 32, 69, 0.1));
            border-radius: var(--tblr-border-radius, 4px);
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.05);
        }
        .kt-portlet__head {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--tblr-card-border-color, rgba(4, 32, 69, 0.1));
            background: transparent;
        }
        .kt-portlet__head-label {
            display: flex;
            align-items: center;
        }
        .kt-portlet__head-title {
            margin: 0;
            font-size: 1.15rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            color: var(--tblr-body-color, #1e293b);
        }
        .kt-portlet__head-toolbar {
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .kt-portlet__body {
            padding: 1.25rem;
        }
        .kt-portlet__foot {
            padding: 1rem 1.25rem;
            border-top: 1px solid var(--tblr-card-border-color, rgba(4, 32, 69, 0.1));
            background: var(--tblr-bg-surface-secondary, rgba(0, 0, 0, 0.02));
        }
        .form-group {
            margin-bottom: 1rem;
        }
        .btn-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 2.25rem;
            height: 2.25rem;
            padding: 0;
        }
        .btn-icon-sm {
            width: 1.85rem;
            height: 1.85rem;
            padding: 0;
        }
        .kt-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 0.25rem 0.5rem;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        /* Tabler Compatibility Spacing & Badges */
        .mr-1 { margin-right: .25rem !important; }
        .mr-2 { margin-right: .5rem !important; }
        .mr-3 { margin-right: 1rem !important; }
        .mr-4 { margin-right: 1.5rem !important; }
        .mr-5 { margin-right: 3rem !important; }
        .ml-1 { margin-left: .25rem !important; }
        .ml-2 { margin-left: .5rem !important; }
        .ml-3 { margin-left: 1rem !important; }
        .ml-4 { margin-left: 1.5rem !important; }
        .ml-5 { margin-left: 3rem !important; }
        .btn-block { display: block; width: 100%; }

        .badge-primary { background-color: var(--tblr-primary, #206bc4) !important; color: #fff; }
        .badge-secondary { background-color: #6c757d !important; color: #fff; }
        .badge-success { background-color: #2fb344 !important; color: #fff; }
        .badge-danger { background-color: #d63939 !important; color: #fff; }
        .badge-warning { background-color: #f76707 !important; color: #fff; }
        .badge-info { background-color: #4299e1 !important; color: #fff; }
        .badge-dark { background-color: #1e293b !important; color: #fff; }
        .badge-pill { border-radius: 50rem !important; }

        /* Tabler Theme Toggle Buttons */
        html[data-bs-theme="dark"] .hide-theme-dark,
        body[data-bs-theme="dark"] .hide-theme-dark,
        body.theme-dark .hide-theme-dark {
            display: none !important;
        }
        html[data-bs-theme="light"] .hide-theme-light,
        body[data-bs-theme="light"] .hide-theme-light,
        html:not([data-bs-theme="dark"]) body:not([data-bs-theme="dark"]):not(.theme-dark) .hide-theme-light {
            display: none !important;
        }
    </style>

    @stack('styles')
</head>
<body class="layout-fluid">
    <div class="page">
        @php 
            $menus = \App\Utilities\Menu::getMenuItems(); 
        @endphp

        <!-- Sidebar -->
        @include('layouts.themes.tabler.sidebar')

        <!-- Topbar Header -->
        @include('layouts.themes.tabler.header')

        <!-- Main Wrapper -->
        <div class="page-wrapper">
            <!-- Page Header / Breadcrumb -->
            <div class="page-header d-print-none py-3">
                <div class="container-xl">
                    <div class="row g-2 align-items-center">
                        <div class="col">
                            <h2 class="page-title">
                                @yield('title', config('app.name'))
                            </h2>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Page Body -->
            <div class="page-body mt-2">
                <div class="container-xl">
                    @yield('content')
                </div>
            </div>

            <!-- Footer -->
            @include('layouts.themes.tabler.footer')
        </div>
    </div>

    <!-- Base Modal -->
    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content p-3 text-center">
                <span>Loading...</span>
            </div>
        </div>
    </div>

    @stack('modal')

    <!-- Scripts: Mandatory jQuery, Tabler Bundle (BS5 included), Select2, SweetAlert2 -->
    <script src="{{ asset('assets/plugins/jquery/dist/jquery.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/@tabler/core@1.0.0-beta20/dist/js/tabler.min.js"></script>
    <script src="{{ asset('assets/plugins/sweetalert2/dist/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="{{ asset('assets/custom/config.js') }}"></script>

    <script>
        // Dark/Light mode persistence for Tabler
        function setTablerTheme(theme) {
            localStorage.setItem('tabler-theme', theme);
            applyTablerTheme(theme);

            // Hide active tooltips on theme toggle
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.forEach(function (el) {
                var tooltip = bootstrap.Tooltip.getInstance(el);
                if (tooltip) {
                    tooltip.hide();
                }
            });
        }

        function applyTablerTheme(theme) {
            document.documentElement.setAttribute('data-bs-theme', theme);
            document.body.setAttribute('data-bs-theme', theme);
            if (theme === 'dark') {
                document.body.classList.add('theme-dark');
            } else {
                document.body.classList.remove('theme-dark');
            }
        }

        (function () {
            var currentTheme = localStorage.getItem('tabler-theme') || 'light';
            applyTablerTheme(currentTheme);
        })();

        // Compatibility currency & input formatters
        function formatCurrency(amount) {
            const number = parseInt(amount);
            return number.toLocaleString('id-ID');
        }

        $(document).ready(function() {
            $('.number-format').keyup(function () {
                this.value = this.value.replace(/[^0-9\.]/g,'');
            });
            $('.select2-format').select2();

            // Bootstrap 4 to Bootstrap 5 Modal Bridge
            $(document).on('click', '[data-toggle="modal"]', function(e) {
                var target = $(this).data('target');
                if (target && $(target).length) {
                    var modal = bootstrap.Modal.getOrCreateInstance($(target)[0]);
                    modal.show();
                }
            });
            $(document).on('click', '[data-dismiss="modal"]', function(e) {
                var modalEl = $(this).closest('.modal');
                if (modalEl.length) {
                    var modal = bootstrap.Modal.getOrCreateInstance(modalEl[0]);
                    modal.hide();
                }
            });

            // Modal Interval Handler (guard against duplicate bindings)
            window.__modalIntervalBound = true;
            $(document).on('click', '.modalInterval', function (e) {
                e.preventDefault();
                var target = $(this).data('bs-target') || $(this).data('target') || '#modalInterval';
                var url = $(this).attr('value') || $(this).data('url');
                var title = $(this).attr('title') || $(this).data('title');
                
                if (url && $('#modalIntervalContent').length) {
                    $('#modalIntervalContent').html('<div class="p-4 text-center text-muted">Memuat data...</div>').load(url, function(res, status) {
                        if (status === 'error') {
                            $('#modalIntervalContent').html('<div class="p-4 text-danger">Gagal memuat formulir. Silakan coba lagi.</div>');
                        }
                    });
                }
                if (title && $('#modalIntervalTitle').length) {
                    $('#modalIntervalTitle').text(title);
                }
                if ($(target).length) {
                    var modal = bootstrap.Modal.getOrCreateInstance($(target)[0], {backdrop: 'static', keyboard: false});
                    modal.show();
                }
            });
        });

        // SweetAlert2 v8 notification handler (XSS-safe)
        @if(Session::has('notification'))
            @php
                $notifLevel = Session::get('notification.level', 'info');
                $notifMessage = (string) Session::get('notification.message', '');
                $notifLong = Session::get('notification.longMessage');
                $notifPosition = Session::get('notification.position', 'top-end');
                $notifTimer = (int) Session::get('notification.timer', 3000);
                $notifConfirm = filter_var(Session::get('notification.showConfirmButton', true), FILTER_VALIDATE_BOOLEAN);
            @endphp
            @if(Session::get('notification.toast', false))
                const Toast = Swal.mixin({
                    toast: true,
                    position: @json($notifPosition),
                    showConfirmButton: false,
                    timer: {{ $notifTimer }},
                    timerProgressBar: true
                });
                Toast.fire({
                    type: @json($notifLevel),
                    title: @json($notifMessage)
                });
            @else
                Swal.fire({
                    title: @json($notifMessage),
                    @if($notifLong)
                    text: @json((string) $notifLong),
                    @endif
                    type: @json($notifLevel),
                    showConfirmButton: {{ $notifConfirm ? 'true' : 'false' }},
                    @if(Session::get('notification.timer'))
                    timer: {{ (int) Session::get('notification.timer', 1800) }}
                    @endif
                });
            @endif
        @endif
    </script>

    @stack('scripts')
</body>
</html>
