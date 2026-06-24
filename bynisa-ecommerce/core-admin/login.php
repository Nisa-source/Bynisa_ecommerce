<?php
// core-admin/login.php
require_once '../config/database.php';
require_once '../config/functions.php';

if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Jika ternyata session admin terdeteksi sudah login aktif, langsung arahkan ke dashboard utama
if (isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = sanitize($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = ?");
            $stmt->execute([$username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password'])) {
                $_SESSION['admin_id'] = $admin['id'];
                $_SESSION['admin_username'] = $admin['username'];
                
                header("Location: index.php");
                exit();
            } else {
                $error = "Kombinasi sandi atau identitas administrator keliru!";
            }
        } catch (PDOException $e) {
            $error = "Gangguan komunikasi driver pdo database.";
        }
    } else {
        $error = "Seluruh parameter input wajib diisi!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Secure Login Admin - ByNisa</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../assets/css/variables.css">
    <style>
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            /* 🌌 UPGRADE 1: Radial Gradient Premium Mesh (Bukan Hitam Polos Biasa) */
            background: radial-gradient(circle at center, #16161a 0%, #09090b 100%); 
            display: flex; 
            align-items: center; 
            justify-content: center; 
            min-height: 100vh; 
            margin: 0; 
            position: relative;
            overflow: hidden;
        }

        /* 💡 UPGRADE 2: Efek Efek Pendaran Cahaya Halus (Soft Ambient Glow Backdrop) */
        body::before {
            content: '';
            position: absolute;
            width: 500px;
            height: 500px;
            background: radial-gradient(circle, rgba(255, 255, 255, 0.02) 0%, transparent 65%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 1;
            pointer-events: none;
        }

        /* ✨ UPGRADE 3: Glassmorphic Login Box Dengan Efek Kaca Transparan & Inner Shadow */
        .login-box { 
            background: rgba(22, 22, 26, 0.75); 
            backdrop-filter: blur(16px);
            -webkit-backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.07); 
            padding: 45px 40px; 
            border-radius: 24px; 
            width: 100%; 
            max-width: 390px; 
            /* Perpaduan bayangan drop shadow luar dan stroke cahaya tipis di dalam box */
            box-shadow: 0 30px 60px rgba(0,0,0,0.6), inset 0 1px 0px rgba(255,255,255,0.1); 
            box-sizing: border-box; 
            z-index: 2;
        }

        /* ✨ UPGRADE 4: Styling Form Input yang Menyatu Sempurna Dengan Tema Kaca Dark */
        .form-control-admin {
            width: 100%; 
            padding: 13px 16px; 
            background: rgba(255, 255, 255, 0.03); 
            border: 1px solid rgba(255, 255, 255, 0.08); 
            color: white; 
            border-radius: 10px; 
            font-weight: 600; 
            outline: none; 
            box-sizing: border-box;
            font-size: 0.9rem;
            transition: all 0.25s ease;
        }
        .form-control-admin:focus {
            border-color: rgba(255, 255, 255, 0.3);
            background: rgba(255, 255, 255, 0.05);
            box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.02);
        }

        .btn-submit-admin {
            width: 100%; 
            padding: 14px; 
            background: #ffffff; 
            color: #000000; 
            border: none; 
            font-weight: 700; 
            font-size: 0.9rem; 
            border-radius: 10px; 
            cursor: pointer; 
            transition: all 0.2s ease;
            box-shadow: 0 4px 15px rgba(255,255,255,0.1);
        }
        .btn-submit-admin:hover {
            background: #f0f0f3;
            transform: translateY(-1px);
            box-shadow: 0 6px 20px rgba(255,255,255,0.15);
        }
        .btn-submit-admin:active {
            transform: translateY(0);
        }
    </style>
</head>
<body>

<div class="login-box">
    
    <div style="text-align: center; margin-bottom: 35px;">
        <img src="../assets/images/logo.png" alt="ByNisa Logo" style="width: 45px; height: auto; margin-bottom: 15px; filter: brightness(0) invert(1);">
        <h2 style="color: white; margin: 0; font-size: 1.45rem; font-weight: 800; letter-spacing: -0.5px;">ByNisa Administrator</h2>
        <p style="color: #696979; margin: 6px 0 0 0; font-size: 0.85rem; font-weight: 500;">Sematkan kode akses kredensial pusat kendali.</p>
    </div>

    <?php if(!empty($error)): ?>
        <div style="background: rgba(231, 76, 60, 0.08); border-left: 3px solid var(--danger-color); padding: 12px; color: #ff6b6b; font-size: 0.8rem; font-weight: 700; border-radius: 6px; margin-bottom: 20px;">
            ⚠️ <?php echo $error; ?>
        </div>
    <?php endif; ?>

    <form action="login.php" method="POST">
        <div style="margin-bottom: 20px;">
            <label style="display: block; color: #8e8e9f; font-size: 0.72rem; font-weight: 800; margin-bottom: 8px; letter-spacing: 0.6px;">USERNAME</label>
            <input type="text" name="username" class="form-control-admin" required autocomplete="off" placeholder="Masukkan nama id admin">
        </div>

        <div style="margin-bottom: 28px;">
            <label style="display: block; color: #8e8e9f; font-size: 0.72rem; font-weight: 800; margin-bottom: 8px; letter-spacing: 0.6px;">PASSWORD ACCESS</label>
            <input type="password" name="password" class="form-control-admin" required placeholder="••••••••">
        </div>

        <button type="submit" class="btn-submit-admin">
            Masuk
        </button>
    </form>
</div>

</body>
</html>