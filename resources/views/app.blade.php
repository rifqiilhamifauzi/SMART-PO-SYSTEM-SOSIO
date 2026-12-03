<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title inertia>{{ config('app.name', 'Smart Pre-Ordering System') }}</title>
        <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'%3E%3Crect width='32' height='32' rx='8' fill='%23145C47'/%3E%3Cg transform='translate(4,4)' fill='none' stroke='%23ffffff' stroke-width='1.9' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='M8.5 8.5V6.75a3.5 3.5 0 0 1 7 0V8.5'/%3E%3Cpath d='M5.25 8.5h13.5l-.85 10.2a2.25 2.25 0 0 1-2.24 2.05H8.34a2.25 2.25 0 0 1-2.24-2.05L5.25 8.5Z'/%3E%3Ccircle cx='12' cy='14.5' r='3.1' stroke-width='1.65'/%3E%3Cpath d='M12 13.15v1.45l1.05.75' stroke-width='1.65'/%3E%3C/g%3E%3C/svg%3E">

        <!-- Fonts: Plus Jakarta Sans & Inter -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased bg-[#F8FAFC] text-[#1E293B]">
        @inertia
    </body>
</html>
