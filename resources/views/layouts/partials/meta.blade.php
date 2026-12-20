    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Primary Meta Tags -->
    <title>@yield('title', config('app.name'))</title>
    <meta name="title" content="@yield('title', config('app.name'))">
    <meta name="description" content="@yield('description', '')">
    <meta name="robots" content="@yield('robots', 'noindex, nofollow')">
    <link rel="canonical" href="@yield('canonical', url()->current())">

    <!-- Open Graph -->
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('description', '')">
    <meta property="og:url" content="@yield('canonical', url()->current())">

    <!-- Theme & Icon -->
    <meta name="msapplication-TileColor" content="#f4f4f4">
    <meta name="theme-color" content="#f4f4f4">
    <link rel="icon" href="{{ asset('assets/images/favicon.svg') }}" type="image/svg+xml">
    <link rel="alternate icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
