<?php
session_start();
include('db_config.php');
if(!isset($_SESSION['user_name'])) { header("Location: login.php"); exit(); }

// Analytics Logic
$res = mysqli_query($conn, "SELECT COUNT(*) as total, SUM(price) as revenue FROM couriers");
$data = mysqli_fetch_assoc($res);

$recent_q = mysqli_query($conn, "SELECT * FROM couriers ORDER BY id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Global Command Center | SafeCourier v4.0</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Plus+Jakarta+Sans:wght@200;400;800&display=swap');
        body { background: #010409; color: #fff; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; scroll-behavior: smooth; }
        .cyber { font-family: 'Orbitron', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.02); backdrop-filter: blur(25px); border: 1px solid rgba(255, 255, 255, 0.08); transition: 0.5s; }
        .glass:hover { border-color: #3b82f6; background: rgba(59, 130, 246, 0.05); }
        .nav-active { background: #2563eb; box-shadow: 0 0 20px rgba(37, 99, 235, 0.5); }
        .hero-zoom { background: linear-gradient(to right, #010409 40%, transparent), url('assets/pic8.jpg'); background-size: cover; background-position: center; }
        .text-gradient { background: linear-gradient(to right, #3b82f6, #60a5fa); -webkit-background-clip: text; -webkit-text-fill-color: transparent; }
        
        /* Custom Scrollbar */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #010409; }
        ::-webkit-scrollbar-thumb { background: #2563eb; border-radius: 10px; }
    </style>
</head>
<body class="pt-32">

    <nav class="fixed top-0 left-0 right-0 z-[1000] px-6 py-6 transition-all">
        <div class="max-w-[1500px] mx-auto glass rounded-[2.5rem] px-8 py-4 flex justify-between items-center shadow-2xl">
            <div class="flex items-center gap-4">
                <img src="assets/pic4.jpg" class="w-12 h-12 rounded-2xl object-cover border-2 border-blue-500 shadow-lg">
                <h1 class="cyber text-xl font-black italic tracking-tighter">SAFE<span class="text-blue-500">COURIER</span></h1>
            </div>
            
            <div class="hidden lg:flex items-center bg-black/40 p-1.5 rounded-2xl border border-white/5">
                <a href="admin_dashboard.php" class="px-6 py-2.5 nav-active rounded-xl text-[10px] font-black tracking-widest text-white transition">DASHBOARD</a>
                <a href="add_courier.php" class="px-6 py-2.5 rounded-xl text-[10px] font-black tracking-widest hover:text-blue-400 transition">NEW DISPATCH</a>
                <a href="view_couriers.php" class="px-6 py-2.5 rounded-xl text-[10px] font-black tracking-widest hover:text-blue-400 transition">FLEET RADAR</a>
            </div>

            <div class="flex items-center gap-6">
                <div class="text-right">
                    <p class="text-[8px] font-black text-blue-500 tracking-widest uppercase"><?php echo $_SESSION['user_name']; ?></p>
                    <p class="text-[8px] font-black text-gray-500">SYSTEM OVERSEER</p>
                </div>
                <a href="logout.php" class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition"><i class="fas fa-power-off"></i></a>
            </div>
        </div>
    </nav>

    <header class="hero-zoom min-h-[80vh] flex items-center px-12 relative overflow-hidden">
        <div class="relative z-10 animate__animated animate__fadeInLeft">
            <span class="bg-blue-600/10 text-blue-500 border border-blue-500/20 px-4 py-1 rounded-full text-[10px] font-black tracking-[0.3em] uppercase mb-6 inline-block">Established 2026 | Node Alpha-1</span>
            <h1 class="text-[10rem] font-black italic tracking-tighter leading-[0.75] mb-8 uppercase">GLOBAL <br> <span class="text-gradient">COMMAND</span></h1>
            <p class="text-gray-400 text-xl max-w-xl font-light italic mb-10 leading-relaxed">
                Empowering the world's most sophisticated supply chains through <span class="text-white font-bold">Neural-Link Tracking</span> and autonomous fleet synchronization. SafeCourier isn't just a service; it's the backbone of digital trade.
            </p>
            <div class="flex gap-6">
                <a href="#stats" class="bg-blue-600 px-12 py-5 rounded-2xl cyber text-xs tracking-widest hover:bg-white hover:text-blue-600 transition shadow-xl shadow-blue-500/30">VIEW ANALYTICS</a>
                <a href="#about" class="bg-white/5 border border-white/10 px-12 py-5 rounded-2xl cyber text-xs tracking-widest hover:bg-white/10 transition">ABOUT NODE</a>
            </div>
        </div>
    </header>

    <section id="stats" class="max-w-[1500px] mx-auto px-10 -mt-32 relative z-20">
        <div class="grid lg:grid-cols-4 gap-8">
            <div class="glass p-10 rounded-[3.5rem] border-l-4 border-blue-500">
                <i class="fas fa-microchip text-blue-500 mb-6 text-2xl"></i>
                <p class="text-[10px] font-black text-gray-500 uppercase mb-2">Network Fleet</p>
                <h4 class="text-7xl font-black cyber"><?php echo $data['total']; ?></h4>
                <p class="text-[9px] text-green-500 font-bold mt-4 uppercase tracking-tighter">+12% from last cycle</p>
            </div>
            <div class="glass p-10 rounded-[3.5rem] col-span-2 relative overflow-hidden group">
                <div class="relative z-10">
                    <p class="text-[10px] font-black text-blue-500 uppercase mb-4 tracking-widest">Neural Financial Yield</p>
                    <h4 class="text-6xl font-black cyber italic">PKR <?php echo number_format($data['revenue']); ?></h4>
                    <div class="w-full h-1 bg-white/5 mt-10 rounded-full overflow-hidden">
                        <div class="w-[68%] h-full bg-blue-600 shadow-[0_0_15px_#2563eb]"></div>
                    </div>
                    <p class="text-[9px] text-gray-500 font-bold mt-4 uppercase">Target achievement: 68% of Annual Projected Output</p>
                </div>
                <img src="assets/pic3.jpg" class="absolute inset-0 w-full h-full object-cover opacity-5 group-hover:scale-110 transition duration-1000">
            </div>
            <div class="glass p-10 rounded-[3.5rem] bg-gradient-to-br from-blue-900/40 to-black/80 flex flex-col justify-center">
                <p class="text-[10px] font-black text-gray-400 uppercase mb-4 tracking-widest">Core Status</p>
                <div class="flex items-center gap-4">
                    <div class="w-4 h-4 bg-green-500 rounded-full animate-ping"></div>
                    <h4 class="text-4xl font-black cyber text-green-400 uppercase italic tracking-tighter">ONLINE</h4>
                </div>
                <p class="text-[10px] text-gray-500 mt-4 leading-relaxed font-bold italic">Node connectivity established via SpaceX Starlink uplink. Latency: 14ms.</p>
            </div>
        </div>
    </section>

    <section id="about" class="max-w-[1500px] mx-auto p-20 grid lg:grid-cols-2 gap-20 items-center">
        <div class="space-y-10">
            <h2 class="text-6xl font-black italic tracking-tighter uppercase leading-none">The Future of <br> <span class="text-blue-600">Autonomous Trade</span></h2>
            <div class="space-y-6 text-gray-400 leading-relaxed text-lg">
                <p>
                    SafeCourier operates on the cutting edge of logistics technology. Our system automatically optimizes routes based on real-time weather patterns and global traffic data, ensuring that every shipment under <span class="text-white font-bold">Node Alpha-1</span> control is delivered with 99.9% precision.
                </p>
                <p>
                    By integrating blockchain ledger technology, we provide an unhackable trail for every consignment, giving our supervisors full transparency over the global fleet movement.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-6 pt-10 border-t border-white/5">
                <div>
                    <h5 class="cyber text-blue-500 text-sm font-black mb-2 uppercase">24/7 Monitoring</h5>
                    <p class="text-xs text-gray-500 font-bold">Real-time satellite downlink for every active unit.</p>
                </div>
                <div>
                    <h5 class="cyber text-blue-500 text-sm font-black mb-2 uppercase">Neural AI</h5>
                    <p class="text-xs text-gray-500 font-bold">Automated pricing and load balancing algorithms.</p>
                </div>
            </div>
        </div>
        <div class="relative group">
            <div class="absolute -inset-1 bg-gradient-to-r from-blue-600 to-indigo-600 rounded-[4rem] blur opacity-20 group-hover:opacity-40 transition duration-1000"></div>
            <div class="relative rounded-[4rem] overflow-hidden shadow-2xl">
                <img src="assets/pic1.jpg" class="w-full h-[600px] object-cover grayscale hover:grayscale-0 transition duration-1000">
            </div>
        </div>
    </section>

    <main class="max-w-[1500px] mx-auto p-12 grid lg:grid-cols-12 gap-12">
        <div class="lg:col-span-8">
            <h3 class="text-3xl font-black italic uppercase mb-10 tracking-[0.2em]">Operational <span class="text-blue-600">Feed</span></h3>
            <div class="space-y-4">
                <?php while($row = mysqli_fetch_assoc($recent_q)): ?>
                <div class="glass p-8 rounded-[2rem] flex justify-between items-center group cursor-pointer">
                    <div class="flex items-center gap-8">
                        <div class="w-16 h-16 bg-white/5 rounded-2xl flex items-center justify-center text-blue-500 group-hover:bg-blue-600 group-hover:text-white transition duration-500 text-xl">
                            <i class="fas fa-box-open"></i>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-gray-500 tracking-widest uppercase mb-1"><?php echo $row['consignment_no']; ?></p>
                            <h5 class="text-2xl font-black italic"><?php echo $row['receiver_name']; ?> <i class="fas fa-long-arrow-right text-sm text-blue-600 mx-2"></i> <?php echo $row['receiver_city']; ?></h5>
                        </div>
                    </div>
                    <div class="text-right">
                        <span class="text-[10px] font-black border border-blue-500/20 bg-blue-500/5 px-6 py-2 rounded-full text-blue-400 uppercase tracking-widest group-hover:bg-blue-600 group-hover:text-white transition"><?php echo $row['status']; ?></span>
                    </div>
                </div>
                <?php endwhile; ?>
            </div>
        </div>
        <div class="lg:col-span-4">
            <div class="sticky top-32 space-y-8">
                <div class="rounded-[3rem] overflow-hidden h-[400px] relative shadow-2xl group">
                    <img src="assets/pic2.jpg" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-1000">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#010409] to-transparent"></div>
                    <div class="absolute bottom-8 left-8">
                        <p class="cyber text-xs font-black text-white uppercase bg-blue-600 px-4 py-1 rounded-md">Archive Visuals</p>
                    </div>
                </div>
                <div class="glass p-8 rounded-[3rem]">
                    <h4 class="text-xl font-black italic uppercase mb-4 text-blue-500">System Logs</h4>
                    <ul class="space-y-4 text-[10px] font-bold text-gray-500 uppercase tracking-widest">
                        <li class="flex items-center gap-3"><i class="