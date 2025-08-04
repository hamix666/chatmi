<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------
//======================= [ فایل های موردنیاز ]====================
error_reporting(0);
date_default_timezone_set('Asia/Tehran');
require_once '../assets/config.php';
require_once '../assets/class.php';
require_once '../assets/Telegram.php';
require_once '../assets/jdf.php';
require_once '../assets/values.php';
require_once '../assets/btn.php';
//=============================================================
$sql = DBconnect();
$inactive_days = $SETTING['inactive_days'] ?: 3; // تعداد روزهای غیرفعالی از تنظیمات
$time = time() - ($inactive_days * 24 * 60 * 60);
//=============================================================
$getInactiveUsers = mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.botid, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid = bots_tbl.botid WHERE users_tbl.last_seen <= $time AND users_tbl.inactive_reminder = 0");

// Debug اطلاعات
echo "زمان فعلی: " . time() . "<br>";
echo "زمان غیرفعالی: $time<br>";
echo "تعداد کاربران غیرفعال: " . mysqli_num_rows($getInactiveUsers) . "<br>";

// بررسی وضعیت کاربران
$checkUsers = mysqli_query($sql, "SELECT user_id, last_seen, inactive_reminder FROM users_tbl ORDER BY last_seen DESC LIMIT 5");
echo "<br>آخرین 5 کاربر:<br>";
while($user = mysqli_fetch_assoc($checkUsers)){
    echo "User ID: " . $user['user_id'] . " - Last Seen: " . $user['last_seen'] . " - Inactive Reminder: " . $user['inactive_reminder'] . "<br>";
}

if(mysqli_num_rows($getInactiveUsers) > 0){
	$botid = null;
	$ids = [];
	while($fetch = mysqli_fetch_assoc($getInactiveUsers)){
		if($fetch['botid'] != $botid){
			$Telegram = new \gold\Telegram($fetch['api_key']);
			$botid = $fetch['botid'];
		}
		// بررسی پیام ذخیره شده در دیتابیس
		$getMessage = mysqli_query($sql, "SELECT * FROM messages_tbl WHERE name='inactive_reminder' AND pin=1 ORDER BY id DESC LIMIT 1");
		echo "<br>ارسال پیام به کاربر: " . $fetch['user_id'] . "<br>";
		
		if(mysqli_num_rows($getMessage) > 0){
			$messageData = mysqli_fetch_assoc($getMessage);
			echo "پیام سفارشی پیدا شد<br>";
			$button = json_encode(['inline_keyboard' => [
				[['text' => "🏠 بازگشت به ربات", 'callback_data' => "back_to_bot"]]
			]]);
			
			if($messageData['type'] == 'text'){
				$result = $Telegram->SendMessage($fetch['user_id'], $messageData['text'], $button);
				echo "نتیجه ارسال: " . ($result ? "موفق" : "ناموفق") . "<br>";
			}else{
				$result = $Telegram->SendFile($fetch['user_id'], $messageData['type'], $messageData['file_id'], $messageData['caption'], $button);
				echo "نتیجه ارسال فایل: " . ($result ? "موفق" : "ناموفق") . "<br>";
			}
		}else{
			echo "پیام سفارشی پیدا نشد، استفاده از پیام پیش‌فرض<br>";
			// پیام پیش‌فرض در صورت عدم وجود پیام ذخیره شده
			$result = $Telegram->SendMessage($fetch['user_id'], $DEFAULT['message_inactive_reminder'], json_encode(['inline_keyboard' => [
				[['text' => "🏠 بازگشت به ربات", 'callback_data' => "back_to_bot"]]
			]]));
			echo "نتیجه ارسال پیام پیش‌فرض: " . ($result ? "موفق" : "ناموفق") . "<br>";
		}
		$ids[] = $fetch['user_id'];
	}
	mysqli_query($sql, "UPDATE users_tbl SET inactive_reminder = 1 WHERE user_id IN ('".implode("','", array_values($ids))."')");
}

echo "OK"; 