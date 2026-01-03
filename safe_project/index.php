<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SafeCourier | Next-Gen Logistics</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@400;900&family=Plus+Jakarta+Sans:wght@300;800&display=swap');
        
        body { 
            background: #020617; 
            color: white; 
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }
        .cyber-font { font-family: 'Orbitron', sans-serif; }
        
        /* Neon Glow Backgrounds */
        .blob {
            position: absolute;
            width: 500px;
            height: 500px;
            background: rgba(30, 64, 175, 0.2);
            filter: blur(120px);
            border-radius: 50%;
            z-index: -1;
        }

        /* Glass Card Styling */
        .glass {
            background: rgba(255, 255, 255, 0.03);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* Hero Image Animation */
        .float-img {
            animation: float 6s ease-in-out infinite;
        }
        @keyframes float {
            0%, 100% { transform: translateY(0) rotate(0); }
            50% { transform: translateY(-30px) rotate(2deg); }
        }

        /* Animated Button */
        .btn-glow:hover {
            box-shadow: 0 0 20px rgba(59, 130, 246, 0.6);
            transform: scale(1.05);
        }
    </style>
</head>
<body>

    <div class="blob top-0 -left-20"></div>
    <div class="blob bottom-0 -right-20" style="background: rgba(126, 34, 206, 0.15);"></div>

    <nav class="p-8 flex justify-between items-center max-w-7xl mx-auto animate__animated animate__fadeIn">
        <div class="flex items-center gap-3">
            <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center shadow-lg shadow-blue-500/50">
                <i class="fas fa-box-open text-white"></i>
            </div>
            <span class="cyber-font text-2xl font-black tracking-tighter">SAFE<span class="text-blue-600">COURIER</span></span>
        </div>
        <div class="flex gap-8 items-center">
            <a href="login.php" class="text-sm font-bold hover:text-blue-500 transition uppercase tracking-widest">Portal Login</a>
            <a href="login.php" class="glass px-8 py-3 rounded-full text-sm font-black btn-glow transition-all">GET STARTED</a>
        </div>
    </nav>

    <section class="max-w-7xl mx-auto px-8 pt-20 pb-32 grid lg:grid-cols-2 gap-16 items-center">
        <div class="animate__animated animate__fadeInLeft">
            <span class="bg-blue-500/10 text-blue-400 border border-blue-500/20 px-5 py-2 rounded-full text-[10px] font-black uppercase tracking-[0.3em]">Revolutionizing Delivery</span>
            <h1 class="text-7xl lg:text-8xl font-black mt-8 leading-[0.9] tracking-tighter uppercase">
                Future of <br> <span class="text-transparent bg-clip-text bg-gradient-to-r from-blue-500 to-purple-500">Logistics</span>
            </h1>
            <p class="text-gray-400 mt-8 text-xl max-w-lg leading-relaxed font-medium">
                Experience ultra-secure, AI-driven courier management. We don't just move boxes; we move the world.
            </p>
            
            <div class="flex gap-6 mt-12">
                <a href="login.php" class="bg-blue-600 px-10 py-5 rounded-2xl font-black text-lg btn-glow transition-all flex items-center gap-3">
                    TRACK NOW <i class="fas fa-arrow-right text-sm"></i>
                </a>
                <div class="flex -space-x-4 items-center">
                    <img src="https://i.pravatar.cc/150?u=1" class="w-12 h-12 rounded-full border-4 border-[#020617]">
                    <img src="https://i.pravatar.cc/150?u=2" class="w-12 h-12 rounded-full border-4 border-[#020617]">
                    <img src="https://i.pravatar.cc/150?u=3" class="w-12 h-12 rounded-full border-4 border-[#020617]">
                    <span class="pl-8 text-xs font-bold text-gray-500 uppercase tracking-widest">12k+ Users</span>
                </div>
            </div>
        </div>

        <div class="relative animate__animated animate__zoomIn">
            <div class="absolute inset-0 bg-blue-500/20 blur-[100px] rounded-full"></div>
            <img src="https://cdni.iconscout.com/illustration/premium/thumb/delivery-service-illustration-download-in-svg-png-gif-file-formats--shipping-courier-logistics-business-pack-illustrations-5231636.png?f=webp" class="relative z-10 w-full float-img">
        </div>
    </section>

    <section class="max-w-7xl mx-auto px-8 grid md:grid-cols-3 gap-8 pb-32">
        <div class="glass p-10 rounded-[3rem] group hover:bg-blue-600/5 transition-all">
            <i class="fas fa-bolt text-4xl text-blue-500 mb-6"></i>
            <h3 class="text-4xl font-black cyber-font">0.4s</h3>
            <p class="text-gray-500 font-bold uppercase text-[10px] tracking-widest mt-2">API LATENCY</p>
        </div>
        <div class="glass p-10 rounded-[3rem] group hover:bg-purple-600/5 transition-all">
            <i class="fas fa-globe text-4xl text-purple-500 mb-6"></i>
            <h3 class="text-4xl font-black cyber-font">200+</h3>
            <p class="text-gray-500 font-bold uppercase text-[10px] tracking-widest mt-2">GLOBAL REGIONS</p>
        </div>
        <div class="glass p-10 rounded-[3rem] group hover:bg-green-600/5 transition-all">
            <i class="fas fa-shield-check text-4xl text-green-500 mb-6"></i>
            <h3 class="text-4xl font-black cyber-font">100%</h3>
            <p class="text-gray-500 font-bold uppercase text-[10px] tracking-widest mt-2">ENCRYPTION</p>
        </div>
    </section>

    <div class="border-y border-white/5 py-12 mb-32">
        <div class="flex justify-center gap-16 opacity-30 grayscale hover:grayscale-0 transition-all duration-1000">
            <i class="fab fa-amazon fa-3x"></i>
            <i class="fab fa-dhl fa-3x"></i>
            <i class="fab fa-fedex fa-3x"></i>
            <i class="fab fa-ups fa-3x"></i>
            <i class="fab fa-ebay fa-3x"></i>
        </div>
    </div>

    <section class="max-w-5xl mx-auto px-8 text-center pb-40 animate__animated animate__fadeInUp">
        <div class="glass p-20 rounded-[4rem] relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-blue-600/20 blur-[60px]"></div>
            <h2 class="text-5xl font-black uppercase tracking-tighter italic">Ready to scale your <br> <span class="text-blue-500">delivery business?</span></h2>
            <p class="text-gray-500 mt-6 max-w-xl mx-auto font-medium">Join the elite network of SafeCourier and take control of your global logistics today.</p>
            <div class="mt-12 flex justify-center gap-6">
                <a href="login.php" class="bg-white text-black px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest btn-glow transition-all">Create Account</a>
                <a href="#" class="border border-white/10 px-12 py-5 rounded-2xl font-black text-sm uppercase tracking-widest hover:bg-white/5 transition-all">View Demo</a>
            </div>
        </div>
    </section>

    <footer class="p-12 text-center border-t border-white/5">
        <p class="text-[10px] font-bold text-gray-600 uppercase tracking-[0.5em]">© 2026 SafeCourier International. All Rights Reserved.</p>
    </footer>

</body>
</html>