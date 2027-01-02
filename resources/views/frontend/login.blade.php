<!doctype html>
<html lang="en">
<head>
    @include('components.frontend.favicon')
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign up / Sign in | Vasuh Jewels</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}">
</head>
<body>
    @include('components.frontend.auth-modal', ['openInitially' => true])
</body>
</html>
