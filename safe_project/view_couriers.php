<?php
session_start();
include('db_config.php');

// Security check
if(!isset($_SESSION['user_name'])) { 
    header("Location: login.php"); 
    exit(); 
}

$result = mysqli_query($conn, "SELECT * FROM couriers ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Fleet Command | Hyper-Space Terminal</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;800&family=Orbitron:wght@900&display=swap');
        
        body { 
            background-color: #020617; 
            color: #f8fafc;
            font-family: 'JetBrains Mono', monospace;
            overflow-x: hidden;
        }

        /* Animated Moving Grid Background */
        .cyber-bg {
            position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-image: 
                linear-gradient(rgba(59, 130, 246, 0.05) 1px, transparent 1px),
                linear-gradient(90deg, rgba(59, 130, 246, 0.05) 1px, transparent 1px);
            background-size: 50px 50px;
            animation: moveGrid 15s linear infinite;
            z-index: -1;
        }
        @keyframes moveGrid { from { transform: translateY(0); } to { transform: translateY(50px); } }

        .cyber-font { font-family: 'Orbitron', sans-serif; }
        
        /* Glassmorphism Sidebar */
        .glass-sidebar {
            background: rgba(15, 23, 42, 0.8);
            backdrop-filter: blur(20px);
            border-right: 1px solid rgba(59, 130, 246, 0.2);
            box-shadow: 10px 0 30px rgba(0,0,0,0.5);
        }

        /* Holographic Mission Cards */
        .mission-card {
            background: rgba(30, 41, 59, 0.3);
            border: 1px solid rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(10px);
            position: relative;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            clip-path: polygon(0 0, 100% 0, 100% 85%, 85% 100%, 0 100%);
        }

        .mission-card:hover {
            transform: translateY(-10px) scale(1.02);
            border-color: #3b82f6;
            box-shadow: 0 20px 40px rgba(59, 130, 246, 0.2);
            background: rgba(30, 41, 59, 0.6);
        }

        /* Radar Scanning Line */
        .radar-line {
            position: fixed; top: 0; left: 0; width: 100%; height: 4px;
            background: linear-gradient(to bottom, transparent, #3b82f6, transparent);
            opacity: 0.3;
            animation: scan 5s linear infinite;
            z-index: 100; pointer-events: none;
        }
        @keyframes scan { 0% { top: -10%; } 100% { top: 110%; } }

        /* Neon Glow Status */
        .status-glow {
            text-shadow: 0 0 10px currentColor;
            letter-spacing: 2px;
        }

        /* Floating Image Decoration */
        .side-image {
            mask-image: linear-gradient(to bottom, black, transparent);
            opacity: 0.2;
            filter: grayscale(100%) blue;
        }
    </style>
</head>
<body class="flex min-h-screen">

    <div class="cyber-bg"></div>
    <div class="radar-line"></div>

    <aside class="w-20 lg:w-64 glass-sidebar h-screen sticky top-0 flex flex-col items-center py-10 z-50">
        <div class="mb-12 animate__animated animate__pulse animate__infinite">
            <div class="w-14 h-14 bg-blue-600 rounded-2xl flex items-center justify-center shadow-[0_0_20px_rgba(37,99,235,0.6)]">
                <i class="fas fa-satellite-dish text-white text-2xl"></i>
            </div>
        </div>
        
        <nav class="flex flex-col gap-12 text-gray-500">
            <a href="admin_dashboard.php" class="hover:text-blue-500 transition-all text-2xl"><i class="fas fa-project-diagram"></i></a>
            <a href="add_courier.php" class="hover:text-blue-500 transition-all text-2xl"><i class="fas fa-plus-circle"></i></a>
            <a href="view_couriers.php" class="text-blue-500 text-2xl drop-shadow-[0_0_8px_#3b82f6]"><i class="fas fa-radar"></i></a>
            <a href="logout.php" class="hover:text-red-500 mt-20 transition-all text-2xl"><i class="fas fa-power-off"></i></a>
        </nav>
    </aside>

    <main class="flex-1 p-8 lg:p-12 relative">
        <img src="https://images.unsplash.com/photo-1580674271209-40b49a11efca?q=80&w=2000" class="fixed top-0 right-0 w-1/3 h-full object-cover side-image pointer-events-none">

        <header class="flex justify-between items-end mb-16 animate__animated animate__fadeInDown">
            <div>
                <div class="flex items-center gap-3 mb-2">
                    <span class="w-8 h-[2px] bg-blue-500"></span>
                    <p class="text-blue-500 font-black text-[10px] tracking-[0.6em] uppercase">Tactical Inventory Feed</p>
                </div>
                <h1 class="cyber-font text-5xl lg:text-7xl tracking-tighter italic uppercase">Live <span class="text-blue-600">Radar</span></h1>
            </div>
            <div class="hidden md:block bg-blue-600/10 border border-blue-600/30 p-4 rounded-xl backdrop-blur-md">
                <p class="text-[8px] text-gray-500 uppercase font-black tracking-widest">Commanding Officer</p>
                <p class="font-bold text-blue-400 cyber-font text-sm uppercase"><?php echo $_SESSION['user_name']; ?></p>
            </div>
        </header>

        <div class="grid md:grid-cols-2 xl:grid-cols-3 gap-8 relative z-10">
            <?php while($row = mysqli_fetch_assoc($result)): 
                $status_color = (strtolower($row['status']) == 'delivered') ? 'text-green-400' : 'text-blue-400';
                $progress_w = (strtolower($row['status']) == 'delivered') ? '100%' : '45%';
            ?>
            <div class="mission-card p-8 animate__animated animate__fadeInUp">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <p class="text-[8px] text-gray-500 font-black uppercase tracking-widest">Target ID</p>
                        <h3 class="text-blue-500 font-black cyber-font text-xl"><?php echo $row['consignment_no']; ?></h3>
                    </div>
                    <div class="w-10 h-10 rounded-lg bg-blue-500/10 border border-blue-500/20 flex items-center justify-center">
                        <i class="fas fa-box-open text-blue-400 text-xs"></i>
                    </div>
                </div>

                <div class="bg-black/40 rounded-2xl p-6 mb-6 border border-white/5">
                    <div class="flex items-start gap-4">
                        <div class="flex flex-col items-center">
                            <div class="w-3 h-3 rounded-full bg-blue-500 shadow-[0_0_12px_#3b82f6]"></div>
                            <div class="w-[1px] h-8 bg-gradient-to-bottom from-blue-500 to-transparent"></div>
                            <div class="w-3 h-3 rounded-full border-2 border-orange-500"></div>
                        </div>
                        <div class="flex flex-col gap-6 justify-between">
                            <div>
                                <p class="text-[7px] text-gray-600 font-black uppercase tracking-tighter">Origin</p>
                                <p class="text-[11px] font-black uppercase tracking-widest"><?php echo $row['sender_city']; ?></p>
                            </div>
                            <div>
                                <p class="text-[7px] text-gray-600 font-black uppercase tracking-tighter">Destination</p>
                                <p class="text-[11px] font-black uppercase tracking-widest"><?php echo $row['receiver_city']; ?></p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between items-end mb-6">
                    <div>
                        <p class="text-[8px] text-gray-600 font-black uppercase mb-1">Logistics Status</p>
                        <span class="status-glow text-[10px] font-black uppercase <?php echo $status_color; ?>">
                            <i class="fas fa-circle text-[6px] mr-1 animate-pulse"></i> <?php echo $row['status']; ?>
                        </span>
                    </div>
                    <div class="text-right">
                        <p class="text-[8px] text-gray-600 font-black uppercase mb-1">Receiver</p>
                        <p class="text-[10px] font-bold text-gray-300"><?php echo $row['receiver_name']; ?></p>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between text-[7px] font-black text-gray-600 uppercase">
                        <span>Transmission Progress</span>
                        <span><?php echo $progress_w; ?></span>
                    </div>
                    <div class="w-full h-[3px] bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-blue-500 shadow-[0_0_15px_#3b82f6]" style="width: <?php echo $progress_w; ?>;"></div>
                    </div>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </main>

    <div class="fixed bottom-8 right-8 z-[100] animate__animated animate__bounceIn">
        <div class="bg-blue-600 px-8 py-4 rounded-2xl shadow-[0_0_30px_rgba(37,99,235,0.4)] border border-blue-400/50">
            <p class="text-[8px] font-black uppercase tracking-[0.3em] text-white/70">Active Missions</p>
            <p class="text-3xl font-black cyber-font text-white"><?php echo mysqli_num_rows($result); ?></p>
        </div>
    </div>

</body>
</html>