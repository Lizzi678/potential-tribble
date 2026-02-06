<?php
$token = "8398950025:AAE-h96zFWswk8VcWgDNkDIbe6Fhdvng4FQ";
$chat_id = "1949742643"; // ОБЯЗАТЕЛЬНО замени на свои цифры!

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['user_name'];
    $phone = $_POST['user_phone'];
    $msg = $_POST['user_message'];

    $text = "🚀 Новая заявка НЕОН54\nИмя: $name\nТелефон: $phone\nСообщение: $msg";

    // Упрощенный метод через file_get_contents
    $url = "https://api.telegram.org/bot{$token}/sendMessage?chat_id={$chat_id}&parse_mode=html&text=" . urlencode($text);
    
    $result = file_get_contents($url);

    if ($result) {
        echo "success";
    } else {
        echo "error";
    }
}
?>