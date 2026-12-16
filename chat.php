<?php
require "config/database.php";

$pageTitle = "Chat AI";
session_start();

$userId = $_SESSION["user_id"] ?? null;
$topic = $_GET["topic"] ?? "umum";

function studylyResponse($message, $topic) {
    $m = strtolower($message);

    if (str_contains($m, "waktu") || $topic === "waktu") {
        return "Coba tuliskan semua kegiatan dan deadline-mu. Setelah itu, pisahkan menjadi prioritas tinggi, sedang, dan rendah. Mulai dari tugas yang paling dekat deadline-nya.";
    }
    if (str_contains($m, "belajar") || $topic === "belajar") {
        return "Untuk belajar lebih produktif, tentukan satu target kecil terlebih dahulu. Kamu bisa mencoba Pomodoro: fokus 25 menit, istirahat 5 menit, lalu ulangi.";
    }
    if (str_contains($m, "ujian") || str_contains($m, "quiz") || $topic === "ujian") {
        return "Untuk persiapan ujian, buat daftar materi, tentukan target harian, pelajari materi secara bertahap, lalu gunakan latihan soal untuk mengecek pemahaman.";
    }
    if (str_contains($m, "tunda") || str_contains($m, "malas") || str_contains($m, "prokrastinasi") || $topic === "prokrastinasi") {
        return "Kalau sulit mulai, jangan targetkan menyelesaikan semuanya. Pecah tugas menjadi langkah 5–10 menit, lalu kerjakan langkah pertama sekarang.";
    }
    return "Aku bisa membantumu dalam manajemen waktu, strategi belajar produktif, persiapan ujian, dan mengatasi kebiasaan menunda. Ceritakan masalah belajarmu ya.";
}


if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $message = trim($_POST["message"] ?? "");
    if ($message !== "") {
        $response = studylyResponse($message, $topic);
        $stmt = $pdo->prepare("INSERT INTO chats (user_id, topic, user_message, bot_response) VALUES (?,?,?,?)");
        $stmt->execute([$userId, $topic, $message, $response]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM chats WHERE user_id <=> ? ORDER BY created_at ASC");
$stmt->execute([$userId]);
$messages = $stmt->fetchAll();

require "includes/header.php";
?>
<h1 style="font-size:42px;margin-top:50px">Chat dengan Studyly ✦</h1>
<p style="color:#6f7180">Ceritakan masalah belajarmu dan dapatkan arahan dari Studyly.</p>

<div class="topic-tabs">
    <a href="chat.php?topic=waktu">⏰ Manajemen Waktu</a>
    <a href="chat.php?topic=belajar">📚 Belajar Produktif</a>
    <a href="chat.php?topic=ujian">📝 Persiapan Ujian</a>
    <a href="chat.php?topic=prokrastinasi">🚀 Anti Menunda</a>
</div>

<div class="chat-box">
<?php if (!$messages): ?>
    <div class="message bot">Halo! Aku Studyly. Apa yang sedang membuat kegiatan belajarmu terasa sulit?</div>
<?php else: ?>
    <?php foreach ($messages as $msg): ?>
        <div class="message user"><?= nl2br(htmlspecialchars($msg["user_message"])) ?></div>
        <div class="message bot"><?= nl2br(htmlspecialchars($msg["bot_response"])) ?></div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<form class="chat-form" method="post">
    <textarea name="message" placeholder="Contoh: Saya sering menunda mengerjakan tugas..." required></textarea>
    <button class="btn" type="submit">Kirim</button>
</form>

<p style="font-size:12px;color:#888;margin-top:12px">Catatan: respons pada prototype ini masih berbasis aturan. Bagian AI dapat dihubungkan ke API model AI pada tahap berikutnya.</p>

<!-- <p style="font-size:12px;color:#888;margin-top:12px">Studyly menggunakan model AI. Jawaban bisa keliru — pastikan kembali informasi penting.</p> -->
<?php require "includes/footer.php"; ?>
