<?php
// includes/admin-sidebar.php
$current_page = basename($_SERVER['SCRIPT_NAME']);
?>
<aside style="width: 260px; background: #0f0f11; color: #ffffff; padding: 35px 24px; min-height: 100vh; position: fixed; top: 0; left: 0; box-sizing: border-box; display: flex; flex-direction: column; justify-content: space-between; border-right: 1px solid #232329; z-index: 1000;">
    <div>
        <div style="display: flex; align-items: center; gap: 14px; margin-bottom: 40px; border-bottom: 1px solid #232329; padding-bottom: 25px;">
            <img src="../assets/images/logo.png" alt="ByNisa Logo" style="width: 32px; height: auto; filter: brightness(0) invert(1);">
            <div>
                <h3 style="margin: 0; font-size: 1.15rem; font-weight: 800; letter-spacing: -0.5px; color: #fff;">ByNisa Admin</h3>
                <small style="color: #626272; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.5px;">PREMIUM EXECUTIVE</small>
            </div>
        </div>

        <ul style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px;">
            <li>
                <a href="index.php" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: <?php echo ($current_page == 'index.php') ? '#ffffff' : '#8e8e9f'; ?>; background: <?php echo ($current_page == 'index.php') ? '#232329' : 'transparent'; ?>; text-decoration: none; font-size: 0.9rem; font-weight: 700; border-radius: 10px; transition: 0.2s;">
                    📊 Dashboard Admin
                </a>
            </li>
            <li>
                <a href="inventory.php" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: <?php echo ($current_page == 'inventory.php') ? '#ffffff' : '#8e8e9f'; ?>; background: <?php echo ($current_page == 'inventory.php') ? '#232329' : 'transparent'; ?>; text-decoration: none; font-size: 0.9rem; font-weight: 700; border-radius: 10px; transition: 0.2s;">
                    👗 Manajemen Produk & SKU
                </a>
            </li>
            <li>
                <a href="orders.php" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: <?php echo ($current_page == 'orders.php') ? '#ffffff' : '#8e8e9f'; ?>; background: <?php echo ($current_page == 'orders.php') ? '#232329' : 'transparent'; ?>; text-decoration: none; font-size: 0.9rem; font-weight: 700; border-radius: 10px; transition: 0.2s;">
                    📦 Resi & Operasional Kirim
                </a>
            </li>
            <li>
                <a href="support.php" style="display: flex; align-items: center; gap: 14px; padding: 14px 18px; color: <?php echo ($current_page == 'support.php') ? '#ffffff' : '#8e8e9f'; ?>; background: <?php echo ($current_page == 'support.php') ? '#232329' : 'transparent'; ?>; text-decoration: none; font-size: 0.9rem; font-weight: 700; border-radius: 10px; transition: 0.2s;">
                    🎧 Resolusi Komplain CS
                </a>
            </li>
        </ul>
    </div>

    <div style="border-top: 1px solid #232329; padding-top: 20px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <div style="font-size: 0.85rem; font-weight: 700; color: #fff; max-width: 140px; overflow: hidden; text-overflow: ellipsis; white-space: nowrap;"><?php echo htmlspecialchars($_SESSION['admin_username'] ?? 'Operator'); ?></div>
            <span style="font-size: 0.7rem; color: var(--success-color); font-weight: 800; display: flex; align-items: center; gap: 4px;">● Core Active</span>
        </div>
        <a href="logout.php" style="text-decoration: none; font-size: 1.2rem;" title="Keluar Sistem Admin">🚪</a>
    </div>
</aside>