<?php
require "config/database.php";
$pageTitle = "Masuk";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user["password"])) {
        session_start();
        $_SESSION["user_id"] = $user["id"];
        $_SESSION["user_name"] = $user["name"];
        header("Location: index.php");
        exit;
    }
    $error = "Email atau password salah.";
}
require "includes/header.php";
?>
<div class="form-card">
    <h2>Masuk ke Studyly</h2>
    <?php if (isset($_GET["registered"])): ?><div class="alert" style="background:#effcf5;color:#16875b">Akun berhasil dibuat. Silakan masuk.</div><?php endif; ?>
    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Email</label><input type="email" name="email" required>
        <label>Password</label><input type="password" name="password" required>
        <br><br><button class="btn" type="submit">Masuk</button>
    </form>
    <p>Belum punya akun? <a style="color:#6d4aff" href="register.php">Daftar</a></p>
</div>
<?php require "includes/footer.php"; ?>
