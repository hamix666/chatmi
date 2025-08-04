<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------
//======================= [ فایل های موردنیاز ]====================
//error_reporting(0);
date_default_timezone_set('Asia/Tehran');
require_once '../assets/config.php';
require_once '../assets/class.php';
require_once '../assets/Telegram.php';
require_once '../assets/jdf.php';
require_once '../assets/values.php';
require_once '../assets/btn.php';
//=============================================================
$sql = DBconnect();
$search_timeout = $SETTING['search_timeout'] ?: 120; // زمان حذف جستجو از تنظیمات
$time = time() - $search_timeout;
//=============================================================
$getList = mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.command, users_tbl.botid, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid = bots_tbl.botid WHERE users_tbl.command LIKE 'connect_%' AND users_tbl.last_seen <= $time");

if(mysqli_num_rows($getList) > 0){
	$botid = null;
	$ids = [];
	while($fetch = mysqli_fetch_assoc($getList)){
		if($fetch['botid'] != $botid){
			$Telegram = new \gold\Telegram($fetch['api_key']);
			$botid = $fetch['botid'];
		}
		$Telegram->SendMessage($fetch['user_id'], $DEFAULT['message_not_found'], $button_official);
		$ids[] = $fetch['user_id'];
	}
	mysqli_query($sql, "UPDATE users_tbl SET command='none' WHERE user_id IN ('".implode("','", array_values($ids))."')");
}

echo "OK";
