<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">

        {{-- Default SEO tags (overridden per-page by Inertia Head) --}}
        <meta name="description" content="FitTrack - Professional gym membership management system. Track members, plans, and subscriptions with ease.">
        <meta name="keywords" content="gym, fitness, membership, management, FitTrack, workout, health">
        <meta name="author" content="FitTrack">

        <title inertia>FitTrack - Gym Membership System</title>

        @routes
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-gray-50">
        @inertia
    </body>
</html>
