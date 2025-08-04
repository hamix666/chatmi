<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#====================================
//error_reporting(0);
require_once '../assets/config.php';
require_once '../assets/jdf.php';
require_once '../assets/class.php';
require_once '../assets/Telegram.php';
//----------------------------
$n = 80; // تعداد ارسال در دقیقه
$sql = DBconnect();
$time = time();
$list = mysqli_query($sql,"SELECT * FROM send_tbl WHERE start_time <= $time AND status IN ('pending','sending') LIMIT 1");
if(mysqli_num_rows($list) > 0){
	$setting = json_decode(file_get_contents("../config/setting.json"),true);
	$CHANNEL = $setting['orders_chatid']; // ایدی عددی پشتیبانی
	while($file = mysqli_fetch_assoc($list)){
		$id = $file['id'];
		$start_number = $file['start_number'];
		$type = $file['type'];
		$end_number = $start_number + $n;
		$text = $file['text'];
		$file_id = $file['file_id'];
		$caption = $file['caption'];
		$message_id = $file['message_id'];
		$sent = $file['sent'];
		$faild = $file['faild'];
		$category = $file['category'];
		$start_time = $file['start_time'];
		$admin = $from_chat_id = $file['user_id'];
		///-------------------------------------
		if($category == 'all'){
			$getall = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl WHERE botid IS NOT NULL"));
			$result = mysqli_query($sql,"SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid  WHERE user.botid IS NOT NULL LIMIT $start_number,$n");
		}
		elseif($category == 'noProfile'){
			$getall = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl WHERE profile_completed=0"));
			$result = mysqli_query($sql,"SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.profile_completed=0 AND user.botid IS NOT NULL LIMIT $start_number,$n");
		}
		elseif($category == 'noChat'){
			$getall = mysqli_num_rows(mysqli_query($sql,"SELECT u.user_id FROM users_tbl u LEFT JOIN chat_history c ON u.user_id = c.user_id OR u.user_id = c.target WHERE c.user_id IS NULL AND c.target IS NULL AND u.botid IS NOT NULL"));
			$result = mysqli_query($sql,"SELECT u.user_id, u.botid, bots.api_key FROM users_tbl u LEFT JOIN chat_history c ON u.user_id = c.user_id OR u.user_id = c.target INNER JOIN bots_tbl AS bots ON u.botid = bots.botid WHERE c.user_id IS NULL AND c.target IS NULL AND u.botid IS NOT NULL LIMIT $start_number,$n");
		}
		elseif($category == 'refral'){
			$getall = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl WHERE refral_bot = 1"));
			$result = mysqli_query($sql,"SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid  WHERE user.refral_bot = 1 LIMIT $start_number,$n");
			$Telegram = new \gold\Telegram($REFRAL_API_KEY);
		}
		
		if($end_number > $getall) $end_number = $getall;
		$az = ['USER_ID','FIRST_NAME','LAST_NAME','USERNAME'];
		if($type == 'text') $string = $text; else $string = $caption;
		$foundNames = [];
		foreach ($az as $name) {
			if (strpos($string, $name) !== false) {
				$foundNames[] = $name;
			}
		}
		$botid = null;
		while( $row = mysqli_fetch_assoc($result)){
			$user_id = $row['user_id'];
			if($category != 'refral' and $row['botid'] != $botid){
				$Telegram = new \gold\Telegram($row['api_key']);
				$botid = $row['botid'];
			}
			if(count($foundNames) > 0 and $CHANNEL != null){
				$userInfo = $Telegram->getUserInfo($user_id,$CHANNEL);
				$be = [$user_id,$userInfo->first_name,$userInfo->last_name,'@'.$userInfo->username,$row['joinTime'],$row['phone']];
				$text = str_replace($az,$be,$text);
				$caption = str_replace($az,$be,$caption);
			}
			if($type == 'text') $s = $Telegram->SendMessage($user_id, $text);
			elseif($type == 'forward') $s = $Telegram->ForwardMessage($user_id,$from_chat_id,$message_id);
			else $s = $Telegram->SendFile($user_id,"$type",$file_id, $caption);
			if($s->ok == true) $sent++; else $faild++;
		}
		//--------------------------------
		if($end_number >= $getall){
			mysqli_query($sql,"UPDATE send_tbl SET status='done', sent=$sent, faild=$faild, end_time=$time WHERE id=$id");
			$send_time = time_difference($time, $start_time);
			$members = $sent + $faild;
			$getAdmin = mysqli_fetch_assoc(mysqli_query($sql, "SELECT users_tbl.user_id, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE users_tbl.user_id='$admin'"));
			$Telegram = new \gold\Telegram($getAdmin['api_key']);
			$Telegram->SendMessage($admin,"✔️ ارسال پیام همگانی تنظیم شده با شماره $id به اتمام رسید.
			
🔄 کل ارسال: <b>$members</b>
✅ ارسال موفق: $sent
🔴 ارسال ناموفق: $faild
⏰ مدت ارسال: $send_time");
		}else{
			mysqli_query($sql,"UPDATE send_tbl SET start_number=$end_number, status='sending', sent=$sent, faild=$faild WHERE id=$id");
		}
	}
}
echo 'OK';
?>