<section id="contact" class="py-20 bg-gradient-to-t from-black to-transparent relative z-10">
    <div class="container mx-auto px-4">
        <h2 class="text-4xl md:text-5xl font-heading font-bold text-center text-white mb-16 uppercase tracking-widest">
            Contact <span class="text-neon-cyan drop-shadow-[0_0_10px_rgba(0,255,255,0.7)]">Me</span>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 max-w-6xl mx-auto">
            
            <!-- Contact Form -->
            <div class="glass-card p-8 md:p-12 relative overflow-hidden group">
                <div class="absolute inset-0 bg-neon-cyan/5 opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                
                <form id="contactForm" class="relative z-10 space-y-6">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Name</label>
                        <input type="text" id="name" name="name" required
                               class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon-cyan focus:ring-1 focus:ring-neon-cyan outline-none transition-all placeholder-gray-500"
                               placeholder="Your Name">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Email</label>
                        <input type="email" id="email" name="email" required
                               class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon-cyan focus:ring-1 focus:ring-neon-cyan outline-none transition-all placeholder-gray-500"
                               placeholder="your.email@example.com">
                    </div>

                    <div>
                        <label for="subject" class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Subject</label>
                        <input type="text" id="subject" name="subject"
                               class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon-cyan focus:ring-1 focus:ring-neon-cyan outline-none transition-all placeholder-gray-500"
                               placeholder="Project Discussion">
                    </div>

                    <div>
                        <label for="message" class="block text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide">Message</label>
                        <textarea id="message" name="message" rows="5" required
                                  class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-3 text-white focus:border-neon-cyan focus:ring-1 focus:ring-neon-cyan outline-none transition-all placeholder-gray-500 resize-none"
                                  placeholder="Tell me about your project..."></textarea>
                    </div>

                    <button type="submit" id="submitBtn" class="w-full btn-primary group-hover:shadow-[0_0_25px_rgba(0,255,255,0.4)] flex justify-center items-center gap-2">
                        <span>Send Message</span>
                        <div id="loadingSpinner" class="hidden w-5 h-5 border-2 border-white/30 border-t-white rounded-full animate-spin"></div>
                    </button>
                </form>
            </div>

<script>
    document.getElementById('contactForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const btn = document.getElementById('submitBtn');
        const spinner = document.getElementById('loadingSpinner');
        const btnText = btn.querySelector('span');
        
        // Loading State
        btn.disabled = true;
        spinner.classList.remove('hidden');
        btnText.textContent = 'Sending...';
        
        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        axios.post("{{ route('contact.send') }}", data)
            .then(response => {
                Swal.fire({
                    title: 'Message Sent!',
                    text: response.data.message,
                    icon: 'success',
                    background: '#0a0a0a',
                    color: '#fff',
                    confirmButtonColor: '#4361ee',
                    iconColor: '#4361ee'
                });
                this.reset();
            })
            .catch(error => {
                let errorMessage = 'Something went wrong. Please try again.';
                if (error.response && error.response.data && error.response.data.message) {
                    errorMessage = error.response.data.message;
                }
                
                Swal.fire({
                    title: 'Error!',
                    text: errorMessage,
                    icon: 'error',
                    background: '#0a0a0a',
                    color: '#fff',
                    confirmButtonColor: '#f72585',
                    iconColor: '#f72585'
                });
            })
            .finally(() => {
                btn.disabled = false;
                spinner.classList.add('hidden');
                btnText.textContent = 'Send Message';
            });
    });
</script>

            <!-- Contact Info -->
            <div class="flex flex-col justify-center space-y-8">
                <div class="glass-card p-8 flex items-center gap-6 hover:border-neon-cyan/50 transition-colors group">
                    <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-neon-cyan/20 transition-colors">
                        <i class="fa-brands fa-whatsapp text-3xl text-white group-hover:text-neon-cyan"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-heading text-white mb-1">WhatsApp</h3>
                        <p class="text-gray-400 font-mono">+92 300 7935140</p>
                    </div>
                </div>

                <div class="glass-card p-8 flex items-center gap-6 hover:border-neon-cyan/50 transition-colors group">
                    <div class="w-16 h-16 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-neon-cyan/20 transition-colors">
                        <i class="fa-solid fa-envelope text-3xl text-white group-hover:text-neon-cyan"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-heading text-white mb-1">Email</h3>
                        <p class="text-gray-400 font-mono">naadalijutt@gmail.com</p>
                    </div>
                </div>
                
                <div class="glass-card p-8 text-center md:text-left">
                     <h3 class="text-2xl font-heading text-white mb-4">Let's Build Something Amazing</h3>
                     <p class="text-gray-400 leading-relaxed">
                         I'm currently available for freelance projects and full-time opportunities.
                         Let's turn your idea into a digital reality.
                     </p>
                </div>
            </div>

        </div>
    </div>
</section>
