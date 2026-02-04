<section id="projects" class="py-20 relative z-10">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-center text-white mb-16 uppercase tracking-widest">
            My <span class="text-neon-cyan drop-shadow-[0_0_10px_rgba(0,255,255,0.7)]">Portfolio</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $images = ['p1.png', 'p2.png', 'p3.png', 'p4.png', 'p5.png', 'project1.png'];
            @endphp

            @foreach ($images as $index => $image)
                <div class="group relative overflow-hidden rounded-xl border border-white/10 bg-white/5 backdrop-blur-sm shadow-xl transition-all duration-300 hover:-translate-y-2 hover:shadow-[0_0_30px_rgba(0,255,255,0.2)]">
                    <!-- Image -->
                    <div class="aspect-video overflow-hidden cursor-pointer" onclick="openModal({{ $index }})">
                        <img src="{{ asset('assets/images/' . $image) }}" 
                             alt="Project {{ $index + 1 }}"
                             class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    </div>
                    
                    <!-- Overlay Info (Optional) -->
                    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-end p-6 pointer-events-none">
                        <div>
                            <h3 class="text-xl font-heading text-white">Project {{ $index + 1 }}</h3>
                            <p class="text-neon-cyan text-sm">View Details</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Fullscreen Modal -->
<div id="imageModal" class="fixed inset-0 z-[60] hidden bg-black/95 backdrop-blur-xl flex items-center justify-center transition-opacity duration-300">
    <button onclick="closeModal()" class="absolute top-6 right-6 text-white text-4xl hover:text-neon-red transition-colors z-50">
        <i class="fa-solid fa-xmark"></i>
    </button>

    <button onclick="prevImage()" class="absolute left-4 md:left-10 text-white text-4xl hover:text-neon-cyan transition-colors z-50 p-4">
        <i class="fa-solid fa-chevron-left"></i>
    </button>
    
    <button onclick="nextImage()" class="absolute right-4 md:right-10 text-white text-4xl hover:text-neon-cyan transition-colors z-50 p-4">
        <i class="fa-solid fa-chevron-right"></i>
    </button>

    <img id="modalImage" src="" class="max-w-[90vw] max-h-[80vh] rounded-lg shadow-2xl border border-white/20">
</div>

<script>
    const imagePaths = [
        @foreach ($images as $image)
        "{{ asset('assets/images/' . $image) }}",
        @endforeach
    ];
    let currentIndex = 0;

    function openModal(index) {
        currentIndex = index;
        document.getElementById("modalImage").src = imagePaths[currentIndex];
        document.getElementById("imageModal").classList.remove("hidden");
        document.body.style.overflow = "hidden";
    }

    function closeModal() {
        document.getElementById("imageModal").classList.add("hidden");
        document.body.style.overflow = "auto";
    }

    function nextImage() {
        currentIndex = (currentIndex + 1) % imagePaths.length;
        document.getElementById("modalImage").src = imagePaths[currentIndex];
    }

    function prevImage() {
        currentIndex = (currentIndex - 1 + imagePaths.length) % imagePaths.length;
        document.getElementById("modalImage").src = imagePaths[currentIndex];
    }
    
    document.addEventListener("keydown", (e) => {
        if (!document.getElementById("imageModal").classList.contains("hidden")) {
            if (e.key === "ArrowRight") nextImage();
            if (e.key === "ArrowLeft") prevImage();
            if (e.key === "Escape") closeModal();
        }
    });
</script>
