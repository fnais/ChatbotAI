<?php
$pageTitle = "Beranda";
require "includes/header.php";
?>
<section class="hero">
    <div>
        <span class="badge">AI Study Companion</span>
        <h1>Belajar lebih terarah bersama <span style="color:#6d4aff">Studyly.</span></h1>
        <p>
            Studyly adalah media pendamping study skills berbasis Artificial Intelligence
            yang membantu mahasiswa mengatur waktu, belajar lebih produktif,
            mempersiapkan ujian, dan mengatasi kebiasaan menunda tugas.
        </p>
        <a class="btn" href="chat.php">Mulai Chat dengan Studyly →</a>
    </div>
    <div class="hero-card">
        <strong>✦ Studyly AI</strong>
        <div class="ai-bubble user">Aku punya banyak tugas dan bingung mulai dari mana.</div>
        <div class="ai-bubble">Yuk kita tentukan prioritas. Tugas mana yang deadline-nya paling dekat?</div>
        <div class="ai-bubble user">Besok ada tugas presentasi.</div>
        <div class="ai-bubble">Fokuskan tugas presentasi sebagai prioritas tinggi. Kita bisa pecah menjadi beberapa langkah kecil.</div>
    </div>
</section>

<section class="section">
    <h2>Yang bisa dibantu Studyly</h2>
    <div class="cards">
        <div class="card"><div class="icon">⏰</div><h3>Manajemen Waktu</h3><p>Membantu menentukan prioritas dan menyusun waktu belajar.</p></div>
        <div class="card"><div class="icon">📚</div><h3>Belajar Produktif</h3><p>Memberikan rekomendasi strategi belajar yang praktis.</p></div>
        <div class="card"><div class="icon">📝</div><h3>Persiapan Ujian</h3><p>Membantu membuat rencana belajar dan mengulang materi.</p></div>
        <div class="card"><div class="icon">🚀</div><h3>Anti Menunda</h3><p>Membantu memecah tugas menjadi langkah yang lebih kecil.</p></div>
    </div>
</section>
<?php require "includes/footer.php"; ?>
