<?php
session_start();
include('db_config.php');
if(!isset($_SESSION['user_name'])) { header("Location: login.php"); exit(); }

// Backend: Fetch Live Count for Nav
$nav_res = mysqli_query($conn, "SELECT COUNT(*) as total FROM couriers");
$nav_row = mysqli_fetch_assoc($nav_res);

// Auto-ID Generator
$consignment_no = "SC-" . date('is') . "-" . strtoupper(substr(md5(uniqid()), 0, 4));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Terminal | SafeCourier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=Plus+Jakarta+Sans:wght@300;800&display=swap');
        body { background: #020617; color: white; font-family: 'Plus Jakarta Sans', sans-serif; overflow-x: hidden; }
        .cyber { font-family: 'Orbitron', sans-serif; }
        .glass { background: rgba(15, 23, 42, 0.6); backdrop-filter: blur(25px); border: 1px solid rgba(255,255,255,0.1); }
        .hero-bg { background: linear-gradient(rgba(2, 6, 23, 0.8), rgba(2, 6, 23, 0.9)), url('assets/pic1.jpg'); background-size: cover; background-attachment: fixed; }
        .nav-active { background: #2563eb; box-shadow: 0 0 20px rgba(37, 99, 235, 0.5); }
        .input-glow:focus { border-color: #3b82f6; box-shadow: 0 0 20px rgba(59, 130, 246, 0.3); outline: none; }
    </style>
</head>
<body class="hero-bg min-h-screen pt-32">

    <nav class="fixed top-0 left-0 right-0 z-[1000] px-6 py-6 transition-all">
        <div class="max-w-[1500px] mx-auto glass rounded-[2.5rem] px-8 py-4 flex justify-between items-center shadow-2xl">
            <div class="flex items-center gap-4">
                <img src="assets/pic4.jpg" class="w-12 h-12 rounded-2xl object-cover border-2 border-blue-500 shadow-lg">
                <h1 class="cyber text-xl font-black italic tracking-tighter">SAFE<span class="text-blue-500">COURIER</span></h1>
            </div>
            
            <div class="hidden lg:flex items-center bg-black/40 p-1.5 rounded-2xl border border-white/5">
                <a href="admin_dashboard.php" class="px-6 py-2.5 rounded-xl text-[10px] font-black tracking-widest hover:text-blue-400 transition">DASHBOARD</a>
                <a href="add_courier.php" class="px-6 py-2.5 nav-active rounded-xl text-[10px] font-black tracking-widest text-white transition">NEW DISPATCH</a>
                <a href="view_couriers.php" class="px-6 py-2.5 rounded-xl text-[10px] font-black tracking-widest hover:text-blue-400 transition">FLEET RADAR</a>
            </div>

            <div class="flex items-center gap-6">
                <div class="text-right hidden sm:block">
                    <p class="text-[8px] font-black text-blue-500 tracking-widest">LIVE FLEET</p>
                    <p class="text-xs font-black"><?php echo $nav_row['total']; ?> UNITS</p>
                </div>
                <a href="logout.php" class="w-11 h-11 rounded-xl bg-red-500/10 flex items-center justify-center text-red-500 hover:bg-red-500 hover:text-white transition shadow-lg">
                    <i class="fas fa-power-off"></i>
                </a>
            </div>
        </div>
    </nav>

    <main class="max-w-[1400px] mx-auto p-6 grid lg:grid-cols-12 gap-10">
        <div class="lg:col-span-4 space-y-6">
            <div class="glass p-8 rounded-[2.5rem] border-l-4 border-blue-600 animate__animated animate__fadeInLeft">
                <p class="text-[10px] font-black text-blue-400 mb-2 uppercase tracking-[0.3em]">Tracking ID Uplink</p>
                <h3 class="cyber text-2xl font-black mb-4"><?php echo $consignment_no; ?></h3>
                <div class="h-1 bg-white/5 rounded-full overflow-hidden">
                    <div class="h-full bg-blue-600 w-1/2 animate-pulse"></div>
                </div>
            </div>
            <div class="rounded-[2.5rem] overflow-hidden h-96 relative shadow-2xl group">
                <img src="assets/pic6.jpg" class="w-full h-full object-cover grayscale group-hover:grayscale-0 transition duration-1000">
                <div class="absolute inset-0 bg-gradient-to-t from-[#020617] to-transparent"></div>
            </div>
        </div>

        <div class="lg:col-span-8 glass p-10 md:p-14 rounded-[3.5rem] animate__animated animate__fadeInRight">
            <h2 class="text-5xl font-black italic tracking-tighter mb-10 uppercase">Secure <span class="text-blue-600">Entry</span></h2>
            <form action="insert_courier.php" method="POST" class="space-y-8">
                <input type="hidden" name="consignment_no" value="<?php echo $consignment_no; ?>">
                
                <div class="grid md:grid-cols-2 gap-8">
                    <div class="space-y-4">
                        <label class="text-[10px] font-black text-gray-500 ml-2 uppercase tracking-widest">01. Origin Node</label>
                        <input type="text" name="sender_name" placeholder="Sender Full Name" required class="w-full bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold">
                        <input type="text" name="sender_city" placeholder="Source City" required class="w-full bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold">
                    </div>
                    <div class="space-y-4">
                        <label class="text-[10px] font-black text-gray-500 ml-2 uppercase tracking-widest">02. Destination Node</label>
                        <input type="text" name="receiver_name" placeholder="Receiver Full Name" required class="w-full bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold">
                        <input type="text" name="receiver_city" placeholder="Target City" required class="w-full bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold">
                    </div>
                </div>

                <div class="grid md:grid-cols-3 gap-6 pt-10 border-t border-white/10 items-end">
                    <input type="number" step="0.1" name="weight" placeholder="Mass (kg)" required class="bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold text-center">
                    <input type="number" name="price" placeholder="Cost (PKR)" required class="bg-white/5 border border-white/10 p-5 rounded-2xl input-glow font-bold text-center">
                    <button type="submit" name="save_courier" class="h-[68px] bg-blue-600 hover:bg-white hover:text-blue-600 text-white rounded-2xl cyber font-black uppercase text-xs tracking-widest transition-all shadow-2xl shadow-blue-500/30">DISPATCH CARGO</button>
                </div>
            </form>
        </div>
    </main>
</body>
</html>