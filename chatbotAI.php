<?php
require "config/database.php";
require "config/vikey.php";

$pageTitle = "Chat AI";
session_start();

$userId = $_SESSION["user_id"] ?? null;
$topic = $_GET["topic"] ?? "umum";

function studylyResponse($message, $topic) {
    $topikLabel = [
        "waktu" => "manajemen waktu",
        "belajar" => "belajar produktif",
        "ujian" => "persiapan ujian",
        "prokrastinasi" => "mengatasi kebiasaan menunda",
    ][$topic] ?? "masalah belajar secara umum";

    $systemPrompt = "Kamu adalah Studyly, asisten belajar untuk mahasiswa. "
        . "Jawab dalam bahasa Indonesia yang ramah, singkat, dan praktis (maksimal 3 paragraf). "
        . "Topik percakapan saat ini: $topikLabel. "
        . "Kalau pertanyaan di luar topik belajar, arahkan kembali dengan sopan";

    $payload = [
        "model" => VIKEY_MODEL,
        "messages" => [
            ["role" => "system", "content" => $systemPrompt],
            ["role" => "user", "content" => $message],
        ],
    ];

    $url = "https://api.vikey.ai/v1/chat/completions";

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => [
            "Content-Type: application/json",
            "Authorization: Bearer " . VIKEY_API_KEY,
        ],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_CONNECTTIMEOUT => 10,
        CURLOPT_TIMEOUT => 90,

        // Buka komentar 2 baris di bawah HANYA untuk uji coba di laptop sendiri
        // jika muncul error "self-signed certificate". Jangan dipakai saat hosting.
        CURLOPT_SSL_VERIFYPEER => false,
        CURLOPT_SSL_VERIFYHOST => false,
    ]);

    $result = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlError = curl_error($ch);
    curl_close($ch);

    if ($result === false || $httpCode !== 200) {
        error_log("Vikey error ($httpCode): $curlError | " . $result);
        return "Maaf, Studyly sedang tidak bisa menjawab. Coba lagi sebentar ya.";
    }

    $data = json_decode($result, true);
    return $data["choices"][0]["message"]["content"]
        ?? "Maaf, aku belum bisa menjawab itu. Coba tulis ulang pertanyaanmu.";
}

// Mengubah format Markdown sederhana dari AI menjadi HTML yang aman
function formatBotMessage($text) {
    $t = htmlspecialchars($text);
    $t = preg_replace('/^#{1,6}\s*(.+)$/m', '<strong>$1</strong>', $t);           // ## Judul
    $t = preg_replace('/^\s*[-*]\s+/m', '• ', $t);                               // - poin / * poin
    $t = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $t);           // **tebal**
    $t = preg_replace('/(?<!\*)\*(?!\s)(.+?)(?<!\s)\*(?!\*)/', '<em>$1</em>', $t); // *miring*
    return nl2br($t);
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Clear chat: hanya menyembunyikan dari tampilan, data di database tetap ada
    if (($_POST["action"] ?? "") === "clear") {
        $stmt = $pdo->prepare("SELECT COALESCE(MAX(id), 0) FROM chats WHERE user_id <=> ?");
        $stmt->execute([$userId]);
        $_SESSION["chat_cleared_id"] = (int) $stmt->fetchColumn();
        header("Location: chatAI.php?topic=" . urlencode($topic));
        exit;
    }

    $message = trim($_POST["message"] ?? "");
    if ($message !== "") {
        $response = studylyResponse($message, $topic);
        $stmt = $pdo->prepare("INSERT INTO chats (user_id, topic, user_message, bot_response) VALUES (?,?,?,?)");
        $stmt->execute([$userId, $topic, $message, $response]);
    }
}

$stmt = $pdo->prepare("SELECT * FROM chats WHERE user_id <=> ? AND id > ? ORDER BY created_at ASC");
$stmt->execute([$userId, $_SESSION["chat_cleared_id"] ?? 0]);
$messages = $stmt->fetchAll();

require "includes/header.php";
?>
<h1 style="font-size:42px;margin-top:50px">Chat dengan Studyly ✦</h1>
<p style="color:#6f7180">Ceritakan masalah belajarmu dan dapatkan arahan dari Studyly.</p>

<div class="topic-tabs">
    <a href="chatAI.php?topic=waktu">⏰ Manajemen Waktu</a>
    <a href="chatAI.php?topic=belajar">📚 Belajar Produktif</a>
    <a href="chatAI.php?topic=ujian">📝 Persiapan Ujian</a>
    <a href="chatAI.php?topic=prokrastinasi">🚀 Anti Menunda</a>
</div>

<div class="chat-box">
<?php if (!$messages): ?>
    <div class="message bot">Halo! Aku Studyly. Apa yang sedang membuat kegiatan belajarmu terasa sulit?</div>
<?php else: ?>
    <?php foreach ($messages as $msg): ?>
        <div class="message user"><?= nl2br(htmlspecialchars($msg["user_message"])) ?></div>
        <div class="message bot"><?= formatBotMessage($msg["bot_response"]) ?></div>
    <?php endforeach; ?>
<?php endif; ?>
</div>

<form class="chat-form" method="post">
    <textarea name="message" placeholder="Contoh: Saya sering menunda mengerjakan tugas..." required></textarea>
    <button class="btn" type="submit">Kirim</button>
</form>

<form method="post" style="margin-top:10px" onsubmit="return confirm('Bersihkan tampilan chat? Riwayat di database tetap tersimpan.')">
    <input type="hidden" name="action" value="clear">
    <button class="btn" type="submit" style="background:#eee;color:#555">🗑 Clear Chat</button>
</form>

<p style="font-size:12px;color:#888;margin-top:12px">Studyly menggunakan model AI. Jawaban bisa keliru — pastikan kembali informasi penting.</p>
<?php require "includes/footer.php"; ?>