<header class="fixed w-full top-0 z-50 transition-all duration-300" id="main-header">
    <nav class="container mx-auto px-6 py-4 flex justify-between items-center bg-glass backdrop-blur-md rounded-b-2xl border-b border-white/10">
        <!-- Logo -->
        <a href="/" class="text-2xl font-heading font-bold text-white tracking-widest hover:text-neon-cyan transition-colors">
            NAAD<span class="text-neon-cyan">ALI</span>
        </a>

        <!-- Desktop Menu -->
        <ul class="hidden md:flex gap-8 items-center">
            @foreach(['Home', 'About', 'Services', 'Expertise', 'Mission', 'Contact'] as $item)
            <li>
                <a href="#{{ strtolower($item) }}" 
                   class="relative text-sm font-semibold uppercase tracking-wider text-gray-300 hover:text-neon-cyan transition-colors group">
                    {{ $item }}
                    <span class="absolute -bottom-1 left-0 w-0 h-0.5 bg-neon-cyan transition-all duration-300 group-hover:w-full"></span>
                </a>
            </li>
            @endforeach
        </ul>

        <!-- CTA & Mobile Toggle -->
        <div class="flex items-center gap-4">
            <a href="#contact" 
               class="hidden md:inline-block px-6 py-2 border border-neon-cyan text-neon-cyan font-bold uppercase text-xs tracking-widest hover:bg-neon-cyan hover:text-black transition-all shadow-[0_0_10px_rgba(0,255,255,0.2)] hover:shadow-[0_0_20px_rgba(0,255,255,0.6)]">
                Hire Me
            </a>
            
            <!-- Mobile Toggle -->
            <button id="menuToggle" class="md:hidden text-2xl text-white hover:text-neon-cyan transition-colors">
                <i class="fa-solid fa-bars"></i>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="fixed inset-0 bg-black/95 z-40 flex flex-col items-center justify-center gap-8 opacity-0 pointer-events-none transition-all duration-300">
        <button id="closeMenu" class="absolute top-6 right-6 text-3xl text-white hover:text-neon-cyan">
            <i class="fa-solid fa-xmark"></i>
        </button>
        
        @foreach(['Home', 'About', 'Services', 'Expertise', 'Mission', 'Contact'] as $item)
        <a href="#{{ strtolower($item) }}" class="text-2xl font-heading font-bold text-white hover:text-neon-cyan tracking-widest mobile-link">
            {{ $item }}
        </a>
        @endforeach
    </div>
</header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggle = document.getElementById('menuToggle');
        const close = document.getElementById('closeMenu');
        const menu = document.getElementById('mobileMenu');
        const links = document.querySelectorAll('.mobile-link');

        function toggleMenu() {
            const isOpen = menu.classList.contains('opacity-0');
            if (isOpen) {
                menu.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                menu.classList.add('opacity-0', 'pointer-events-none');
            }
        }

        toggle.addEventListener('click', toggleMenu);
        close.addEventListener('click', toggleMenu);
        links.forEach(link => link.addEventListener('click', toggleMenu));
        
        // Header scroll effect
        window.addEventListener('scroll', () => {
            const header = document.querySelector('nav');
            if(window.scrollY > 50) {
                header.classList.add('bg-black/80', 'py-2');
                header.classList.remove('py-4');
            } else {
                header.classList.remove('bg-black/80', 'py-2');
                header.classList.add('py-4');
            }
        });
    });
</script>
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script>
    $(document).ready(function() {
        let isOpen = false;

        $('#menuToggle').on('click', function() {
            const $menu = $('#mobileMenu');
            const $icon = $('#menuIcon');

            isOpen = !isOpen;

            // Toggle icon between bars and xmark
            $icon.toggleClass('fa-bars fa-xmark');

            if (isOpen) {
                // Show immediately before animation
                $menu.removeClass('hidden');

                // Then animate in
                setTimeout(() => {
                    $menu.removeClass('scale-y-0 opacity-0')
                        .addClass('scale-y-100 opacity-100');
                }, 10); // Small delay to allow browser to register display change
            } else {
                // Animate out
                $menu.removeClass('scale-y-100 opacity-100')
                    .addClass('scale-y-0 opacity-0');

                // After animation ends, hide
                setTimeout(() => {
                    if (!isOpen) {
                        $menu.addClass('hidden');
                    }
                }, 300); // Match Tailwind duration
            }
        });
    });
</script>
