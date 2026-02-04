<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naad Ali | Portfolio</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="icon" href="favicon.ico" type="{{asset('assets/images/logo.png')}}">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Amaranth:ital,wght@0,400;0,700;1,400;1,700&family=Bebas+Neue&family=Caveat:wght@400..700&family=Lato:ital,wght@0,100;0,300;0,400;0,700;0,900;1,100;1,300;1,400;1,700;1,900&family=Monoton&family=Noto+Sans:ital,wdth,wght@0,62.5,100..900;1,62.5,100..900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Onest:wght@100..900&family=Prompt:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://cdn.jsdelivr.net/npm/axios/dist/axios.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="antialiased">
    <div id="canvas-container"></div>

    <main class="relative z-10 container mx-auto px-4">
        @yield('content')
    </main>

    <!-- Scroll to Top (Cleaned up) -->
    <div id="zxy__ScrollTopBtn" class="fixed bottom-8 right-8 cursor-pointer opacity-0 transition-opacity duration-300 z-50">
        <div class="bg-neon-cyan/20 p-2 rounded-full border border-neon-cyan hover:bg-neon-cyan/40 transition-all">
             <i class="fa-solid fa-arrow-up text-neon-cyan text-xl"></i>
        </div>
    </div>
</body>
<!-- Legacy Scripts (Keep if specific logic depends on them, otherwise refactor) -->
<script src="{{ asset('assets/js/jQuery.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}"></script>

</html>
