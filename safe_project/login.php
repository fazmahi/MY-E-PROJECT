<?php
session_start();
include('db_config.php');

// Agar user pehle se login hai toh seedha dashboard bhejo
if(isset($_SESSION['user_name'])) {
    header("Location: admin_dashboard.php");
    exit();
}

if (isset($_POST['login_btn'])) {
    // Input se data le rahe hain aur security ke liye escape kar rahe hain
    $email = mysqli_real_escape_string($conn, $_POST['u_email']);
    $password = mysqli_real_escape_string($conn, $_POST['u_pass']);

    // Database check (Table: users)
    $query = "SELECT * FROM users WHERE email='$email' AND password='$password'";
    $res = mysqli_query($conn, $query);
    
    if (mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_assoc($res);
        // Session mein user ka naam save kar rahe hain
        $_SESSION['user_name'] = $row['name']; 
        header("Location: admin_dashboard.php");
        exit();
    } else {
        echo "<script>alert('Ghalat ID ya Password! Access Denied.');</script>";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Terminal Login | SafeCourier</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Orbitron:wght@900&family=JetBrains+Mono&display=swap');
        body { 
            background: #020617; 
            font-family: 'JetBrains Mono', monospace; 
            height: 100vh; 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            background-image: radial-gradient(#1e293b 0.5px, transparent 0.5px);
            background-size: 30px 30px;
        }
        .login-card { 
            background: rgba(15, 23, 42, 0.8); 
            backdrop-filter: blur(20px); 
            border: 1px solid rgba(59, 130, 246, 0.2); 
            padding: 3rem; 
            border-radius: 24px; 
            width: 100%; 
            max-width: 420px; 
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }
        .cyber-font { font-family: 'Orbitron', sans-serif; }
    </style>
</head>
<body>

    <div class="login-card animate__animated animate__fadeIn">
        <div class="text-center mb-8">
            <h1 class="cyber-font text-2xl text-white italic">SAFE<span class="text-blue-500">COURIER</span></h1>
            <p class="text-[9px] text-gray-500 tracking-[0.4em] mt-2 uppercase">Terminal Access Portal</p>
        </div>

        <form method="POST" action="login.php" class="space-y-6">
            <div class="space-y-2">
                <label class="text-[10px] text-blue-500 font-bold ml-1">OPERATOR ID</label>
                <div class="relative">
                    <i class="fas fa-envelope absolute left-4 top-4 text-gray-600"></i>
                    <input type="email" name="u_email" placeholder="admin@safe.com" required 
                           class="w-full bg-black/50 border border-white/10 p-4 pl-12 rounded-xl text-blue-400 outline-none focus:border-blue-500 transition shadow-inner">
                </div>
            </div>

            <div class="space-y-2">
                <label class="text-[10px] text-blue-500 font-bold ml-1">ACCESS CODE</label>
                <div class="relative">
                    <i class="fas fa-lock absolute left-4 top-4 text-gray-600"></i>
                    <input type="password" name="u_pass" placeholder="••••••••" required 
                           class="w-full bg-black/50 border border-white/10 p-4 pl-12 rounded-xl text-blue-400 outline-none focus:border-blue-500 transition shadow-inner">
                </div>
            </div>

            <button type="submit" name="login_btn" 
                    class="w-full bg-blue-600 hover:bg-blue-500 py-4 text-white font-black text-xs uppercase tracking-widest rounded-xl transition-all shadow-lg shadow-blue-600/30 active:scale-95">
                Initialize System <i class="fas fa-chevron-right ml-2"></i>
            </button>
        </form>
        
        <p class="text-[8px] text-gray-600 text-center mt-8 uppercase tracking-widest">Authorized Personnel Only</p>
    </div>

</body>
</html>