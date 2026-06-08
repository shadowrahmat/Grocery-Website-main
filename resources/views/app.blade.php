<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title inertia>{{ config('app.name', 'Grocery Shop') }}</title>

    <!-- SEO -->
    <meta name="description" content="Fresh groceries delivered to your doorstep. Shop fresh fruits, vegetables, dairy, snacks, beverages, and daily essentials.">
    <meta name="keywords" content="grocery, fresh vegetables, fruits, dairy, delivery, online grocery shop">

    <!-- Open Graph -->
    <meta property="og:title" content="{{ config('app.name') }}">
    <meta property="og:description" content="Fresh groceries delivered to your doorstep.">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url('/') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Poppins:wght@300;400;500;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">
    <link rel="icon" type="image/x-icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/favicon.svg">

    @routes
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="font-inter antialiased bg-light-bg">
    @inertia
</body>
</html>
