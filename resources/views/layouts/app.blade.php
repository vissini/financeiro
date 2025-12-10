<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        @if(isset($activeTeam))
        <style>
            /* Dynamic Team Colors */
            :root {
                --team-primary: {{ $activeTeam->primary_color ?? '#4f46e5' }};
                --team-secondary: {{ $activeTeam->secondary_color ?? '#ffffff' }};
                --team-button: {{ $activeTeam->button_color ?? '#4f46e5' }};
                --team-text: {{ $activeTeam->text_color ?? '#111827' }};
            }
            .bg-white.border-b.border-gray-100 { /* Navbar */
                /* border-bottom-color: var(--team-primary) !important; */
            }
            nav.border-b {
                 border-bottom-color: var(--team-primary) !important;
            }
            /* Override primary button and nav link active colors if desired using vars,
               but for now let's just apply to specific override classes if we add them,
               or override standard tailwind classes via simple css if possible.
            */
            .bg-indigo-600 {
                background-color: var(--team-button) !important;
            }
            .text-indigo-600 {
                color: var(--team-button) !important;
            }
            .focus\:ring-indigo-500:focus {
                --tw-ring-color: var(--team-button) !important;
            }
            .border-indigo-500 {
                border-color: var(--team-button) !important;
            }
        </style>
        @endif
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @if (isset($header))
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endif

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
