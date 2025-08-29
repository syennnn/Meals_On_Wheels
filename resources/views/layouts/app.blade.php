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
            <script src="https://cdn.tailwindcss.com"></script>
            <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet" />

        
            <!-- Scripts -->
            @vite(['resources/css/app.css', 'resources/js/app.js'])
            <style>
      footer {
        background-color: #adc178;
        color: #fff;
      }

      .footer-heading {
        font-weight: 700;
        font-size: 1.125rem;
        color: black;
      }

      .footer-link {
        display: block;
        color: black;
        margin: 0.3rem 0;
        transition: color 0.3s ease;
        text-decoration: none;
      }

      .footer-link:hover {
        color: white;
        text-decoration: underline;
      }

      .footer-icon {
        width: 32px;
        height: 32px;
        transition: transform 0.3s;
      }

      .footer-icon:hover {
        transform: scale(1.1);
      }

      .footer-text {
        text-align: center;
        font-size: 0.875rem;
        color: black;
      }
    </style>
        </head>
        <body class="font-sans antialiased">
            <div class="min-h-screen bg-gray-100">
               @include('layouts.navigation')

                <!-- Page Heading -->
                @isset($header)
                    <header class="bg-white shadow">
                        <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                            {{ $header }}
                        </div>
                    </header>
                @endisset

                <!-- Page Content -->
                <main>
                    {{ $slot }}
                </main>
            </div>
        </body>
    </html>
