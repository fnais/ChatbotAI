<?php
require "config/database.php";
$pageTitle = "Daftar";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["name"] ?? "");
    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($name === "" || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 6) {
        $error = "Isi data dengan benar. Password minimal 6 karakter.";
    } else {
        $check = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->fetch()) {
            $error = "Email sudah terdaftar.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (name,email,password) VALUES (?,?,?)");
            $stmt->execute([$name,$email,$hash]);
            header("Location: login.php?registered=1");
            exit;
        }
    }
}
require "includes/header.php";
?>
<div class="form-card">
    <h2>Buat akun Studyly</h2>
    <?php if ($error): ?><div class="alert"><?= htmlspecialchars($error) ?></div><?php endif; ?>
    <form method="post">
        <label>Nama</label><input name="name" required>
        <label>Email</label><input type="email" name="email" required>
        <label>Password</label><input type="password" name="password" minlength="6" required>
        <br><br><button class="btn" type="submit">Daftar</button>
    </form>
    <p>Sudah punya akun? <a style="color:#6d4aff" href="login.php">Masuk</a></p>
</div>
<?php require "includes/footer.php"; ?>
