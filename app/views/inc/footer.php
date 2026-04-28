    <!-- Footer -->
    <footer class="bg-black border-t border-gym-orange/20">
        <div class="container mx-auto px-6 py-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                <!-- Brand -->
                <div class="md:col-span-2">
                    <div class="font-heading text-4xl font-black mb-4 tracking-wider">
                        <span class="text-gradient">POWER</span><span class="text-white">GYM</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-xs">
                        The ultimate fitness destination. Professional trainers, state-of-the-art equipment, and a community that drives real results.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:border-gym-orange hover:text-gym-orange transition-all duration-300">
                            <i class="fab fa-facebook-f text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:border-gym-orange hover:text-gym-orange transition-all duration-300">
                            <i class="fab fa-instagram text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:border-gym-orange hover:text-gym-orange transition-all duration-300">
                            <i class="fab fa-youtube text-sm"></i>
                        </a>
                        <a href="#" class="w-10 h-10 bg-white/5 border border-white/10 rounded-lg flex items-center justify-center text-gray-400 hover:border-gym-orange hover:text-gym-orange transition-all duration-300">
                            <i class="fab fa-tiktok text-sm"></i>
                        </a>
                    </div>
                </div>
                <!-- Quick Links -->
                <div>
                    <h4 class="font-heading text-lg font-bold text-white uppercase tracking-widest mb-6">Quick Links</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li><a href="#home" class="hover:text-gym-orange transition flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-gym-orange/50"></i> Home</a></li>
                        <li><a href="#about" class="hover:text-gym-orange transition flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-gym-orange/50"></i> About Us</a></li>
                        <li><a href="#plans" class="hover:text-gym-orange transition flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-gym-orange/50"></i> Membership Plans</a></li>
                        <li><a href="#trainers" class="hover:text-gym-orange transition flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-gym-orange/50"></i> Our Trainers</a></li>
                        <li><a href="#gallery" class="hover:text-gym-orange transition flex items-center gap-2"><i class="fas fa-chevron-right text-xs text-gym-orange/50"></i> Facilities</a></li>
                    </ul>
                </div>
                <!-- Contact -->
                <div>
                    <h4 class="font-heading text-lg font-bold text-white uppercase tracking-widest mb-6">Contact</h4>
                    <ul class="space-y-3 text-sm text-gray-400">
                        <li class="flex items-start gap-3"><i class="fas fa-map-marker-alt text-gym-orange mt-1 w-4"></i> 123 Fitness Blvd, Gym City</li>
                        <li class="flex items-center gap-3"><i class="fas fa-phone text-gym-orange w-4"></i> +1 (555) 800-GYM1</li>
                        <li class="flex items-center gap-3"><i class="fas fa-envelope text-gym-orange w-4"></i> info@powergym.com</li>
                        <li class="flex items-center gap-3"><i class="fas fa-clock text-gym-orange w-4"></i> 24/7 — Always Open</li>
                    </ul>
                </div>
            </div>
            <!-- Bottom bar -->
            <div class="pt-8 border-t border-white/10 flex flex-col md:flex-row justify-between items-center gap-4">
                <p class="text-gray-500 text-sm">&copy; <?php echo date('Y'); ?> <?php echo SITENAME; ?>. All rights reserved.</p>
                <p class="text-gray-600 text-xs">Built for Champions. Designed for Excellence.</p>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        const nav = document.getElementById('main-nav');
        window.addEventListener('scroll', () => {
            if (window.scrollY > 60) {
                nav.classList.add('nav-scrolled');
            } else {
                nav.classList.remove('nav-scrolled');
            }
        });

        // Mobile menu toggle
        const menuBtn = document.getElementById('menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (menuBtn && mobileMenu) {
            menuBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Scroll reveal
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('fade-in');
                    entry.target.style.opacity = '1';
                }
            });
        }, { threshold: 0.1 });
        document.querySelectorAll('[data-reveal]').forEach(el => {
            el.style.opacity = '0';
            observer.observe(el);
        });

        // Counter animation
        const counters = document.querySelectorAll('[data-count]');
        const countObserver = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const target = parseInt(entry.target.dataset.count);
                    let current = 0;
                    const step = target / 60;
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            current = target;
                            clearInterval(timer);
                        }
                        entry.target.textContent = Math.floor(current) + (entry.target.dataset.suffix || '');
                    }, 16);
                    countObserver.unobserve(entry.target);
                }
            });
        }, { threshold: 0.5 });
        counters.forEach(el => countObserver.observe(el));
    </script>
</body>
</html>
