<?php

//===================config==========================//
//======================دلیل اینکه چرا باید یوزر واینا بزارید رو تو توضیحات گفتم=============================//
// Created by: https://github.com/HamidYaraliOfficial
$cpanel_user = "یوزر سیپنل";
$cpanel_pass = "پسورد سیپنل";
$cpanel_host = "oghabhost.org";//اینجا ادرس هاستنیگتون رو به این شکل بزارید
$ALLOWED_USER_ID = 0000000;//ایدی عددی ادمین ربات 
$TOKEN = "123456789:asdfghjkue";//توکن بات
$DOMAIN = "";//دامنه+اسم پوشه

function call_cpanel_api($endpoint, $query = "") {
    global $cpanel_user, $cpanel_pass, $cpanel_host;
    $url = "https://$cpanel_host:2083/execute/$endpoint?$query";
    $headers = [
        "Authorization: Basic " . base64_encode("$cpanel_user:$cpanel_pass")
    ];
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
    curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
    $result = curl_exec($ch);
    curl_close($ch);
    return json_decode($result, true);
}

function sm($chat_id, $text, $keyboard = []) {
    global $TOKEN;
    $params = [
        "chat_id" => $chat_id,
        "text" => $text,
        "parse_mode" => "HTML"
    ];
    if (!empty($keyboard)) {
        $params["reply_markup"] = json_encode([
            "keyboard" => $keyboard,
            "resize_keyboard" => true,
            "one_time_keyboard" => true
        ]);
    }
    file_get_contents("https://api.telegram.org/bot$TOKEN/sendMessage?" . http_build_query($params));
}

$update = json_decode(file_get_contents("php://input"), true);
$message = $update["message"] ?? [];
$chat_id = $message["chat"]["id"] ?? null;
$user_id = $message["from"]["id"] ?? null;
$text = $message["text"] ?? "";
$document = $message["document"] ?? null;
$state_file = __DIR__ . "/state/$user_id.state";
$state_path = __DIR__ . "/state";
$upload_path = __DIR__ . "/u/$user_id";

if (!is_dir($state_path)) mkdir($state_path, 0777, true);
if (!is_dir($upload_path)) mkdir($upload_path, 0777, true);

if ($text === "/start" && $user_id !== $ALLOWED_USER_ID) {
    sm($chat_id, "You are not authorized to use this bot! 😜");
    exit;
}

function getFileLink($file_id) {
    global $TOKEN;
    $finfo = json_decode(file_get_contents("https://api.telegram.org/bot$TOKEN/getFile?file_id=$file_id"), true);
    return "https://api.telegram.org/file/bot$TOKEN/" . $finfo["result"]["file_path"];
}

if ($text === "/start") {
    file_put_contents($state_file, "type");
    sm($chat_id, 
        "Hello Boss! What do you want? 😎\nПривет, босс! Что хочешь? 😎\n你好，老板！想要什么？😎", 
        [
            ["🌐 Web / Веб / 网页"], 
            ["🤖 Bot / Бот / 机器人"], 
            ["🛢 Create Database / Создать базу данных / 创建数据库", "❌ Delete Database / Удалить базу данных / 删除数据库"], 
            ["🗑 Delete Project / Удалить проект / 删除项目"],
            ["⏱ Cron Job / Крон-задание / 定时任务"]
        ]
    );
    exit;
}

if ($text === "⏱ Cron Job" || $text === "Крон-задание" || $text === "定时任务") {
    file_put_contents($state_file, "cron1");
    sm($chat_id, "📁 Please send the project folder number (e.g., 1724035460):\nПожалуйста, отправьте номер папки проекта (например, 1724035460):\n请发送项目文件夹编号（例如，1724035460）：");
    exit;
}

if ($state === "cron1" && is_numeric($text)) {
    $folder = __DIR__ . "/u/$user_id/$text";
    if (!is_dir($folder)) {
        sm($chat_id, "❌ Folder not found. Please enter a valid folder number.\nПапка не найдена. Пожалуйста, введите правильный номер папки.\n文件夹未找到。请输入正确的文件夹编号。");
        exit;
    }

    file_put_contents("$state_path/$user_id.cronfolder", $text);
    file_put_contents($state_file, "file6name");
    sm($chat_id, "📄 Please enter the PHP file name to run in cron (e.g., cron.php):\nПожалуйста, введите имя PHP-файла для запуска в кроне (например, cron.php):\n请输入要在定时任务中运行的PHP文件名（例如，cron.php）：");
    exit;
}

if ($state === "file6name") {
    $filename = trim($text);
    file_put_contents("$state_path/$user_id.cronfile", $filename);
    file_put_contents($state_file, "interva6l");

    sm($chat_id, "🕒 Please select the cron execution interval:\nПожалуйста, выберите интервал выполнения крона:\n请选择定时任务执行间隔：", [
        ["1 minute / 1 минута / 1分钟", "5 minutes / 5 минут / 5分钟"],
        ["15 minutes / 15 минут / 15分钟", "30 minutes / 30 минут / 30分钟"],
        ["1 hour / 1 час / 1小时"]
    ]);
    exit;
}

if ($state === "interva6l") {
    $foldername = file_get_contents("$state_path/$user_id.cronfolder");
    $cronfile = file_get_contents("$state_path/$user_id.cronfile");

    $interval_map = [
        "1 minute / 1 минута / 1分钟" => "*/1 * * * *",
        "5 minutes / 5 минут / 5分钟" => "*/5 * * * *",
        "15 minutes / 15 минут / 15分钟" => "*/15 * * * *",
        "30 minutes / 30 минут / 30分钟" => "*/30 * * * *",
        "1 hour / 1 час / 1小时" => "0 * * * *"
    ];

    if (!isset($interval_map[$text])) {
        sm($chat_id, "❌ Invalid option. Please select one of the buttons.\nНедопустимый вариант. Пожалуйста, выберите одну из кнопок.\n无效选项。请点击一个按钮。");
        exit;
    }

    list($min, $hour, $day, $month, $week) = explode(" ", $interval_map[$text]);
    $full_path = "/home/$cpanel_user/public_html/u/$user_id/$foldername/$cronfile";
    $cmd = "php $full_path";

    $res = call_cpanel_api("Cron/add_line", http_build_query([
        "command" => $cmd,
        "minute" => $min,
        "hour" => $hour,
        "day" => $day,
        "month" => $month,
        "weekday" => $week
    ]));

    if ($res["status"]) {
        sm($chat_id, "✅ Cron job set:\n\n📄 File: <code>$cronfile</code>\n🕒 Schedule: <code>$text</code>\nКрон-задание установлено:\n\n📄 Файл: <code>$cronfile</code>\n🕒 Расписание: <code>$text</code>\n定时任务已设置：\n\n📄 文件：<code>$cronfile</code>\n🕒 时间表：<code>$text</code>");
    } else {
        sm($chat_id, "❌ Error setting cron:\n" . ($res["errors"][0] ?? "Unknown") . "\nОшибка при установке крона:\n" . ($res["errors"][0] ?? "Неизвестно") . "\n设置定时任务时出错：\n" . ($res["errors"][0] ?? "未知"));
    }

    unlink($state_file);
    exit;
}

if ($text === "❌ Delete Database" || $text === "Удалить базу данных" || $text === "删除数据库") {
    file_put_contents($state_file, "delete22");
    sm($chat_id, "🧹 Please enter only the database name (without prefix):\nПожалуйста, введите только имя базы данных (без префикса):\n请输入仅数据库名称（不带前缀）：");
    exit;
}

if ($state === "delete22") {
    $dbname = preg_replace("/[^a-zA-Z0-9]/", "", $text);
    $full_dbname = $cpanel_user . "_" . $dbname;

    // حذف دیتابیس
    $res = call_cpanel_api("Mysql/delete_database", "name=$full_dbname");

    if ($res["status"]) {
        sm($chat_id, "✅ Database <code>$full_dbname</code> deleted successfully.\nБаза данных <code>$full_dbname</code> успешно удалена.\n数据库 <code>$full_dbname</code> 已成功删除。");
    } else {
        sm($chat_id, "❌ Error deleting database <code>$full_dbname</code>.\nОшибка при удалении базы данных <code>$full_dbname</code>.\n删除数据库 <code>$full_dbname</code> 时出错。");
    }

    unlink($state_file);
    exit;
}

$state = file_exists($state_file) ? file_get_contents($state_file) : "";
if ($text === "🗑 Delete Project" || $text === "Удалить проект" || $text === "删除项目") {
    file_put_contents($state_file, "delfile");
    sm($chat_id, "🗂 Please send the folder number to delete:\nПожалуйста, отправьте номер папки для удаления:\n请发送要删除的文件夹编号：");
    exit;
}

if ($state === "delfile" && is_numeric($text)) {
    $folder = __DIR__ . "/u/$user_id/$text";
    if (is_dir($folder)) {
        array_map("unlink", glob("$folder/*"));
        @rmdir($folder);
        sm($chat_id, "✅ Folder $text deleted.\nПапка $text удалена.\n文件夹 $text 已删除。");
    } else {
        sm($chat_id, "❌ Folder $text not found.\nПапка $text не найдена.\n文件夹 $text 未找到。");
    }
    unlink($state_file);
    exit;
}

if ($text === "🌐 Web" || $text === "Веб" || $text === "网页") {
    file_put_contents($state_file, "web2");
    sm($chat_id, "📁 Please send the web source (ZIP, HTML, or PHP):\nПожалуйста, отправьте исходный код веб-сайта (ZIP, HTML или PHP):\n请发送网页源代码（ZIP、HTML或PHP）：");
    exit;
}

if ($text === "🤖 Bot" || $text === "Бот" || $text === "机器人") {
    file_put_contents($state_file, "bot2");
    sm($chat_id, "📁 Please send the bot source (ZIP or PHP):\nПожалуйста, отправьте исходный код бота (ZIP или PHP):\n请发送机器人源代码（ZIP或PHP）：");
    exit;
}

if ($document && $state === "web2") {
    $filename = $document["file_name"];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $file_url = getFileLink($document["file_id"]);
    $folder = $upload_path . "/" . time();
    mkdir($folder, 0777, true);
    $full_path = "$folder/$filename";
    file_put_contents($full_path, file_get_contents($file_url));

    if ($ext === "zip") {
        $zip = new ZipArchive;
        if ($zip->open($full_path) === TRUE) {
            $zip->extractTo($folder);
            $zip->close();
            unlink($full_path);
        }
    }

    file_put_contents("$state_path/$user_id.folder", $folder);
    file_put_contents($state_file, "web2name");
    sm($chat_id, "📄 Please enter the start file name (e.g., index.html):\nПожалуйста, введите имя начального файла (например, index.html):\n请输入起始文件名（例如，index.html）：");
    exit;
}

if ($state === "web2name") {
    $filename = trim($text);
    $folder = file_get_contents("$state_path/$user_id.folder");

    if (!file_exists("$folder/$filename")) {
        sm($chat_id, "❌ File <b>$filename</b> not found.\nФайл <b>$filename</b> не найден.\n文件 <b>$filename</b> 未找到。");
        exit;
    }

    $link = "$DOMAIN/u/$user_id/" . basename($folder) . "/$filename";
    sm($chat_id, "✅ Web launched:\n$link\nВеб запущен:\n$

link\n网页已启动：\n$link");
    unlink($state_file);
    exit;
}

if ($document && $state === "bot2") {
    $filename = $document["

file_name"];
    $ext = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    $file_url = getFileLink($document["file_id"]);
    $folder = $upload_path . "/" . time();
    mkdir($folder, 0777, true);
    $full_path = "$folder/$filename";
    file_put_contents($full_path, file_get_contents($file_url));

    if ($ext === "zip") {
        $zip = new ZipArchive;
        if ($zip->open($full_path) === TRUE) {
            $zip->extractTo($folder);
            $zip->close();
            unlink($full_path);
        }
    }

    file_put_contents("$state_path/$user_id.folder", $folder);
    file_put_contents($state_file, "awaiting_token");
    sm($chat_id, "🔑 Please send the bot token:\nПожалуйста, отправьте токен бота:\n请发送机器人令牌：");
    exit;
}

if ($state === "awaiting_token" && preg_match("/^\d+:[\w-]{30,}$/", $text)) {
    file_put_contents("$state_path/$user_id.token", $text);
    file_put_contents($state_file, "bot2name");
    sm($chat_id, "📄 Please enter the main bot file name (e.g., bot.php):\nПожалуйста, введите имя основного файла бота (например, bot.php):\n请输入主机器人文件名（例如，bot.php）：");
    exit;
}

if ($state === "bot2name") {
    $filename = trim($text);
    $folder = file_get_contents("$state_path/$user_id.folder");
    $token_target = file_get_contents("$state_path/$user_id.token");

    if (!file_exists("$folder/$filename")) {
        sm($chat_id, "❌ File <b>$filename</b> not found.\nФайл <b>$filename</b> не найден.\n文件 <b>$filename</b> 未找到。");
        exit;
    }

    $link = "$DOMAIN/u/$user_id/" . basename($folder) . "/$filename";
    $res = file_get_contents("https://api.telegram.org/bot$token_target/setwebhook?url=" . urlencode($link));
    $r = json_decode($res, true);

    if ($r["ok"] ?? false) {
        unlink($state_file);
        sm($chat_id, "✅ Bot launched and webhook set.\n$link\nБот запущен и вебхук установлен.\n$link\n机器人已启动并设置了Webhook。\n$link");
    } else {
        sm($chat_id, "❌ Webhook error:\n" . $r["description"] . "\nОшибка вебхука:\n" . $r["description"] . "\nWebhook错误：\n" . $r["description"]);
        unlink($state_file);
    }
    exit;
}

if ($text === "🛢 Create Database" || $text === "Создать базу данных" || $text === "创建数据库") {
    file_put_contents($state_file, "dbname2");
    sm($chat_id, "📦 Please enter the database name:\nПожалуйста, введите имя базы данных:\n请输入数据库名称：");
    exit;
}

if ($state === "dbname2") {
    $dbname = preg_replace("/[^a-zA-Z0-9]/", "", $text);
    file_put_contents("$state_path/$user_id.dbname", $dbname);
    file_put_contents($state_file, "dbuser2");
    sm($chat_id, "👤 Please enter the user name:\nПожалуйста, введите имя пользователя:\n请输入用户名：");
    exit;
}

if ($state === "dbuser2") {
    $dbuser = preg_replace("/[^a-zA-Z0-9]/", "", $text);
    $dbuser = substr($dbuser, 0, 7);
    file_put_contents("$state_path/$user_id.dbuser", $dbuser);
    file_put_contents($state_file, "dbpass2");
    sm($chat_id, "🔑 Please enter the password:\nПожалуйста, введите пароль:\n请输入密码：");
    exit;
}

if ($state === "dbpass2") {
    $dbpass = $text;
    $dbname = file_get_contents("$state_path/$user_id.dbname");
    $dbuser = file_get_contents("$state_path/$user_id.dbuser");
    $full_dbname = $cpanel_user . "_" . $dbname;
    $full_dbuser = $cpanel_user . "_" . $dbuser;

    $res1 = call_cpanel_api("Mysql/create_database", "name=$full_dbname");
    $res2 = call_cpanel_api("Mysql/create_user", "name=$full_dbuser&password=" . urlencode($dbpass));
    $res3 = call_cpanel_api("Mysql/set_privileges_on_database", "user=$full_dbuser&database=$full_dbname&privileges=ALL");

    $msg = "✅ Database creation result:\nРезультат создания базы данных:\n数据库创建结果：\n";
    $msg .= $res1["status"] ? "📁 Database created\nБаза данных создана\n数据库已创建\n" : "❌ Database creation error\nОшибка создания базы данных\n数据库创建错误\n";
    $msg .= $res2["status"] ? "👤 User created\nПользователь создан\n用户已创建\n" : "❌ User creation error\nОшибка создания пользователя\n用户创建错误\n";
    $msg .= $res3["status"] ? "🔗 Connection established\nСоединение установлено\n连接已建立\n" : "❌ Connection error\nОшибка соединения\n连接错误\n";
    $msg .= "\n📃 <b>Database details:</b>\n<b>Детали базы данных:</b>\n<b>数据库详情：</b>\n";
    $msg .= "📦 Database: <code>$full_dbname</code>\nБаза данных: <code>$full_dbname</code>\n数据库: <code>$full_dbname</code>\n";
    $msg .= "👤 User: <code>$full_dbuser</code>\nПользователь: <code>$full_dbuser</code>\n用户: <code>$full_dbuser</code>\n";
    $msg .= "🔑 Password: <code>$dbpass</code>\nПароль: <code>$dbpass</code>\n密码: <code>$dbpass</code>";
    sm($chat_id, $msg);
    unlink($state_file);
    exit;
}

sm($chat_id, "Invalid command, please send /start.\nНедопустимая команда, пожалуйста, отправьте /start.\n无效命令，请发送 /start。");

?>