<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', config('app.name', 'HPMS')) - Hostel Pass Management System</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        @stack('styles')
        
        <style>
            .gradient-bg {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            }
            .glass-effect {
                background: rgba(255, 255, 255, 0.95);
                backdrop-filter: blur(10px);
                border: 1px solid rgba(255, 255, 255, 0.2);
            }
            .hero-image {
                background-image: url('data:image/svg+xml,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1000 600"><rect fill="%23667eea" width="1000" height="600"/><g fill="%23764ba2" opacity="0.1"><circle cx="200" cy="150" r="80"/><circle cx="800" cy="400" r="120"/><circle cx="400" cy="500" r="60"/></g></svg>');
                background-size: cover;
                background-position: center;
            }
            
            /* Full width responsive utilities */
            .full-width {
                width: 100vw;
                margin-left: calc(-50vw + 50%);
            }
            
            /* Prevent horizontal scroll */
            body {
                overflow-x: hidden;
            }
            
            /* Dynamic responsive spacing */
            @media (min-width: 1920px) {
                .container-2xl {
                    max-width: 1800px;
                }
            }
            
            @media (min-width: 2560px) {
                .container-4k {
                    max-width: 2400px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        @hasSection('auth-layout')
            <!-- Auth Layout (Login/Register) -->
            <div class="min-h-screen flex">
                <!-- Left Side - Form -->
                <div class="flex-1 flex items-center justify-center px-4 sm:px-6 lg:px-8 xl:px-12 2xl:px-16">
                    <div class="mx-auto w-full max-w-md sm:max-w-lg md:max-w-xl lg:max-w-2xl xl:max-w-4xl 2xl:max-w-5xl">
                        @yield('content')
                    </div>
                </div>
                
                <!-- Right Side - Hero -->
                <div class="hidden lg:block relative w-0 flex-1">
                    <div class="absolute inset-0 gradient-bg hero-image">
                        <div class="absolute inset-0 bg-gradient-to-br from-blue-900/50 to-purple-900/50"></div>
                        <div class="relative h-full flex items-center justify-center text-white">
                            <div class="text-center px-8">
                                <h1 class="text-4xl font-bold mb-4">
                                    Welcome to HPMS
                                </h1>
                                <div class="w-20 h-1 bg-white mx-auto mb-6"></div>
                                <p class="text-xl opacity-90">
                                    Digital pass management for modern hostels
                                </p>
                                <div class="mt-8 flex justify-center space-x-2">
                                    <div class="w-3 h-3 bg-white rounded-full"></div>
                                    <div class="w-3 h-3 bg-white/50 rounded-full"></div>
                                    <div class="w-3 h-3 bg-white/30 rounded-full"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <!-- Regular Layout -->
            <div class="min-h-screen @yield('body-class', 'bg-gray-100')">
                <!-- Navigation -->
                @hasSection('custom-nav')
                    @yield('custom-nav')
                @else
                    @include('layouts.navigation')
                @endif

                <!-- Page Heading -->
                @hasSection('header')
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            @yield('header')
                        </div>
                    </header>
                @endif

                <!-- Page Content -->
                <main>
                    @yield('content')
                </main>

                <!-- Footer -->
                @hasSection('footer')
                    @yield('footer')
                @else
                    @include('layouts.footer')
                @endif
            </div>
        @endif
        
        @stack('scripts')
        <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    </body>
</html>