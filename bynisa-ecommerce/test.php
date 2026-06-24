<?php 
include 'includes/header.php'; 
?>

<h2>Halo, ini uji coba workspace ByNisa!</h2>
<p>Coba klik tombol di pojok kanan atas untuk melihat keajaiban transisi tema.</p>

<?php 
include 'includes/footer.php'; 
?>

<?php
/**
 * Script sederhana untuk membuat hash password
 * Bisa dijalankan lewat browser atau terminal (php make_hash.php)
 */

if (php_sapi_name() === 'cli') {
    // Mode CLI (terminal)
    echo "Masukkan password: ";
    $password = trim(fgets(STDIN));

    if (defined('PASSWORD_ARGON2ID')) {
        $hash = password_hash($password, PASSWORD_ARGON2ID);
    } else {
        $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
    }

    echo "Hash password:\n" . $hash . PHP_EOL;

} else {
    // Mode browser
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $password = $_POST['password'];

        if (defined('PASSWORD_ARGON2ID')) {
            $hash = password_hash($password, PASSWORD_ARGON2ID);
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT, ['cost' => 12]);
        }

        echo "<p><strong>Password:</strong> " . htmlspecialchars($password) . "</p>";
        echo "<p><strong>Hash:</strong> " . htmlspecialchars($hash) . "</p>";
    } else {
        echo '<form method="post">
                <label>Password:</label><br>
                <input type="password" name="password" required>
                <button type="submit">Buat Hash</button>
              </form>';
    }
}