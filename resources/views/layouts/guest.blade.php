<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ config('app.name', 'Bengkel Motor Pro') }} - @yield('title', 'Login')</title>
        <script src="https://cdn.tailwindcss.com"></script>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
        <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:wght@400;500;600&display=swap" rel="stylesheet">
        <style>
            body { font-family: 'DM Sans', sans-serif; }
            .font-display { font-family: 'Bebas Neue', sans-serif; }

            .input-field {
                background: #f0f5ff !important;
                border: 1.5px solid #dbeafe !important;
                color: #1e3a5f !important;
                transition: all 0.2s;
            }
            .input-field:focus {
                border-color: #3b82f6 !important;
                background: #fff !important;
                box-shadow: 0 0 0 3px rgba(59,130,246,0.15) !important;
                outline: none;
            }
            .input-field::placeholder { color: #93b4d4 !important; }

            /* Fix autofill */
            .input-field:-webkit-autofill,
            .input-field:-webkit-autofill:hover,
            .input-field:-webkit-autofill:focus {
                -webkit-box-shadow: 0 0 0px 1000px #f0f5ff inset !important;
                -webkit-text-fill-color: #1e3a5f !important;
                border: 1.5px solid #dbeafe !important;
                transition: background-color 5000s ease-in-out 0s;
            }

            .btn-blue {
                background: linear-gradient(135deg, #1d4ed8, #3b82f6);
                box-shadow: 0 4px 20px rgba(59,130,246,0.35);
                transition: transform 0.15s, box-shadow 0.15s;
            }
            .btn-blue:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 28px rgba(59,130,246,0.45);
            }
            .btn-blue:active { transform: scale(0.99); }
        </style>
    </head>
{{-- SESUDAH --}}
<body class="min-h-screen flex flex-col sm:justify-center items-center py-8 px-4 relative"
      style="background: linear-gradient(135deg, #1e3a5f 0%, #1d4ed8 50%, #3b82f6 100%);">

        <!-- Decorative blobs -->
        {{-- SESUDAH --}}
<div class="fixed top-0 left-0 w-80 h-80 rounded-full opacity-10 -translate-x-1/2 -translate-y-1/2"
     style="background: #fff; pointer-events: none;"></div>
<div class="fixed bottom-0 right-0 w-96 h-96 rounded-full opacity-10 translate-x-1/3 translate-y-1/3"
     style="background: #fff; pointer-events: none;"></div>
<div class="fixed top-1/2 left-1/4 w-48 h-48 rounded-full opacity-5"
     style="background: #fff; pointer-events: none;"></div>

        <div class="w-full sm:max-w-md relative z-10 px-4">
            <div class="bg-white rounded-2xl shadow-2xl overflow-hidden">

                <!-- Card Header -->
                <div class="relative overflow-hidden px-8 py-6"
                     style="background: linear-gradient(135deg, #1d4ed8 0%, #3b82f6 100%);">
                    <!-- Decorative circles -->
                    <div class="absolute -right-4 -top-4 w-28 h-28 rounded-full bg-white opacity-10"></div>
                    <div class="absolute right-6 -bottom-10 w-44 h-44 rounded-full bg-white opacity-5"></div>

                    <div class="relative z-10 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl flex items-center justify-center bg-white bg-opacity-20">
                            <i class="fas fa-motorcycle text-2xl text-white"></i>
                        </div>
                        <div>
                            <div class="font-display text-3xl text-white tracking-wide leading-none">Bengkel Pro</div>
                            <div class="text-xs text-blue-100 tracking-widest mt-0.5">MOTOR SERVICE CENTER</div>
                        </div>
                    </div>
                    <div class="relative z-10 mt-4 text-sm text-blue-100 flex items-center gap-2">
                        <span class="block w-7 h-0.5 bg-blue-200 bg-opacity-70 rounded"></span>
                        Servis Motor Profesional & Terpercaya
                    </div>
                </div>

                <!-- Card Body -->
                <div class="px-8 py-7">
                    @yield('content')
                </div>

                <!-- Card Footer -->
                <div class="px-8 py-3 border-t border-gray-100 text-center text-xs text-gray-400">
                    &copy; {{ date('Y') }} Bengkel Motor Pro &middot; All rights reserved
                </div>
            </div>
        </div>
    </body>
</html>