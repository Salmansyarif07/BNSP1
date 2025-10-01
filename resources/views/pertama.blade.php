<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hotel Pesat</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;700;900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        'playfair': ['Playfair Display', 'serif'],
                        'inter': ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="min-h-screen flex flex-col items-center justify-center relative bg-cover bg-center bg-fixed overflow-x-hidden" 
      style="background-image: url('https://images.unsplash.com/photo-1542314831-068cd1dbfeeb?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80');">
    
    <!-- Gradient Overlay yang disesuaikan untuk hotel malam dengan pencahayaan kuning -->
    <div class="absolute inset-0 bg-gradient-to-br from-amber-900 via-gray-900 to-black opacity-60"></div>
    <div class="absolute inset-0 bg-gradient-to-t from-black via-transparent to-amber-800 opacity-50"></div>
    
    <!-- Main Content -->
    <div class="relative z-10 text-center px-4 sm:px-6 lg:px-8 max-w-6xl mx-auto">
        
        <!-- Welcome Text dengan Animasi -->
        <div class="mb-8 sm:mb-12 lg:mb-16">
            <div class="inline-block">
                <p class="text-sm sm:text-base lg:text-lg font-inter font-light text-yellow-200 mb-2 sm:mb-4 tracking-wider uppercase animate-pulse">
                    Luxury Experience Awaits
                </p>
                
                <!-- Title dengan Gradient Text -->
                <h1 class="font-playfair font-black text-3xl sm:text-4xl md:text-5xl lg:text-6xl xl:text-7xl 
                           text-transparent bg-clip-text bg-gradient-to-r from-yellow-200 via-yellow-100 to-white 
                           leading-tight sm:leading-tight md:leading-tight lg:leading-tight 
                           mb-2 sm:mb-4 drop-shadow-2xl">
                    Selamat Datang
                </h1>
                
                <div class="relative">
                    <h2 class="font-playfair font-bold text-2xl sm:text-3xl md:text-4xl lg:text-5xl xl:text-6xl 
                               text-white mb-4 sm:mb-6 tracking-wide">
                        DI HOTEL
                        <span class="text-yellow-300 font-black relative">
                            PESAT
                            <!-- Decorative underline -->
                            <div class="absolute -bottom-1 sm:-bottom-2 left-0 right-0 h-1 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
                        </span>
                    </h2>
                </div>
                
                <!-- Subtitle -->
                <p class="font-inter text-sm sm:text-base lg:text-lg text-gray-200 max-w-2xl mx-auto leading-relaxed">
                    Nikmati pengalaman menginap yang tak terlupakan dengan pelayanan berkelas dunia
                </p>
            </div>
        </div>
        
        <!-- Login Card dengan Design Mewah -->
        <div class="backdrop-blur-xl bg-gradient-to-br from-white/20 to-white/5 
                    border border-white/30 rounded-2xl sm:rounded-3xl 
                    p-6 sm:p-8 lg:p-10 max-w-sm sm:max-w-md mx-auto 
                    shadow-2xl hover:shadow-3xl transition-all duration-500
                    hover:scale-105 transform">
            
            <!-- Decorative Element -->
            <div class="flex justify-center mb-6">
                <div class="w-16 h-1 bg-gradient-to-r from-yellow-400 to-yellow-200 rounded-full"></div>
            </div>
            
            <!-- Sign In Button dengan Gradient -->
            <a href="/welcome" 
               onclick="handleSignIn(event)"
               class="relative overflow-hidden w-full py-4 sm:py-5 px-8 
                      bg-gradient-to-r from-yellow-400 via-yellow-300 to-yellow-200
                      text-gray-900 font-inter font-semibold text-base sm:text-lg 
                      rounded-xl sm:rounded-2xl
                      hover:from-yellow-300 hover:via-yellow-200 hover:to-yellow-100
                      transition-all duration-300 ease-in-out 
                      transform hover:scale-105 hover:shadow-2xl active:scale-95
                      shadow-xl group block text-center no-underline">
                <span class="relative z-10 flex items-center justify-center">
                    <svg class="w-5 h-5 mr-3 group-hover:rotate-12 transition-transform duration-300" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                    </svg>
                    MASUK KE HOTEL
                </span>
                
                <!-- Shimmer effect -->
                <div class="absolute inset-0 -translate-x-full bg-gradient-to-r from-transparent via-white/50 via-transparent
                           group-hover:translate-x-full transition-transform duration-1000 ease-in-out"></div>
            </a>
            
            <!-- Decorative Bottom Element -->
            <div class="flex justify-center mt-6">
                <div class="flex space-x-1">
                    <div class="w-2 h-2 bg-yellow-300 rounded-full animate-pulse"></div>
                    <div class="w-2 h-2 bg-yellow-200 rounded-full animate-pulse" style="animation-delay: 0.2s"></div>
                    <div class="w-2 h-2 bg-yellow-100 rounded-full animate-pulse" style="animation-delay: 0.4s"></div>
                </div>
            </div>
        </div>

        <!-- Bottom Tagline -->
        <div class="mt-8 sm:mt-12">
            <p class="font-inter text-xs sm:text-sm text-gray-300 italic">
                "Where Luxury Meets Comfort"
            </p>
        </div>
    </div>

    <!-- Floating Elements untuk Estetika -->
    <div class="absolute top-20 left-10 w-4 h-4 bg-yellow-300 rounded-full animate-ping opacity-70"></div>
    <div class="absolute top-40 right-20 w-3 h-3 bg-white rounded-full animate-pulse"></div>
    <div class="absolute bottom-40 left-20 w-2 h-2 bg-yellow-200 rounded-full animate-bounce"></div>
    <div class="absolute bottom-60 right-10 w-5 h-5 bg-white/20 rounded-full animate-pulse"></div>

    <script>
        function handleSignIn(event) {
            event.preventDefault(); // Mencegah navigasi langsung
            const link = event.target.closest('a');
            const href = link.getAttribute('href');
            
            // Animasi klik yang lebih smooth
            link.classList.add('scale-95', 'brightness-110');
            
            setTimeout(() => {
                link.classList.remove('scale-95', 'brightness-110');
                
                // Loading effect
                link.innerHTML = `
                    <span class="relative z-10 flex items-center justify-center">
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-gray-900" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        Memproses...
                    </span>
                `;
                
                setTimeout(() => {
                    // Animasi fade out
                    document.body.classList.add('transition-all', 'duration-1000');
                    document.body.classList.add('opacity-0', 'scale-105');
                    
                    setTimeout(() => {
                        // Redirect ke halaman tujuan
                        window.location.href = href;
                    }, 1000);
                }, 1500);
            }, 150);
        }

        // Animasi fade in saat halaman dimuat dengan delay stagger
        window.addEventListener('load', () => {
            document.body.classList.add('opacity-0', 'transition-all', 'duration-1000', 'scale-95');
            
            setTimeout(() => {
                document.body.classList.remove('opacity-0', 'scale-95');
                document.body.classList.add('scale-100');
            }, 300);
        });

        // Parallax effect ringan untuk mobile-friendly
        let ticking = false;
        
        function updateParallax() {
            const scrolled = window.pageYOffset;
            const parallax = document.body;
            const speed = scrolled * 0.5;
            
            if (window.innerWidth > 768) { // Hanya di desktop
                parallax.style.transform = `translateY(${speed}px)`;
            }
            
            ticking = false;
        }

        function requestTick() {
            if (!ticking) {
                requestAnimationFrame(updateParallax);
                ticking = true;
            }
        }

        window.addEventListener('scroll', requestTick);
    </script>
</body>
</html>