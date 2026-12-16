<?php
require "config/database.php";
$pageTitle = "Materi";
$category = $_GET["category"] ?? "";

if ($category !== "") {
    $stmt = $pdo->prepare("SELECT * FROM study_materials WHERE category = ? ORDER BY id DESC");
    $stmt->execute([$category]);
} else {
    $stmt = $pdo->query("SELECT * FROM study_materials ORDER BY id DESC");
}
$materials = $stmt->fetchAll();

require "includes/header.php";
?>
<h1 style="font-size:42px;margin-top:50px">Materi Study Skills</h1>
<p style="color:#6f7180">Materi singkat yang dapat menjadi dasar rekomendasi Studyly.</p>

<div class="cards" style="grid-template-columns:repeat(2,1fr);margin-top:25px">
<?php foreach($materials as $item): ?>
<div class="card">
    <span class="badge"><?= htmlspecialchars($item["category"]) ?></span>
    <h3><?= htmlspecialchars($item["title"]) ?></h3>
    <p><?= nl2br(htmlspecialchars($item["content"])) ?></p>
</div>
<?php endforeach; ?>
</div>
<?php require "includes/footer.php"; ?>
