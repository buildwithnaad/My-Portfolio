<section class="min-h-screen flex items-center justify-center relative pt-20">
    <!-- Content Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center w-full">
        
        <!-- Text Content -->
        <div class="order-2 md:order-1 space-y-6">
            <div class="inline-block px-4 py-2 bg-white/5 border border-white/10 rounded-full backdrop-blur-sm">
                <span class="text-neon-cyan font-mono text-sm tracking-widest">
                    <i class="fa-solid fa-code mr-2"></i>FULL STACK DEVELOPER
                </span>
            </div>

            <h1 class="text-5xl md:text-7xl font-heading font-black leading-tight text-white">
                I'm <span class="text-transparent bg-clip-text bg-gradient-to-r from-neon-cyan to-neon-purple drop-shadow-[0_0_10px_rgba(0,255,255,0.4)]">Naad</span> Ali
            </h1>

            <p class="text-xl text-gray-400 font-light max-w-lg leading-relaxed">
                Building immersive digital experiences with 
                <span class="text-white font-semibold">Laravel</span>, 
                <span class="text-white font-semibold">React</span>, and 
                <span class="text-white font-semibold">Modern Tech</span>.
            </p>

            <div class="flex gap-4 pt-4">
                <a href="#projects" class="btn-primary">
                    View Work
                </a>
                <a href="#contact" class="px-8 py-3 border border-white/20 hover:bg-white/10 hover:border-white transition-all text-white font-bold uppercase tracking-widest">
                    Contact Me
                </a>
            </div>
        </div>

        <!-- Image/Graphic -->
        <div class="order-1 md:order-2 flex justify-center relative">
            <!-- Decorative Glow -->
            <div class="absolute inset-0 bg-neon-cyan/20 blur-[100px] rounded-full transform scale-75"></div>
            
            <img src="{{ asset('assets/images/naadali.png') }}" 
                 alt="Naad Ali" 
                 class="relative z-10 w-full max-w-md object-contain drop-shadow-2xl grayscale hover:grayscale-0 transition-all duration-700 ease-out hover:scale-105 mask-image-gradient">
        </div>

    </div>
</section>
