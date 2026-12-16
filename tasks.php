<?php
require "config/database.php";
session_start();
$pageTitle = "Tugas";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST["title"] ?? "");
    $deadline = $_POST["deadline"] ?? null;
    $priority = $_POST["priority"] ?? "Sedang";
    $userId = $_SESSION["user_id"] ?? null;

    if ($title !== "") {
        $stmt = $pdo->prepare("INSERT INTO study_tasks (user_id,title,deadline,priority) VALUES (?,?,?,?)");
        $stmt->execute([$userId,$title,$deadline ?: null,$priority]);
    }
    header("Location: tasks.php");
    exit;
}
if (isset($_GET["done"])) {
    $stmt = $pdo->prepare("UPDATE study_tasks SET status='Selesai' WHERE id=?");
    $stmt->execute([(int)$_GET["done"]]);
    header("Location: tasks.php");
    exit;
}
$userId = $_SESSION["user_id"] ?? null;
$stmt = $pdo->prepare("SELECT * FROM study_tasks WHERE user_id <=> ? ORDER BY status ASC, deadline ASC");
$stmt->execute([$userId]);
$tasks = $stmt->fetchAll();

require "includes/header.php";
?>
<h1 style="font-size:42px;margin-top:50px">Daftar Tugas</h1>
<p style="color:#6f7180">Catat tugas dan deadline agar Studyly membantumu lebih teratur.</p>

<div class="form-card" style="max-width:none;margin:25px 0">
<form method="post">
    <label>Nama tugas</label><input name="title" placeholder="Contoh: Membuat proposal skripsi" required>
    <label>Deadline</label><input type="date" name="deadline">
    <label>Prioritas</label>
    <select name="priority"><option>Rendah</option><option selected>Sedang</option><option>Tinggi</option></select>
    <br><br><button class="btn">Tambah Tugas</button>
</form>
</div>

<div class="table-wrap">
<table>
<tr><th>Tugas</th><th>Deadline</th><th>Prioritas</th><th>Status</th><th>Aksi</th></tr>
<?php foreach($tasks as $task): ?>
<tr>
    <td><?= htmlspecialchars($task["title"]) ?></td>
    <td><?= htmlspecialchars($task["deadline"] ?: "-") ?></td>
    <td><?= htmlspecialchars($task["priority"]) ?></td>
    <td class="<?= $task["status"] === "Selesai" ? "done" : "" ?>"><?= htmlspecialchars($task["status"]) ?></td>
    <td><?php if($task["status"] !== "Selesai"): ?><a style="color:#6d4aff" href="?done=<?= $task["id"] ?>">Tandai selesai</a><?php endif; ?></td>
</tr>
<?php endforeach; ?>
<?php if(!$tasks): ?><tr><td colspan="5">Belum ada tugas.</td></tr><?php endif; ?>
</table>
</div>
<?php require "includes/footer.php"; ?>
