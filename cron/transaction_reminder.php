<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @202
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
$time = time() - (15 * 60);
//=============================================================
$getPayments = mysqli_query($sql, "SELECT payments_tbl.id, payments_tbl.user_id, bots_tbl.api_key, users_tbl.botid FROM payments_tbl JOIN users_tbl ON payments_tbl.user_id = users_tbl.user_id JOIN bots_tbl ON users_tbl.botid = bots_tbl.botid WHERE payments_tbl.status = 'pending' AND payments_tbl.time <= $time AND payments_tbl.remind = 0");

if(mysqli_num_rows($getPayments) > 0){
	$ids = [];
	$botid = null;
	while($fetch = mysqli_fetch_assoc($getPayments)){
		if($fetch['botid'] != $botid){
			$Telegram = new \gold\Telegram($fetch['api_key']);
			$botid = $fetch['botid'];
		}
		$Telegram->SendMessage($fetch['user_id'], $DEFAULT['message_notpayed_transactions'], json_encode(['inline_keyboard' => [
			[['text' => "خرید سکه", 'callback_data' => "buy_coins"]]
		]]));
		$ids[] = $fetch['id'];
	}
	mysqli_query($sql, "UPDATE payments_tbl SET remind = 1 WHERE id IN ('".implode("','", array_values($ids))."')");
}

echo "OK";
