<?php
// فایل index.php برای دسترسی به فایل‌های cron
header('Content-Type: text/html; charset=utf-8');

if(isset($_GET['file'])) {
    $file = $_GET['file'];
    $allowed_files = ['inactive_users_reminder.php', 'transaction_reminder.php', 'send.php'];
    
    if(in_array($file, $allowed_files)) {
        include $file;
    } else {
        echo "فایل مجاز نیست!";
    }
} else {
    echo "لطفاً فایل مورد نظر را مشخص کنید:<br>";
    echo "<a href='?file=inactive_users_reminder.php'>inactive_users_reminder.php</a><br>";
    echo "<a href='?file=transaction_reminder.php'>transaction_reminder.php</a><br>";
    echo "<a href='?file=send.php'>send.php</a>";
}
?> 