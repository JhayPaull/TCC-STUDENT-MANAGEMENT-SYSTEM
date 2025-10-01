<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <!-- Print Styles -->
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            
            .print-only {
                display: block !important;
            }
            
            body {
                background: white !important;
                color: black !important;
            }
            
            .main-content {
                margin-left: 0 !important;
                width: 100% !important;
            }
            
            .header-actions {
                display: none !important;
            }
            
            table {
                border-collapse: collapse !important;
            }
            
            table, th, td {
                border: 1px solid #000 !important;
            }
            
            th {
                background-color: #f5f5f5 !important;
            }
        }
        
        .print-only {
            display: none;
        }
    </style>

    <!-- Livewire Styles -->
    @livewireStyles
</head>
<body class="font-sans antialiased bg-gray-100">
    <x-banner />

    <div class="min-h-screen">
        <!-- Main Menu -->
        <x-menu.student-main-menu />
        
        <!-- Page Header -->
        @if (isset($header))
            <header class="bg-white shadow no-print">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <div>
                        {{ $header }}
                    </div>
                    @if (isset($headerActions))
                        <div class="header-actions">
                            {{ $headerActions }}
                        </div>
                    @endif
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main class="main-content">
            @yield('content')
        </main>
    </div>

    @stack('modals')

    @livewireScripts
</body>
</html>