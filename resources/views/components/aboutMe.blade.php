<section id="about" class="py-20 relative z-10">
    <div class="container mx-auto px-4 flex flex-col md:flex-row items-center gap-12">
        
        <!-- Image -->
        <div class="w-full md:w-1/2 flex justify-center">
            <div class="relative w-72 h-72 md:w-96 md:h-96">
                <!-- Decorative Circles -->
                <div class="absolute inset-0 rounded-full border-2 border-neon-cyan/30 animate-spin-slow"></div>
                <div class="absolute inset-4 rounded-full border-2 border-neon-purple/30 animate-spin-reverse-slow"></div>
                
                <img src="{{ asset('assets/images/image2.jpg') }}" 
                     alt="About Naad Ali" 
                     class="absolute inset-8 w-[calc(100%-4rem)] h-[calc(100%-4rem)] object-cover rounded-full shadow-[0_0_50px_rgba(0,0,0,0.5)] border-4 border-white/10">
            </div>
        </div>

        <!-- Content -->
        <div class="w-full md:w-1/2 space-y-6 text-center md:text-left">
            <h2 class="text-4xl md:text-5xl font-heading font-bold text-white uppercase tracking-widest">
                About <span class="text-neon-cyan drop-shadow-[0_0_10px_rgba(0,255,255,0.7)]">Me</span>
            </h2>
            
            <p class="text-xl text-white font-semibold">
                I’m a <span class="text-neon-cyan">Full Stack Web Developer</span> passionate about crafting digital experiences.
            </p>
            
            <p class="text-gray-400 leading-relaxed font-light">
                I craft dynamic and responsive websites that seamlessly integrate functionality, aesthetics, and user experience. 
                With expertise in <span class="text-white font-mono">WordPress, PHP, Laravel, React.js, and Node.js</span>, 
                I bring digital visions to life. From conceptualization to deployment, I ensure intuitive navigation, 
                pixel-perfect design, and scalable architecture.
            </p>

            <div class="flex flex-wrap justify-center md:justify-start gap-4 pt-4">
                <span class="px-4 py-2 rounded-full bg-white/5 border border-neon-cyan/30 text-neon-cyan text-sm">
                    🚀 High Performance
                </span>
                <span class="px-4 py-2 rounded-full bg-white/5 border border-neon-purple/30 text-neon-purple text-sm">
                    📱 Mobile First
                </span>
                <span class="px-4 py-2 rounded-full bg-white/5 border border-white/20 text-white text-sm">
                    🔒 Secure Architecture
                </span>
            </div>
        </div>

    </div>
</section>
