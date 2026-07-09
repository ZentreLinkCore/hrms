<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Server Interrupted | Zentre Link Core</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        slate: {
                            50: '#E4E9F2',
                            100: '#EEF2F8',
                            200: '#D1D9E6',
                            300: '#B0BDD4',
                            400: '#8896B0',
                            500: '#6B7280',
                            600: '#4B5563',
                            700: '#334155',
                            800: '#1e293b',
                            900: '#0F172A',
                            950: '#0B1220',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-[#05080F] text-slate-100 font-sans min-h-screen relative overflow-x-hidden flex flex-col justify-between selection:bg-brand-rose/30">

    <!-- Background -->
    <div class="absolute inset-0 bg-[#05080F] pointer-events-none" style="background-image: linear-gradient(to bottom, #0B1220, #05080F);"></div>

    <!-- Main Content Container (Centered Card) -->
    <main class="relative z-10 flex-grow flex items-center justify-center p-4 sm:p-6 md:p-8 xl:p-10">
        <div class="w-full max-w-md flex flex-col items-center">
            
            <!-- Branded Logo & Header (Centered Above Card) -->
            <div class="flex flex-col items-center mb-6">
                <div class="relative w-16 h-16 sm:w-20 sm:h-20 mb-2">
                    <div class="absolute inset-0 blur-xl bg-[#00E5FF]/20"></div>
                    <img src="/zentre-link.png" alt="Zentre Link" class="relative w-full h-full object-contain" />
                </div>
                <h1 class="text-lg sm:text-xl font-bold text-[#EAF6FF]">Zentre Link Core</h1>
            </div>

            <!-- Error Card -->
            <div class="relative w-full rounded-xl md:rounded-2xl p-6 sm:p-8 bg-[#0F1928]/85 backdrop-blur-xl border border-[#00FFFF]/20 shadow-2xl transition-all duration-300" style="box-shadow: 0 20px 60px rgba(0, 229, 255, 0.15);">
                <!-- Top accent line -->
                <div class="absolute top-0 left-1/2 -translate-x-1/2 w-32 md:w-40 h-[2px] bg-gradient-to-r from-transparent via-[#00E5FF] to-transparent rounded-full" style="background-image: linear-gradient(to right, transparent, #00E5FF, transparent);"></div>

                <!-- Glowing Error Badge -->
                <div class="flex flex-col items-center mb-6">
                    <div class="relative w-16 h-16 flex items-center justify-center rounded-2xl bg-[#00E5FF]/10 text-[#00E5FF] mb-4">
                        <div class="absolute inset-0 rounded-2xl bg-[#00E5FF]/25 blur-md opacity-60"></div>
                        <svg xmlns="http://www.w3.org/2000/svg" width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="relative z-10 animate-bounce">
                            <rect width="16" height="16" x="4" y="4" rx="2"/>
                            <line x1="9" x2="15" y1="9" y2="15"/>
                            <line x1="15" x2="9" y1="9" y2="15"/>
                        </svg>
                    </div>
                    
                    <!-- Large Error Code -->
                    <h1 class="text-6xl font-extrabold tracking-tight bg-gradient-to-r from-[#00E5FF] to-[#00A3FF] bg-clip-text text-transparent mb-1 select-none" style="background-image: linear-gradient(to right, #00E5FF, #00A3FF);">
                        500
                    </h1>
                </div>

                <!-- Heading -->
                <div class="mb-6 text-center">
                    <h2 class="text-xl font-bold text-white mb-2">Server Interrupted</h2>
                    <p class="text-xs md:text-sm text-[#8FA3BF] leading-relaxed">
                        Oopps!! There was an unexpected server configuration error. The error has been logged for review. Please try again or contact support.
                    </p>
                </div>

                <!-- Action Button -->
                <div class="w-full">
                    <button onclick="handleBackToLogin()" class="w-full h-11 lg:h-12 xl:h-14 rounded-xl font-semibold text-sm lg:text-base shadow-lg transition-all duration-300 bg-gradient-to-r from-[#00E5FF] to-[#00A3FF] text-[#001018] hover:scale-[1.02] active:scale-[0.98] cursor-pointer" style="box-shadow: 0 8px 20px rgba(0, 229, 255, 0.25); background-image: linear-gradient(to right, #00E5FF, #00A3FF); color: #001018; border: none;">
                        Back to Login
                    </button>
                </div>

                <!-- Bottom accent line -->
                <div class="absolute bottom-0 left-1/2 -translate-x-1/2 w-24 h-[2px] bg-gradient-to-r from-transparent via-[#00E5FF]/50 to-transparent rounded-full" style="background-image: linear-gradient(to right, transparent, rgba(0, 229, 255, 0.5), transparent);"></div>
            </div>

            <!-- Footer Text -->
            <p class="text-[10px] md:text-xs text-center mt-4 tracking-wider text-[#8FA3BF]/30">
                ENTERPRISE SYSTEM ERROR
            </p>
        </div>
    </main>

    <!-- Footer Watermark Branding -->
    <footer class="relative z-10 w-full text-center pb-8 flex justify-center items-center select-none">
        <div class="flex items-center gap-2 opacity-35 text-[10px] tracking-widest text-slate-400 font-bold uppercase">
            <span class="w-1.5 h-1.5 rounded-full bg-[#00E5FF] animate-pulse"></span>
            Zentre Link Core
        </div>
    </footer>

    <script>
        function handleBackToLogin() {
            localStorage.removeItem("access");
            window.location.href = '/login';
        }
    </script>
</body>
</html>
