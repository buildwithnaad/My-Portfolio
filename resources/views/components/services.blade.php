<section id="services" class="py-20 relative z-10">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-center text-white mb-16 uppercase tracking-widest">
            My <span class="text-neon-cyan drop-shadow-[0_0_10px_rgba(0,255,255,0.7)]">Stack</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @php
                $technologies = [
                    ['name' => 'Laravel', 'icon' => 'fa-brands fa-laravel', 'color' => 'text-red-500', 'desc' => 'Secure, scalable, and high-performance web applications.'],
                    ['name' => 'PHP', 'icon' => 'fa-brands fa-php', 'color' => 'text-indigo-400', 'desc' => 'Dynamic, database-driven server-side solutions.'],
                    ['name' => 'React JS', 'icon' => 'fa-brands fa-react', 'color' => 'text-blue-400', 'desc' => 'Fast, interactive, and component-based user interfaces.'],
                    ['name' => 'Node JS', 'icon' => 'fa-brands fa-node-js', 'color' => 'text-green-500', 'desc' => 'Real-time, scalable server-side applications.'],
                    ['name' => 'MySQL', 'icon' => 'fa-solid fa-database', 'color' => 'text-blue-600', 'desc' => 'Optimized database design and management.'],
                    ['name' => 'Tailwind', 'icon' => 'fa-solid fa-wind', 'color' => 'text-cyan-400', 'desc' => 'Rapid, responsive, and modern UI styling.'],
                    ['name' => 'WordPress', 'icon' => 'fa-brands fa-wordpress', 'color' => 'text-blue-500', 'desc' => 'Custom themes, plugins, and CMS solutions.'],
                    ['name' => 'JavaScript', 'icon' => 'fa-brands fa-js', 'color' => 'text-yellow-400', 'desc' => 'Modern ES6+ logic and interactivity.'],
                ];
            @endphp

            @foreach($technologies as $tech)
            <div class="glass-card p-6 flex flex-col items-center text-center hover:bg-white/10 transition-colors duration-300 group">
                <div class="text-5xl mb-4 {{ $tech['color'] }} group-hover:scale-110 transition-transform">
                    <i class="{{ $tech['icon'] }}"></i>
                </div>
                <h3 class="text-xl font-bold text-white mb-2">{{ $tech['name'] }}</h3>
                <p class="text-sm text-gray-400">
                    {{ $tech['desc'] }}
                </p>
            </div>
            @endforeach
        </div>
    </div>
</section>
