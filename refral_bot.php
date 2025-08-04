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
require_once 'assets/config.php';
require_once 'assets/class.php';
require_once 'assets/Telegram.php';
require_once 'assets/Zarinpal.php';
require_once 'assets/jdf.php';
require_once 'assets/values.php';
require_once 'assets/btn.php';
//================= [متغیرهای لازم] ==================
$update = json_decode(file_get_contents('php://input'));
if($update->message){
	$chat_shared = $update->message->chat_shared;
	$users_shared = $update->message->users_shared;
	$text = $update->message->text;
	$caption = $update->message->caption;
	$message_id = $update->message->message_id;
	$chat_type = $update->message->chat->type;
	$photo = $update->message->photo;
	$video = $update->message->video;
	$voice = $update->message->voice;
	$audio = $update->message->audio;
	$sticker = $update->message->sticker;
	$location = $update->message->location;
	$video_note = $update->message->video_note;
	$animation = $update->message->animation;
	$document = $update->message->document;
	$contact = $update->message->contact;
	$chat_id = $update->message->chat->id;
	$from = $update->message->from;
	$from_id = $update->message->from->id;
	$last_name = $update->message->from->last_name;
	$first_name = $update->message->from->first_name;
	$username = $update->message->from->username;
	$forward_from = $update->message->forward_from;
	$forward_from_chat = $update->message->forward_from_chat;
	$reply_to_message = $update->message->reply_to_message;
}
elseif($update->callback_query){
	$chat_id = $update->callback_query->message->chat->id;
	$reply_markup = $update->callback_query->message->reply_markup;
	$text = $update->callback_query->message->text;
	$chat_type = $update->callback_query->message->chat->type;
	$from = $update->callback_query->from;
	$from_id = $update->callback_query->from->id;
	$first_name = $update->callback_query->from->first_name;
	$last_name = $update->callback_query->from->last_name;
	$username = $update->callback_query->from->username;
	$data = $update->callback_query->data;
	$callback_id = $update->callback_query->id;
	$message_id = $update->callback_query->message->message_id;
	$reply_message_id = $update->callback_query->message->reply_to_message->message_id;
}
//===================== [ادامه متغیرها] ====================
$BOTID = $REFRAL_BOTID;
$API_KEY = $REFRAL_API_KEY;
$button_official = $button_official_refral;
$bot_user_id = explode(':', $API_KEY)[0];
$time = time();
$sql = DBconnect();
$ADMINS = ADMINS();
$CONFIG = json_decode(file_get_contents("config/config.json"), true);
$SETTING = json_decode(file_get_contents("config/setting.json"), true);
$getuser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$from_id"));
$command = $getuser['command2'];
//===================== [شروع کد ها] ============================
if(!in_array($chat_type, ['private','sender']) and !in_array($from_id, $ADMINS)) return;
if(!$getuser){
	$DEFAULT_BALANCE = $SETTING['defaultl_balance'] ?: 50;
	do {
		$refralCode = RandomString(5);
	} while (mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE refralCode='$refralCode'")) > 0);
	mysqli_query($sql, "INSERT INTO users_tbl (user_id, balance, time, last_seen, refralCode, username, refral_bot) VALUES ($from_id, $DEFAULT_BALANCE, $time, $time, '$refralCode', '$username', 1)");
}
if($data == "0"){
    AnswerCallbackquery($callback_id,"این دکمه برای نمایش اطلاعات است", true);
    return;
}
elseif($CONFIG['bot_status'] == '0' and !in_array($from_id,$ADMINS)){
	SendMessageByName($chat_id,'bot_off',$DEFAULT['message_bot_off'],null,$message_id);
	return;
}
elseif($getuser['block'] == "1" and !in_array($from_id,$ADMINS)){
	SendMessageByName($chat_id,'user_block',$DEFAULT['message_user_block'],$button_remove,$message_id);
	return;
}
elseif($data == 'del'){
	DeleteMessage($chat_id, $message_id);
}
//=============== [بررسی درخواست های برداشت] ====================
elseif(preg_match('/^rejWithd+\-+[0-9]+/',$data) and in_array($from_id,$ADMINS)){
	$id = str_replace('rejWithd-','',$data);
	$getWithdrawal = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM withdrawal_tbl WHERE id=$id"));
	$user_id = $getWithdrawal['user_id'];
	$amount = $getWithdrawal['amount'];
	$bank_card = $getWithdrawal['bank_card'];
	mysqli_query($sql,"UPDATE withdrawal_tbl SET status='rejected' WHERE id=$id");
	mysqli_query($sql,"UPDATE users_tbl SET balance_refral=balance_refral+$amount WHERE user_id=$user_id");
	SendMessageByName($user_id,'rejWithd', $DEFAULT['message_rejWithd'],null,null,['AMOUNT' => "<b>$amount</b>", 'CARD' => "<code>$bank_card</code>"]);
	editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => [
	[['text' => "ثبت علت رد درخواست", 'url' => "t.me/$REFRAL_BOTID?start=$data"]],
	]]));
	AnswerCallbackquery($callback_id,"درخواست رد شد", true);
}
elseif(preg_match('/^accWithd+\-+[0-9]+/',$data) and in_array($from_id,$ADMINS)){
	$id = str_replace('accWithd-','',$data);
	$getWithdrawal = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM withdrawal_tbl WHERE id=$id"));
	$user_id = $getWithdrawal['user_id'];
	$amount = $getWithdrawal['amount'];
	$bank_card = $getWithdrawal['bank_card'];
	mysqli_query($sql,"UPDATE withdrawal_tbl SET status='accepted' WHERE id=$id");
	SendMessageByName($user_id,'accWithd', $DEFAULT['message_accWithd'],null,null,['AMOUNT' => "<b>$amount</b>", 'CARD' => "<code>$bank_card</code>"]);
	editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => [
	[['text' => "ثبت تصویر رسید واریز", 'url' => "t.me/$REFRAL_BOTID?start=$data"]],
	]]));
	AnswerCallbackquery($callback_id,"درخواست تایید شد", true);
}
elseif(preg_match('/^\/start+\s+accWithd+\-+[0-9]+/',$text) and in_array($from_id,$ADMINS)){
	$data = str_replace('/start ','',$text);
	setCommand2($data);
	SendMessage($chat_id,"👈 تصویر رسید واریزی را ارسال کنید:",$button_back);
}
elseif(preg_match('/^\/start+\s+rejWithd+\-+[0-9]+/',$text) and in_array($from_id,$ADMINS)){
	$data = str_replace('/start ','',$text);
	setCommand2($data);
	SendMessage($chat_id,"👈 علت رد درخواست را ارسال کنید:",$button_back);
}
//=========================[استارت]=========================
elseif(preg_match('/^\/[Ss][Tt][Aa][Rr][Tt]$/',$text) ){
	if(!$getuser){
		SendMessageByName($chat_id,'first_start',$DEFAULT['message_first_start_refral'],$button_official, $message_id ,['NAME' => $first_name]);
	}
	else
	{
		SendMessageByName($chat_id,'start',$DEFAULT['message_start_refral'],$button_official);
		setCommand2();
	}
	//setMyCommands($from_id, json_encode($botCommands));
}
//================== [عضویت اجباری] =========================
elseif($data == 'check_forcejoin'){
	$checkJoin = checkJoin2($from_id, "check");
	// Filter out Instagram links and check button to only check Telegram channels
	$telegram_channels = array_filter($checkJoin, function($item) {
		return !strpos($item[0]['text'], '(اینستاگرام)') && $item[0]['callback_data'] !== 'check_forcejoin';
	});
	
	// Count only actual Telegram channels (excluding Instagram links and check button)
	$actual_channels = 0;
	foreach($checkJoin as $item) {
		if(!strpos($item[0]['text'], '(اینستاگرام)') && $item[0]['callback_data'] !== 'check_forcejoin') {
			$actual_channels++;
		}
	}
	
	if($actual_channels > 0){
		// Update joined status to 0 if user left channels
		mysqli_query($sql, "UPDATE users_tbl SET joined=0 WHERE user_id=$from_id");
		AnswerCallbackquery($callback_id, "⚠️ خطا !
		
هنوز عضو کانال ها نشده اید", true);
	}
	else
	{	
		DeleteMessage($chat_id, $message_id);
		SendMessageByName($chat_id, 'confirm_forcejoin', $DEFAULT['message_confirm_forcejoin'], $button_official);
		mysqli_query($sql, "UPDATE users_tbl SET last_check_join2=$time, joined=1 WHERE user_id=$from_id");
	}
}
elseif(($time - $getuser['last_check_join2']) >= (60 * $DEFAULT['forcejoin_check_time'] ?: 2)){
	$checkJoin = checkJoin2($from_id, "check");
	// Count only actual Telegram channels (excluding Instagram links and check button)
	$actual_channels = 0;
	foreach($checkJoin as $item) {
		if(!strpos($item[0]['text'], '(اینستاگرام)') && $item[0]['callback_data'] !== 'check_forcejoin') {
			$actual_channels++;
		}
	}
	
	if($actual_channels > 0){
		SendMessageByName($chat_id, 'forcejoin', $DEFAULT['message_forcejoin'], json_encode(['inline_keyboard' => $checkJoin]), $message_id);
	}
}
// بازگشت - منو اصلی
elseif($text == $DEFAULT['btn_back']){
	SendMessageByName($chat_id, "back", $DEFAULT['message_back'], $button_official, $message_id);
	setCommand2();
}
//====================== [ دکمه های ثابت ] ===========================
// لغو
elseif($data == 'home'){
	DeleteMessage($chat_id, $message_id);
	SendMessageByName($chat_id,'start',$DEFAULT['message_start_refral'],$button_official);
	setCommand2();
}
// راهنما
elseif($text == $DEFAULT['btn_refral_guide'] || $text == '/help'){
	SendMessageByName($chat_id, 'guide_refral', $DEFAULT['message_guide_refral'], $button_official, $message_id);
}
// بنر
elseif($text == $DEFAULT['btn_refral_baner'] || $text == '/link' || $data == 'refral'){
	$getbot = mysqli_fetch_assoc(mysqli_query($sql, "SELECT botid FROM bots_tbl LIMIT 1"));
	$INVITE_LINK = "http://t.me/". $getbot['botid'] ."?start=ref_". $getuser['refralCode'];
	SendMessageByName($chat_id, 'refral_baner', $DEFAULT['message_refral_baner'], null, $message_id, ['INVITE_LINK' => $INVITE_LINK, 'INVITES' => $getuser['invites_refral'] ]);
}
// مشاهده رسید برداشت
elseif(preg_match('/^\/recid\_([0-9]+)$/',$text, $match)){
	$id = $match[1];
	$getWithd = mysqli_query($sql, "SELECT * FROM withdrawal_tbl WHERE id=$id");
	if(mysqli_num_rows($getWithd) > 0){
		$fetch = mysqli_fetch_assoc($getWithd);
		if($fetch['user_id'] == $chat_id or in_array($from_id, $ADMINS)){
			if($fetch['recid_type'] == 'text') SendMessage($chat_id, $fetch['recid_file'], null, $message_id);
			else SendFile($chat_id, "photo", $fetch['recid_file']);
		}
	}
}
// فعال و غیرفعال اطلاع رسانی
elseif(preg_match('/^\/(nr|nrp)\_(off|on)$/', $text, $match)){
	$column = $match[1];
	$status = $match[2];
	$column_ = str_replace(['nrp','nr'],['new_commission_alarm','new_subset_alarm'], $column);
	$status = str_replace(['off','on'], [0,1], $status);
	if($getuser[$column_] == 1) $getuser[$column_] = 0; else $getuser[$column_] = 1;
	mysqli_query($sql, "UPDATE users_tbl SET `$column_` = $status WHERE user_id=$from_id");
	$new_commission_alarm = str_replace([0,1],['🔕 غیرفعال','🔔 فعال'], $getuser['new_commission_alarm']);
	$new_commission_alarm_ = str_replace([0,1],['فعال کردن','غیرفعال کردن'], $getuser['new_commission_alarm']);
	$new_commission_alarm__ = str_replace([0,1],['on','off'], $getuser['new_commission_alarm']);
	$new_subset_alarm = str_replace([0,1],['🔕 غیرفعال','🔔 فعال'], $getuser['new_subset_alarm']);
	$new_subset_alarm_ = str_replace([0,1],['فعال کردن','غیرفعال کردن'], $getuser['new_subset_alarm']);
	$new_subset_alarm__ = str_replace([0,1],['on','off'], $getuser['new_subset_alarm']);
	SendMessage($chat_id, "▪️ اطلاع رسانی معرفی جدید :  $new_subset_alarm
 ➖ $new_subset_alarm_ /nr_$new_subset_alarm__

▫️ اطلاع رسانی دریافت پورسانت : $new_commission_alarm
 ➖ $new_commission_alarm_ /nrp_$new_commission_alarm__

💡 اطلاع رسانی دریافت پورسانت هنگام تکمیل پروفایل کاربر و یا جوین شدن و اطلاع رسانی معرفی جدید هنگام ورود کاربر به ربات است.");
}
elseif($text == $DEFAULT['btn_refral_notify'] || $text == '/notify'){
	$new_commission_alarm = str_replace([0,1],['🔕 غیرفعال','🔔 فعال'], $getuser['new_commission_alarm']);
	$new_commission_alarm_ = str_replace([0,1],['فعال کردن','غیرفعال کردن'], $getuser['new_commission_alarm']);
	$new_commission_alarm__ = str_replace([0,1],['on','off'], $getuser['new_commission_alarm']);
	$new_subset_alarm = str_replace([0,1],['🔕 غیرفعال','🔔 فعال'], $getuser['new_subset_alarm']);
	$new_subset_alarm_ = str_replace([0,1],['فعال کردن','غیرفعال کردن'], $getuser['new_subset_alarm']);
	$new_subset_alarm__ = str_replace([0,1],['on','off'], $getuser['new_subset_alarm']);
	SendMessage($chat_id, "▪️ اطلاع رسانی معرفی جدید :  $new_subset_alarm
 ➖ $new_subset_alarm_ /nr_$new_subset_alarm__

▫️ اطلاع رسانی دریافت پورسانت : $new_commission_alarm
 ➖ $new_commission_alarm_ /nrp_$new_commission_alarm__

💡 اطلاع رسانی دریافت پورسانت هنگام تکمیل پروفایل کاربر و یا جوین شدن و اطلاع رسانی معرفی جدید هنگام ورود کاربر به ربات است.");
}
// موجودی
elseif($text == $DEFAULT['btn_refral_balance'] || $text == '/balance'){
	$balance_refral = number_format($getuser['balance_refral']);
	SendMessage($chat_id, "موجودی شما: $balance_refral تومان", $button_official, $message_id);
}
// اطلاعات بانکی
elseif($text == $DEFAULT['btn_refral_bank'] || $text == '/bank'){
	SendMessage($chat_id, "💳 اطلاعات کارت بانکی شما به شرح زیر ثبت شده است:

💳 شماره کارت: {$getuser['bank_card']}
💳 شماره شبا: {$getuser['bank_shaba']}
🏦 بانک: {$getuser['bank_name']}
👤 بنام: {$getuser['bank_owner']}
 〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️
 برای ویرایش روی گذینه ویرایش اطلاعات کلیک کنید.

<code> نکته: درصورتی که میخواهید کارمزد انتقال وجه از مبلغ درخواست واریز کسر نشود شماره شبا کارت/حسابتان را ثبت کنید.</code>", json_encode(['inline_keyboard' => [
	[['text' => "ویرایش اطلاعات", 'callback_data' => "editBank"]]
	]]));
}
elseif($data == 'editBank'){
	editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => [
	[
		['text' => "شماره کارت", 'callback_data' => "editBank_card"],
		['text' => "شماره شبا", 'callback_data' => "editBank_shaba"],
	],
	[
		['text' => "نام بانک", 'callback_data' => "editBank_name"],
		['text' => "نام صاحب حساب", 'callback_data' => "editBank_owner"],
	]
	]]));
}
elseif(preg_match('/^editBank_(.*)/',$data, $match)){
	$field = $match[1];
	switch($field){
		case 'card':
		$message = "شماره کارت جدید را ارسال کنید";
		break;
		case 'shaba':
		$message = "شماره 24 رقمی شبا را بدون IR و فاصله ای ارسال کنید.";
		break;
		case 'owner':
		$message = "نام صاحب کارت را ارسال کنید";
		break;
		case 'name':
		$message = "نام بانک را ارسال کنید";
		break;
	}
	SendMessage($chat_id, $message, $button_back);
	setCommand2($data);
}
// ویرایش نام بانک
elseif($command == 'editBank_name'){
	if($text and mb_strlen($text) >= 3 and mb_strlen($text) <= 50){
		$value = mysqli_real_escape_string($sql, $text);
		mysqli_query($sql, "UPDATE users_tbl SET bank_name='$value', command2='none' WHERE user_id=$from_id");
		SendMessage($chat_id, "نام بانک ثبت شد✅", $button_official, $message_id);
	}
	else
	{
		SendMessage($chat_id, "⚠️ خطا! مقدار وارد شده مجاز نمیباشد.");
	}
}
// ویرایش نام صاحب حساب
elseif($command == 'editBank_owner'){
	if($text and mb_strlen($text) >= 3 and mb_strlen($text) <= 50){
		$value = mysqli_real_escape_string($sql, $text);
		mysqli_query($sql, "UPDATE users_tbl SET bank_owner='$value', command2='none' WHERE user_id=$from_id");
		SendMessage($chat_id, "نام صاحب کارت ثبت شد✅", $button_official, $message_id);
	}
	else
	{
		SendMessage($chat_id, "⚠️ خطا! مقدار وارد شده مجاز نمیباشد.");
	}
}
// ویرایش شماره کارت
elseif($command == 'editBank_card'){
	if($text and bankCardCheck($text)){
		$value = mysqli_real_escape_string($sql, $text);
		mysqli_query($sql, "UPDATE users_tbl SET bank_card='$value', command2='none' WHERE user_id=$from_id");
		SendMessage($chat_id, "شماره کارت ثبت شد✅", $button_official, $message_id);
	}
	else
	{
		SendMessage($chat_id, "⚠️ خطا! شماره کارت وارد شده صحیح نیست.", $button_back, $message_id);
	}
}
// ویرایش شماره شبا
elseif($command == 'editBank_shaba'){
	$text = str_replace(["I","R","i","r"],"",$text);
	if(is_numeric($text) and strlen($text) == 24){
		$value = mysqli_real_escape_string($sql, $text);
		mysqli_query($sql, "UPDATE users_tbl SET bank_shaba='$value', command2='none' WHERE user_id=$from_id");
		SendMessage($chat_id, "شماره شبا ثبت شد✅", $button_official, $message_id);
	}
	else
	{
		SendMessage($chat_id, "⚠️ خطا! شماره شبا وارد شده صحیح نیست.", $button_back, $message_id);
	}
}
// تسویه حساب
elseif($text == $DEFAULT['btn_refral_withdrawal'] || $text == '/withdrawal'){
	$getlist = mysqli_query($sql, "SELECT * FROM withdrawal_tbl WHERE user_id=$from_id ORDER BY id DESC LIMIT 10");
	if(mysqli_num_rows($getlist) > 0){
		$txt = "";
		while($fetch = mysqli_fetch_assoc($getlist)){
			$amount = number_format($fetch['amount']);
			$date = jdate('Y/m/d - H:i', $fetch['time']);
			$status = str_replace(['pending','rejected','accepted', 'done'], ['در حال بررسی', 'تایید نشده', 'ارسال به بانک', 'واریز شده'], $fetch['status']);
			$txt .= "\n💰 مبلغ: $amount تومان
💳 شماره کارت: {$fetch['bank_card']}
🏷 شماره شبا: IR{$fetch['bank_shaba']}
🏦 نام بانک: {$fetch['bank_name']}
👤 نام صاحب حساب: {$fetch['bank_owner']}
📆 زمان درخواست: $date
♻️ وضعیت: <b>$status</b>";
			if($fetch['status'] == 'rejected' and $fetch['recid_file'] != null){
				$txt .= "\n💬 علت: {$fetch['recid_file']}";
			}
			if($fetch['status'] == 'done' and $fetch['recid_file'] != null){
				$txt .= "\n💬 مشاهده رسید : /recid_{$fetch['id']}";
			}
			$txt .= "\n➖➖➖➖➖";
		}
	} else $txt = "<code>لیست خالی است !</code>";
	SendMessage($chat_id, "📃 لیست 10 تسویه حساب آخر شما:\n$txt", $button_withdrawal_refral, $message_id);
}
elseif($text == $DEFAULT['btn_refral_new_withdrawal']){
	if($getuser['bank_card'] == null){
		SendMessage($chat_id, "⚠️ خطا:
برای ثبت درخواست واریز موجودی باید شماره کارتتان از منوی اصلی گذینه شماره کارت ثبت کنید!", $button_official, $message_id);
	}
	elseif($CONFIG['withdrawal'] == 0){
		SendMessage($chat_id, "⚠️ در حال حاضر امکان برداشت وجه وجود ندارد.", $button_withdrawal_refral, $message_id);
	}
	else
	{
		$min_withdrawal = $SETTING['min_withdrawal'] ?: 500000;
		SendMessage($chat_id, "مبلغ درخواستی را بصورت عدد لاتین به تومان، ارسال کنید.

حداقل موجودی برای تسویه حساب $min_withdrawal هزار تومن می باشد
مثال : $min_withdrawal

💡 توجه: درصورتی که شماره شبا ثبت نکرده باشید مبلغ ۶۰۰ تومان برای کارمزد کارت به کارت از موجودی درخواستی شما کسر میشود.", $button_back);
		setCommand2("withdrawal");
	}
}
elseif($command == 'withdrawal'){
	$min_withdrawal = $SETTING['min_withdrawal'] ?: 500000;
	if(is_numeric($text)){
		if($text >= $min_withdrawal){
			if($text <= $getuser['balance_refral']){
				$amount = number_format($text);
				SendMessage($chat_id, "💰 مبلغ: $amount تومان
💳 شماره کارت: {$getuser['bank_card']}

➖➖➖➖➖➖➖
✅ تایید میکنید؟", $button_withdrawal_confirm);
				setCommand2("withdrawal_$text");
			}
			else
			{
				SendMessage($chat_id, "⚠️  خطا : مبلع درخواستی بیشتر از موجودی شما است", $button_back, $message_id);
			}
		}
		else
		{
			SendMessage($chat_id, "⚠خطا : حداقل مبلغ درخواست تسویه $min_withdrawal هزارتومان است.

مبلغ درخواستی را بصورت عدد به تومان، ارسال کنید ؟

 مثال : $min_withdrawal", $button_back, $message_id);
		}
	}
	else
	{
		SendMessage($chat_id, "⚠️  خطا : مبلغ دخواستی حتما باید بصورت عدد لاتین  باشد .
۳۳۳۳۳۳
مبلغ درخواستی را بصورت عدد به تومان، ارسال کنید ؟
 مثال : $min_withdrawal", $button_back, $message_id);
	}
}
elseif(preg_match('/^withdrawal\_(.*)/', $command, $match)){
	$amount = $match[1];
	$amount_ = number_format($amount);
	if($text == $DEFAULT['btn_refral_confirm']){
		mysqli_query($sql, "UPDATE users_tbl SET command2='none', balance_refral=balance_refral-$amount WHERE user_id=$from_id");
		SendMessageByName($chat_id, "confirm_withdrawal", $DEFAULT['message_confirm_withdrawal'], $button_official);
		$bank_card = $getuser['bank_card'];
		$bank_shaba = $getuser['bank_shaba'] ?: '';
		$bank_name = $getuser['bank_name'] ?: '';
		$bank_owner = $getuser['bank_owner'] ?: '';
		mysqli_query($sql, "INSERT INTO withdrawal_tbl (user_id, time, amount, bank_card, bank_owner, bank_shaba, bank_name) VALUES ($from_id, $time, $amount, '$bank_card', '$bank_owner', '$bank_shaba', '$bank_name')");
		$id = mysqli_insert_id($sql);
		SendMessage($SETTING['withdrawal_chatid'] ?? $ADMIN, "#درخواست_برداشت

🆔 شناسه: <code>$from_id</code>
💰 مبلغ: $amount_ تومان
💳 شماره کارت: <code>$bank_card</code>
🏷 شماره شبا: IR<code>$bank_shaba</code>
🏦 نام بانک: $bank_name
👤 نام صاحب حساب: <code>$bank_owner</code>", json_encode(['inline_keyboard' => [
			[
			    ['text' => "❌ رد درخواست", 'callback_data' => "rejWithd-$id"],
			    ['text' => "تایید درخواست ✅", 'callback_data' => "accWithd-$id"]
			]
		]]));
		//SendMessage($chat_id, json_encode($s));
	}
	else
	{
		SendMessage($chat_id, "💰 مبلغ: $amount_ تومان
💳 شماره کارت: {$getuser['bank_card']}

➖➖➖➖➖➖➖
✅ تایید میکنید؟", $button_withdrawal_confirm);
	}
	return;
}
// آمار کاربران
elseif($text == $DEFAULT['btn_refral_amar']){
	// کسانی که استارت زدند
	$getlist = mysqli_query($sql, "SELECT name, time FROM users_tbl WHERE inviter_refral=$from_id ORDER BY time DESC LIMIT 5");
	$count_start = mysqli_num_rows($getlist);
	if($count_start > 0){
		$txt_start = "";
		while($fetch = mysqli_fetch_assoc($getlist)){
		    $name = $fetch['name'] ?: "❓";
			$date = jdate('Y/m/d - H:i', $fetch['time']);
			$txt_start .= "\n\n▫ $name
⏳ $date";
		}
	} else $txt_start = "\n";
	// کسانی که عضو کانال شدند
	$getlist = mysqli_query($sql, "SELECT name, time FROM users_tbl WHERE inviter_refral=$from_id AND joined=1 ORDER BY time DESC LIMIT 5");
	$count_joined = mysqli_num_rows($getlist);
	if($count_joined > 0){
		$txt_joined = "";
		while($fetch = mysqli_fetch_assoc($getlist)){
		    $name = $fetch['name'] ?: "❓";
			$date = jdate('Y/m/d - H:i', $fetch['time']);
			$txt_joined .= "\n\n▫ $name
⏳ $date";
		}
	} else $txt_joined = "\n";
	// کسانی که پروفایل کامل کردند
	$getlist = mysqli_query($sql, "SELECT name, time FROM users_tbl WHERE inviter_refral=$from_id AND profile_completed=1 ORDER BY time DESC LIMIT 5");
	$count_profile_completed = mysqli_num_rows($getlist);
	if($count_profile_completed > 0){
		$txt_profile_completed = "";
		while($fetch = mysqli_fetch_assoc($getlist)){
		    $name = $fetch['name'] ?: "❓";
			$date = jdate('Y/m/d - H:i', $fetch['time']);
			$txt_profile_completed .= "\n\n▫ $name
⏳ $date";
		}
	} else $txt_profile_completed = "\n";
	
	// کل درامد واریزشده
	$getIncome = mysqli_fetch_assoc(mysqli_query($sql, "SELECT SUM(amount) AS income FROM withdrawal_tbl WHERE user_id=$from_id AND status='done'"));
	$income = $getIncome['income'] ?: 0;
	$income_ = number_format($income);
	// کسانی که پرداخت داشتند
	$count_users_payed = mysqli_num_rows(mysqli_query($sql, "SELECT user.user_id FROM users_tbl AS user INNER JOIN payments_tbl AS pay ON user.user_id = pay.user_id WHERE user.inviter_refral=$from_id AND pay.status='done'"));
	// کل زیرمجموعه
	$invites_refral = $getuser['invites_refral'];
	
	SendMessage($chat_id, "🔻 آمار 5 کاربر اخیر که START زده اند : $txt_start
	
🔻 آمار 5 کاربر اخیر که پروفایل تکمیل کرده اند: $txt_profile_completed

🔻 آمار 5 کاربر اخیر که عضو کانال شده اند: $txt_joined


⚠️ درصورتی که کاربری قبل از معرفی شما در ربات عضو باشد، به شما امتیازی تعلق نخواهد گرفت.

شما تاکنون $invites_refral نفر معرفی کرده اید که $count_joined نفر از آنها جوین شده اند و $count_profile_completed پروفایل خود را تکمیل کردند و تعداد $count_users_payed نفر سکه خریداری کردند .

 که از مجموع کاربران دعوت شده  $income_ تومن درامد داشته اید که به حساب شما واریز شده است");
}
//========================== [بررسی درخواست های برداشت] ===========================
elseif(preg_match('/^accWithd+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
	$id = str_replace('accWithd-','',$command);
	if($photo){
		$getWithdrawal = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM withdrawal_tbl WHERE id=$id"));
		$user_id = $getWithdrawal['user_id'];
		$file_id = $photo[count($photo)-1]->file_id;
		mysqli_query($sql,"UPDATE withdrawal_tbl SET recid_file='$file_id', recid_type='photo', status='done' WHERE id=$id");
		setCommand2();
		SendFile($user_id,'photo',$file_id,"رسید درخواست برداشت وجه");
		SendMessage($chat_id,"✅ ثبت شد",$button_official);
	}
	elseif($text){
		$getWithdrawal = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM withdrawal_tbl WHERE id=$id"));
		$user_id = $getWithdrawal['user_id'];
		$txt = mysqli_real_escape_string($sql, $text);
		mysqli_query($sql,"UPDATE withdrawal_tbl SET recid_file='$txt', recid_type='text', status='done' WHERE id=$id");
		setCommand2();
		SendMessage($user_id,"رسید درخواست برداشت وجه:\n\n<code>$text</code>");
		SendMessage($chat_id,"✅ ثبت شد",$button_official);
	}
	else{
		SendMessage($chat_id,"❗️ فقط تصویر یا متن ثبت میشود",$button_back);
	}
}
elseif(preg_match('/^rejWithd+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
	$id = str_replace('rejWithd-','',$command);
	if(mb_strlen($text) > 3 and mb_strlen($text) <= 100){
		$description = mysqli_real_escape_string($sql,$text);
		mysqli_query($sql,"UPDATE withdrawal_tbl SET recid_file='$description', recid_type='text' WHERE id=$id");
		setCommand2();
		SendMessage($chat_id,"✅ ثبت شد",$button_official);
	}else{
		SendMessage($chat_id,"❗️ فقط متن ثبت میشود حداقل 4 و حداکثر 100 کاراکتر",$button_back);
	}
}
// =================== [پیام غیره] ========================
else
{
	SendMessageByName($chat_id, "other", $DEFAULT['message_other'], $button_official, $message_id);
}


if($getuser['refral_bot'] != 1){
	mysqli_query($sql, "UPDATE users_tbl SET refral_bot=1 WHERE user_id=$from_id");
}