<?php
	# Source by A
	# About Me: https://zil.ink/gold
	# Tg Pv: @Gold
	# Tg Ch: @
	# Copy & Rights @2024
	#-----------------------------
	//======================= [ فایل های موردنیاز ]====================
	date_default_timezone_set('Asia/Tehran');
	require_once '../../assets/config.php';
	require_once '../../assets/class.php';
	require_once '../../assets/Telegram.php';
	require_once '../../assets/Zarinpal.php';
	require_once '../../assets/jdf.php';
	require_once '../../assets/values.php';
	require_once '../../assets/btn.php';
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
	elseif($update->inline_query){
		$inline_query_id = $update->inline_query->id;
		$inline_query = $update->inline_query->query;
		$inline_query_offset = $update->inline_query->offset;
		$chat_type = $update->inline_query->chat_type;
		$from = $update->inline_query->from;
		$from_id = $update->inline_query->from->id;
		$last_name = $update->inline_query->from->last_name;
		$first_name = $update->inline_query->from->first_name;
		$username = $update->inline_query->from->username;
	}
	//===================== [ادامه متغیرها] ====================
	$default_profile_address = "../../config/profile.jpg"; // ادرس فایل پروفایل
	$BOTID = file_get_contents("botid.txt");
	$sql = DBconnect();
	$getBot = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM bots_tbl WHERE botid='$BOTID'"));
	$API_KEY = $getBot['api_key'];
	$bot_user_id = explode(':', $API_KEY)[0];
	$ADMINS = ADMINS();
	$CONFIG = json_decode(file_get_contents("../../config/config.json"), true);
	$SETTING = json_decode(file_get_contents("../../config/setting.json"), true);
	if(in_array($chat_id, $ADMINS)) $main_menu[] = [['text' => "🔐 پنل مدیریت"]];
	$button_official = json_encode(['keyboard' => $main_menu, 'resize_keyboard' => true]);
	$time = time();
	$getuser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$from_id"));
	$command = $getuser['command'];
	// Debug: Log command value
	if($photo) {
		error_log("Photo received - Command: '$command', User ID: $from_id, Photo count: " . count($photo));
		// Test regex pattern
		$test_pattern = '/^(set|edit)Profile/';
		$test_match = preg_match($test_pattern, $command, $test_matches);
		error_log("Regex test - Pattern: '$test_pattern', Command: '$command', Match: " . ($test_match ? "true" : "false"));
	}
	//===================== [شروع کد ها] ============================
	if(!in_array($chat_type, ['private','sender']) and !in_array($chat_id, $ADMINS)) return;
	if(!$getuser){
		$DEFAULT_BALANCE = $SETTING['defaultl_balance'] ?: 50;
		do {
			$refralCode = RandomString(5);
		} while (mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE refralCode='$refralCode'")) > 0);
		mysqli_query($sql, "INSERT INTO users_tbl (user_id, botid, balance, time, last_seen, refralCode, username) VALUES ($from_id, '$BOTID', $DEFAULT_BALANCE, $time, $time, '$refralCode', '$username')");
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
	elseif($data == 'cancel'){
		DeleteMessage($chat_id, $message_id);
		setCommand();
	}
	//=========================[استارت]=========================
	elseif(preg_match('/^\/[Ss][Tt][Aa][Rr][Tt](?:(?:\s(inv|ref|sc)_([a-zA-Z0-9]{5})))?$/',$text, $match) and $getuser['inchat'] == null){
		$ref_type = $match[1];
		$inviter_refralCode = $match[2];
		
		// اگر لینک ناشناس بود، مستقیماً به بخش ارسال پیام ناشناس هدایت می‌کنیم
		if($ref_type == 'sc'){
			SendMessage($chat_id, "پیام ناشناس خود را بنویسید و ارسال کنید:", json_encode(['keyboard' => [
				[['text' => "📝 ثبت‌نام در ربات"]],
				[['text' => "⬅️ بازگشت"]]
			], 'resize_keyboard' => true]));
			setCommand("send_anonymous_message_$inviter_refralCode");
			setMyCommands($from_id, json_encode($botCommands));
			return;
		}
		
		if(!$getuser or $getuser['gender'] == null){
			SendMessageByName($chat_id,'first_start',$DEFAULT['message_first_start'],$button_select_gender, null ,['NAME' => $first_name]);
			setCommand("setGender");
			
			if($inviter_refralCode != null){ // اگر با لینک دعوت بود
				
				$searchInviter = mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.balance, users_tbl.balance_refral, users_tbl.new_subset_alarm, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE users_tbl.refralCode='$inviter_refralCode'");
				if(mysqli_num_rows($searchInviter) > 0){ // بررسی وجود داشتن دعوت کننده
					
					$getInviter = mysqli_fetch_assoc($searchInviter);
					
					if($ref_type == 'inv' and $CONFIG['invite'] == 1){ // اگر دعوت زیر مجموعه بود
						$first_invite_gift = $SETTING['first_invite_gift'] ?: 20; // تعداد سکه اولیه هدیه بدو ورود زیر مجموعه
						$inviterBalance = $getInviter['balance'] + $first_invite_gift;
						mysqli_query($sql, "UPDATE users_tbl SET inviter={$getInviter['user_id']} WHERE user_id=$from_id");
						mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$first_invite_gift, invites=invites+1 WHERE user_id={$getInviter['user_id']}");
						$Telegram = new \gold\Telegram($getInviter['api_key']);
						$Telegram->SendMessageByName($getInviter['user_id'], 'first_invite_gift', $DEFAULT['message_first_invite_gift'], null, null, ['BALANCE' => $inviterBalance, 'GIFT2' => $SETTING['second_invite_gift'] ?: 9, 'GIFT' => $first_invite_gift ]);
					}
					elseif($ref_type == 'ref' and $CONFIG['refral'] == 1){ // اگر دعوت کسب درامد بود
						$profile_completed_commission = $SETTING['profile_completed_commission'] ?: 2500; // مقدار کمیسیون تکمیل پروفایل 
						$joined_commission = $SETTING['joined_commission'] ?: 1500; // مقدار کمیسیون عضویت در کانال ها
						mysqli_query($sql, "UPDATE users_tbl SET inviter_refral={$getInviter['user_id']} WHERE user_id=$from_id");
						mysqli_query($sql, "UPDATE users_tbl SET invites_refral=invites_refral+1 WHERE user_id={$getInviter['user_id']}");				
						if($getInviter['new_subset_alarm'] == 1){
							$Telegram = new \gold\Telegram($REFRAL_API_KEY);
							$Telegram->SendMessageByName($getInviter['user_id'], 'invite_refral', $DEFAULT['message_invite_refral'], null, null, ['GIFT_1' => $joined_commission, 'GIFT_2' => $profile_completed_commission ]);
						}
					}
				}
			}
		}
		else
		{
			SendMessageByName($chat_id,'start',$DEFAULT['message_start'],$button_official);
			setCommand();
		}
		setMyCommands($from_id, json_encode($botCommands));
	}
	// بازگشت - منو اصلی
	elseif($text == $DEFAULT['btn_back'] || $text == '⤴️ پنل کاربر' and $getuser['inchat'] == null){
		SendMessageByName($chat_id, "back", $DEFAULT['message_back'], $button_official, $message_id);
		setCommand();
	}
	//====================== [ دکمه های ثابت ] ===========================
	// لغو
	elseif($data == 'home'){
		DeleteMessage($chat_id, $message_id);
		SendMessageByName($chat_id,'start',$DEFAULT['message_start'],$button_official);
		setCommand();
	}
	// راهنما
	elseif($text == $DEFAULT['btn_guide'] || $text == '/help'){
		SendMessageByName($chat_id, 'guide', $DEFAULT['message_guide'], $button_official, $message_id);
	}
	// رفرال
	elseif($text == $DEFAULT['btn_invite'] || $text == '/link' || $data == 'refral'){
		$INVITE_LINK = "http://t.me/". $BOTID ."?start=inv_". $getuser['refralCode'];
		SendMessageByName($chat_id, 'invite', $DEFAULT['message_invite'], null, $message_id, ['INVITE_LINK' => $INVITE_LINK, 'INVITES' => $getuser['invites'] ]);
	}
	// لینک ناشناس
	elseif($text == $DEFAULT['btn_unknow_link']){
		$UNKNOW_LINK = "http://t.me/". $BOTID ."?start=sc_". $getuser['refralCode'];
		SendMessageByName($chat_id, 'unknow', $DEFAULT['message_unknow_link'], $button_official, $message_id, ['LINK' => $UNKNOW_LINK, 'NAME' => $first_name ]);
	}
	// پشتیبانی
	elseif($text == $DEFAULT['btn_support']){
		SendMessageByName($chat_id, 'support', $DEFAULT['message_support'], $button_official, $message_id);
	}
	// راهنما
	elseif($text == '/help_terms'){
		SendMessage($chat_id,"🚫 قوانین استفاده از ربات

	موارد زیر باعث مسدود شدن دائمی کاربر خواهد شد

	1️⃣ تبلیغات سایت ها ربات ها و کانال ها

	2️⃣ ارسال هرگونه محتوای غیر اخلاقی

	3️⃣ ایجاد مزاحمت برای کاربران

	4️⃣ پخش شماره موبایل یا اطلاعات شخصی دیگران

	5️⃣ محتوای غیر اخلاقی و یا توهین آمیز در پروفایل  ملو گپ

	6️⃣ ثبت جنسیت اشتباه در پروفایل

	7️⃣ تهدید و جا زدن خود بعنوان مدیر ربات یا پلیس فتا !

	برای گزارش عدم رعایت قوانین می توانید با لمس 《 🚫 گزارش کاربر 》 در پروفایل، کاربر را گزارش کنید.

	👈درصورت گزارش صحیح کاربر متخلف 💰 5 سکه بعنوان هدیه دریافت میکنید.

	🔸 - ‏ راهنما : /help", null, null, "markdown");
	}
	// جستجو هم سن - فعال و غیرفعال سازی
	elseif(preg_match('/^\/(off|on)$/', $text, $match)){
		$same_age = $match[1];
		if($same_age == 'off'){
			SendMessage($chat_id, "📴 جستجوی همسن برای شما غیرفعال شد.
	- برای فعال سازی /on را بزنید

	با قابلیت جستجوی همسن ، فقط افرادی که سن نزدیک به شما دارند جستجو خواهند شد.

	⚠️ جستجوی همسن باعث افزوده شدن فیلتر سن در جستجو می شود و می تواند باعث دیر پیدا شدن (و یا گاهی پیدا نشدن) مخاطب شما شود.");
		}
		elseif($same_age == 'on')
		{
			SendMessage($chat_id, "✅ جستجوی همسن برای شما فعال شد.
	- برای غیر فعال سازی /off را بزنید

	با قابلیت جستجوی همسن ، فقط افرادی که سن نزدیک به شما دارند جستجو خواهند شد.

	⚠️ جستجوی همسن باعث افزوده شدن فیلتر سن در جستجو می شود و می تواند باعث دیر پیدا شدن (و یا گاهی پیدا نشدن) مخاطب شما شود.");
		}
		$same_age = str_replace(['off','on'], [0,1], $same_age);
		mysqli_query($sql, "UPDATE users_tbl SET same_age=$same_age WHERE user_id=$from_id");
	}
	// حذف پیام های چت
	elseif(preg_match('/^\/delet\_messages\_([a-zA-Z0-9]{5})$/', $text, $match)){
		$refralCode = $match[1];
		$getMessages = mysqli_query($sql, "SELECT users_tbl.user_id, chats.target_message_id AS message_id, bots_tbl.api_key, bots_tbl.botid FROM chats INNER JOIN users_tbl ON chats.target=users_tbl.user_id INNER JOIN bots_tbl ON chats.target_botid=bots_tbl.botid WHERE users_tbl.refralCode='$refralCode' AND chats.user_id=$from_id");
		if(mysqli_num_rows($getMessages) > 0){
			$message_ids = [];
			$botid = null;
			while($fetchMessages = mysqli_fetch_assoc($getMessages)){
				$user_id = $fetchMessages['user_id'];
				if($botid != $fetchMessages['botid']){
					$botid = $fetchMessages['botid'];
					$Telegram = new \gold\Telegram($fetchMessages['api_key']);
					if(count($message_ids) > 0){
						$Telegram->DeleteMessages($user_id, json_encode($message_ids));
						$message_ids = [];
						continue;
					}
				}
				$message_ids[] = $fetchMessages['message_id'];
				if(count($message_ids) >= 20){
					$Telegram->DeleteMessages($user_id, json_encode($message_ids));
					$message_ids = [];
				}
			}
			if(count($message_ids) > 0){
				$Telegram->DeleteMessages($user_id, json_encode($message_ids));
			}
			mysqli_query($sql, "DELETE FROM chats WHERE user_id=$from_id AND target=$user_id");
		}
		SendMessage($chat_id, "🗑با موفقیت  پیام های اخیر ارسال شده به /user_$refralCode حذف شدند✅", null, $message_id);
	}
	//================= [اطلاعات پروفایل کاربر با دستور] ========================
	elseif(preg_match('/^\/user\_([a-zA-Z0-9]{5})$/', $text, $match)){
		$refralCode = $match[1];
		$searchUser = mysqli_query($sql, "SELECT * FROM users_tbl WHERE refralCode='$refralCode' LIMIT 1");
		if(mysqli_num_rows($searchUser) > 0){
			$getUser = mysqli_fetch_assoc($searchUser);
			if($getUser['user_id'] == $from_id){
				$name = $getuser['name'] ?: "❓";
				$province = $getuser['province'] ?: "❓";
				$city = $getuser['city'] ?: "❓";
				$age = $getuser['age'] ?: "❓";
				$gender = str_replace([0,1], ['دختر','پسر'], $getuser['gender']);
				SendProfile($chat_id, "@{$SETTING['save_chat']}", $getuser['profile_id'], "• نام: $name
	• جنسیت: $gender
	• استان: $province
	• شهر: $city
	• سن: $age

	• تعداد لایک ها: {$getuser['likes']}

	هم اکنون 👀 آنلایـــن (🗣)


	‏🆔 آیدی : /user_{$getuser['refralCode']}

	تنظیم حالت سایلنت : /silent

	حذف اکانت ربات : /deleted_account", json_encode(['inline_keyboard' => buttonMyProfile($getuser) ]), $message_id);
				$count_uncompleted = 0;
				$uncompleted = [];
				if($getuser['name'] == null){
					$count_uncompleted++;
					$uncompleted[] = "نام";
				}
				if($getuser['profile'] == null){
					$count_uncompleted++;
					$uncompleted[] = "عکس";
				}
				if($getuser['latitude'] == null || $getuser['longitude'] == null){
					$count_uncompleted++;
					$uncompleted[] = "موقعیت مکانی";
				}
				if($count_uncompleted > 0){
					$uncompleted = implode(", ", $uncompleted);
					SendMessage($chat_id, "⚠️ خطا : برای مشاهده پروفایل کاربران دیگر باید پروفایل شما تکمیل شده باشد.  
	اطلاعات تکمیل نشده ی شما : $uncompleted", json_encode(['inline_keyboard' => [
						[['text' => "👤 تکمیل پروفایــل", 'callback_data' => "complete_profile"]]
					]]));
				}
				return;
			}
			else
			{
				$name = $getUser['name'] ?: "❓";
				$province = $getUser['province'] ?: "❓";
				$city = $getUser['city'] ?: "❓";
				$age = $getUser['age'] ?: "❓";
				$gender = str_replace([0,1], ['دختر','پسر'], $getUser['gender']);
				$user_last_seen = last_seen($getUser['last_seen']);
				if($getUser['latitude'] != null and $getUser['longitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $getUser['latitude'], $getUser['longitude']). " کیلومتر";
				} else $distance = "نامعلوم";
				list($btn, $action) = buttonUserProfile($getUser);
				SendProfile($chat_id, "@{$SETTING['save_chat']}", $getUser['profile_id'], "• نام: $name
	• جنسیت: $gender
	• استان: $province
	• شهر: $city
	• سن: $age

	• تعداد لایک ها: {$getUser['likes']}

	$user_last_seen


	‏🆔 آیدی : /user_{$getUser['refralCode']}

	🏁 فاصله از شما: $distance", json_encode(['inline_keyboard' => $btn ]), $message_id);
			}
		}else{
			SendMessage($chat_id, "⚠️ خطا : چنین کاربری در سیستم وجود ندارد", null, $message_id);
		}
	}
	// حالت سایلنت
	elseif($text == '/silent'){
		$btn = [
			[['text' => "🔕 سایلنت تا یک ساعت", 'callback_data' => "setSilent_1hour"],['text' => "🔕 سایلنت تا 30 دقیقه", 'callback_data' => "setSilent_30minutes"]],
			[['text' => "🔕 سایلنت تا همیشه", 'callback_data' => "setSilent_2years"]],
		];
		if(($getuser['silent'] - 2) > $time){
			$btn[] = [['text' => "🔔 غیرفعال کردن سایلنت", 'callback_data' => "setSilent_0seconds"]];
			$silent_time = "🔕 فعال تا (". jdate('Y/m/d H:i:s', $getuser['silent'], '', 'Asia/Tehran', 'en') .")";
		}else{
			$silent_time = '🔔 غیر فعال';
		}
		SendMessage($chat_id, "🔻 حالت سایلنت : $silent_time

	_____________________
	💡با فعال شدن حالت سایلنت ، درخواست چت دریافت نخواهید کرد.", json_encode(['inline_keyboard' => $btn ]));
	}
	elseif(preg_match('/^setSilent\_(.*)/', $data, $match)){
		$silent_time = strtotime("+{$match[1]}");
		$getuser['silent'] = $silent_time;
		mysqli_query($sql, "UPDATE users_tbl SET silent=$silent_time WHERE user_id=$from_id");
		$btn = [
			[['text' => "🔕 سایلنت تا یک ساعت", 'callback_data' => "setSilent_1hour"],['text' => "🔕 سایلنت تا 30 دقیقه", 'callback_data' => "setSilent_30minutes"]],
			[['text' => "🔕 سایلنت تا همیشه", 'callback_data' => "setSilent_2years"]],
		];
		if(($getuser['silent'] - 2) > $time){
			$btn[] = [['text' => "🔔 غیرفعال کردن سایلنت", 'callback_data' => "setSilent_0seconds"]];
			$silent_time = "🔕 فعال تا (". jdate('Y/m/d H:i:s', $getuser['silent'], '', 'Asia/Tehran', 'en') .")";
		}else{
			$silent_time = '🔔 غیر فعال';
		}
		editMessageText($chat_id, "🔻 حالت سایلنت : $silent_time

	_____________________
	💡با فعال شدن حالت سایلنت ، درخواست چت دریافت نخواهید کرد.", json_encode(['inline_keyboard' => $btn ]), $message_id);
	}
	// دیلیت اکانت
	elseif($text == '/deleted_account'){
		SendMessageByName($chat_id, 'delete_account', $DEFAULT['message_delete_account'], json_encode(['inline_keyboard' => [
			[['text' => "پرداخت", 'callback_data' => "delete_account"]]
		]]), $message_id, ['AMOUNT' => $SETTING['delete_account_fee'] ?: 30000]);
	}
	elseif($data == 'delete_account'){
		$Zarinpal = new \gold\Zarinpal($SETTING['zarinpal_merchent']);
		do {
			$order_id = RandomString(10);
		} while (mysqli_num_rows(mysqli_query($sql, "SELECT id FROM payments_tbl WHERE order_id='$order_id'")) > 0);
		$amount = $SETTING['delete_account_fee'] ?: 30000;
		$result = $Zarinpal->PaymentRequest($amount, "https://$DOMIN/payments/verify.php?order_id=$order_id", "حذف اکانت ربات $from_id");
		if($result->data->code == 100){
			$authority = $result->data->authority;
			$payment_url = 'https://www.zarinpal.com/pg/StartPay/'. $authority;
			mysqli_query($sql, "INSERT INTO payments_tbl (user_id, time, amount, order_id, payment_id, action) VALUES ($from_id, $time, $amount, '$order_id', '$authority', 'delete_account')");
			DeleteMessage($chat_id, $message_id);
			SendMessageByName($chat_id, "payment_delete_account", $DEFAULT['message_payment_delete_account'], json_encode(['inline_keyboard' => [
				[['text' => "ورود به درگاه پرداخت", 'url' => $payment_url]]
			]]), null, ['AMOUNT' => $amount]);
		}
		else
		{
			error("zarinpal create payment: ". $result->errors->message);
			AnswerCallbackquery($callback_id, "خطایی رخ داد | کمی بعد امتحان کنید", true);
		}
	}
	// ================== [لایک - بلاک - مخاطبین] ===================
	elseif(preg_match('/^likeUser\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];	
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$user_id"));
		list($btn, $action) = buttonUserProfile($getUser, 'like');
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => $btn]));
		if($action == 'unlike') AnswerCallbackquery($callback_id, "🤍 لایک حذف شد", true);
		else AnswerCallbackquery($callback_id, "♥️ لایک ثبت شد", true);
	}
	elseif(preg_match('/^blockUser\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];	
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$user_id"));
		list($btn, $action) = buttonUserProfile($getUser, 'block');
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => $btn]));
		if($action == 'blocked') AnswerCallbackquery($callback_id, "✅ کاربر بلاک شد.

	این کاربر امکان ارسال درخواست چت و پیام دایرکت را نخواهد داشت.", true);
		else AnswerCallbackquery($callback_id, "✅ کاربر آنبلاک شد.

	این کاربر امکان ارسال درخواست چت و پیام دایرکت را خواهد داشت.", true);
	}
	elseif(preg_match('/^friendUser\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];	
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$user_id"));
		list($btn, $action) = buttonUserProfile($getUser, 'friend');
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => $btn]));
		if($action == 'added') AnswerCallbackquery($callback_id, "🔔 پیام سیستم

	کاربر به لیست مخاطبین شما اضافه شد
	میتوانید از قسمت پروفایل مخاطبین خود را مشاهده کنید.", true);
		else AnswerCallbackquery($callback_id, "🔔 پیام سیستم

	کاربر از لیست مخاطبین شما حذف شد.", true);
	}	
	elseif(preg_match('/^onlineReminder\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];	
		$online_reminder_fee = $SETTING['online_reminder_fee'] ?: 1; // تعداد سکه مورد نیاز یاداوری انلاین
		if($getuser['balance'] >= $online_reminder_fee){
			if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM online_reminder WHERE user_id=$from_id AND target=$user_id")) < 1){
				$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
				SendMessage($chat_id, "🔔 به محض آنلاین شدن کاربر /user_{$getUser['refralCode']} به شما اطلاع داده خواهد شد.
	(راهنما : /help_onw)

	⚠️ توجه : فعال کردن این قابلیت $online_reminder_fee 💰 سکه از شما کم خواهد کرد.


	فعال سازی 👇", json_encode(['inline_keyboard' => [
				[['text' => "کسر $online_reminder_fee سکه و فعال سازی", 'callback_data' => "onlineReminder2_$user_id"]]
				]]), $message_id);
			}
			else
			{
				AnswerCallbackquery($callback_id, "⚠️ خطا: این قابلیت قبلا توسط شما برای این کاربر فعال شده است.", true);
			}
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا : شما سکه کافی ندارید !  ($online_reminder_fee سکه مورد نیاز)", true);
		}
	}	
	elseif(preg_match('/^onlineReminder2\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];	
		$online_reminder_fee = $SETTING['online_reminder_fee'] ?: 1; // تعداد سکه مورد نیاز یاداوری انلاین
		if($getuser['balance'] >= $online_reminder_fee){
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
			mysqli_query($sql, "INSERT INTO online_reminder (user_id, target) VALUES ($from_id, $user_id)");
			DeleteMessage($chat_id, $message_id);
			SendMessage($chat_id, "✅ با موفقیت ثبت شد.

	🔔 به محض آنلاین شدن کاربر /user_{$getUser['refralCode']} به شما اطلاع داده خواهد شد.");
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا : شما سکه کافی ندارید !  ($online_reminder_fee سکه مورد نیاز)", true);
		}
	}	
	// خرید سکه برای کاربر
	elseif(preg_match('/^giftCoins\_([0-9]*)/', $data, $match)){
		$user_id = $match[1];
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
		$getShop = mysqli_query($sql, "SELECT * FROM shop_tbl ORDER BY coins ASC");
		if(mysqli_num_rows($getShop) > 0){
			while($fetch = mysqli_fetch_assoc($getShop)){
				$btn[] = [['text' => $fetch['title'], 'callback_data' => "buyCoins_{$fetch['id']}_$user_id"]];
			}
			SendMessage($chat_id, "شما  در حال خرید سکه برای /user_{$getUser['refralCode']} هستید

	میتوانید از منوی زیر تعدادی سکه مورد نظر شماست  برای کاربر بخرید👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ بسته ای برای خرید وجود ندارد", true);
		}
	}
	//========================= [حالت های اینلاین] ========================
	elseif(preg_match('/^my(Likers|Blocklist|Contacts)$/',$inline_query, $match)){
		$type = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		switch($type){
			case "Likers":
			$title = "👥 لیست کاربرانی که پروفایل شما را لایکـ❤️ کرده اند در زیر آمده است.";
			$error = 'هیچ کسی تا کنون شمارو لایک نکرده';
			$query = "SELECT id FROM likes WHERE target=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age, user.profile_id FROM likes AS tbl INNER JOIN  users_tbl AS user ON tbl.user_id=user.user_id WHERE tbl.target=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
			case "Contacts":
			$title = "📍 لیست  مخاطبین شما که تا به حال اضافه کرده اید";
			$error = 'شما تا کنون هیچ کسی رو به مخاطبین خود اضافه نکرده اید'; 
			$query = "SELECT id FROM friends WHERE user_id=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age, user.profile_id FROM friends AS tbl INNER JOIN  users_tbl AS user ON tbl.target=user.user_id WHERE tbl.user_id=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
			case "Blocklist":
			$title = "👥 لیست کاربرانی که توسط شما مسدود شده اند در پایین آمده است.";
			$error = 'شما تا کنون هیچ کسی رو بلاک نکرده اید';
			$query = "SELECT id FROM blocklist WHERE user_id=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age, user.profile_id FROM blocklist AS tbl INNER JOIN  users_tbl AS user ON tbl.target=user.user_id WHERE tbl.user_id=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
		}
		//$count = mysqli_num_rows(mysqli_query($sql, $query));
		//if($count > 0){
			
		$getlist = mysqli_query($sql, $s_query);
		
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^nearusers\-(boy|girl|all)$/',$inline_query, $match)){
		$_gender = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = "📍 لیست افراد نزدیک شما که در ۳ روز اخیر آنلاین بوده اند";
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		$online_time = strtotime("today") - (3 * 86400);
		$distanceRange = distanceRange($getuser['latitude'], $getuser['longitude'], 200);
		$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id LIMIT $start, $offset");
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			$s = answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
			
		}
	}
	elseif(preg_match('/^searchsame\-(boy|girl|all)\-(age|province)$/',$inline_query, $match)){
		$_gender = $match[1];
		$param = $match[2];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		switch($param){
			case "province":
			$title = '🎌 لیست افراد هم استانی شما که در ۳ روز اخیر آنلاین بوده اند';
			$_param = 'province_id';
			break;
			case "age":
			$title = '🎌 لیست افراد هم سن های شما که در ۳ روز اخیر آنلاین بوده اند';
			$_param = 'age';
			break;
		}
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);	
		$online_time = strtotime("today") - (3 * 86400);
		$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND users_tbl.$_param={$getuser[$_param]} AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
		
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^searchnewchat\-(boy|girl|all)$/',$inline_query, $match)){
		$_gender = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = '🚶‍♀️لیست کاربران بدون چت 🚶‍♂️';
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);	
		$online_time = strtotime("today") - (3 * 86400);
		//$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND users_tbl.chats < 1 AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
		$getlist = mysqli_query($sql, "SELECT user.* FROM users_tbl user LEFT JOIN chat_history c ON user.user_id = c.user_id OR user.user_id = c.target WHERE c.user_id IS NULL AND c.target IS NULL AND user.user_id <> $from_id AND user.last_seen >= $online_time AND user.gender IN ($gender_) ORDER BY user.last_seen DESC LIMIT $start, $offset");

		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^searchnewusers\-(boy|girl|all)$/',$inline_query, $match)){
		$_gender = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = '🙋‍♀️ لیست کاربران جدید آنلاین🙋‍♂️';
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);	
		
		$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND users_tbl.chats < 1 AND user_id <> $from_id ORDER BY last_seen DESC, time DESC LIMIT $start, $offset");
		
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^mylastchats\-(boy|girl|all)$/',$inline_query, $match)){
		$_gender = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = '👥 لیست کاربرانی که در یک ماه گذشته با آنها چت کرده اید.';
		$chat_time = strtotime("today") - (30 * 86400);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
			
		$getlist = mysqli_query($sql, "SELECT chat.user_id, user.* FROM chat_history AS chat INNER JOIN users_tbl AS user ON chat.user_id=user.user_id WHERE chat.target=$from_id AND chat.time >= $chat_time AND user.gender IN ($gender_) GROUP BY chat.user_id ORDER BY user.last_seen DESC LIMIT $start, $offset");
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^searchbygps\-(boy|girl|all)$/',$inline_query, $match)){
		$_gender = $match[1];
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = '📍 لیست افراد نزدیک به موقعیت مکانی فعلی شما.';
		$distanceRange = distanceRange($getuser['latitude_2'], $getuser['longitude_2'], 300);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
			
		$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
		
		if(mysqli_num_rows($getlist) > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	elseif(preg_match('/^prosearch$/',$inline_query)){
		$start = $inline_query_offset ?: 0;
		$offset = 10;
		$next = $start + $offset;
		$txt = "";
		$list = [];
		$title = 'نتایج  🗨جستجو پیشرفته🗨';
		$pro_search = json_decode($getuser['pro_search'], true);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $pro_search['gender']);
		$online_time = $pro_search['online_time'];
		$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
		$province_ = implode(",", array_values($pro_search['province']));
		$last_seen_pro_search = last_seen_pro_search($online_time);
		$min_age = $pro_search['age'][0] ?: 9;
		$max_age = $pro_search['age'][1] ?: 99;
			
		$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE last_seen >= $online_time AND gender IN ($gender_) AND province_id IN ($province_) AND age >= $min_age AND age <= $max_age AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
		$countall = mysqli_num_rows($getlist);
		
		if($countall > 0){
			$xt = 1;
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";

				$list[] = [
					'type' => "article",
					'id' => $time + $xt,
					'title' => "$gender $name",
					'description' => "$province($city) (🏁 $distance)
	$user_last_seen",
					'input_message_content' => ['message_text' => "/user_$refralCode"],
					'thumbnail_url' => "https://t.me/{$SETTING['save_chat']}/{$fetch['profile_id']}",

				];
				$xt++;
			}
			
			answerInlineQuery($inline_query_id, json_encode($list), $next, json_encode(['text' => $title, 'start_parameter' => "inv_{$getuser['refralCode']}"]), 60, true);
		}
	}
	//=================== [تکمیل پروفایل] ==============================
	// جنسیت
	elseif($command == 'setGender'){
		if(preg_match('/^setGender\_(0|1)/',$data, $match)){
			$gender = $match[1];
			mysqli_query($sql, "UPDATE users_tbl SET gender='$gender' WHERE user_id=$from_id");
			if($getuser['gender'] != null){
				editMessageText($chat_id, "جنسیت شما با موفقیت ثبت شد!", json_encode(['inline_keyboard' => [
					[['text' => $DEFAULT['btn_back'], 'callback_data' => 'profile']]
					]]), $message_id);
				setCommand();
			}
			else{
				editMessageText($chat_id, "❓ لطفا جنسیت خود را انتخاب کنید 👇", null, $message_id);
				SendMessage($chat_id, "• سنت رو از لیست پایین 👇انتخاب کن یا خودت تایپ کن", json_encode(['keyboard' => age_rang(), 'resize_keyboard' => true ]), $message_id);
				setCommand("setAge");
			}
		}
		else
		{
			SendMessage($chat_id, "❓ لطفا جنسیت خود را انتخاب کنید 👇", $button_select_gender);
		}
	}
	// سن
	elseif($command == 'setAge'){
		if(is_numeric($text) and $text >= 9 and $text <= 99){
			if($getuser['age'] != null){
				SendMessage($chat_id, "✏️ تغییر سن با موفقیت انجام شد ☑️", $button_official, $message_id);
				//setCommand();
				mysqli_query($sql, "UPDATE users_tbl SET age='$text', command='none' WHERE user_id=$from_id");
			}
			else
			{
				list($result, $btn) = getProvince();
				$btn[] = [['text' => $DEFAULT['btn_back']]];
				SendMessage($chat_id, "سن شما ثبت شد

	• استانت رو از لیست پایین 👇انتخاب کن", json_encode(['keyboard' => $btn, 'resize_keyboard' => true]), $message_id);
				//setCommand("setProvince");
				mysqli_query($sql, "UPDATE users_tbl SET age='$text', command='setProvince' WHERE user_id=$from_id");
			}
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا : ورودی باید بصورت اعداد انگلیسی (9 - 99) باشد.", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر سن", 'callback_data' => "home"]]
			]]), $message_id);
		}
	}
	// استان
	elseif($command == 'setProvince'){
		list($result, $province_id) = getProvince($text);
		if($result == true){
			mysqli_query($sql, "UPDATE users_tbl SET province_id='$province_id', province='$text' WHERE user_id=$from_id");
			list($result, $btn) = getCity($province_id);
			$btn[] = [['text' => $DEFAULT['btn_back']]];
			$button = json_encode(['keyboard' => $btn, 'resize_keyboard' => true]);
			if($getuser['city_id'] != null){
				SendMessage($chat_id, "✅ نام استان محل سکونت شما ثبت شد!

	حالا لطفا شهر محل سکونت خود را از لیست زیر انتخاب کنید:", $button, $message_id);
			}
			else
			{
				SendMessage($chat_id, "استان شما ثبت شد ، خب حالا فقط کافیه شهر خودت رو  انتخاب کنی تا وارد ربات شیم

	• شهرستانت رو از لیست پایین 👇انتخاب کن", $button, $message_id);
			}
			setCommand("setCity-$province_id");
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا!

	استانی که انتخاب کردید در لیست استان های کشور وجود ندارد! لطفا دوباره بررسی کنید و حتما فقط از لیست زیر انتخاب کنید:", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر استان", 'callback_data' => "home"]]
			]]), $message_id);
		}
		
	}
	// شهر
	elseif(preg_match('/^setCity\-([0-9]*)/', $command, $match)){
		$province_id = $match[1];
		list($result, $city_id) = getCity($province_id, $text);
		if($result == true){
			mysqli_query($sql, "UPDATE users_tbl SET city_id='$city_id', city='$text' WHERE user_id=$from_id");
			if($getuser['city_id'] != null){
				SendMessage($chat_id, "✏️ ثبت شهر سکونت شما با موفقیت انجام شد ☑️", $button_official, $message_id);
			}
			else
			{
				SendMessageByName($chat_id, 'primary_profile_completed', $DEFAULT['message_primary_profile_completed'], $button_official, $message_id);
			}
			setCommand();
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا!

	شهری که انتخاب کردید در لیست شهر های استان تهران وجود ندارد! لطفا دوباره بررسی کنید و حتما فقط از لیست زیر انتخاب کنید:", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر شهر", 'callback_data' => "home"]]
			]]), $message_id);
		}
		
	}
	elseif(preg_match('/^send_anonymous_message_(.+)$/', $command, $match)){
		$refralCode = $match[1];
		if($text && $text != "📝 ثبت‌نام در ربات" && $text != "⬅️ بازگشت"){
			// بررسی طول پیام
			if(mb_strlen($text) >= 6){
				// پیدا کردن کاربر مقصد از طریق refralCode
				$searchUser = mysqli_query($sql, "SELECT user_id, name, botid FROM users_tbl WHERE refralCode='$refralCode'");
				if(mysqli_num_rows($searchUser) > 0){
					$getUser = mysqli_fetch_assoc($searchUser);
					$target_user_id = $getUser['user_id'];
					
					// بررسی بلاک بودن
					if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$target_user_id AND target=$from_id")) < 1){
											// ذخیره پیام ناشناس
					$message = mysqli_real_escape_string($sql, $text);
					mysqli_query($sql, "INSERT INTO unknow_messages (user_id, target, time, message, message_id) VALUES ($from_id, $target_user_id, $time, '$message', $message_id)");
					$id = mysqli_insert_id($sql);
					
					// ارسال پیام به کاربر مقصد
					$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $target_user_id"));
					$Telegram = new \gold\Telegram($getUser['api_key']);
					$Telegram->SendMessage($target_user_id, "شما یک پیام ناشناس جدید دارید", json_encode(['inline_keyboard' => [
						[['text' => "مشاهده پیام", 'callback_data' => "seeUnknowMessage_$id"]]
					]]));
					
					// ارسال کپی پیام ناشناس به کانال گزارشات
					$sender_info = mysqli_fetch_assoc(mysqli_query($sql, "SELECT name, username FROM users_tbl WHERE user_id = $from_id"));
					$receiver_info = mysqli_fetch_assoc(mysqli_query($sql, "SELECT name, username FROM users_tbl WHERE user_id = $target_user_id"));
					
					$sender_name = $sender_info['name'] ?: "کاربر ناشناس";
					$receiver_name = $receiver_info['name'] ?: "کاربر ناشناس";
					$sender_username = $sender_info['username'] ? "@" . $sender_info['username'] : "بدون یوزرنیم";
					$receiver_username = $receiver_info['username'] ? "@" . $receiver_info['username'] : "بدون یوزرنیم";
					
					$channel_message = "🔐 #پیام_ناشناس_جدید\n\n";
					$channel_message .= "📤 فرستنده: $sender_name ($sender_username)\n";
					$channel_message .= "📥 گیرنده: $receiver_name ($receiver_username)\n";
					$channel_message .= "⏰ زمان: " . jdate('Y/m/d H:i:s', $time) . "\n";
					$channel_message .= "📝 پیام:\n";
					$channel_message .= "┌─────────────────┐\n";
					$channel_message .= "│ $text │\n";
					$channel_message .= "└─────────────────┘\n\n";
					$channel_message .= "🆔 شناسه پیام: $id";
					
					// ارسال به کانال گزارشات
					$reports_chat_id = $SETTING['reports_chatid'] ?: $ADMIN;
					if($reports_chat_id) {
						$Telegram->SendMessage($reports_chat_id, $channel_message);
					}
						
						SendMessage($chat_id, "✅ پیام ناشناس شما ارسال شد!\nاگر می‌خواهید عضو ربات شوید و امکانات بیشتری داشته باشید، ثبت‌نام کنید.", json_encode(['keyboard' => [
							[['text' => "📝 ثبت‌نام در ربات"]],
							[['text' => "⬅️ بازگشت"]]
						], 'resize_keyboard' => true]));
					} else {
						SendMessage($chat_id, "⚠️ این کاربر شما را بلاک کرده است.", json_encode(['keyboard' => [
							[['text' => "📝 ثبت‌نام در ربات"]],
							[['text' => "⬅️ بازگشت"]]
						], 'resize_keyboard' => true]));
					}
				} else {
					SendMessage($chat_id, "⚠️ کاربر مقصد پیدا نشد.", json_encode(['keyboard' => [
						[['text' => "📝 ثبت‌نام در ربات"]],
						[['text' => "⬅️ بازگشت"]]
					], 'resize_keyboard' => true]));
				}
				setCommand();
			} else {
				SendMessage($chat_id, "⚠️ پیام شما باید حداقل 6 کاراکتر باشد.", json_encode(['keyboard' => [
					[['text' => "📝 ثبت‌نام در ربات"]],
					[['text' => "⬅️ بازگشت"]]
				], 'resize_keyboard' => true]));
			}
		} else if($text == "⬅️ بازگشت") {
			SendMessageByName($chat_id,'start',$DEFAULT['message_start'],$button_official);
			setCommand();
		}
	}
	elseif($getuser['gender'] == null){
		SendMessage($chat_id, $DEFAULT['message_gender'], $button_select_gender, $message_id);
		setCommand("setGender");
	}
	elseif($getuser['age'] == null){
		SendMessage($chat_id, "• سنت رو از لیست پایین 👇انتخاب کن یا خودت تایپ کن", json_encode(['keyboard' => age_rang(), 'resize_keyboard' => true ]), $message_id);
		setCommand("setAge");
	}
	elseif($getuser['province_id'] == null){
		list($result, $btn) = getProvince();
		$btn[] = [['text' => $DEFAULT['btn_back']]];
		SendMessage($chat_id, "• استانت رو از لیست پایین 👇انتخاب کن", json_encode(['keyboard' => $btn, 'resize_keyboard' => true]), $message_id);
		setCommand("setProvince");
	}
	elseif($getuser['city_id'] == null){
		list($result, $btn) = getCity($getuser['province_id']);
		$btn[] = [['text' => $DEFAULT['btn_back']]];
		$button = json_encode(['keyboard' => $btn, 'resize_keyboard' => true]);
		SendMessage($chat_id, "• شهرستانت رو از لیست پایین 👇انتخاب کن", $button, $message_id);
		setCommand("setCity-{$getuser['province_id']}");
	}
	//================== [عضویت اجباری] =========================
	elseif($data == 'check_forcejoin'){
		$checkJoin = checkJoin($from_id, "check");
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
			AnswerCallbackquery($callback_id, "⚠️ خطا !
			
	هنوز عضو کانال ها نشده اید", true);
		}
		else
		{	
			DeleteMessage($chat_id, $message_id);
			SendMessageByName($chat_id, 'confirm_forcejoin', $DEFAULT['message_confirm_forcejoin'], $button_official);
			mysqli_query($sql, "UPDATE users_tbl SET last_check_join=$time, joined=1 WHERE user_id=$from_id");
			if($getuser['joined'] != 1 and $getuser['inviter_refral'] != null){
				$searchInviter = mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.balance_refral, users_tbl.new_commission_alarm, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE users_tbl.user_id='{$getuser['inviter_refral']}'");
				$getInviter = mysqli_fetch_assoc($searchInviter);
				$joined_commission = $SETTING['joined_commission'] ?: 1500; // مقدار کمیسیون عضویت در کانال ها
				$inviterBalance = $getInviter['balance_refral'] + $joined_commission;
				mysqli_query($sql, "UPDATE users_tbl SET balance_refral=balance_refral+$joined_commission WHERE user_id={$getInviter['user_id']}");
				if($getInviter['new_commission_alarm'] == 1){
					$Telegram = new \gold\Telegram($REFRAL_API_KEY);
					$Telegram->SendMessageByName($getInviter['user_id'], 'joined_commission', $DEFAULT['message_joined_commission'], null, null, ['BALANCE' => number_format($inviterBalance), 'AMOUNT' => $joined_commission ]);
				}
			}
		}
	}
	elseif(($time - $getuser['last_check_join']) >= (60 * $DEFAULT['forcejoin_check_time'] ?: 2) and count($checkJoin = checkJoin($from_id, "check")) > 0){
		
		SendMessageByName($chat_id, 'forcejoin', $DEFAULT['message_forcejoin'], json_encode(['inline_keyboard' => $checkJoin]), $message_id);
	}
	//======================= [درخواست چت] ============================		
	elseif(preg_match('/^sendChatRequest\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		if($getuser['inchat'] == null){
		
		
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$user_id AND target=$from_id")) < 1){
		
		
			$chatRequest_fee = $SETTING['chatRequest_fee'] ?: 2; // تعداد سکه لازم برای درخواست
			if($getuser['balance'] >= $chatRequest_fee){
				$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120; // زمان انتظار درخواست چت (ثانیه)
			if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM chat_requests WHERE user_id=$from_id AND target=$user_id AND time >= ". ($time - $chat_request_timeout))) < 1){
					$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode, silent FROM users_tbl WHERE user_id=$user_id"));
					if($getUser['silent'] <= $time){
						$chat_request_timeout_minutes = floor($chat_request_timeout / 60);
						$s = SendMessage($chat_id, "✅ درخواست چت شما برای /user_{$getUser['refralCode']} ارسال شد.

	🚶منتظر باش و اگه تا $chat_request_timeout_minutes دقیقه تایید نکرد درخواست چت لغو میشه...");
						mysqli_query($sql, "INSERT INTO chat_requests (user_id, target, time, message_id) VALUES ($from_id, $user_id, $time, {$s->result->message_id})");
						$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
						$Telegram = new \gold\Telegram($getUser['api_key']);
						$Telegram->SendMessage($user_id, "🔔شما یک درخواست چت دارید
	- شما تا $chat_request_timeout_minutes دقیقه پس از ارسال این پیام میتوانید درخواست چت را تایید کنید.

	برای مشاهده درخواست چت و همچنین قبول یا رد آن روی دکمه ای زیر کلیک کنید👇", json_encode(['inline_keyboard' => [
						[['text' => "👀 مشاهده درخواست چت", 'callback_data' => "seeChatRequest_$from_id"]]
						]]));
					}
					else
					{
						$silent_time = jdate('Y/m/d H:i', $getUser['silent'], '', 'Asia/Tehran', 'en');
						AnswerCallbackquery($callback_id, "⚠️ خطا: حالت سایلنت کاربر فعال است.
	امکان ارسال درخواست چت تا $silent_time وجود ندارد.

	در حال حاضر میتوانید برای این کاربر 📨 پیام دایرکت ارسال نمایید.", true);
					}
				}
				else{
					$chat_request_timeout_minutes = floor($chat_request_timeout / 60);
					AnswerCallbackquery($callback_id, "⚠️ خطا: شما در $chat_request_timeout_minutes دقیقه اخیر به این کاربر درخواست چت ارسال کرده اید", true);
				}
			}
			else
			{
				SendMessage($chat_id, "⚠️ خطا : شما سکه کافی ندارید !  ($fee سکه مورد نیاز)

	برای معرفی ربات و دریافت سکه ، دکمه زیر👇 رو لمس کن تا لینک معرفی مخصوص خودتو دریافت کنی", json_encode(['inline_keyboard' => [
					[['text' => $DEFAULT['btn_invite'], 'callback_data' => "refral"]]
				]]));
			}
			
			
			}
	else
	{
	AnswerCallbackquery($callback_id, "⚠️ خطا: شما توسط این کاربر بلاک شده اید!", true);
	}
			
			
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا: امکان ارسال درخواست چت هنگامی که در حل چت هستید وجود ندارد!

	➕ شما میتوانید پس از پایان چت درخواست چت به این کاربر ارسال کنید", true);
		}
	}
	// مشاهده درخواست چت
	elseif(preg_match('/^seeChatRequest\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120; // زمان انتظار درخواست چت (ثانیه)
		$getRequest = mysqli_query($sql, "SELECT req.message_id, users_tbl.refralCode FROM chat_requests req INNER JOIN users_tbl ON req.user_id=users_tbl.user_id WHERE req.target=$from_id AND req.user_id=$user_id AND req.time >= ". ($time - $chat_request_timeout) );
		if(mysqli_num_rows($getRequest) > 0){
			$fetch = mysqli_fetch_assoc($getRequest);
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
			$Telegram = new \gold\Telegram($getUser['api_key']);
			$Telegram->SendMessage($user_id, "🔔کاربر /user_{$getuser['refralCode']} درخواست چت شما را مشاهده کرد👀", null, $fetch['message_id']);
			DeleteMessage($chat_id, $message_id);
			SendMessage($chat_id, "🔔 درخواست چت از طرف /user_{$fetch['refralCode']}

	💡با فعال کردن حالت سایلنت ، کسی امکان درخواست چت به شما را نخواهد داشت 👈 /silent", json_encode(['inline_keyboard' => [
				[['text' => "✅ قبول درخواست", 'callback_data' => "accChatReq_$user_id"],['text' => "رد درخواست ❌", 'callback_data' => "rejChatReq_$user_id"]]
			]]));
		}
		else
		{
			DeleteMessage($chat_id, $message_id);
			AnswerCallbackquery($callback_id, "⚠️ خطا: درخواست چت منقضی شده است", true);
		}
	}
	// رد درخواست
	elseif(preg_match('/^rejChatReq\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120; // زمان انتظار درخواست چت (ثانیه)
		$getRequest = mysqli_query($sql, "SELECT req.message_id, users_tbl.refralCode FROM chat_requests req INNER JOIN users_tbl ON req.user_id=users_tbl.user_id WHERE req.target=$from_id AND req.user_id=$user_id AND req.time >= ". ($time - $chat_request_timeout) );
		if(mysqli_num_rows($getRequest) > 0){
			$fetch = mysqli_fetch_assoc($getRequest);
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
			$Telegram = new \gold\Telegram($getUser['api_key']);
			$Telegram->SendMessage($user_id, "🔔 درخواست چت شما به /user_{$getuser['refralCode']}  توسط کاربر رد شد.", null, $fetch['message_id']);
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
			editMessageText($chat_id, "✅ درخواست چت از طرف /user_{$getUser['refralCode']} توسط شما لغو شد.", null, $message_id);
			mysqli_query($sql, "DELETE FROM chat_requests WHERE user_id=$user_id AND target=$from_id");
		}
		else
		{
			DeleteMessage($chat_id, $message_id);
			AnswerCallbackquery($callback_id, "⚠️ خطا: درخواست چت منقضی شده است", true);
		}
	}
	// قبول درخواست
	elseif(preg_match('/^accChatReq\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		if($getuser['inchat'] == null){
			$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120; // زمان انتظار درخواست چت (ثانیه)
			$getRequest = mysqli_query($sql, "SELECT req.message_id, users_tbl.refralCode FROM chat_requests req INNER JOIN users_tbl ON req.user_id=users_tbl.user_id WHERE req.target=$from_id AND req.user_id=$user_id AND req.time >= ". ($time - $chat_request_timeout) );
			if(mysqli_num_rows($getRequest) > 0){
				$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$user_id"));
				$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.*, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
				$chatRequest_fee = $SETTING['chatRequest_fee'] ?: 2; // تعداد سکه لازم
				$Telegram = new \gold\Telegram($getUser['api_key']);
				if($getUser['balance'] >= $chatRequest_fee){
					if($getUser['inchat'] == null){	
						mysqli_query($sql, "DELETE FROM chat_requests WHERE user_id=$user_id AND target=$from_id");
						DeleteMessage($chat_id, $message_id);
						// کسر سکه
						mysqli_query($sql, "UPDATE users_tbl SET balance=balance-$chatRequest_fee WHERE user_id=$user_id");
						// اتصال چت
						mysqli_query($sql, "UPDATE users_tbl SET command='none', inchat='$user_id-$time-0-request' WHERE user_id=$from_id");
						mysqli_query($sql, "UPDATE users_tbl SET command='none', inchat='$from_id-$time-0-request' WHERE user_id=$user_id");
						$button_connect = json_encode(['keyboard' => [
							[['text' => "◻️ مشاهده پروفایل این مخاطب ◻️"]],
							[['text' => "فعال سازی چت خصوصی 🔒"]],
							[['text' => "پایان چت"]],
						], 'resize_keyboard' => true
						]);
						SendMessage($chat_id, "👀 پیدا کردم وصلتون کردم
		
		
	به مخاطبت سلام کن 🗣", $button_connect);
						$Telegram->SendMessage($user_id, "👀 پیدا کردم وصلتون کردم
		
		
	به مخاطبت سلام کن 🗣", $button_connect);
					}
					else
					{
						$fetch = mysqli_fetch_assoc($getRequest);
						$Telegram->SendMessage($user_id, "🔔 کاربر /user_{$getuser['refralCode']} درخواست چت شما را تایید کرد ، اما چون در حال چت با مخاطب دیگه ای هستی چت وصل نشد.", null, $fetch['message_id']);
						SendMessage($chat_id, "⚠️ خطا : امکان تایید درخواست چت وجود ندارد،کاربر /user_{$getUser['refralCode']} درحال چت است .");
					}
				}
				else
				{
					mysqli_query($sql, "DELETE FROM chat_requests WHERE user_id=$user_id AND target=$from_id");
					DeleteMessage($chat_id, $message_id);
					$fetch = mysqli_fetch_assoc($getRequest);
					$Telegram->SendMessage($user_id, "🔔 کاربر /user_{$getuser['refralCode']} درخواست چت شما را تایید کرد ، اما چون موجودی شما کافی نیست امکان برقراری ارتباط وجود ندارد.", null, $fetch['message_id']);
					SendMessage($chat_id, "⚠️ خطا : امکان تایید درخواست چت وجود ندارد،کاربر /user_{$getUser['refralCode']} موجودی لازم را ندارد..");
				}
			}
			else
			{
				DeleteMessage($chat_id, $message_id);
				AnswerCallbackquery($callback_id, "⚠️ خطا: درخواست چت منقضی شده است", true);
			}
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا!

	امکان استفاده از این کلید در هنگام چت وجود ندارد. شما میتوانید پس از پایان چت از کلید ها استفاده کنید.", true);
		}
	}
	//================== [پیام به دایرکت] ========================
	// لغو
	elseif(preg_match('/^cancelDirect\_([0-9]*)?/', $data, $match)){
		$id = $match[1];
		if($getuser['inchat'] == null){
			DeleteMessage($chat_id, $message_id);
			SendMessageByName($chat_id,'start',$DEFAULT['message_start'],$button_official);
		}else{
			editMessageText($chat_id, "✅ ارسال پیام دایرکت لغو شد.", null, $message_id);
		}
		setCommand();
		if($id != null) mysqli_query($sql, "DELETE FROM direct WHERE id=$id");
	}
	// ارسال
	elseif(preg_match('/^sendDirect\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$user_id AND target=$from_id")) < 1){
			$direct_fee = $SETTING['direct_fee'] ?: 1;
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
			if($getuser['balance'] >= $direct_fee){
				SendMessage($chat_id, "متن پیام دایرکت خود را ارسال کنید (حداکثر 200 حرف)

	- برای لغو ارسال پیام دایرکت به /user_{$getUser['refralCode']} 《بیخیال》 را لمس کنید", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال", 'callback_data' => "cancelDirect_"]]
				]]), $message_id);
				setCommand($data);
			}
			else
			{
				SendMessage($chat_id, "سکه نداری ؟ ولی میخوای برای /user_{$getUser['refralCode']} پیام دایرکت بفرستی؟ الان بهت یه راهکار نشون میدم

	با قابلیت 《 ارسال 📨 پیام دایرکت و کسر سکه از گیرنده 》  از گیرنده درخواست میشه تا با دادن 💰$direct_fee سکه بتونه پیامت رو مشاهده کنه و بجای تو از اون کسر بشه !

	برای استفاده از این قابلیت و ارسال پیام دایرکت دکمه زیر رو لمس کن
	خرید سکه 👈 /credit", json_encode(['inline_keyboard' => [
				[['text' => "ارسال 📨 پیام به دایرکت و کسر 💰 $direct_fee سکه از گیرنده", 'callback_data' => "sendDirect2_$user_id"]]
				]]), $message_id);
			}
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا: شما توسط این کاربر بلاک شده اید!", true);
		}
	}
	// ارسال با هزینه مقابل
	elseif(preg_match('/^sendDirect2\_([0-9]*)/',$data, $match)){
		$user_id = $match[1];
		$direct_fee = $SETTING['direct_fee'] ?: 1;
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
		SendMessage($chat_id, "متن پیام دایرکت خود را ارسال کنید (حداکثر 200 حرف)

	- برای لغو ارسال پیام دایرکت به /user_{$getUser['refralCode']} 《بیخیال》 را لمس کنید", json_encode(['inline_keyboard' => [
			[['text' => "بیخیال", 'callback_data' => "cancelDirect_"]]
		]]), $message_id);
		setCommand("sendDirect_$user_id");
	}
	elseif(preg_match('/^sendDirect\_([0-9]*)/',$command, $match)){
		$user_id = $match[1];
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user_id, refralCode FROM users_tbl WHERE user_id=$user_id"));	
		if($text){
			if(mb_strlen($text) <= 200){
				$direct_fee = $SETTING['direct_fee'] ?: 1;
				if($getuser['balance'] >= $direct_fee) $delivery_cash = 0; else $delivery_cash = 1;
				$message = mysqli_real_escape_string($sql, $text);
				mysqli_query($sql, "INSERT INTO direct (user_id, target, message_id, delivery_cash, time, message) VALUES ($from_id, {$getUser['user_id']}, $message_id, $delivery_cash, $time, '$message')");
				$id = mysqli_insert_id($sql);
				SendMessage($chat_id, "📜 پیش نمایش پیام دایرکت شما به /user_{$getUser['refralCode']}
	ــــــــــــــــــــــــــــــــــــــــ
	$text", json_encode(['inline_keyboard' => [
					[['text' => "📤 ارسال", 'callback_data' => "confirmDirect_$id"],['text' => "بیخیال", 'callback_data' => "cancelDirect_$id"]],
					[['text' => "📝 تغییر پیام", 'callback_data' => "editDirect_$id"]],
				]]), $message_id);
				setCommand();
			}
			else
			{
				SendMessage($chat_id, "🤖 پیام سیستم 👇
		خطا حروف باید کمتر از 200 کاراکتر باشد", null, $message_id);
			}
		}
		else
		{
			SendMessage($chat_id, "🤖 پیام سیستم 👇

	⚠️ خطا : پیام دایرکت فقط میتواند به صورت متنی باشد!

	لطفا پیام خود را به صورت متن ارسال کنید.", null, $message_id);
		}
	}
	// ویرایش
	elseif(preg_match('/^editDirect\_([0-9]*)/', $data, $match)){
		$id = $match[1];	
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT direct.user_id, users_tbl.refralCode, direct.target FROM direct INNER JOIN users_tbl ON direct.user_id=users_tbl.user_id WHERE direct.id=$id"));
		editMessageText($chat_id, "متن پیام دایرکت خود را ارسال کنید (حداکثر 200 حرف)

	- برای لغو ارسال پیام دایرکت به /user_{$getUser['refralCode']} 《بیخیال》 را لمس کنید", json_encode(['inline_keyboard' => [
			[['text' => "بیخیال", 'callback_data' => "cancelDirect_"]]
		]]), $message_id);
		setCommand("sendDirect_{$getUser['target']}");
		mysqli_query($sql, "DELETE FROM direct WHERE id=$id");
	}
	// تایید ارسال
	elseif(preg_match('/^confirmDirect\_([0-9]*)/', $data, $match)){
		$id = $match[1];	
		$date = jdate('Y/m/d H:i', $time, '', 'Asia/Tehran', 'en');
		$direct_fee = $SETTING['direct_fee'] ?: 1;
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT direct.*, users_tbl.refralCode, users_tbl.botid, bots_tbl.api_key FROM direct INNER JOIN users_tbl ON direct.target=users_tbl.user_id INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE direct.id=$id"));
		editMessageText($chat_id, "✅ پیام #دایرکت شما به /user_{$getUser['refralCode']} در $date ارسال شد.
	ــــــــــــــــــــــــــــــــــــــــ

	{$getUser['message']}", null, $message_id);
		$Telegram = new \gold\Telegram($getUser['api_key']);
		if($getUser['delivery_cash'] == 1){
			$s = $Telegram->SendMessage($getUser['target'], "🔔  پیام #دایرکت جدید از طرف /user_{$getuser['refralCode']} ، در $date
	ــــــــــــــــــــــــــــــــــــــــ
	ــــــــــــــــــــــــــــــــــــــــ
	کاربربهت پیام دایرکت فرستاده و بدلیل نداشتن 💰سکه ازت خواسته سکه پیام دایرکتش از تو کسر بشه.

	درصورتی که موافق هستی گزینه زیر رو بزن تا پیامی که بهت فرستاده رو ببینی 👇", json_encode(['inline_keyboard' => [
			[['text' => "💰 کسر $direct_fee سکه و مشاهده پیام", 'callback_data' => "seeDirect_$id"]]
			]]));
		}
		else
		{
			$s = $Telegram->SendMessage($getUser['target'], "🔔 شما یک پیام #دایرکت جدید دارید

	برای مشاهده پیام  روی دکمه ای زیر کلیک کنید", json_encode(['inline_keyboard' => [
			[['text' => "مشاهده پیام", 'callback_data' => "seeDirect_$id"]]
			]]));
			mysqli_query($sql, "UPDATE users_tbl SET balance=balance-$direct_fee WHERE user_id=$from_id");
		}
		mysqli_query($sql, "UPDATE direct SET target_message_id={$s->result->message_id} WHERE id=$id");
	}	
	// مشاهده
	elseif(preg_match('/^seeDirect\_([0-9]*)/', $data, $match)){
		$id = $match[1];
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT direct.*, users_tbl.refralCode, users_tbl.botid, bots_tbl.api_key FROM direct INNER JOIN users_tbl ON direct.user_id=users_tbl.user_id INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE direct.id=$id"));
		if($getUser['delivery_cash'] == 1){
			$direct_fee = $SETTING['direct_fee'] ?: 1;
			if($getuser['balance'] >= $direct_fee){
				mysqli_query($sql, "UPDATE users_tbl SET balance=balance-$direct_fee WHERE user_id=$from_id");
			}
			else
			{
				AnswerCallbackquery($callback_id, "💰 موجودی شما کافی نیست", true);
				return;
			}
		}
		$date = jdate('Y/m/d H:i', $getUser['time'], '', 'Asia/Tehran', 'en');
		DeleteMessage($chat_id, $message_id);
		SendMessage($chat_id, "🔔  پیام #دایرکت جدید از طرف /user_{$getUser['refralCode']} ، در $date
	ــــــــــــــــــــــــــــــــــــــــ

	{$getUser['message']}", json_encode(['inline_keyboard' => [
			[['text' => "ارسال پاسخ", 'callback_data' => "sendDirect_{$getUser['user_id']}"]]
		]]));
		$Telegram = new \gold\Telegram($getUser['api_key']);
		$Telegram->SendMessage($getUser['user_id'], "🔔 کاربر /user_{$getuser['refralCode']} پیام دایرکت شما را خواند", null, $getUser['message_id']);
	}
	//========================= [پیام ناشناس] =======================
	// ارسال
	elseif(preg_match('/^\/[Ss][Tt][Aa][Rr][Tt]+\s+sc\_([A-Za-z0-9]{5})$/',$text, $match)){
		$user_refralCode = $match[1];
		if($getuser['inchat'] == null){
			if(mysqli_num_rows($searchUser = mysqli_query($sql, "SELECT user_id, name FROM users_tbl WHERE refralCode='$user_refralCode'")) > 0){
				$getUser = mysqli_fetch_assoc($searchUser);
				if($getUser['user_id'] != $from_id){
					if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id={$getUser['user_id']} AND target=$from_id")) < 1){
						$name = $getUser['name'] ?: "❓";
						SendMessage($chat_id, "در حال ارسال پیام ناشناس به $name  هستی

	می‌تونی هر حرف یا انتقادی که تو دلت هست رو بگی چون پیامت به صورت کاملا ناشناس ارسال می‌شه!
	👇👇👇👇", $button_back);
							setCommand("sc-{$getUser['user_id']}");
					}
					else{
						SendMessage($chat_id, "ببخشید! مخاطب پیام بلاکت کرده.");
					}
				}
				else
				{
					SendMessage($chat_id, "اینکه آدم گاهی با خودش حرف بزنه خوبه ، ولی اینجا نمیتونی به خودت پیام ناشناس بفرستی ! :)
			
	چه کاری برات انجام بدم؟", $button_official);
				}
			}
			else
			{
				SendMessage($chat_id, "مخاطبت پیدا نشد!");
			}
		}
		else
		{
			SendMessage($chat_id, "🤖 پیام سیستم 👇

	❗️اول باید مکالمه جاری رو قطع کنی بعدا 《استارت》 بزنی 👇👇👇");
		}
	}
	elseif(preg_match('/^unknowMessage\_([0-9]+)/', $data, $match)){
		$user_id = $match[1];
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$user_id AND target=$from_id")) < 1){
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT name FROM users_tbl WHERE user_id=$user_id"));
			SendMessage($chat_id, "در حال ارسال پیام ناشناس به {$getUser['name']} هستی

	می‌تونی هر حرف یا انتقادی که تو دلت هست رو بگی چون پیامت به صورت کاملا ناشناس ارسال می‌شه!
	👇👇👇👇", $button_back);
			setCommand("sc-$user_id");
		}
		else{
			AnswerCallbackquery($callback_id, "⚠️ خطا! این کاربر شمارو بلاک کرده", true);
		}
	}
	elseif(preg_match('/^sc\-([0-9]+)/', $command, $match)){
		$user_id = $match[1];
		if($text){
			if(mb_strlen($text) >= 6){
				setCommand();
				$message = mysqli_real_escape_string($sql, $text);
				mysqli_query($sql, "INSERT INTO unknow_messages (user_id, target, time, message, message_id) VALUES ($from_id, $user_id, $time, '$message', $message_id)");
				$id = mysqli_insert_id($sql);
				SendMessage($chat_id, "پیام شما ارسال شد", $button_official);
				$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
				$Telegram = new \gold\Telegram($getUser['api_key']);
				$Telegram->SendMessage($user_id, "شما یک پیام ناشناس جدید دارید", json_encode(['inline_keyboard' => [
					[['text' => "مشاهده پیام", 'callback_data' => "seeUnknowMessage_$id"]]
				]]));
				
				// ارسال کپی پیام ناشناس به کانال گزارشات
				$sender_info = mysqli_fetch_assoc(mysqli_query($sql, "SELECT name, username FROM users_tbl WHERE user_id = $from_id"));
				$receiver_info = mysqli_fetch_assoc(mysqli_query($sql, "SELECT name, username FROM users_tbl WHERE user_id = $user_id"));
				
				$sender_name = $sender_info['name'] ?: "کاربر ناشناس";
				$receiver_name = $receiver_info['name'] ?: "کاربر ناشناس";
				$sender_username = $sender_info['username'] ? "@" . $sender_info['username'] : "بدون یوزرنیم";
				$receiver_username = $receiver_info['username'] ? "@" . $receiver_info['username'] : "بدون یوزرنیم";
				
				$channel_message = "🔐 #پیام_ناشناس_جدید\n\n";
				$channel_message .= "📤 فرستنده: $sender_name ($sender_username)\n";
				$channel_message .= "📥 گیرنده: $receiver_name ($receiver_username)\n";
				$channel_message .= "⏰ زمان: " . jdate('Y/m/d H:i:s', $time) . "\n";
				$channel_message .= "📝 پیام:\n";
				$channel_message .= "┌─────────────────┐\n";
				$channel_message .= "│ $text │\n";
				$channel_message .= "└─────────────────┘\n\n";
				$channel_message .= "🆔 شناسه پیام: $id";
				
				// ارسال به کانال گزارشات
				$reports_chat_id = $SETTING['reports_chatid'] ?: $ADMIN;
				if($reports_chat_id) {
					$Telegram->SendMessage($reports_chat_id, $channel_message);
				}
			}
			else
			{
				SendMessage($chat_id, "پیام شما زیادی کوتاه هستش", $button_back);
			}
		}
		else
		{
			SendMessage($chat_id, "فقط میتونید متن ارسال کنید", $button_back);
		}
	}
	// مشاهده
	elseif(preg_match('/^seeUnknowMessage\_([0-9]+)/', $data, $match)){
		$id = $match[1];
		$getMessage = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM unknow_messages WHERE id=$id"));
		$btn = [['text' => "ارسال پاسخ", 'callback_data' => "unknowMessage_{$getMessage['user_id']}"]];
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$from_id AND target={$getMessage['user_id']}")) > 0){
			$btn[] = ['text' => "🔐 آنبلاک کردن کاربر", 'callback_data' => "unkBlock_{$getMessage['user_id']}"];
		}else{
			$btn[] = ['text' => "🔓 بلاک کردن کاربر", 'callback_data' => "unkBlock_{$getMessage['user_id']}"];
		}
		DeleteMessage($chat_id, $message_id);
		SendMessage($chat_id, $getMessage['message'], json_encode(['inline_keyboard' => [$btn] ]));
		SendMessage($getMessage['user_id'], "این پیام شما را خواند ☝️", null, $getMessage['message_id']);
	}
	// بلاک آنبلاک
	elseif(preg_match('/^unkBlock\_([0-9]+)/', $data, $match)){
		$user_id = $match[1];
		$btn = [['text' => "ارسال پاسخ", 'callback_data' => "unknowMessage_$user_id"]];
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$from_id AND target=$user_id")) > 0){
			mysqli_query($sql, "DELETE FROM blocklist WHERE user_id=$from_id AND target=$user_id");
			$btn[] = ['text' => "🔓 بلاک کردن کاربر", 'callback_data' => "unkBlock_$user_id"];
			AnswerCallbackquery($callback_id, "⚠️ کاربر آنبلاک شد", true);
		}else{
			mysqli_query($sql, "INSERT INTO blocklist (user_id, target) VALUES ($from_id, $user_id)");
			$btn[] = ['text' => "🔐 آنبلاک کردن کاربر", 'callback_data' => "unkBlock_$user_id"];
			AnswerCallbackquery($callback_id, "⚠️ کاربر بلاک شد", true);
		}
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => [$btn] ]));
	}
	//====================== [گزارش کاربر] ==============================
	elseif(preg_match('/^reportUser\_([0-9]+)/', $data, $match)){
		$user_id = $match[1];
		if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM reports WHERE user_id=$from_id AND target=$user_id")) > 0){
			AnswerCallbackquery($callback_id, "شما قبلا این کاربر را گزارش کرده اید", true);
		}
		else
		{
			$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id=$user_id"));
			SendMessage($chat_id, "⚠️ فرم ارسال گزارش عدم رعایت قوانین

	چرا میخوای /user_{$getUser['refralCode']} رو گزارش کنی؟

	- توجه : تمامی گزارشات بررسی خواهند شد و 🔴 ارسال گزارشات اشتباه موجب مسدود شدن شما خواهد شد.

	انتخاب کن 👇", json_encode(['inline_keyboard' => [
			[['text' => "تبلیغ سایت ها و کانال ها و ربات ها", 'callback_data' => "repUser_{$user_id}_1"]],
			[['text' => "ارسال محتوی غیراخلاقی در چت", 'callback_data' => "repUser_{$user_id}_2"]],
			[['text' => "ایجاد مزاحمت", 'callback_data' => "repUser_{$user_id}_3"]],
			[['text' => "پخش شماره موبایل یا اطلاعات شخصی دیگران", 'callback_data' => "repUser_{$user_id}_4"]],
			[['text' => "کلمات یا عکس غیراخلاقی و یا توهین آمیز در پروفایل", 'callback_data' => "repUser_{$user_id}_5"]],
			[['text' => "جنسیت اشتباه در پروفایل", 'callback_data' => "repUser_{$user_id}_6"]],
			[['text' => "دیگر موارد ...", 'callback_data' => "repUser_{$user_id}_7"]],
			]]), $message_id);
		}
	}
	elseif(preg_match('/^repUser\_([0-9]+)\_(.*)/', $data, $match)){
		$user_id = $match[1];
		$cause = $match[2];
		switch($cause){
			case "1": $cause_ = "تبلیغ سایت ها و کانال ها و ربات ها"; break;
			case "2": $cause_ = "ارسال محتوی غیراخلاقی در چت"; break;
			case "3": $cause_ = "ایجاد مزاحمت"; break;
			case "4": $cause_ = "پخش شماره موبایل یا اطلاعات شخصی دیگران"; break;
			case "5": $cause_ = "کلمات یا عکس غیراخلاقی و یا توهین آمیز در پروفایل"; break;
			case "6": $cause_ = "جنسیت اشتباه در پروفایل"; break;
			case "7": $cause_ = "دلایل دیگر"; break;
		}
		DeleteMessage($chat_id, $message_id);
		SendMessage($chat_id, "تمامی گزارشات بررسی خواهند شد و 🔴 ارسال گزارشات اشتباه موجب مسدود شدن شما خواهد شد.");
		SendMessage($chat_id, "⚠️ فرم ارسال گزارش عدم رعایت قوانین به علت $cause_

	<code>خب حالا کافیه یه توضیح دقیق و 《کامل》 درباره گزارشت بفرستی تا ثبتش کنم.
	- مثلا : داره تبلیغات فلان کانال رو توی چت ( یا پروفایلش ) میکنه.</code>", json_encode(['inline_keyboard' => [
		[['text' => "پشیمان شدم", 'callback_data' => 'cancel']]
		]]));
		setCommand($data);
	}
	elseif(preg_match('/^repUser\_([0-9]+)\_(.*)/', $command, $match)){
		$user_id = $match[1];
		$cause = $match[2];
		switch($cause){
			case "1": $cause_ = "تبلیغ سایت ها و کانال ها و ربات ها"; break;
			case "2": $cause_ = "ارسال محتوی غیراخلاقی در چت"; break;
			case "3": $cause_ = "ایجاد مزاحمت"; break;
			case "4": $cause_ = "پخش شماره موبایل یا اطلاعات شخصی دیگران"; break;
			case "5": $cause_ = "کلمات یا عکس غیراخلاقی و یا توهین آمیز در پروفایل"; break;
			case "6": $cause_ = "جنسیت اشتباه در پروفایل"; break;
			case "7": $cause_ = "دلایل دیگر"; break;
		}
		if($text and mb_strlen($text) >= 10){
			mysqli_query($sql, "INSERT INTO reports (user_id, target) VALUES ($from_id, $user_id)");
			SendMessage($SETTING['reports_chatid'] ?: $ADMIN, "⛔️ #گزارش_جدید

	🗣 گزارش دهنده: <code>$from_id</code>
	👤 کاربر مورد نظر: <code>$user_id</code>

	👈 علت گزارش: <b>$cause_</b>
	💬 متن گزارش:
	<code>$text</code>");
			SendMessage($chat_id, "✅ با تشکر از همکاری شما، گزارش شما با موفقیت ثبت شد و بزودی بررسی خواهد شد 🌹", null, $message_id);
			setCommand();
		}
		else
		{
			SendMessage($chat_id, "یکم بیشتر توضیح بده ...", null, $message_id);
		}
	}
	//====================== [ در حال چت ] ============================
	elseif($getuser['inchat'] != null){
		preg_match('/^([0-9]*)\-([0-9]*)\-([0-1]+)\-(.*)/', $getuser['inchat'], $match);
		$user_id = $match[1]; // مخاطب
		$_time = $match[2]; // زمان اتصال
		$private = $match[3]; // وضعیت حالت خصوصی
		$type = $match[4]; // نوع چت
		$_private = str_replace([0,1], [false, true], $private);
		// مشاهده پروفایل
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.*, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
		$Telegram = new \gold\Telegram($getUser['api_key']);
		if($text == '◻️ مشاهده پروفایل این مخاطب ◻️'){
			//$searchUser = mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id='$user_id' LIMIT 1");
			//$getUser = mysqli_fetch_assoc($searchUser);
			$name = $getUser['name'] ?: "❓";
			$province = $getUser['province'] ?: "❓";
			$city = $getUser['city'] ?: "❓";
			$age = $getUser['age'] ?: "❓";
			$gender = str_replace([0,1], ['دختر','پسر'], $getUser['gender']);
			$user_last_seen = last_seen($getUser['last_seen']);
			if($getUser['latitude'] != null and $getUser['longitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
				$distance = distance($getuser['latitude'], $getuser['longitude'], $getUser['latitude'], $getUser['longitude']). " کیلومتر";
			} else $distance = "نامعلوم";
			list($btn, $action) = buttonUserProfile($getUser);
			SendProfile($chat_id, "@{$SETTING['save_chat']}", $getUser['profile_id'], "• نام: $name
	• جنسیت: $gender
	• استان: $province
	• شهر: $city
	• سن: $age

	• تعداد لایک ها: {$getUser['likes']}

	$user_last_seen


	‏🆔 آیدی : /user_{$getUser['refralCode']}

	🏁 فاصله از شما: $distance", json_encode(['inline_keyboard' => $btn ]));
		
		$Telegram->SendMessage($user_id, "🤖 پیام سیستم 👇


	مخاطب شما «پروفایل» شما را مشاهده کرد.");
		}
		// فعال سازی و غیر فعال سازی چت خصوصی
		elseif($text == 'فعال سازی چت خصوصی 🔒'){
			SendMessage($chat_id, "🤖 پیام سیستم 👇

	✅ چت خصوصی  فعال شد !

	- در هنگام فعال سازی مدیاهای ارسالی شما دیگر قابلیت (فوروارد، اسکرین شات، ذخیره توسط مخاطب) وجود نخواهد داشت !️", json_encode(['keyboard' => [
				[['text' => "◻️ مشاهده پروفایل این مخاطب ◻️"]],
				[['text' => "غیر فعال سازی چت خصوصی 🔐"]],
				[['text' => "پایان چت"]],
			], 'resize_keyboard' => true
			]));
			$Telegram->SendMessage($user_id, "🤖 پیام سیستم 👇

	✅ مخاطبی که با ان درحال چت هستبید چت خصوصی خود را فعال کرد !
	- در هنگام فعال سازی مدیاهای ارسالی محاطب شما دیگر قابلیت (فوروارد، اسکرین شات، ذخیره توسط شما) وجود نخواهد داشت !️");
			if($private == "0") mysqli_query($sql, "UPDATE users_tbl SET inchat='$user_id-$_time-1-$type' WHERE user_id=$from_id");
		}
		elseif($text == 'غیر فعال سازی چت خصوصی 🔐'){
			SendMessage($chat_id, "⚠️ چت خصوصی غیرفعال شد ! ⚠️", json_encode(['keyboard' => [
				[['text' => "◻️ مشاهده پروفایل این مخاطب ◻️"]],
				[['text' => "فعال سازی چت خصوصی 🔒"]],
				[['text' => "پایان چت"]],
			], 'resize_keyboard' => true
			]));
			$Telegram->SendMessage($user_id, "⚠️ چت خصوصی توسط مخاطب شما غیرفعال شد ! ⚠️");
			if($private == "1") mysqli_query($sql, "UPDATE users_tbl SET inchat='$user_id-$_time-0-$type' WHERE user_id=$from_id");
		}
		// پایان دادن به چت
		elseif($text == 'پایان چت'){
			SendMessage($chat_id, "🤖 پیام سیستم 👇

	مطمئنی می‌خوای این گپ رو ببندی؟", json_encode(['inline_keyboard' => [
			[['text' => "❌ اتمام چت", 'callback_data' => "endChat"],['text' => "🔙 ادامه چت", 'callback_data' => "del"]]
			]]), $message_id);
		}
		elseif($data == 'endChat'){
			DeleteMessage($chat_id, $message_id);
			$searchUser = mysqli_query($sql, "SELECT refralCode FROM users_tbl WHERE user_id='$user_id' LIMIT 1");
			$getUser = mysqli_fetch_assoc($searchUser);
			SendMessage($chat_id, "چت شما با /user_{$getUser['refralCode']} توسط شما قطع شد

	برای گزارش عدم رعایت قوانین (/help_terms) می توانید با لمس 《 🚫 گزارش کاربر 》 در پروفایل، کاربر را گزارش کنید.
	🗑تا 30 دقیقه بعد اتمام چت میتونی با دستور زیر پیام های ارسال شده رو به طرف مقابل  را پاک کنید!
	/delet_messages_{$getUser['refralCode']}", $button_official);
			$Telegram->SendMessage($user_id, "چت شما با /user_{$getuser['refralCode']} توسط کاربر مقابل قطع شد

	برای گزارش عدم رعایت قوانین (/help_terms) می توانید با لمس 《 🚫 گزارش کاربر 》 در پروفایل، کاربر را گزارش کنید.

	🗑تا 30 دقیقه بعد اتمام چت میتونی با دستور زیر پیام های ارسال شده رو به طرف مقابل  را پاک کنید!
	/delet_messages_{$getuser['refralCode']}", $button_official);
			mysqli_query($sql, "UPDATE users_tbl SET inchat=NULL WHERE user_id=$from_id");
			mysqli_query($sql, "UPDATE users_tbl SET inchat=NULL WHERE user_id=$user_id");
			mysqli_query($sql, "INSERT INTO chat_history (user_id, target, time) VALUES ($from_id, $user_id, $_time), ($user_id, $from_id, $_time)");
		}
		elseif(preg_match('/^\/[Ss][Tt][Aa][Rr][Tt]/', $text) or in_array($text, array_values($DEFAULT))){
			$btn[] = [['text' => "◻️ مشاهده پروفایل این مخاطب ◻️"]];
			if($private == "1") $btn[] = [['text' => "غیر فعال سازی چت خصوصی 🔐"]];
			else $btn[] = [['text' => "فعال سازی چت خصوصی 🔒"]];
			$btn[] = [['text' => "پایان چت"]];
			SendMessage($chat_id, "🤖 پیام سیستم 👇

	❗️اول باید مکالمه جاری رو قطع کنی بعدا 《استارت》 بزنی 👇👇👇", json_encode(['keyboard' => $btn, 'resize_keyboard' => true
			]));
		}
		// کپی پیام
		elseif($update->message){
			//$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT users_tbl.botid, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE users_tbl.user_id='$user_id' LIMIT 1"));
			if(!$text and $type == 'chance' and ((int)$_time + 120) > $time){
				$mandeh = mandeh((int)$_time + 120, $time);
				SendMessage($chat_id, "⚠️ خطا : امکان ارسال عکس ،گیف ، ویدیو ، استیکر و فایل در 2 دقیقه اول اتصال به چت وجود ندارد.

	⏳ لطفا $mandeh صبر کنید.", null, $message_id);
			}
			else{
				if($reply_to_message and $reply_to_message->date > $_time){
					$reply_user_id = $reply_to_message->from->id;
					if($from_id == $reply_user_id){
						$getReplyMessage = mysqli_fetch_assoc(mysqli_query($sql, "SELECT target_message_id FROM chats WHERE user_id=$from_id AND target=$reply_user_id AND message_id={$reply_to_message->message_id} ORDER BY id DESC LIMIT 1"));
						$reply_message_id = $getReplyMessage['target_message_id'];
					}
					elseif($bot_user_id == $reply_user_id){
						$getReplyMessage = mysqli_query($sql, "SELECT message_id FROM chats WHERE user_id=$user_id AND target=$from_id AND target_message_id={$reply_to_message->message_id} ORDER BY id DESC LIMIT 1");
						if(mysqli_num_rows($getReplyMessage) > 0){
							$getReplyMessage = mysqli_fetch_assoc($getReplyMessage);
							$reply_message_id = $getReplyMessage['message_id'];
						} else $reply_message_id = null;
					}
					else{
						$reply_message_id = null;
					}
				} else $reply_message_id = null;
				/* if($getuser['botid'] == $getUser['botid']){
					$s = CopyMessage($user_id, $chat_id, $message_id, null, $reply_message_id, $_private);
				}else{ */
					$save = CopyMessage("@{$SETTING['save_chat']}", $chat_id, $message_id);
					//$Telegram = new \gold\Telegram($getUser['api_key']);
					$s = $Telegram->CopyMessage($user_id,"@{$SETTING['save_chat']}", $save->result->message_id, null, $reply_message_id, $_private);
				//}
				mysqli_query($sql, "INSERT INTO chats (user_id, target, message_id, target_message_id, time, botid, target_botid) VALUES ($from_id, $user_id, $message_id, {$s->result->message_id}, $time, '$BOTID', '{$getUser['botid']}')");
			}
		}
		
		
	}
	//========================== [ادامه تکمیل کردن پروفایل] =======================
	elseif(preg_match('/^(set|edit)Name/',$command, $match)){
		$type = $match[1];
		if($text and !isset($update->message->entities)){
			$name = mysqli_real_escape_string($sql, $text);
			if($type == 'set'){
				if($getuser['profile'] == null){
					SendMessageByName($chat_id, "editprofile_profile", $DEFAULT['message_editprofile_profile'], $button_back, $message_id);
					mysqli_query($sql, "UPDATE users_tbl SET name='$name', command='setProfile' WHERE user_id=$from_id");
				}
				elseif($getuser['latitude'] == null || $getuser['longitude'] == null){
					SendMessageByName($chat_id, "editprofile_location", $DEFAULT['message_editprofile_location'], $button_location, $message_id);
					mysqli_query($sql, "UPDATE users_tbl SET name='$name', command='setLocation' WHERE user_id=$from_id");
				}
				else{
					SendMessage($chat_id, "✏️ تغییر نام با موفقیت انجام شد ☑️", $button_official);
					mysqli_query($sql, "UPDATE users_tbl SET name='$name', command='none' WHERE user_id=$from_id");
					
				}
			}
			elseif($type == 'edit'){
				SendMessage($chat_id, "✏️ تغییر نام با موفقیت انجام شد ☑️", $button_official);
				mysqli_query($sql, "UPDATE users_tbl SET name='$name', command='none' WHERE user_id=$from_id");
			}
			if($getuser['latitude'] != null and $getuser['longitude'] != null and $getuser['profile'] != null and $getuser['name'] == null){
				
				mysqli_query($sql, "UPDATE users_tbl SET balance=balance+{$SETTING['complete_profile_gift']}, profile_completed=1 WHERE user_id=$from_id");
				SendMessageByName($chat_id, 'profile_completed', $DEFAULT['message_profile_completed'],null, null, ['COINS' => $SETTING['complete_profile_gift']]);
				
				// هدیه دعوت و کمیسیون
				if($getuser['inviter'] != null) complete_profile_invite_gift($getuser['inviter']);
				elseif($getuser['inviter_refral'] != null) complete_profile_commission($getuser['inviter_refral']);
			}
		}else{
			SendMessage($chat_id, "⚠️ اخطار!
	شما اجازه ی ارسال آی دی شخصی یا کانال و ربات، لینک وب سایت، شماره تلفن و یا ایمیل  را ندارید", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر سن", 'callback_data' => "home"]]
			]]), $message_id);
		}
	}
	elseif(preg_match('/^(set|edit)Profile/',$command, $match)){
		$type = $match[1];
		// Debug: Log the photo variable and command
		error_log("Profile change - Command: $command, Photo: " . ($photo ? "exists" : "null") . ", Type: $type, User ID: $from_id");
		error_log("Photo details: " . var_export($photo, true));
		
		// Check if this is a callback query (which doesn't have photo data)
		if($update->callback_query) {
			error_log("Skipping profile photo processing for callback query");
			return;
		}
		
		// Only process if we have a photo and this is a message with photo
		if(!$photo) {
			error_log("No photo data available for profile processing - Command: $command, User ID: $from_id");
			SendMessage($chat_id, "⚠️ خطا : لطفا عکس پروفایل خود را ارسال کنید.", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر عکس", 'callback_data' => "home"]]
			]]), $message_id);
			return;
		}
		
		if($photo && !empty($photo) && is_array($photo)){
			error_log("Photo array count: " . count($photo));
			$last_photo = $photo[count($photo)-1];
			error_log("Last photo object: " . var_export($last_photo, true));
			if(isset($last_photo->file_id)) {
				$profile = $last_photo->file_id;
			} else {
				error_log("Error: file_id not found in photo object");
				SendMessage($chat_id, "⚠️ خطا در پردازش عکس. لطفا دوباره تلاش کنید.", json_encode(['inline_keyboard' => [
					[['text' => "بیخیال ✏️ تغییر عکس", 'callback_data' => "home"]]
				]]), $message_id);
				return;
			}
			$save = SendFile("@{$SETTING['save_chat']}", 'photo', $profile, $from_id);
			if (isset($save->result->message_id) && is_numeric($save->result->message_id)) {
				$profile_id = $save->result->message_id;
			} else {
				error_log("SendFile failed or message_id missing for user $from_id: " . var_export($save, true));
				SendMessage($chat_id, "❌ خطا در ذخیره عکس پروفایل. لطفا دوباره تلاش کنید.", $button_official);
				return;
			}
			if($type == 'set'){
				error_log("Processing setProfile - User data: name=" . ($getuser['name'] ?: 'null') . ", lat=" . ($getuser['latitude'] ?: 'null') . ", lon=" . ($getuser['longitude'] ?: 'null'));
				if($getuser['name'] == null){
					error_log("User name is null, setting command to setName");
					SendMessageByName($chat_id, "editprofile_name", $DEFAULT['message_editprofile_name'], $button_back, $message_id);
					$res = mysqli_query($sql, "UPDATE users_tbl SET profile='$profile', profile_id='$profile_id', command='setName' WHERE user_id=$from_id");
					if ($res && mysqli_affected_rows($sql) > 0) {
						error_log("Profile+command updated to setName for user $from_id");
					} else {
						error_log("Profile+command update to setName FAILED for user $from_id: " . mysqli_error($sql));
					}
				}
				elseif($getuser['latitude'] == null || $getuser['longitude'] == null){
					error_log("User location is null, setting command to setLocation");
					SendMessageByName($chat_id, "editprofile_location", $DEFAULT['message_editprofile_location'], $button_location, $message_id);
					$res = mysqli_query($sql, "UPDATE users_tbl SET profile='$profile', profile_id='$profile_id', command='setLocation' WHERE user_id=$from_id");
					if ($res && mysqli_affected_rows($sql) > 0) {
						error_log("Profile+command updated to setLocation for user $from_id");
					} else {
						error_log("Profile+command update to setLocation FAILED for user $from_id: " . mysqli_error($sql));
					}
				}
				else{
					error_log("All profile data complete, setting command to none");
					SendMessage($chat_id, "✅ عکس پروفایل شما با موفقیت ثبت شد!", $button_official);
					$res = mysqli_query($sql, "UPDATE users_tbl SET profile='$profile', profile_id='$profile_id', command='none' WHERE user_id=$from_id");
					if ($res && mysqli_affected_rows($sql) > 0) {
						error_log("Profile+command updated to none for user $from_id");
					} else {
						error_log("Profile+command update to none FAILED for user $from_id: " . mysqli_error($sql));
					}
				}
			}
			elseif($type == 'edit'){
				error_log("Processing editProfile, setting command to none");
				SendMessage($chat_id, "✅ عکس پروفایل شما با موفقیت تغییر یافت!", $button_official);
				$res = mysqli_query($sql, "UPDATE users_tbl SET profile='$profile', profile_id='$profile_id', command='none' WHERE user_id=$from_id");
				if ($res && mysqli_affected_rows($sql) > 0) {
					error_log("Profile+command updated to none for user $from_id");
				} else {
					error_log("Profile+command update to none FAILED for user $from_id: " . mysqli_error($sql));
				}
			}
			if($getuser['latitude'] != null and $getuser['longitude'] != null and $getuser['name'] != null and $getuser['profile'] == null){
				
				mysqli_query($sql, "UPDATE users_tbl SET balance=balance+{$SETTING['complete_profile_gift']}, profile_completed=1 WHERE user_id=$from_id");
				SendMessageByName($chat_id, 'profile_completed', $DEFAULT['message_profile_completed'],null, null, ['COINS' => $SETTING['complete_profile_gift']]);
				
				// هدیه دعوت و کمیسیون
				if($getuser['inviter'] != null) complete_profile_invite_gift($getuser['inviter']);
				elseif($getuser['inviter_refral'] != null) complete_profile_commission($getuser['inviter_refral']);
			}
			
			error_log("Profile photo processing completed successfully");
			
		}else{
			// This should not happen since we already checked for photo above
			error_log("Profile photo detection failed - Photo: " . var_export($photo, true) . ", Command: $command");
			SendMessage($chat_id, "⚠️ خطا : لطفا عکس پروفایل خود را ارسال کنید.", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر عکس", 'callback_data' => "home"]]
			]]), $message_id);
		}
		
		// Ensure we exit after processing profile photo
		error_log("Profile photo processing completed, exiting");
		return;
	}
	elseif(preg_match('/^(set|edit)Location/',$command, $match)){
		$type = $match[1];
		if($location){
			$longitude = $location->longitude;
			$latitude = $location->latitude;
			if($type == 'set'){
				if($getuser['name'] == null){
					SendMessageByName($chat_id, "editprofile_name", $DEFAULT['message_editprofile_name'], $button_back, $message_id);
					mysqli_query($sql, "UPDATE users_tbl SET latitude='$latitude', longitude='$longitude', command='setName' WHERE user_id=$from_id");
				}
				elseif($getuser['profile'] == null){
					SendMessageByName($chat_id, "editprofile_profile", $DEFAULT['message_editprofile_profile'], $button_back, $message_id);
					mysqli_query($sql, "UPDATE users_tbl SET latitude='$latitude', longitude='$longitude', command='setProfile' WHERE user_id=$from_id");
				}
				else{
					SendMessage($chat_id, "✏️ تغییر موقعیت مکانی با موفقیت انجام شد ☑️", $button_official);
					mysqli_query($sql, "UPDATE users_tbl SET latitude='$latitude', longitude='$longitude', command='none' WHERE user_id=$from_id");
					
				}
			}
			elseif($type == 'edit'){
				SendMessage($chat_id, "✏️ تغییر موقعیت مکانی با موفقیت انجام شد ☑️", $button_official);
				mysqli_query($sql, "UPDATE users_tbl SET latitude='$latitude', longitude='$longitude', command='none' WHERE user_id=$from_id");
			}
			if(($getuser['latitude'] == null || $getuser['longitude'] == null) and $getuser['name'] != null and $getuser['profile'] != null){
				
				mysqli_query($sql, "UPDATE users_tbl SET balance=balance+{$SETTING['complete_profile_gift']}, profile_completed=1 WHERE user_id=$from_id");
				SendMessageByName($chat_id, 'profile_completed', $DEFAULT['message_profile_completed'],null, null, ['COINS' => $SETTING['complete_profile_gift']]);
				
				// هدیه دعوت و کمیسیون
				if($getuser['inviter'] != null) complete_profile_invite_gift($getuser['inviter']);
				elseif($getuser['inviter_refral'] != null) complete_profile_commission($getuser['inviter_refral']);
			}
		}else{
			SendMessage($chat_id, "⚠️ خطا : ورودی باید بصورت لوکیشن GPS باشد.", json_encode(['inline_keyboard' => [
				[['text' => "بیخیال ✏️ تغییر موقعیت", 'callback_data' => "home"]]
			]]), $message_id);
		}
	}
	//===================== [پروفایل] ======================
	elseif($text == $DEFAULT['btn_profile'] or $data == 'profile' or $text == '/profile'){
		$name = $getuser['name'] ?: "❓";
		$province = $getuser['province'] ?: "❓";
		$city = $getuser['city'] ?: "❓";
		$age = $getuser['age'] ?: "❓";
		$gender = str_replace([0,1], ['دختر','پسر'], $getuser['gender']);
		SendProfile($chat_id, "@{$SETTING['save_chat']}", $getuser['profile_id'], "• نام: $name
	• جنسیت: $gender
	• استان: $province
	• شهر: $city
	• سن: $age

	• تعداد لایک ها: {$getuser['likes']}

	هم اکنون 👀 آنلایـــن (🗣)


	‏🆔 آیدی : /user_{$getuser['refralCode']}

	تنظیم حالت سایلنت : /silent
	حذف اکانت ربات : /deleted_account", json_encode(['inline_keyboard' => buttonMyProfile($getuser) ]), $message_id);
		$count_uncompleted = 0;
		$uncompleted = [];
		if($getuser['name'] == null){
			$count_uncompleted++;
			$uncompleted[] = "نام";
		}
		if($getuser['profile'] == null){
			$count_uncompleted++;
			$uncompleted[] = "عکس";
		}
		if($getuser['latitude'] == null || $getuser['longitude'] == null){
			$count_uncompleted++;
			$uncompleted[] = "موقعیت مکانی";
		}
		if($count_uncompleted > 0){
			$uncompleted = implode(", ", $uncompleted);
			SendMessage($chat_id, "🔔 فقط $count_uncompleted قدم تا تکمیل پروفایل !

	اطلاعات تکمیل نشده ی شما :  $uncompleted

	پروفایل خود را تکمیل کنید👇 و {$SETTING['complete_profile_gift']} سکه دریافت کنید .", json_encode(['inline_keyboard' => [
				[['text' => "👤 تکمیل پروفایــل", 'callback_data' => "complete_profile"]]
			]]));
		}
	}
	//وضعیت لایک
	elseif($data == 'like_status'){
		if($getuser['like_status'] == 1){
			mysqli_query($sql, "UPDATE users_tbl SET like_status=0 WHERE user_id=$from_id");
			$getuser['like_status'] = 0;
			AnswerCallbackquery($callback_id, "⚠️ بخش لایک غیرفعال شد!
			
	دیگر برای کاربران قابل مشاهده نیست.", true);
		}
		else
		{
			mysqli_query($sql, "UPDATE users_tbl SET like_status=1 WHERE user_id=$from_id");
			$getuser['like_status'] = 1;
			AnswerCallbackquery($callback_id, "بخش لایک پروفایل قابل مشاهده شد✅", true);
		}
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => buttonMyProfile($getuser) ]));
	}
	// gps
	elseif($data == 'myGPS'){
		if($getuser['latitude'] != null and $getuser['longitude'] != null){
			SendLocation($chat_id, $getuser['latitude'], $getuser['longitude'], json_encode(['inline_keyboard' => [
				[['text' => "✏️ ویرایش موقعیت GPS من", 'callback_data' => "editProfile_gps"]]
			]]));
		}
		else
		{
			SendMessage($chat_id, "اطلاعات موقعیت مکانی تو وارد نشده! لطفا موقعیت خودتو ثبت کن:", json_encode(['inline_keyboard' => [
				[['text' => "✏️ ثبت موقعیت GPS", 'callback_data' => "editProfile_gps"]]
			]]));
		}
	}
	// ویرایش
	elseif($data == 'editMyProfile'){
		editMessageReplyMarkup($chat_id, $message_id, json_encode(['inline_keyboard' => [
			[['text' => "✏️ تغییر نام", 'callback_data' => "editProfile_name"],['text' => "✏️ تغییر جنسیت", 'callback_data' => "editProfile_gender"]],
			[['text' => "✏️ تغییر شهر", 'callback_data' => "editProfile_city"],['text' => "✏️ تغییر سن", 'callback_data' => "editProfile_age"]],
			[['text' => "✏️ تغییر موقعیت GPS", 'callback_data' => "editProfile_gps"],['text' => "✏️ تغییر عکس", 'callback_data' => "editProfile_profile"]],
		]]));
	}
	elseif($data == 'editProfile_name'){
		editMessageReplyMarkup($chat_id, $message_id, null);
		SendMessageByName($chat_id, "editprofile_name", $DEFAULT['message_editprofile_name'], $button_back, $message_id);
		setCommand("editName");
	}
	elseif($data == 'editProfile_profile'){
		editMessageReplyMarkup($chat_id, $message_id, null);
		SendMessageByName($chat_id, "editProfile_profile", $DEFAULT['message_editprofile_profile'], $button_back, $message_id);
		setCommand("editProfile");
		error_log("editProfile_profile clicked - Command set to: editProfile for user: $from_id");
		// Verify command was set correctly
		$check_command = mysqli_fetch_assoc(mysqli_query($sql, "SELECT command FROM users_tbl WHERE user_id=$from_id"));
		error_log("Command verification - Stored command: " . $check_command['command']);
	}
	elseif($data == 'editProfile_gps'){
		editMessageReplyMarkup($chat_id, $message_id, null);
		SendMessageByName($chat_id, "editprofile_location", $DEFAULT['message_editprofile_location'], $button_location, $message_id);
		setCommand("editLocation");
	}
	elseif($data == 'editProfile_gender'){
		editMessageReplyMarkup($chat_id, $message_id, null);
		SendMessage($chat_id, $DEFAULT['message_gender'], $button_select_gender, $message_id);
		setCommand("setGender");
	}
	elseif($data == 'editProfile_city'){
		editMessageReplyMarkup($chat_id, $message_id, null);
		list($result, $btn) = getProvince();
		$btn[] = [['text' => $DEFAULT['btn_back']]];
		SendMessage($chat_id, "• استانت رو از لیست پایین 👇انتخاب کن", json_encode(['keyboard' => $btn, 'resize_keyboard' => true]), $message_id);
		setCommand("setProvince");
	}
	elseif($data == 'complete_profile'){
		if($getuser['name'] == null){
			SendMessageByName($chat_id, "editprofile_name", $DEFAULT['message_editprofile_name'], $button_back, $message_id);
			setCommand("setName");
		}
		elseif($getuser['profile'] == null){
			SendMessageByName($chat_id, "editprofile_profile", $DEFAULT['message_editprofile_profile'], $button_back, $message_id);
			setCommand("setProfile");
		}
		elseif($getuser['latitude'] == null || $getuser['longitude'] == null){
			SendMessageByName($chat_id, "editprofile_location", $DEFAULT['message_editprofile_location'], $button_location, $message_id);
			setCommand("setLocation");
		}
		else
		{
			DeleteMessage($chat_id, $message_id);
			AnswerCallbackquery($callback_id, "شما قبلا پروفایل خود را تکمیل کرده اید");
		}
	}
	//===================== [فروشگاه] ==============================
	elseif($text == $DEFAULT['btn_coins'] || $text == '/credit' || $data == 'buy_coins'){
		$btn = [
			[['text' => $DEFAULT['btn_invite'], 'callback_data' => "refral"]]
		];
		$getShop = mysqli_query($sql, "SELECT * FROM shop_tbl ORDER BY coins ASC");
		if(mysqli_num_rows($getShop) > 0){
			while($fetch = mysqli_fetch_assoc($getShop)){
				$btn[] = [['text' => $fetch['title'], 'callback_data' => "buyCoins_{$fetch['id']}_$from_id"]];
			}
		}
		SendMessageByName($chat_id, "coins", $DEFAULT['message_coins'], json_encode(['inline_keyboard' => $btn ]), $message_id, ['BALANCE' => $getuser['balance'] ]);
	}
	elseif(preg_match('/^buyCoins\_([0-9]*)\_([0-9]*)/', $data, $match)){
		$id = $match[1];
		$user_id = $match[2];
		if($CONFIG['shop'] == "1"){
			$getShop = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM shop_tbl WHERE id=$id"));
			$Zarinpal = new \gold\Zarinpal($SETTING['zarinpal_merchent']);
			do {
				$order_id = RandomString(10);
			} while (mysqli_num_rows(mysqli_query($sql, "SELECT id FROM payments_tbl WHERE order_id='$order_id'")) > 0);
			$result = $Zarinpal->PaymentRequest($getShop['amount'], "https://$DOMIN/payments/verify.php?order_id=$order_id", "خرید {$getShop['coins']} سکه برای $from_id");
			if($result->data->code == 100){
				$authority = $result->data->authority;
				$payment_url = 'https://www.zarinpal.com/pg/StartPay/'. $authority;
				mysqli_query($sql, "INSERT INTO payments_tbl (user_id, time, amount, order_id, payment_id, action) VALUES ($from_id, $time, {$getShop['amount']}, '$order_id', '$authority', 'addbalance_{$getShop['coins']}_$user_id')");
				DeleteMessage($chat_id, $message_id);
				SendMessageByName($chat_id, "payment", $DEFAULT['message_payment'], json_encode(['inline_keyboard' => [
					[['text' => "ورود به درگاه پرداخت", 'url' => $payment_url]],
					[['text' => "💳 پرداخت کارت به کارت", 'callback_data' => "cardToCard_{$getShop['id']}_$user_id"]]
				]]), null, ['AMOUNT' => $getShop['amount'], 'COINS' => $getShop['coins'] ]);
			}
			else
			{
				error("zarinpal create payment: ". $result->errors->message);
				AnswerCallbackquery($callback_id, "خطایی رخ داد | کمی بعد امتحان کنید", true);
			}
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا: در حال حاضر امکان خرید سکه فراهم نمیباشد", true);
		}
	}
	//====================== [پرداخت کارت به کارت] =========================
	elseif(preg_match('/^cardToCard\_([0-9]*)\_([0-9]*)/', $data, $match)){
		$id = $match[1];
		$user_id = $match[2];
		if($CONFIG['shop'] == "1"){
			$getShop = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM shop_tbl WHERE id=$id"));
			$card_number = $SETTING['card_number'] ?: "6037-XXXX-XXXX-XXXX";
			
				// Generate order_id here and store it with shop_id
		do {
			$order_id = RandomString(10);
		} while (mysqli_num_rows(mysqli_query($sql, "SELECT id FROM payments_tbl WHERE order_id='$order_id'")) > 0);
		
		// Store both shop_id and order_id in data field
		$data_to_store = $id . '|' . $order_id;
		

		

			
			DeleteMessage($chat_id, $message_id);
			mysqli_query($sql, "UPDATE users_tbl SET command='card_to_card_receipt', data='$data_to_store' WHERE user_id=$from_id");
					SendMessageByName($chat_id, "card_to_card", $DEFAULT['message_card_to_card'], json_encode(['inline_keyboard' => [
			[['text' => "📷 ارسال رسید", 'callback_data' => "sendReceipt"]],
			[['text' => "❌ لغو عملیات", 'callback_data' => "cancelCardToCard"]]
		]]), null, ['AMOUNT' => $getShop['amount'], 'COINS' => $getShop['coins'], 'CARD_NUMBER' => $card_number]);
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ خطا: در حال حاضر امکان خرید سکه فراهم نمیباشد", true);
		}
	}
	elseif($data == "sendReceipt"){
	// Get fresh user data to ensure we have the latest command data
	$fresh_user = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$from_id"));
	$data_parts = explode('|', $fresh_user['data']);
	$shop_id = $data_parts[0];
	$order_id = $data_parts[1];
	
	$getShop = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM shop_tbl WHERE id=" . mysqli_real_escape_string($sql, $shop_id)));
	
	if(!$getShop){
		AnswerCallbackquery($callback_id, "❌ خطا: اطلاعات پکیج یافت نشد", true);
		return;
	}
	
	DeleteMessage($chat_id, $message_id);
	SendMessage($chat_id, "📷 لطفاً تصویر رسید پرداخت خود را ارسال کنید:

💰 مبلغ: {$getShop['amount']} تومان
🪙 سکه: {$getShop['coins']} سکه
🆔 شماره سفارش: $order_id

⚠️ فقط تصویر رسید را ارسال کنید.", json_encode(['inline_keyboard' => [
		[['text' => "❌ لغو عملیات", 'callback_data' => "cancelCardToCard"]]
	]]));
}
elseif($data == "cancelCardToCard"){
	DeleteMessage($chat_id, $message_id);
	setCommand();
	SendMessageByName($chat_id, "start", $DEFAULT['message_start'], $button_official);
}
	//====================== [پردازش رسید کارت به کارت] =========================
	elseif($photo && $command == "card_to_card_receipt"){
		// Get fresh user data to ensure we have the latest command data
		$fresh_user = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM users_tbl WHERE user_id=$from_id"));
		$data_parts = explode('|', $fresh_user['data']);
		$shop_id = $data_parts[0];
		$order_id = $data_parts[1];
		

		

		
		$getShop = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM shop_tbl WHERE id=" . mysqli_real_escape_string($sql, $shop_id)));
		
		if(!$getShop){
			SendMessage($chat_id, "❌ خطا: اطلاعات پکیج یافت نشد. لطفاً دوباره تلاش کنید.", $button_official, $message_id);
			setCommand();
			return;
		}
		
		$receipt_file_id = $photo[count($photo)-1]->file_id;
		$caption = mysqli_real_escape_string($sql, $caption);
		
		// Save receipt to database (without receipt columns for now)
		$insert_query = "INSERT INTO payments_tbl (user_id, time, amount, order_id, payment_id, action, status) VALUES ($from_id, $time, {$getShop['amount']}, '$order_id', 'card_to_card', 'addbalance_{$getShop['coins']}_$from_id', 'pending')";
		mysqli_query($sql, $insert_query);
		

		
		// Send confirmation to user with the same order_id that was stored in database
		SendMessage($chat_id, "✅ رسید شما با موفقیت ارسال شد و در حال بررسی توسط مدیریت می‌باشد.
		
	📋 اطلاعات پرداخت:
	💰 مبلغ: {$getShop['amount']} تومان
	🪙 سکه: {$getShop['coins']} سکه
	🆔 شماره سفارش: $order_id

	⏳ پس از تایید مدیریت، سکه‌ها به حساب شما اضافه خواهد شد.", $button_official, $message_id);
		
			// Send notification to admins with receipt photo
		$admin_message = "💳 درخواست پرداخت کارت به کارت جدید

	👤 کاربر: $from_id
	💰 مبلغ: {$getShop['amount']} تومان  
	🪙 سکه: {$getShop['coins']} سکه
	🆔 شماره سفارش: $order_id
	📅 تاریخ: " . jdate('Y/m/d H:i', $time, '', 'Asia/Tehran', 'en');

		// Send notification only to the configured payment admin
		$payment_admin_id = $SETTING['payment_admin_id'];
		if(!empty($payment_admin_id)){
			// Send photo with caption and buttons only to payment admin
			SendFile($payment_admin_id, 'photo', $receipt_file_id, $admin_message, json_encode(['inline_keyboard' => [
				[['text' => "✅ تایید پرداخت", 'callback_data' => "approveCardToCard_$order_id"], ['text' => "❌ رد پرداخت", 'callback_data' => "rejectCardToCard_$order_id"]]
			]]));
		} else {
			// If no payment admin is configured, send to all admins (fallback)
			if(!empty($ADMINS)){
				foreach($ADMINS as $admin_id){
					// Send photo with caption and buttons
					SendFile($admin_id, 'photo', $receipt_file_id, $admin_message, json_encode(['inline_keyboard' => [
						[['text' => "✅ تایید پرداخت", 'callback_data' => "approveCardToCard_$order_id"], ['text' => "❌ رد پرداخت", 'callback_data' => "rejectCardToCard_$order_id"]]
					]]));
				}
			}
		}
		
		setCommand();
	}
	//====================== [مشاهده لیست کاربران] =========================
	elseif(preg_match('/^my(Likers|Blocklist|Contacts)\-([0-9]*)$/',$data, $match)){
		$type = $match[1];
		$start = $match[2];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		switch($type){
			case "Likers":
			$title = "👥 لیست کاربرانی که پروفایل شما را لایکـ❤️ کرده اند در زیر آمده است.";
			$error = 'هیچ کسی تا کنون شمارو لایک نکرده';
			$query = "SELECT id FROM likes WHERE target=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age FROM likes AS tbl INNER JOIN  users_tbl AS user ON tbl.user_id=user.user_id WHERE tbl.target=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
			case "Contacts":
			$title = "📍 لیست  مخاطبین شما که تا به حال اضافه کرده اید";
			$error = 'شما تا کنون هیچ کسی رو به مخاطبین خود اضافه نکرده اید'; 
			$query = "SELECT id FROM friends WHERE user_id=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age FROM friends AS tbl INNER JOIN  users_tbl AS user ON tbl.target=user.user_id WHERE tbl.user_id=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
			case "Blocklist":
			$title = "👥 لیست کاربرانی که توسط شما مسدود شده اند در پایین آمده است.";
			$error = 'شما تا کنون هیچ کسی رو بلاک نکرده اید';
			$query = "SELECT id FROM blocklist WHERE user_id=$from_id";
			$s_query = "SELECT tbl.user_id, user.name, user.gender, user.refralCode, user.province, user.city, user.last_seen, user.latitude, user.longitude, user.age FROM blocklist AS tbl INNER JOIN  users_tbl AS user ON tbl.target=user.user_id WHERE tbl.user_id=$from_id ORDER BY user.last_seen DESC LIMIT $start, $offset";
			break;
		}
		$count = mysqli_num_rows(mysqli_query($sql, $query));
		if($count > 0){
			
			$getlist = mysqli_query($sql, $s_query);
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "my$type-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "my$type-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "my$type-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "my$type-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "my$type"]];
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			
			if($back >= 0) editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
			else{
				DeleteMessage($chat_id, $message_id);
				SendMessage($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]));
			}
		}
		else
		{
			AnswerCallbackquery($callback_id, $error, true);
		}
	}
	//======================== [مشاهده لیست با لوکیشن]===========================
	elseif($text == $DEFAULT['btn_near_peoples']){
		SendMessage($chat_id, $DEFAULT['message_near_peoples'], $button_near_peoples);
	}
	elseif(preg_match('/^nearusers\_([0-9]*)$/', $data, $match)){
		$km = $match[1];
		editMessageText($chat_id, "میخوای تا چه فاصله ای از اطرافت جستجو کنم ؟!
	<code>مثلا  0 تا 5 کیلومتر یا ...؟! انتخاب کن👇</code>", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "nearusers-boy-$km-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "nearusers-girl-$km-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "nearusers-all-$km-0"]]
		]]), $message_id);
	}
	elseif(preg_match('/^nearusers\-(boy|girl|all)\-([0-9]*)\-([0-9]*)$/', $data, $match)){
		if($getuser['latitude'] == null or $getuser['longitude'] == null){
			DeleteMessage($chat_id, $message_id);
			SendMessageByName($chat_id, "editprofile_location", $DEFAULT['message_editprofile_location'], $button_location);
			setCommand("editLocation");
			return;
		}
		$_gender = $match[1];
		$km = $match[2];
		$start = $match[3];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = '📍 لیست افراد نزدیک شما که در ۳ روز اخیر آنلاین بوده اند';
		$online_time = strtotime("today") - (3 * 86400);
		$distanceRange = distanceRange($getuser['latitude'], $getuser['longitude'], $km);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id"));
		
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
			
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$num $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "nearusers-$_gender-$km-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "nearusers-$_gender-$km-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "nearusers-$_gender-$km-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "nearusers-$_gender-$km-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "nearusers-$_gender"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	//====================== [جستجوی پیشرفته] =========================
	elseif($text == $DEFAULT['btn_search_users']){
		SendMessage($chat_id, "چه کسایی رو نشونت بدم؟ انتخاب کن👇", $button_search_users);
	}
	// هم استانی - هم سن
	elseif(preg_match('/^search\-same\-(age|province)$/',$data, $match)){
		$param = $match[1];
		switch($param){
			case "province":
			$message = 'چه کسایی رو از بین 🎌 هم استانی ها نشونت بدم؟ انتخاب کن👇';
			break;
			case "age":
			$message = 'چه کسایی رو از بین 👥 هم سن ها نشونت بدم؟ انتخاب کن👇';
			break;
		}
		SendMessage($chat_id, $message, json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "searchsame-boy-$param-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "searchsame-girl-$param-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "searchsame-all-$param-0"]]
		]]));
	}
	elseif(preg_match('/^searchsame\-(boy|girl|all)\-(age|province)\-([0-9]*)$/',$data, $match)){
		$_gender = $match[1];
		$param = $match[2];
		$start = $match[3];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$online_time = strtotime("today") - (3 * 86400);
		switch($param){
			case "province":
			$title = '🎌 لیست افراد هم استانی شما که در ۳ روز اخیر آنلاین بوده اند';
			$_param = 'province_id';
			break;
			case "age":
			$title = '🎌 لیست افراد هم سن های شما که در ۳ روز اخیر آنلاین بوده اند';
			$_param = 'age';
			break;
		}
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND users_tbl.$_param={$getuser[$_param]} AND user_id <> $from_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND last_seen >= $online_time AND users_tbl.$_param={$getuser[$_param]} AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
			
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "searchsame-$_gender-$param-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "searchsame-$_gender-$param-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "searchsame-$_gender-$param-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "searchsame-$_gender-$param-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "searchsame-$_gender-$param"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	// بدون چت ها
	elseif($data == 'search_new_chats'){
		SendMessage($chat_id, "چه کسایی رو از بین 🚶‍♂️ بدون چت ها 🚶‍♀️ نشونت بدم؟  جنسیت رو انتخاب کن👇", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "searchnewchat-boy-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "searchnewchat-girl-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "searchnewchat-all-0"]]
		]]));
	}
	elseif(preg_match('/^searchnewchat\-(boy|girl|all)\-([0-9]*)$/',$data, $match)){
		$_gender = $match[1];
		$start = $match[2];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = '🚶‍♀️لیست کاربران بدون چت 🚶‍♂️';
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		$online_time = strtotime("today") - (3 * 86400);
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user.* FROM users_tbl user LEFT JOIN chat_history c ON user.user_id = c.user_id OR user.user_id = c.target WHERE c.user_id IS NULL AND c.target IS NULL AND user.user_id <> $from_id AND user.last_seen >= $online_time AND user.gender IN ($gender_)"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT user.* FROM users_tbl user LEFT JOIN chat_history c ON user.user_id = c.user_id OR user.user_id = c.target WHERE c.user_id IS NULL AND c.target IS NULL AND user.user_id <> $from_id AND user.last_seen >= $online_time AND user.gender IN ($gender_) ORDER BY user.last_seen DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "searchnewchat-$_gender-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "searchnewchat-$_gender-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "searchnewchat-$_gender-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "searchnewchat-$_gender-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "searchnewchat-$_gender"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	// کاربران جدید
	elseif($data == 'search_new_users'){
		SendMessage($chat_id, "چه کسایی رو از بین 🙋‍♂️ کاربران جدید 🙋‍♀️ نشونت بدم؟  جنسیت رو انتخاب کن👇", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "searchnewusers-boy-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "searchnewusers-girl-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "searchnewusers-all-0"]]
		]]));
	}
	elseif(preg_match('/^searchnewusers\-(boy|girl|all)\-([0-9]*)$/',$data, $match)){
		$_gender = $match[1];
		$start = $match[2];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = '🙋‍♀️ لیست کاربران جدید آنلاین🙋‍♂️';
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE gender IN ($gender_) AND user_id <> $from_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND users_tbl.chats < 1 AND user_id <> $from_id ORDER BY last_seen DESC, time DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "searchnewusers-$_gender-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "searchnewusers-$_gender-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "searchnewusers-$_gender-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "searchnewusers-$_gender-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "searchnewusers-$_gender"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	// چت های اخیر
	elseif($data == 'search_recent_chats'){
		SendMessage($chat_id, "چه کسایی رو از بین چت های اخیر یک ماه گذشته ات  نشونت بدم؟  جنسیت رو انتخاب کن👇", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "mylastchats-boy-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "mylastchats-girl-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "mylastchats-all-0"]]
		]]));
	}
	elseif(preg_match('/^mylastchats\-(boy|girl|all)\-([0-9]*)$/',$data, $match)){
		$_gender = $match[1];
		$start = $match[2];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = '👥 لیست کاربرانی که در یک ماه گذشته با آنها چت کرده اید.';
		$chat_time = strtotime("today") - (30 * 86400);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT chat.user_id FROM chat_history AS chat INNER JOIN users_tbl AS user ON chat.user_id=user.user_id WHERE chat.target=$from_id AND chat.time >= $chat_time AND user.gender IN ($gender_) GROUP BY chat.user_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT chat.user_id, user.* FROM chat_history AS chat INNER JOIN users_tbl AS user ON chat.user_id=user.user_id WHERE chat.target=$from_id AND chat.time >= $chat_time AND user.gender IN ($gender_) GROUP BY chat.user_id ORDER BY user.last_seen DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "mylastchats-$_gender-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "mylastchats-$_gender-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "mylastchats-$_gender-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "mylastchats-$_gender-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "mylastchats-$_gender"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	// جستجو با لوکیشن	
	elseif($data == 'search_by_gps'){
		SendMessageByName($chat_id, 'search_by_location', $DEFAULT['message_search_by_location'], $button_location, $message_id);
		setCommand("search_by_gps");
	}
	elseif($command == 'search_by_gps'){
		if($location){
			$latitude = $location->latitude;
			$longitude = $location->longitude;
			$s = SendMessage($chat_id, "موقعیت مکانی فعلی شما با موفقیت دریافت شد
	👇جنسیت رو انتخاب کن👇", $button_official, $message_id);
			SendMessage($chat_id, "چه کسایی رو نشونت بدم؟", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "searchbygps-boy-0"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "searchbygps-girl-0"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "searchbygps-all-0"]]
			]]), $s->result->message_id);
			mysqli_query($sql, "UPDATE users_tbl SET latitude_2=$latitude, longitude_2=$longitude, command='none' WHERE user_id=$from_id");
		}
		else
		{
			SendMessage($chat_id, "خطا لطفا موقعیت مکانی خود را ارسال کنید", $button_location, $message_id);
		}
	}
	elseif(preg_match('/^searchbygps\-(boy|girl|all)\-([0-9]*)$/',$data, $match)){
		$_gender = $match[1];
		$start = $match[2];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = '📍 لیست افراد نزدیک به موقعیت مکانی فعلی شما.';
		$distanceRange = distanceRange($getuser['latitude_2'], $getuser['longitude_2'], 300);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $_gender);
		
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE gender IN ($gender_) AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE gender IN ($gender_) AND latitude >= {$distanceRange['min_lat']} AND latitude <= {$distanceRange['max_lat']} AND longitude >= {$distanceRange['min_lon']} AND longitude <= {$distanceRange['max_lon']} AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "searchbygps-$_gender-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "searchbygps-$_gender-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "searchbygps-$_gender-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "searchbygps-$_gender-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "searchbygps-$_gender"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	// جستجو پیشرفته
	elseif($data == 'search_advance'){
		SendMessage($chat_id, "🗨جستجو پیشرفته🗨

	🎌 چه کسایی رو نشونت بدم؟  جنسیت رو انتخاب کن👇", json_encode(['inline_keyboard' => [
			[['text' => "فقط 🙎‍♂️ پسرها", 'callback_data' => "prosearch1-boy"],['text' => "فقط 🙍🏻‍♀️ دخترها", 'callback_data' => "prosearch1-girl"]],
			[['text' => "همه رو نشون بده", 'callback_data' => "prosearch1-all"]]
		]]));
	}
	elseif(preg_match('/^prosearch1\-(all|boy|girl)$/',$data, $match)){
		$gender = $match[1];
		$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $gender);
		$pro_search_ = json_encode(['gender' => $gender, 'province' => [] ]);
		mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
		list($btn, $selected) = province_pro_serach();
		$default_key = [ [['text' => "✅ انتخاب همه", 'callback_data' => "select_province_all"],['text' => "➡️ مرحله بعدی", 'callback_data' => "prosearch2"]] ];
		$btn = array_merge($default_key, $btn, $default_key);
		//$selected_province = implode('-', $selected);
		editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : []

	استان های مورد نظرتو انتخاب کن و در آخر گزینه «➡️ مرحله بعدی » رو بزن 👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
	}
	elseif(preg_match('/^select\_province\_(.*)$/',$data, $match)){
		$province_id = $match[1];
		$pro_search = json_decode($getuser['pro_search'], true);
		$selected_province = array_values($pro_search['province']);
		if($province_id == 'all'){
			if(count($selected_province) >= 31) $pro_search['province'] = [];
			else $pro_search['province'] = range(1,31);
				}
				else{
			if(in_array($province_id, $selected_province)) unset($pro_search['province'][array_search($province_id, $pro_search['province'])]);
			else $pro_search['province'][] = $province_id;
		}
		$pro_search_ = json_encode($pro_search);
		mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
		$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
		list($btn, $selected) = province_pro_serach($pro_search['province']);
		$default_key = [ [['text' => "✅ انتخاب همه", 'callback_data' => "select_province_all"],['text' => "➡️ مرحله بعدی", 'callback_data' => "prosearch2"]] ];
		$btn = array_merge($default_key, $btn, $default_key);
		$selected_province = implode('-', $selected);
		editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	استان های مورد نظرتو انتخاب کن و در آخر گزینه «➡️ مرحله بعدی » رو بزن 👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
	}
	elseif($data == 'prosearch2'){
		$pro_search = json_decode($getuser['pro_search'], true);
		$selected_province = array_values($pro_search['province']);
		if(count($selected_province) > 0){
			$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
			list($btn, $selected) = province_pro_serach($pro_search['province']);
			$selected_province = implode('-', $selected);
			$btn = age_rang_pro_search();
			$btn[] = [['text' => "👭 همه سن ها", 'callback_data' => "prosearch_age_all"]];
			editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	👥 بازه سنی :[❓ - ❓]

	حداقل سن بازه رو انتخاب کن 👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "⚠️ حداقل باید یک استان را انتخاب کنید", true);
		}
	}
	elseif(preg_match('/^prosearch\_age\_(.*)$/',$data, $match)){
		$age = $match[1];
		$pro_search = json_decode($getuser['pro_search'], true);
		if($age == 'all'){
			$pro_search['age'][]=9;
			$pro_search['age'][]=99;
			$pro_search_ = json_encode($pro_search);
			mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
			$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
			list($btn, $selected) = province_pro_serach($pro_search['province']);
			$selected_province = implode('-', $selected);
			$min_age = $pro_search['age'][0] ?: "❓";
			$max_age = $pro_search['age'][1] ?: "❓";
			editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	👥 بازه سنی : [$min_age - $max_age]

	👀 آخرین حضور : []

	آخرین زمان حضور کاربر رو انتخاب کن 👇", json_encode(['inline_keyboard' => [
				[['text' => "تا 6 ساعت قبل", 'callback_data' => "prosearch_lastseen_". ($time - (6 * 3600))],['text' => "تا یک ساعت قبل", 'callback_data' => "prosearch_lastseen_". ($time - (1 * 3600))]],
				[['text' => "تا 2 روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (2 * 86400))],['text' => "تا یک روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (1 * 86400))]],
				[['text' => "تا یک هفته قبل", 'callback_data' => "prosearch_lastseen_". ($time - (7 * 86400))],['text' => "تا 3 روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (3 * 86400))]],
				[['text' => "همه رو نشون بده", 'callback_data' => "prosearch_lastseen_". ($time - (365 * 86400))]],
			] ]), $message_id);
		}
		elseif(count($pro_search['age'] ?: []) >= 1){
			$pro_search['age'][]=$age;
			sort($pro_search['age']);
			$pro_search_ = json_encode($pro_search);
			mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
			$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
			list($btn, $selected) = province_pro_serach($pro_search['province']);
			$selected_province = implode('-', $selected);
			$min_age = $pro_search['age'][0] ?: "❓";
			$max_age = $pro_search['age'][1] ?: "❓";
			editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	👥 بازه سنی : [$min_age - $max_age]

	👀 آخرین حضور : []

	آخرین زمان حضور کاربر رو انتخاب کن 👇", json_encode(['inline_keyboard' => [
				[['text' => "تا 6 ساعت قبل", 'callback_data' => "prosearch_lastseen_". ($time - (6 * 3600))],['text' => "تا یک ساعت قبل", 'callback_data' => "prosearch_lastseen_". ($time - (1 * 3600))]],
				[['text' => "تا 2 روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (2 * 86400))],['text' => "تا یک روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (1 * 86400))]],
				[['text' => "تا یک هفته قبل", 'callback_data' => "prosearch_lastseen_". ($time - (7 * 86400))],['text' => "تا 3 روز قبل", 'callback_data' => "prosearch_lastseen_". ($time - (3 * 86400))]],
				[['text' => "همه رو نشون بده", 'callback_data' => "prosearch_lastseen_". ($time - (365 * 86400))]],
			] ]), $message_id);
		}
		else{
			$pro_search['age'][]=$age;
			$pro_search_ = json_encode($pro_search);
			mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
			$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
			list($btn, $selected) = province_pro_serach($pro_search['province']);
			$selected_province = implode('-', $selected);
			$btn = age_rang_pro_search();
			$btn[] = [['text' => "👭 همه سن ها", 'callback_data' => "prosearch_age_all"]];
			$min_age = $pro_search['age'][0] ?: "❓";
			$max_age = $pro_search['age'][1] ?: "❓";
			editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	👥 بازه سنی : [$min_age - $max_age]

	حداکثر سن بازه رو انتخاب کن 👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
	}
	elseif(preg_match('/^prosearch\_lastseen\_(.*)$/',$data, $match)){
		$online_time = $match[1];
		$pro_search = json_decode($getuser['pro_search'], true);
		$pro_search['online_time']=$online_time;
		$pro_search_ = json_encode($pro_search);
		mysqli_query($sql, "UPDATE users_tbl SET pro_search='$pro_search_' WHERE user_id=$from_id");
		$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
		list($btn, $selected) = province_pro_serach($pro_search['province']);
		$selected_province = implode('-', $selected);
		$last_seen_pro_search = last_seen_pro_search($online_time);
		$min_age = $pro_search['age'][0] ?: "❓";
		$max_age = $pro_search['age'][1] ?: "❓";
		editMessageText($chat_id, "👫 جنسیت : [$_gender]

	🎌 استان های انتخاب شده  : [$selected_province]

	👥 بازه سنی : [$min_age - $max_age]

	👀 آخرین حضور : [$last_seen_pro_search]", null, $message_id);
		$start = 0;
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $pro_search['gender']);
		$province_ = implode(",", array_values($pro_search['province']));
		$title = 'نتایج  🗨جستجو پیشرفته🗨';
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE last_seen >= $online_time AND gender IN ($gender_) AND province_id IN ($province_) AND age >= $min_age AND age <= $max_age AND user_id <> $from_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE last_seen >= $online_time AND gender IN ($gender_) AND province_id IN ($province_) AND age >= $min_age AND age <= $max_age AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "prosearch-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "prosearch-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "prosearch-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "prosearch-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "prosearch"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			SendMessage($chat_id, "⚠️ هیچ کاربری با این مشخصات یافت نشد", $button_official, $message_id);
		}
	}
	elseif(preg_match('/^prosearch\-([0-9]*)$/',$data, $match)){
		$start = $match[1];
		$offset = 10;
		$next = $start + $offset;
		$back = $start - $offset;
		$num = $start + 1;
		$txt = "";
		$btn = [];
		$title = 'نتایج  🗨جستجو پیشرفته🗨';
		$pro_search = json_decode($getuser['pro_search'], true);
		$gender_ = str_replace(['all','boy','girl'], ['0,1','1','0'], $pro_search['gender']);
		$province_ = implode(",", array_values($pro_search['province']));
		$online_time = $pro_search['online_time'];
		$_gender = str_replace(['all','boy','girl'], ['همه','پسر','دختر'], $pro_search['gender']);
		list($btn, $selected) = province_pro_serach($pro_search['province']);
		$selected_province = implode('-', $selected);
		$last_seen_pro_search = last_seen_pro_search($online_time);
		$min_age = $pro_search['age'][0] ?: 9;
		$max_age = $pro_search['age'][1] ?: 99;
		
		$count = mysqli_num_rows(mysqli_query($sql, "SELECT user_id FROM users_tbl WHERE last_seen >= $online_time AND gender IN ($gender_) AND province_id IN ($province_) AND age >= $min_age AND age <= $max_age AND user_id <> $from_id"));
		
		if($count > 0){
			
			$getlist = mysqli_query($sql, "SELECT * FROM users_tbl WHERE last_seen >= $online_time AND gender IN ($gender_) AND province_id IN ($province_) AND age >= $min_age AND age <= $max_age AND user_id <> $from_id ORDER BY last_seen DESC LIMIT $start, $offset");
			
			while($fetch = mysqli_fetch_assoc($getlist)){
				$user_id = $fetch['user_id'];
				$name = $fetch['name'] ?: "❓";
				$refralCode = $fetch['refralCode'];
				$province = $fetch['province'] ?: "❓";
				$city = $fetch['city'] ?: "❓";
				$age = $fetch['age'] ?: "❓";
				$last_seen = $fetch['last_seen'];
				$gender = str_replace([0,1], ['🙍🏻‍♀️','🙎‍♂️'], $fetch['gender']);
				$user_last_seen = last_seen($last_seen);
				if($fetch['latitude'] != null and $fetch['latitude'] != null and $getuser['latitude'] != null and $getuser['longitude'] != null){
					$distance = distance($getuser['latitude'], $getuser['longitude'], $fetch['latitude'], $fetch['longitude']). " KM";
				} else $distance = "❓";
				$txt .= "\n$age $gender <b>$name</b> /user_$refralCode
	<code>$province($city)</code> (🏁 $distance)
	<code>$user_last_seen</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			
			if($count > $next and $start <= 0){
				$btn[] = [['text' => "⬅️ مشاهده ادامه لیست", 'callback_data' => "prosearch-$next"]];
			}
			elseif($count > $next and $back >= 0){
				$btn[] = [['text' => "⬅️ لیست بعدی", 'callback_data' => "prosearch-$next"],['text' => "➡️ لیست قبلی", 'callback_data' => "prosearch-$back"]];
			}
			elseif($back >= 0){
				$btn[] = [['text' => "➡️ لیست قبلی", 'callback_data' => "prosearch-$back"]];
			}
			
			$btn[] = [['text' => "Ⓜ️ مشاهده لیست به صورت کشویی Ⓜ️", 'switch_inline_query_current_chat' => "prosearch"]];
			
			$date = jdate('Y/m/d -  H:i', $time, '', 'Asia/Tehran', 'en');
			editMessageText($chat_id, $title ."\n". $txt ."\n\nجستجو شده در $date", json_encode(['inline_keyboard' => $btn ]), $message_id);
		}
		else
		{
			AnswerCallbackquery($callback_id, "هیچ کاربری یافت نشد", true);
		}
	}
	//======================== [اتصال ناشناس] ==============================
	// ثبت‌نام داوطلبانه کاربر
	elseif($data == 'register_user'){
		SendMessageByName($chat_id,'first_start',$DEFAULT['message_first_start'],$button_select_gender, null ,['NAME' => $first_name]);
		setCommand("setGender");
		AnswerCallbackquery($callback_id, "شروع ثبت‌نام...", true);
	}
	// انتخاب نوع اتصال
	elseif($text == $DEFAULT['btn_connect_unknow']){
		SendMessage($chat_id, "به کی وصلت کنم؟   انتخاب کن👇", $button_search_unknow, $message_id);
	}
	elseif($data == 'connect_by_gps'){
		if($getuser['latitude'] == null || $getuser['longitude'] == null){
			// اگر کاربر ثبت‌نام نکرده، پیام متفاوتی نمایش می‌دهیم
			if($getuser['gender'] == null){
				SendMessage($chat_id, "⚠️ برای استفاده از این قابلیت، ابتدا باید در ربات ثبت‌نام کنید.", json_encode(['inline_keyboard' => [
					[['text' => "📝 ثبت‌نام در ربات", 'callback_data' => "register_user"]]
				] ]), $message_id);
			} else {
				SendMessage($chat_id, "⚠️ خطا! برای جستجوی اطراف باید اول موقعیت مکانی خودت رو ثبت کنی", json_encode(['inline_keyboard' => [
					[['text' => "✏️ ثبت موقعیت GPS", 'callback_data' => "editProfile_gps"]]
				] ]), $message_id);
			}
			
		}
		else
		{
			$connect_boy_1_fee = $SETTING['connect_boy_1_fee'] ?: 4; // تعداد سکه لازم
			$connect_girl_1_fee = $SETTING['connect_girl_1_fee'] ?: 4; // تعداد سکه لازم
			editMessageText($chat_id, "چه کسی رو از افراد نزدیکت پیدا کنم؟ انتخاب کن👇", json_encode(['inline_keyboard' => [
				[['text' => "🤵‍♂️ پسر باشه ($connect_boy_1_fee سکه)", 'callback_data' => "connect_boy_1"],['text' => "🤵‍♀️ دختر باشه ($connect_girl_1_fee سکه)", 'callback_data' => "connect_girl_1"]],
				[['text' => "👐 فرقی نمیکنه (رایگان)", 'callback_data' => "connect_all_1"]],
			] ]), $message_id);
		}
	}
	// اتصال به پسر - دختر - شانسی
	elseif(preg_match('/^connect\_(all|boy|girl)\_([0-1]+)/', $data, $match)){
		$_gender = $match[1];
		$_gps = $match[2];
		$gender_ = str_replace(['all','boy','girl'], ['1,0','1','0'], $_gender);
		$fee = $SETTING[$data .'_fee'] ?: 0; // تعداد سکه لازم
		// برای کاربران غیرثبت‌نام‌شده، سکه رایگان در نظر می‌گیریم
		$user_balance = $getuser['balance'] ?: 0;
		if($user_balance >= $fee){
			$search_gender = str_replace(['all','boy','girl'],[$DEFAULT['btn_search_by_chance'],$DEFAULT['btn_search_boys'],$DEFAULT['btn_search_girls']], $_gender);
			$myGender = str_replace(['1','0'], ['boy','girl'], $getuser['gender']);
			$same_age = str_replace([1,0],['✅ فعال','📴 غیر فعال'], $getuser['same_age']);
			if($getuser['same_age'] == 1) $same_age_command = '- غیرفعال کردن : /off'; else $same_age_command = '- فعال کردن : /on';
			if($_gps == 1) $gps_filter = '🛰 جستجوی اطراف'; else $gps_filter = '';
			$filters = [];
			$filters[] = "user.gender IN ($gender_)";
			if($getuser['same_age'] == 1) $filters[] = "user.age='{$getuser['age']}'";
			$distanceRange = distanceRange($getuser['latitude'], $getuser['longitude'], 200);
			if($_gps == 1) $filters[] = "user.latitude IS NOT NULL AND user.latitude >= {$distanceRange['min_lat']} AND user.latitude <= {$distanceRange['max_lat']} AND user.longitude >= {$distanceRange['min_lon']} AND user.longitude <= {$distanceRange['max_lon']}";
			if($getuser['latitude'] != null){
				$query = "SELECT user.*, bots.api_key FROM users_tbl user LEFT JOIN blocklist b1 ON user.user_id = b1.user_id AND b1.target = $from_id LEFT JOIN blocklist b2 ON b2.user_id = $from_id AND b2.target = user.user_id INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE b1.user_id IS NULL AND b2.user_id IS NULL AND user.user_id <> $from_id AND ((user.command = 'connect_all_0') OR (user.command = 'connect_". $myGender ."_0') OR (user.command = 'connect_all_1' AND user.latitude <= {$distanceRange['min_lat']} AND user.latitude >= {$distanceRange['max_lat']} AND user.longitude <= {$distanceRange['min_lon']} AND user.longitude >= {$distanceRange['max_lon']}) OR (user.command = 'connect_". $myGender ."_1' AND user.latitude <= {$distanceRange['min_lat']} AND user.latitude >= {$distanceRange['max_lat']} AND user.longitude <= {$distanceRange['min_lon']} AND user.longitude >= {$distanceRange['max_lon']})) AND ". implode(" AND ", $filters) ." AND user.inchat IS NULL ORDER BY user.last_seen ASC LIMIT 1";
			}
			else{
				$query = "SELECT user.*, bots.api_key FROM users_tbl user LEFT JOIN blocklist b1 ON user.user_id = b1.user_id AND b1.target = $from_id LEFT JOIN blocklist b2 ON b2.user_id = $from_id AND b2.target = user.user_id INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE b1.user_id IS NULL AND b2.user_id IS NULL AND user.user_id <> $from_id AND ((user.command = 'connect_all_0') OR (user.command = 'connect_". $myGender ."_0')) AND ". implode(" AND ", $filters) ." AND user.inchat IS NULL ORDER BY user.last_seen ASC LIMIT 1";
			}
			DeleteMessage($chat_id, $message_id);
			$search_timeout_minutes = floor(($SETTING['search_timeout'] ?: 120) / 60);
			SendMessage($chat_id, "🔎 درحال جستجوی مخاطب ناشناس شما
	<code>$gps_filter - $search_gender</code>

	⏳ حداکثر تا $search_timeout_minutes دقیقه صبر کنید.

	⚙️ جستجوی همسن : $same_age
	$same_age_command", $button_back);
			//SendMessage($chat_id, $query);
			//file_put_contents("erroraaaa", $query);
			$search = mysqli_query($sql, $query);
			//SendMessage($chat_id, mysqli_error($sql));
			if(mysqli_num_rows($search) > 0){
				$fetch = mysqli_fetch_assoc($search);
				$user_id = $fetch['user_id'];
				$user_id_fee = $SETTING[$fetch['command'] .'_fee'] ?: 0; // تعداد سکه لازم حریف
				mysqli_query($sql, "UPDATE users_tbl SET command='none', inchat='$user_id-$time-0-chance' WHERE user_id=$from_id");
				mysqli_query($sql, "UPDATE users_tbl SET command='none', inchat='$from_id-$time-0-chance' WHERE user_id=$user_id");
				$button_connect = json_encode(['keyboard' => [
					[['text' => "◻️ مشاهده پروفایل این مخاطب ◻️"]],
					[['text' => "فعال سازی چت خصوصی 🔒"]],
					[['text' => "پایان چت"]],
				], 'resize_keyboard' => true
				]);
				SendMessage($chat_id, "👀 پیدا کردم وصلتون کردم


	به مخاطبت سلام کن 🗣", $button_connect);
				//$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
				$Telegram = new \gold\Telegram($fetch['api_key']);
				$Telegram->SendMessage($user_id, "👀 پیدا کردم وصلتون کردم


	به مخاطبت سلام کن 🗣", $button_connect);

			}
			else{
				setCommand($data);
			}
		}
		else
		{
			// اگر کاربر ثبت‌نام نکرده، پیام متفاوتی نمایش می‌دهیم
			if($getuser['gender'] == null){
				SendMessage($chat_id, "⚠️ برای استفاده از این قابلیت، ابتدا باید در ربات ثبت‌نام کنید.

	📝 برای ثبت‌نام، دکمه «ثبت‌نام در ربات» را لمس کنید.", json_encode(['inline_keyboard' => [
					[['text' => "📝 ثبت‌نام در ربات", 'callback_data' => "register_user"]]
				]]));
			} else {
				SendMessage($chat_id, "⚠️ خطا : شما سکه کافی ندارید !  ($fee سکه مورد نیاز)

	برای معرفی ربات و دریافت سکه ، دکمه زیر👇 رو لمس کن تا لینک معرفی مخصوص خودتو دریافت کنی", json_encode(['inline_keyboard' => [
					[['text' => $DEFAULT['btn_invite'], 'callback_data' => "refral"]]
				]]));
			}
		}
	}
	//======================================== [پنل مدیریت] ========================================
	elseif(preg_match('/^\/[Pp][Aa][Nn][Ee][Ll]+$/',$text) || $text == "🔐 پنل مدیریت" and in_array($chat_id,$ADMINS)){
		SendMessage($chat_id,"🟢 به پنل مدیریت وارد شدید",$button_admin);
		setCommand();
	}
	elseif($text == "⬅️ بازگشت" and in_array($chat_id,$ADMINS)){
		SendMessage($chat_id,"❎ عملیات لغو شد",$button_admin);
		setCommand();
	}
	elseif($data == "backadmin" and in_array($chat_id,$ADMINS)){
		DeleteMessage($chat_id,$message_id);
		SendMessage($chat_id,"❎ عملیات لغو شد",$button_admin);
		setCommand();
	}
	//==================== امار ربات ======================
	elseif($text == '📊 آمار ربات' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("amar") != true) return;
		$members = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl"));
		$membersToday = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl WHERE time > ".strtotime('today')));
		$thisMonth = jmktime( 0 , 0 , 0 , jdate('m',$time,'','Asia/Tehran','en') , 1 , jdate('Y',$time,'','Asia/Tehran','en'));
		$membersMonth = mysqli_num_rows(mysqli_query($sql,"SELECT user_id FROM users_tbl WHERE time > ". $thisMonth));
		$successTransactions = mysqli_num_rows(mysqli_query($sql,"SELECT id FROM payments_tbl WHERE status='done'"));
		$transactionsAmount = mysqli_fetch_assoc(mysqli_query($sql,"SELECT SUM(amount) AS all_amount FROM payments_tbl WHERE status='done'"));
		$transactionsAmount_rial = number_format($transactionsAmount['all_amount'] ?: 0);
		$withdrawalAmount = mysqli_fetch_assoc(mysqli_query($sql,"SELECT SUM(amount) AS all_amount FROM withdrawal_tbl WHERE status IN ('done','accepted')"));
		$withdrawalAmount_rial = number_format($withdrawalAmount['all_amount'] ?: 0);
		$now = jdate('Y/m/d l',$time,'','Asia/Tehran','en');
		SendMessage($chat_id,"📈  گزارش بازدید ربات 
	🌏  $now
	___________________________
	👥 تعداد کل کاربران : $members نفر
	👥 کاربران جدید امروز  :$membersToday نفر 
	👥 کاربران  جدید این ماه : $membersMonth نفر
	___________________________ 

	🏦 تراکنش های موفق: $successTransactions
	💰 مبلغ کل تراکنش ها: $transactionsAmount_rial تومان
	💰 مبلغ کل درآمد برداشت شده: $withdrawalAmount_rial تومان
	.",$button_admin);
	}
	//=========================== [ارسال همگانی] =============================
	elseif($text == '📨 ارسال همگانی' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		SendMessage($chat_id,"📍 یک دسته از کاربران را انتخاب کنید:",json_encode(['inline_keyboard' => [
		[['text' => "تمام کاربران", 'callback_data' => "sendto_all"]],
		[['text' => "کاربران که پروفایل خود را تکمیل نکردند", 'callback_data' => "sendto_noProfile"]],
		[['text' => "کاربرانی که هیچ چتی نداشته اند", 'callback_data' => "sendto_noChat"]],
		[['text' => "کاربران ربات کسب درآمد", 'callback_data' => "sendto_refral"]],
		]]));
	}
	elseif(preg_match('/^sendto\_(.*)/',$data, $match) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		$now = jdate('Y-m-d H:i:s', $time, '', 'Asia/Tehran', 'en');
		DeleteMessage($chat_id,$message_id);
		SendMessage($chat_id,"👈 زمان ارسال یپام را با فرمت زیر وارد کنید و یا اگر ارسال برای اکنون میباشد دستور /null را ارسال کنید:
		
	مثال:
	<code>$now</code>",$button_back_admin);
		setCommand($data);
	}
	elseif(preg_match('/^sendto\_(.*)/',$command, $match) and in_array($chat_id,$ADMINS)){
		if($text == '/null'){
			setCommand("sendto2_{$match[1]}_$time");
			SendMessage($chat_id, "پیام خود را ارسال یا فروارد کنید:", $button_back_admin, $message_id);
		}elseif(preg_match('/^[0-9]+\-+[0-9]+\-+[0-9]+\s+[0-9]+\:+[0-9]+\:+[0-9]+$/',$text)){
			$n = explode(" ",$text);
			$date = explode('-',$n[0]);
			$time = explode(':',$n[1]);
			$strtotime = jmktime($time[0],$time[1],$time[2],$date[1],$date[2],$date[0]);
			if(is_numeric($strtotime) and $strtotime > time()){
				setCommand("sendto2_{$match[1]}_$strtotime");
				SendMessage($chat_id, "پیام خود را ارسال یا فروارد کنید:", $button_back_admin);
		}else{
				SendMessage($chat_id,"⚠️ خطا! فرمت زمان ارسالی اشتباه است و یا این زمان گذشته است.", $button_back_admin, $message_id);
			}
		}
		else{
			$now = jdate('Y-m-d H:i:s', $time, '', 'Asia/Tehran', 'en');
			SendMessage($chat_id,"👈 فرمت وارد شده صحیح نیست!
	زمان ارسال یپام را با فرمت زیر وارد کنید و یا اگر ارسال برای اکنون میباشد دستور /null را ارسال کنید:
			
	مثال:
	<code>$now</code>",$button_back_admin);
		}
	}
	elseif(preg_match('/^sendto2\_(.*)\_(.*)/',$command, $match) and in_array($chat_id,$ADMINS)){
		$category = $match[1];
		$start_time = $match[2];
		if($forward_from or $forward_from_chat){
			$query = "INSERT INTO send_tbl (category,start_time,type,message_id,user_id) VALUES ('$category',$start_time,'forward',$message_id,$from_id)";
		}
		elseif($text){
			$query = "INSERT INTO send_tbl (category,start_time,type,text,user_id) VALUES ('$category',$start_time,'text','".mysqli_real_escape_string($sql,$text)."',$from_id)";
		}
		elseif($photo){
			$query = "INSERT INTO send_tbl (category,start_time,type,caption,file_id,user_id) VALUES ('$category',$start_time,'photo','".mysqli_real_escape_string($sql,$caption)."','{$photo[count($photo)-1]->file_id}',$from_id)";
		}
		elseif($video){
			$query = "INSERT INTO send_tbl (category,start_time,type,caption,file_id,user_id) VALUES ('$category',$start_time,'video','".mysqli_real_escape_string($sql,$caption)."','{$video->file_id}',$from_id)";
		}
		elseif($voice){
			$query = "INSERT INTO send_tbl (category,start_time,type,caption,file_id,user_id) VALUES ('$category',$start_time,'voice','".mysqli_real_escape_string($sql,$caption)."','{$voice->file_id}',$from_id)";
		}
		elseif($document){
			$query = "INSERT INTO send_tbl (category,start_time,type,caption,file_id,user_id) VALUES ('$category',$start_time,'document','".mysqli_real_escape_string($sql,$caption)."','{$document->file_id}',$from_id)";
		}
		elseif($audio){
			$query = "INSERT INTO send_tbl (category,start_time,type,caption,file_id,user_id) VALUES ('$category',$start_time,'audio','".mysqli_real_escape_string($sql,$caption)."','{$audio->file_id}',$from_id)";
		}
		else{
			SendMessage($chat_id,"👈 این فرمت پیام پشتیبانی نمیشود(فروارد،متن،عکس،ویدیو،ویس،فایل باشد)!", $button_back_admin, $message_id);
			return;
		}
		mysqli_query($sql,$query);
		$id = mysqli_insert_id($sql);
		SendMessage($chat_id,"✅ ارسال همگانی با شناسه <code>$id</code> ثبت گردید.",$button_admin,$message_id);
		setCommand();
	}
	//====================== [پیگیری همگانی] ========================
	elseif($text == '📈 پیگیری همگانی' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		SendMessage($chat_id,"👈 شناسه پیام مورد نظر را ارسال کنید:",$button_back_admin);
		setCommand("peygirihamegani");
	}
	elseif($command == 'peygirihamegani' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		if(is_numeric($text)){
			$getSend = mysqli_query($sql,"SELECT * FROM send_tbl WHERE id=$text");
			if(mysqli_num_rows($getSend) > 0){
				SendMessage($chat_id,"⏳ کمی صبر کنید ...",$button_admin, $message_id);
				setCommand();
				$fetch = mysqli_fetch_assoc($getSend);
				$type = $fetch['type'];
				$start_time = jdate('Y/m/d - H:i',$fetch['start_time'],'','Asia/Tehran','en');
				$end_time = $fetch['end_time'] ? jdate('Y/m/d - H:i',$fetch['end_time'],'','Asia/Tehran','en') : "تمام نشده";
				$status = str_replace(['pending','sending','canceled','done'],['در انتظار ارسال','در حال ارسال','لغو شده','ارسال شده'],$fetch['status']);
				$btn = [
					[['text' => $status, 'callback_data' => "0"],['text' => "♻️ وضعیت:", 'callback_data' => "0"]],
					[['text' => $start_time, 'callback_data' => "0"],['text' => "📆 زمان ثبت:", 'callback_data' => "0"]],
					[['text' => $end_time, 'callback_data' => "0"],['text' => "📆 زمان پایان:", 'callback_data' => "0"]],
					[['text' => ($fetch['sent'] + $fetch['faild']), 'callback_data' => "0"],['text' => "👥 تعداد کل ارسال:", 'callback_data' => "0"]],
					[['text' => $fetch['sent'], 'callback_data' => "0"],['text' => "🟢 ارسال موفق:", 'callback_data' => "0"]],
					[['text' => $fetch['faild'], 'callback_data' => "0"],['text' => "🔴 ارسال ناموفق:", 'callback_data' => "0"]],
				];
				if($fetch['status'] == 'pending' || $fetch['status'] == 'sending') $btn[] = [['text' => "❌ لغو ارسال ❌", 'callback_data' => "cancelSend-{$fetch['id']}"],['text' => "📝 ویرایش", 'callback_data' => "editSend-{$fetch['id']}"]];
				$button = json_encode(['inline_keyboard' => $btn ]);
				if($type == 'text') SendMessage($chat_id,$fetch['text'],$button);
				elseif($type == 'forward') CopyMessage($chat_id,$fetch['user_id'],$fetch['message_id'],$button);
				else SendFile($chat_id,$type,$fetch['file_id'],$fetch['caption'],$button);
			}else{
				SendMessage($chat_id,"❗️ هیچ ارسالی با این شناسه یافت نشد",$button_back_admin, $message_id);
			}
		}else{
			SendMessage($chat_id,"👈 شناسه را با اعداد انگلیسی وارد کنید:",$button_back_admin, $message_id);
		}
	}
	elseif(preg_match('/^cancelSend+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		$id = str_replace('cancelSend-','',$data);
		mysqli_query($sql,"UPDATE send_tbl SET status='canceled' WHERE id=$id");
		AnswerCallbackquery($callback_id,"ارسال لغو شد",true);
		DeleteMessage($chat_id,$message_id);
	}
	elseif(preg_match('/^editSend+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		setCommand($data);
		DeleteMessage($chat_id,$message_id);
		SendMessage($chat_id,"👈 پیام جدید را ارسال کنید:",$button_back_admin);
	}
	elseif(preg_match('/^editSend+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
		$id = str_replace('editSend-','',$command);
		if($forward_from or $forward_from_chat){
			$query = "UPDATE send_tbl SET type='forward', message_id=$message_id, user_id=$from_id WHERE id=$id";
		}
		elseif($text){
			$query = "UPDATE send_tbl SET type='text', text='".mysqli_real_escape_string($sql,$text)."' WHERE id=$id";
		}
		elseif($photo){
			$query = "UPDATE send_tbl SET type='photo', file_id='{$photo[count($photo)-1]->file_id}', caption='".mysqli_real_escape_string($sql,$caption)."' WHERE id=$id";
		}
		elseif($video){
			$query = "UPDATE send_tbl SET type='video', file_id='{$video->file_id}', caption='".mysqli_real_escape_string($sql,$caption)."' WHERE id=$id";
		}
		elseif($voice){
			$query = "UPDATE send_tbl SET type='voice', file_id='{$voice->file_id}', caption='".mysqli_real_escape_string($sql,$caption)."' WHERE id=$id";
		}
		elseif($document){
			$query = "UPDATE send_tbl SET type='document', file_id='{$document->file_id}', caption='".mysqli_real_escape_string($sql,$caption)."' WHERE id=$id";
		}
		elseif($audio){
			$query = "UPDATE send_tbl SET type='audio', file_id='{$audio->file_id}', caption='".mysqli_real_escape_string($sql,$caption)."' WHERE id=$id";
		}
		else{
			SendMessage($chat_id,"👈 این فرمت پیام پشتیبانی نمیشود(فروارد،متن،عکس،ویدیو،ویس،فایل باشد)!", $button_back_admin, $message_id);
			return;
		}
		mysqli_query($sql,$query);	
		setCommand();	
		SendMessage($chat_id,"✅ پیام همگانی ویرایش شد.",$button_admin, $message_id);
	}
	//========================== [ارسال یادآوری دستی] ======================
	elseif($text == '⏰ ارسال یادآوری' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("sendtoall") != true) return;
		
		// پیدا کردن کاربران غیرفعال
		$time = time() - ($inactive_days * 24 * 60 * 60);
		$getInactiveUsers = mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.botid, bots_tbl.api_key FROM users_tbl INNER JOIN bots_tbl ON users_tbl.botid = bots_tbl.botid WHERE users_tbl.last_seen <= $time AND users_tbl.inactive_reminder = 0");
		$inactive_count = mysqli_num_rows($getInactiveUsers);
		
		if($inactive_count > 0){
			$botid = null;
			$ids = [];
			$sent_count = 0;
			$failed_count = 0;
			
			while($fetch = mysqli_fetch_assoc($getInactiveUsers)){
				if($fetch['botid'] != $botid){
					$Telegram = new \gold\Telegram($fetch['api_key']);
					$botid = $fetch['botid'];
				}
				
				// بررسی پیام ذخیره شده در دیتابیس
				$getMessage = mysqli_query($sql, "SELECT * FROM messages_tbl WHERE name='inactive_reminder' AND pin=1 ORDER BY id DESC LIMIT 1");
				if(mysqli_num_rows($getMessage) > 0){
					$messageData = mysqli_fetch_assoc($getMessage);
					$button = json_encode(['inline_keyboard' => [
						[['text' => "🏠 بازگشت به ربات", 'callback_data' => "back_to_bot"]]
					]]);
					
					if($messageData['type'] == 'text'){
						$result = $Telegram->SendMessage($fetch['user_id'], $messageData['text'], $button);
					}else{
						$result = $Telegram->SendFile($fetch['user_id'], $messageData['type'], $messageData['file_id'], $messageData['caption'], $button);
					}
				}else{
					// پیام پیش‌فرض در صورت عدم وجود پیام ذخیره شده
					$result = $Telegram->SendMessage($fetch['user_id'], $DEFAULT['message_inactive_reminder'], json_encode(['inline_keyboard' => [
						[['text' => "🏠 بازگشت به ربات", 'callback_data' => "back_to_bot"]]
					]]));
				}
				
				if($result && $result->ok == true){
					$sent_count++;
				}else{
					$failed_count++;
				}
				$ids[] = $fetch['user_id'];
			}
			
			// بروزرسانی وضعیت ارسال
			if(!empty($ids)){
				mysqli_query($sql, "UPDATE users_tbl SET inactive_reminder = 1 WHERE user_id IN ('".implode("','", array_values($ids))."')");
			}
			
			SendMessage($chat_id, "✅ ارسال یادآوری به کاربران غیرفعال انجام شد:
			
📊 آمار ارسال:
📤 کل کاربران: $inactive_count
✅ ارسال موفق: $sent_count
❌ ارسال ناموفق: $failed_count", $button_admin);
		}else{
			SendMessage($chat_id, "ℹ️ هیچ کاربر غیرفعالی برای ارسال یادآوری پیدا نشد.", $button_admin);
		}
	}
	//========================== [تغییر متن ها] ======================
	elseif($text == "📝 تنظیم پیام ها" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("messages") != true) return;
		SendMessage($chat_id,"👇🏼 یک مورد را برای تغییر انتخاب کن",$button_editText);
	}
	elseif($data == "setMessages" and in_array($chat_id,$ADMINS)){
		editMessageText($chat_id,"👇🏼 یک مورد را برای تغییر انتخاب کن",$button_editText,$message_id);
		setCommand();
	}
	elseif(preg_match('/^editText+\-+/',$data) and in_array($chat_id,$ADMINS)){
		$txt = str_replace('editText-','',$data);
		editMessageText($chat_id,"یک گزینه را انتخاب کنید:",json_encode(['inline_keyboard' => [
		[['text' => "📬 پیام های فعلی", 'callback_data' => "msgs-$txt"],['text' => "➕ افزودن پیام", 'callback_data' => "addmsg-$txt"]],
		[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "setMessages"]],
		]]),$message_id);
	}
	elseif(preg_match('/^addmsg+\-+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("messages") != true) return;
		setCommand($data);
		SendMessage($chat_id,"👈 پیام جدید را ارسال کنید:",$button_back_admin);
	}
	elseif(preg_match('/^addmsg+\-+/',$command) and in_array($chat_id,$ADMINS)){
		$txt = str_replace('addmsg-','',$command);
		$pm = mysqli_real_escape_string($sql,$text);
		$caption = mysqli_real_escape_string($sql,$caption);
		if($text) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,text) VALUES ('$txt','text','$pm')");
		elseif($photo) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','photo','$caption','{$photo[count($photo)-1]->file_id}')");
		elseif($video) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','video','$caption','{$video->file_id}')");
		elseif($sticker) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','sticker','$caption','{$sticker->file_id}')");
		elseif($audio) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','audio','$caption','{$audio->file_id}')");
		elseif($voice) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','voice','$caption','{$voice->file_id}')");
		elseif($document) mysqli_query($sql,"INSERT INTO messages_tbl (name,type,caption,file_id) VALUES ('$txt','document','$caption','{$document->file_id}')");
		else{
			SendMessage($chat_id,"❗️ این پیام پشتیبانی نمی شود.", $button_back_admin,$message_id);
			return;
		}
		setCommand();
		SendMessage($chat_id,"✅ پیام جدید ذخیره شد.",$button_admin, $message_id);
	}
	elseif(preg_match('/^msgs+\-+/',$data) and in_array($chat_id,$ADMINS)){
		$txt = str_replace('msgs-','',$data);
		$getall = mysqli_query($sql,"SELECT * FROM messages_tbl WHERE name='$txt'");
		if(mysqli_num_rows($getall) > 0){
			while($fetch = mysqli_fetch_assoc($getall)){
				$button = json_encode(['inline_keyboard' => [
					[['text' => "📍پین شدن: ", str_replace([0,1],['⭕️','✅'],$fetch['pin']), 'callback_data' => "pinmsg-{$fetch['id']}"]],
					[['text' => "❌ حذف", 'callback_data' => "delmsg-{$fetch['id']}"]],
				]]);
				if($fetch['type'] == 'text') SendMessage($chat_id,$fetch['text'],$button);
				else SendFile($chat_id,$fetch['type'],$fetch['file_id'],$fetch['caption'],$button);
			}
		}else AnswerCallbackquery($callback_id,"هیچ پیامی موجود نیست",true);
	}
	elseif(preg_match('/^pinmsg+\-+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("messages") != true) return;
		$id = str_replace('pinmsg-','',$data);
		$getall = mysqli_query($sql,"SELECT * FROM messages_tbl WHERE id=$id");
		$fetch = mysqli_fetch_assoc($getall);
		if($fetch['pin'] == 0){
			mysqli_query($sql,"UPDATE messages_tbl SET pin=1 WHERE id=$id");
			$fetch['pin']=1;
		}else{
			mysqli_query($sql,"UPDATE messages_tbl SET pin=0 WHERE id=$id");
			$fetch['pin']=0;
		}
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => [
			[['text' => "📍پین شدن: ", str_replace([0,1],['⭕️','✅'],$fetch['pin']), 'callback_data' => "pinmsg-{$fetch['id']}"]],
			[['text' => "❌ حذف", 'callback_data' => "delmsg-{$fetch['id']}"]],
		]]));
		AnswerCallbackquery($callback_id,"آپدیت شد");
	}
	elseif(preg_match('/^delmsg+\-+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("messages") != true) return;
		$id = str_replace('delmsg-','',$data);
		mysqli_query($sql,"DELETE FROM messages_tbl WHERE id=$id");
		AnswerCallbackquery($callback_id,"حذف شد",true);
		DeleteMessage($chat_id,$message_id);
	}
	//======================== [تنظیمات] =============================
	elseif($text == '⚙️ تنظیمات' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		$emg = ['✅','❌'];
		$search_timeout = $SETTING['search_timeout'] ?: 120;
		$search_timeout_minutes = floor($search_timeout / 60);
		$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120;
		$chat_request_timeout_minutes = floor($chat_request_timeout / 60);
		$inactive_days = $SETTING['inactive_days'] ?: 3;
		$payment_admin_id = $SETTING['payment_admin_id'] ?: "تنظیم نشده";
		SendMessage($chat_id,"✅ = فعال است
	❌ غیر فعال است
	👇🏼 برای تغییر هر یک کلیک کنید",json_encode(['inline_keyboard' => [
		[['text' => str_replace([1,0],$emg,$CONFIG['bot_status'] ?: 0), 'callback_data' => "chset-bot_status"],['text' => "وضعیت ربات:", 'callback_data' => "chset-bot_status"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['shop']?: 0), 'callback_data' => "chset-shop"],['text' => "خرید سکه:", 'callback_data' => "chset-shop"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['invite']?: 0), 'callback_data' => "chset-invite"],['text' => "زیرمجموعه گیری:", 'callback_data' => "chset-invite"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['refral']?: 0), 'callback_data' => "chset-refral"],['text' => "کسب درامد:", 'callback_data' => "chset-refral"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['withdrawal']?: 0), 'callback_data' => "chset-withdrawal"],['text' => "برداشت درامد :", 'callback_data' => "chset-withdrawal"]],
		[['text' => "$search_timeout_minutes دقیقه", 'callback_data' => "setSearchTimeout"],['text' => "⏰ زمان حذف جستجو:", 'callback_data' => "setSearchTimeout"]],
		[['text' => "$chat_request_timeout_minutes دقیقه", 'callback_data' => "setChatRequestTimeout"],['text' => "⏰ زمان انتظار درخواست چت:", 'callback_data' => "setChatRequestTimeout"]],
		[['text' => "$inactive_days روز", 'callback_data' => "setInactiveDays"],['text' => "📅 زمان غیرفعالی:", 'callback_data' => "setInactiveDays"]],
		[['text' => "$payment_admin_id", 'callback_data' => "showPaymentAdmin"],['text' => "👤 ادمین پرداخت:", 'callback_data' => "showPaymentAdmin"]],
		]]));
	}
	elseif(preg_match('/^chset+\-+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		$target = str_replace('chset-','',$data);
		$emg = ['✅','❌'];
		if($CONFIG[$target] == 1){
			$CONFIG[$target]=0;
			AnswerCallbackquery($callback_id,"غیرفعال شد");
		}else{
			$CONFIG[$target]=1;
			AnswerCallbackquery($callback_id,"فعال شد");
		}
		file_put_contents("../../config/config.json",json_encode($CONFIG));
		$search_timeout = $SETTING['search_timeout'] ?: 120;
		$search_timeout_minutes = floor($search_timeout / 60);
		$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120;
		$chat_request_timeout_minutes = floor($chat_request_timeout / 60);
		$inactive_days = $SETTING['inactive_days'] ?: 3;
		$payment_admin_id = $SETTING['payment_admin_id'] ?: "تنظیم نشده";
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => [
		[['text' => str_replace([1,0],$emg,$CONFIG['bot_status'] ?: 0), 'callback_data' => "chset-bot_status"],['text' => "وضعیت ربات:", 'callback_data' => "chset-bot_status"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['shop']?: 0), 'callback_data' => "chset-shop"],['text' => "خرید سکه:", 'callback_data' => "chset-shop"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['invite']?: 0), 'callback_data' => "chset-invite"],['text' => "زیرمجموعه گیری:", 'callback_data' => "chset-invite"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['refral']?: 0), 'callback_data' => "chset-refral"],['text' => "کسب درامد:", 'callback_data' => "chset-refral"]],
		[['text' => str_replace([1,0],$emg,$CONFIG['withdrawal']?: 0), 'callback_data' => "chset-withdrawal"],['text' => "برداشت درامد :", 'callback_data' => "chset-withdrawal"]],
		[['text' => "$search_timeout_minutes دقیقه", 'callback_data' => "setSearchTimeout"],['text' => "⏰ زمان حذف جستجو:", 'callback_data' => "setSearchTimeout"]],
		[['text' => "$chat_request_timeout_minutes دقیقه", 'callback_data' => "setChatRequestTimeout"],['text' => "⏰ زمان انتظار درخواست چت:", 'callback_data' => "setChatRequestTimeout"]],
		[['text' => "$inactive_days روز", 'callback_data' => "setInactiveDays"],['text' => "📅 زمان غیرفعالی:", 'callback_data' => "setInactiveDays"]],
		[['text' => "$payment_admin_id", 'callback_data' => "showPaymentAdmin"],['text' => "👤 ادمین پرداخت:", 'callback_data' => "showPaymentAdmin"]],
		]]));
	}
	elseif($data == "setSearchTimeout" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setSearchTimeout");
		SendMessage($chat_id,"⏰ زمان حذف جستجوی فرد ناشناس را به دقیقه وارد کنید:

	مثال: 2 (برای 2 دقیقه)
	مثال: 5 (برای 5 دقیقه)

	زمان فعلی: " . floor(($SETTING['search_timeout'] ?: 120) / 60) . " دقیقه", $button_back);
	}
	elseif($command == "setSearchTimeout" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		if(is_numeric($text) && $text > 0 && $text <= 60){
			$new_timeout = $text * 60; // تبدیل به ثانیه
			$SETTING['search_timeout'] = $new_timeout;
			file_put_contents("../../config/setting.json", json_encode($SETTING));
			SendMessage($chat_id,"✅ زمان حذف جستجوی فرد ناشناس به $text دقیقه تغییر یافت.", $button_back);
			setCommand();
		}else{
			SendMessage($chat_id,"❌ لطفا عددی بین 1 تا 60 دقیقه وارد کنید.", $button_back);
		}
	}
	elseif($data == "setChatRequestTimeout" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setChatRequestTimeout");
		SendMessage($chat_id,"⏰ زمان انتظار درخواست چت را به دقیقه وارد کنید:

	مثال: 2 (برای 2 دقیقه)
	مثال: 5 (برای 5 دقیقه)

	زمان فعلی: " . floor(($SETTING['chat_request_timeout'] ?: 120) / 60) . " دقیقه", $button_back);
	}
	elseif($command == "setChatRequestTimeout" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		if(is_numeric($text) && $text > 0 && $text <= 60){
			$new_timeout = $text * 60; // تبدیل به ثانیه
			$SETTING['chat_request_timeout'] = $new_timeout;
			file_put_contents("../../config/setting.json", json_encode($SETTING));
			SendMessage($chat_id,"✅ زمان انتظار درخواست چت به $text دقیقه تغییر یافت.", $button_back);
			setCommand();
		}else{
			SendMessage($chat_id,"❌ لطفا عددی بین 1 تا 60 دقیقه وارد کنید.", $button_back);
		}
	}
	elseif($data == "setInactiveDays" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setInactiveDays");
		SendMessage($chat_id,"📅 تعداد روزهای غیرفعالی را وارد کنید:

	مثال: 3 (برای 3 روز)
	مثال: 7 (برای 1 هفته)

	زمان فعلی: " . ($SETTING['inactive_days'] ?: 3) . " روز", $button_back);
	}
	elseif($command == "setInactiveDays" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		if(is_numeric($text) && $text > 0 && $text <= 30){
			$SETTING['inactive_days'] = $text;
			file_put_contents("../../config/setting.json", json_encode($SETTING));
			SendMessage($chat_id,"✅ زمان غیرفعالی به $text روز تغییر یافت.", $button_back);
			setCommand();
			}else{
		SendMessage($chat_id,"❌ لطفا عددی بین 1 تا 30 روز وارد کنید.", $button_back);
	}
}
elseif($data == "showPaymentAdmin" and in_array($chat_id,$ADMINS)){
	if(ADMINS_ACCESS("setting") != true) return;
	$payment_admin_id = $SETTING['payment_admin_id'] ?: "تنظیم نشده";
	
	// اگر ادمین پرداخت تنظیم نشده باشد، مستقیماً به منوی تنظیم برود
	if(empty($SETTING['payment_admin_id'])){
		setCommand("setPaymentAdmin");
		SendMessage($chat_id,"👈 شناسه (ID) ادمین پرداخت را ارسال کنید:

	- ادمین پرداخت فعلی: <code>$payment_admin_id</code>

	💡 این ادمین فقط می‌تواند رسیدهای کارت به کارت را تایید یا رد کند.",$button_back_admin);
	} else {
		// اگر ادمین پرداخت تنظیم شده باشد، اطلاعات نمایش دهد
		SendMessage($chat_id,"👤 ادمین پرداخت فعلی: <code>$payment_admin_id</code>

💡 برای تغییر ادمین پرداخت، روی دکمه زیر کلیک کنید.

🔒 این ادمین فقط می‌تواند رسیدهای کارت به کارت را تایید یا رد کند.", json_encode(['inline_keyboard' => [
			[['text' => "🔄 تغییر ادمین پرداخت", 'callback_data' => "changePaymentAdmin"]],
			[['text' => "⬅️ بازگشت", 'callback_data' => "backadmin"]]
		]]));
		}
}
elseif($data == "changePaymentAdmin" and in_array($chat_id,$ADMINS)){
	if(ADMINS_ACCESS("setting") != true) return;
	setCommand("setPaymentAdmin");
	$payment_admin_id = $SETTING['payment_admin_id'] ?: "تنظیم نشده";
	SendMessage($chat_id,"👈 شناسه (ID) ادمین پرداخت جدید را ارسال کنید:

	- ادمین پرداخت فعلی: <code>$payment_admin_id</code>

	💡 این ادمین فقط می‌تواند رسیدهای کارت به کارت را تایید یا رد کند.",$button_back_admin);
}
elseif($data == "back_to_bot"){
		mysqli_query($sql, "UPDATE users_tbl SET inactive_reminder = 0 WHERE user_id = $from_id");
		SendMessage($chat_id, "🎉 خوش برگشتی! 

	حالا چه کاری برات انجام بدم؟", $button_official);
		setCommand();
	}
	//========================== [جستجوی کاربر] =============================
	elseif($text == '🔍 اطلاعات کاربر' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		setCommand("searchuser");
		SendMessage($chat_id,"شناسه عددی کاربر و یا یوزرنیم کاربر را وارد کنید:
		
	مثال 1: 266760752
	مثال 2 : @Gold",$button_adduser);
	}
	elseif($command == 'searchuser' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		if($users_shared) $text = $users_shared->user_ids[0];
		if(is_numeric($text)){
			$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM users_tbl WHERE user_id=$text"));
		}
		elseif(preg_match('/^\@+[a-zA-Z0-9_]+$/',$text)){
			$username = mysqli_real_escape_string($sql,str_replace('@','',$text));
			$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM users_tbl WHERE username='$username'"));
		}
		else{
			SendMessage($chat_id,"شناسه عددی کاربر و یا یوزرنیم کاربر را وارد کنید:
		
	مثال 1: 266760752
	مثال 2 : @Gold",$button_adduser);
			return;
		}
		if($getUser){
			$user_id = $getUser['user_id'];
			$invites = $getUser['invites'];
			$invites_refral = $getUser['invites_refral'];
			$bank_card = $getUser['bank_card'];
			$bank_shaba = $getUser['bank_shaba'];
			$bank_owner = $getUser['bank_owner'];
			$bank_name = $getUser['bank_name'];
			$refralCode = $getUser['refralCode'];
			$timeJoin = jdate('Y/m/d - H:i',$getUser['time'],'','Asia/Tehran','en');
			$phone = $getUser['phone'] ? $getUser['phone'] : 'ثبت نشده است';
			$balance = number_format($getUser['balance']);
			$balance_refral = number_format($getUser['balance_refral']);
			$countTransaction = mysqli_num_rows(mysqli_query($sql,"SELECT id FROM payments_tbl WHERE user_id=$user_id AND status='done'"));
			SendMessage($chat_id,"👀 مشاهده پروفایل: /user_$refralCode
			
	🆔 شناسه کاربری: <code>$user_id</code>
	📆 زمان ثبت نام: $timeJoin

	🏦 تراکنش های موفق: $countTransaction
	👥 تعداد زیرمجموعه: $invites نفر
	💰 موجودی: $balance سکه

	💸 درامد: $balance_refral تومان
	👥 زیرمجموعه کسب درامد: $invites_refral نفر

	💳 شماره کارت: <code>$bank_card</code>
	🏷 شماره شبا: <code>$bank_shaba</code>
	🏦 نام بانک: $bank_name
	👤 نام صاحب حساب: <code>$bank_owner</code>

	.",json_encode(['inline_keyboard' => userBtn($getUser)]));
			setCommand();
		}else SendMessage($chat_id,"❗️ این کاربر عضو ربات نیست", $button_adduser, $message_id);
	}
	elseif(preg_match('/^searchuser+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		$text = str_replace('searchuser-','',$data);
		if(is_numeric($text)){
			$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM users_tbl WHERE user_id=$text"));
			if($getUser){
				$user_id = $getUser['user_id'];
				$invites = $getUser['invites'];
				$invites_refral = $getUser['invites_refral'];
				$bank_card = $getUser['bank_card'];
				$bank_shaba = $getUser['bank_shaba'];
				$bank_owner = $getUser['bank_owner'];
				$bank_name = $getUser['bank_name'];
				$refralCode = $getUser['refralCode'];
				$timeJoin = jdate('Y/m/d - H:i',$getUser['time'],'','Asia/Tehran','en');
				$phone = $getUser['phone'] ? $getUser['phone'] : 'ثبت نشده است';
				$balance = number_format($getUser['balance']);
				$balance_refral = number_format($getUser['balance_refral']);
				$countTransaction = mysqli_num_rows(mysqli_query($sql,"SELECT id FROM payments_tbl WHERE user_id=$user_id AND status='done'"));
				editMessageText($chat_id,"👀 مشاهده پروفایل: /user_$refralCode
			
	🆔 شناسه کاربری: <code>$user_id</code>
	📆 زمان ثبت نام: $timeJoin

	🏦 تراکنش های موفق: $countTransaction
	👥 تعداد زیرمجموعه: $invites نفر
	💰 موجودی: $balance سکه

	💸 درامد: $balance_refral تومان
	👥 زیرمجموعه کسب درامد: $invites_refral نفر

	💳 شماره کارت: <code>$bank_card</code>
	🏷 شماره شبا: <code>$bank_shaba</code>
	🏦 نام بانک: $bank_name
	👤 نام صاحب حساب: <code>$bank_owner</code>

	.",json_encode(['inline_keyboard' => userBtn($getUser) ]),$message_id);
				setCommand();
			}else SendMessage($chat_id,"این کاربر عضو ربات نیست");
		}else SendMessage($chat_id,"شناسه وارد شده اشتباه است");
	}
	//بلاک کردن
	elseif(preg_match('/^block+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		$user_id = str_replace('block-','',$data);
		$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT user_id, block FROM users_tbl WHERE user_id=$user_id"));
		if($getUser['block'] == 0){
			mysqli_query($sql,"UPDATE users_tbl SET block=1 WHERE user_id=$user_id");
			$getUser['block'] = 1;
		}		
		else{
			mysqli_query($sql,"UPDATE users_tbl SET block=0 WHERE user_id=$user_id");
			$getUser['block'] = 0;
		}
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => userBtn($getUser) ]));
	}
	// تراکنش ها
	elseif(preg_match('/^userWithd\-([0-9]+)\-([0-9]*)/',$data)){
		$user_id = $match[1];
		$start = $match[2];
		$countPays = mysqli_num_rows(mysqli_query($sql,"SELECT id FROM payments_tbl WHERE user_id=$user_id"));
		if($countPays > 0){
			$getList = mysqli_query($sql,"SELECT * FROM payments_tbl WHERE user_id=$user_id ORDER BY time DESC LIMIT $start,10");
			$txt = "🗒 لیست تراکنش های کاربر:\n";
			$num = $start + 1;
			$next = $start + 10;
			$back = $start - 10;
			while($fetch = mysqli_fetch_assoc($getList)){
				$amount = number_format($fetch['amount']);
				$date = jdate('Y/m/d - H:i',$fetch['time'],'','Asia/Tehran','en');
				$order_id = $fetch['order_id'];
				$status = str_replace(['pending','done','canceled','unsuccess','rejected'],['در انتظار پرداخت','موفق','لغو شده','لغو شده','تایید نشده'],$fetch['status']);
				$txt .= "\n$num. $date
	💰 مبلغ: $amount تومان
	♻️ وضعیت: <b>$status</b>
	🏷 شماره پیگیری: <code>$order_id</code>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				$num++;
			}
			if($back >= 0) $btn_[] = ['text' => $DEFAULT['btn_back_page'], 'callback_data' => "userPays-$user_id-$back"];		
			if($countPays > $next) $btn_[] = ['text' => $DEFAULT['btn_next_page'], 'callback_data' => "userPays-$user_id-$next"];
			if(is_array($btn_)) $btn[] = $btn_;
			$btn[] = [['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "searchuser-$user_id"]];
			editMessageText($chat_id,$txt,json_encode(['inline_keyboard' => $btn ]),$message_id);
		}else AnswerCallbackquery($callback_id,"⚠️ خطا! کاربر تا کنون هیچ تراکنشی انجام نداده است",true);
	}
	// برداشت ها
	elseif(preg_match('/^userPays\-([0-9]+)\-([0-9]*)/',$data)){
		$user_id = $match[1];
		$start = $match[2];
		$countPays = mysqli_num_rows(mysqli_query($sql,"SELECT id FROM withdrawal_tbl WHERE user_id=$user_id"));
		if($countPays > 0){
			$getList = mysqli_query($sql,"SELECT * FROM withdrawal_tbl WHERE user_id=$user_id ORDER BY time DESC LIMIT $start,10");
			$txt = "🗒 لیست تراکنش های کاربر:\n";
			//$num = $start + 1;
			$next = $start + 10;
			$back = $start - 10;
			while($fetch = mysqli_fetch_assoc($getList)){
				$amount = number_format($fetch['amount']);
				$date = jdate('Y/m/d - H:i',$fetch['time'],'','Asia/Tehran','en');
				$status = str_replace(['pending','rejected','accepted', 'done'], ['در حال بررسی', 'تایید نشده', 'ارسال به بانک', 'واریز شده'], $fetch['status']);
				$txt .= "\n💰 مبلغ: $amount تومان
	💳 شماره کارت: {$fetch['bank_card']}
	🏷 شماره شبا: IR{$fetch['bank_shaba']}
	🏦 نام بانک: {$fetch['bank_name']}
	👤 نام صاحب حساب: {$fetch['bank_owner']}
	📆 زمان درخواست: $date
	♻️ وضعیت: <b>$status</b>
	〰️〰️〰️〰️〰️〰️〰️〰️〰️〰️";
				//$num++;
			}
			if($back >= 0) $btn_[] = ['text' => $DEFAULT['btn_back_page'], 'callback_data' => "userWithd-$user_id-$back"];		
			if($countPays > $next) $btn_[] = ['text' => $DEFAULT['btn_next_page'], 'callback_data' => "userWithd-$user_id-$next"];
			if(is_array($btn_)) $btn[] = $btn_;
			$btn[] = [['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "searchuser-$user_id"]];
			editMessageText($chat_id,$txt,json_encode(['inline_keyboard' => $btn ]),$message_id);
		}else AnswerCallbackquery($callback_id,"⚠️ خطا! کاربر تا کنون هیچ برداشتی انجام نداده است",true);
	}
	//تغییر موجودی به کاربر
	elseif(preg_match('/^userBalance+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		$user_id = str_replace('userBalance-','',$data);
		setCommand($data);
		SendMessage($chat_id,"💰 چند سکه به موجودی کاربر افزوده/کسر شود؟
	مثال:
	-100
	100",$button_back_admin);
	}
	elseif(preg_match('/^userBalance+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
		if(is_numeric($text)){
			$user_id = str_replace('userBalance-','',$command);
			$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT balance FROM users_tbl WHERE user_id=$user_id"));
			if($text < 0){
				$text *= -1;
				if(($getUser['balance'] - $text) >= 0){
					mysqli_query($sql,"UPDATE users_tbl SET balance=balance-$text WHERE user_id=$user_id");	
					$amount = number_format($text);
					$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
					$Telegram = new \gold\Telegram($getUser['api_key']);
					$Telegram->SendMessage($user_id,"💸 $amount سکه توسط ادمین از موجودی شما کسر گردید.");
					SendMessage($chat_id,"✅ موجودی تنظیم شد.",$button_admin);
					setCommand();
				}
				else
				{
					SendMessage($chat_id, "⚠️ خطا! عدد وارد شده از موجودی کاربر بیشتر است!", $button_back_admin, $message_id);
				}
			}
			else{
				mysqli_query($sql,"UPDATE users_tbl SET balance=balance+$text WHERE user_id=$user_id");	
				$amount = number_format($text);
				$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
				$Telegram = new \gold\Telegram($getUser['api_key']);
				$Telegram->SendMessage($user_id,"💸 $amount سکه توسط ادمین به موجودی شما اضافه شد.");
				SendMessage($chat_id,"✅ موجودی تنظیم شد.",$button_admin);
				setCommand();
			}
		}else{
			SendMessage($chat_id,"❗️ با عدد انگلیسی وارد کنید",$button_back_admin, $message_id);
		}
	}
	// تغییر درامد
	elseif(preg_match('/^userRefBalance+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		$user_id = str_replace('userRefBalance-','',$data);
		setCommand($data);
		SendMessage($chat_id,"💰 چقدر به درامد کاربر افزوده/کسر شود؟

	مثال:
	-50000
	50000",$button_back_admin);
	}
	elseif(preg_match('/^userRefBalance+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
		if(is_numeric($text)){
			$user_id = str_replace('userRefBalance-','',$command);
			$getUser = mysqli_fetch_assoc(mysqli_query($sql,"SELECT balance_refral FROM users_tbl WHERE user_id=$user_id"));
			if($text < 0){
				$text *= -1;
				if(($getUser['balance_refral'] - $text) >= 0){
					mysqli_query($sql,"UPDATE users_tbl SET balance_refral=balance_refral-$text WHERE user_id=$user_id");	
					$amount = number_format($text);
					//$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
					$Telegram = new \gold\Telegram($REFRAL_API_KEY);
					$Telegram->SendMessage($user_id,"💸 $amount تومان توسط ادمین از درامد شما کسر گردید.");
					SendMessage($chat_id,"✅ درامد تنظیم شد.",$button_admin);
					setCommand();
				}
				else
				{
					SendMessage($chat_id, "⚠️ خطا! عدد وارد شده از درامد کاربر بیشتر است!", $button_back_admin, $message_id);
				}
			}
			else{
				mysqli_query($sql,"UPDATE users_tbl SET balance_refral=balance_refral+$text WHERE user_id=$user_id");	
				$amount = number_format($text);
				//$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.botid, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
				$Telegram = new \gold\Telegram($REFRAL_API_KEY);
				$Telegram->SendMessage($user_id,"💸 $amount تومان توسط ادمین به درامد شما اضافه شد.");
				SendMessage($chat_id,"✅ درامد تنظیم شد.",$button_admin);
				setCommand();
			}
		}else{
			SendMessage($chat_id,"❗️ با عدد انگلیسی وارد کنید",$button_back_admin, $message_id);
		}
	}
	//ارسال پیام به کاربر
	elseif(preg_match('/^messageTo+\-+[0-9]+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		$user_id = str_replace('messageTo-','',$data);
		setCommand($data);
		SendMessage($chat_id,"💬 پیام خود را ارسال کنید:",$button_back_admin);
	}
	elseif(preg_match('/^messageTo+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
		$user_id = str_replace('messageTo-','',$command);
		$getUser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.*, bots.api_key FROM users_tbl AS user INNER JOIN bots_tbl AS bots ON user.botid = bots.botid WHERE user.user_id = $user_id"));
		$Telegram = new \gold\Telegram($getUser['api_key']);
		$save = CopyMessage("@{$SETTING['save_chat']}", $chat_id, $message_id);
		$Telegram->CopyMessage($user_id,"@{$SETTING['save_chat']}", $save->result->message_id);
		SendMessage($chat_id,"✅ پیام شما ارسال شد.",$button_admin, $message_id);
		setCommand();
	}
	//==================== [سکه همگانی] ============================
	elseif($text == '➕💰 سکه همگانی' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("usersinfo") != true) return;
		SendMessage($chat_id, "چند سکه به کاربران اضافه شود؟", $button_back_admin);
		setCommand("coin_hamegani");
	}
	elseif($command == 'coin_hamegani' and in_array($chat_id,$ADMINS)){
		if(is_numeric($text) and $text > 0){
			SendMessage($chat_id, "به کاربرانی که حداکثر چند سکه موجودی دارند اضافه شود؟
			
	<i>اگر محدویتی ندارد /skip را ارسال کنید</i>", $button_back_admin);
			setCommand("coinhamegani_$text");
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا! تعداد مورد نظر را با عدد انگلیسی وارد کنید.", $button_back_admin, $message_id);
		}
	}
	elseif(preg_match('/^coinhamegani\_([0-9]+)/', $command, $match) and in_array($chat_id,$ADMINS)){
		$coins = $match[1];
		if(is_numeric($text) and $text >= 0){
			mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$coins WHERE balance <= $text");
			SendMessage($chat_id, "✅ انجام شد", $button_admin);
			setCommand();
		}
		elseif($text == '/skip'){
			mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$coins");
			SendMessage($chat_id, "✅ انجام شد", $button_admin);
			setCommand();
		}
		else
		{
			SendMessage($chat_id, "به کاربرانی که حداکثر چند سکه موجودی دارند اضافه شود؟
			
	<i>اگر محدویتی ندارد /skip را ارسال کنید</i>", $button_back_admin, $message_id);
		}
	}
	//=========================== [خروجی] ======================================
	elseif($text == '📥 خروجی از اعضا' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("export") != true) return;
		SendMessage($chat_id,"از لیست یکی از گزینه های زیر را انتخاب کنید 👇🏼",json_encode(['inline_keyboard' => [
		[['text' => "کاربران امروز", 'callback_data' => "export_todaymembers"],['text' => "تمام کاربران", 'callback_data' => "export_allmembers"]],
		[['text' => "کاربرانی که تراکنش داشتند", 'callback_data' => "export_hasPay"]],
		]]));
	}
	elseif(preg_match('/^export+\_+/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("export") != true) return;
		$req = str_replace('export_','',$data);
		switch($req){
			case 'allmembers':
			$query = "SELECT user_id, name, username,joinTime,balance,invites, balance_refral, invites_refral FROM users_tbl";
			$columns = ['آیدی عددی','نام','یوزرنیم','زمان عضویت','سکه','تعداد زیرمجموعه','درامد','رفرال'];
			$title = "لیست تمام اعضای ربات";
			break;
			case 'todaymembers':
			$query = "SELECT user_id, name, username,joinTime,balance,invites FROM users_tbl WHERE time >= ". strtotime('today');
			$columns = ['آیدی عددی','نام','یوزرنیم','زمان عضویت','سکه','تعداد زیرمجموعه','درامد','رفرال'];
			$title = "لیست کاربران عضو شده امروز";
			break;
			case 'hasPay':
			$query = "SELECT payments_tbl.user_id, user.name, user.username, user.joinTime, user.balance, user.invites, user.balance_refral, user.invites_refral FROM users_tbl AS user INNER JOIN payments_tbl ON user.user_id=payments_tbl.user_id GROUP BY payments_tbl.user_id";
			$columns = ['آیدی عددی','نام','یوزرنیم','زمان عضویت','سکه','تعداد زیرمجموعه','درامد','رفرال'];
			$title = "لیست کاربرانی که خرید کرده اند";
			break;
		}
		$getRows = mysqli_query($sql,$query);
		if(mysqli_num_rows($getRows) > 0){
			editMessageText($chat_id,"⏳ کمی صبر کنید ... ",null,$message_id);
			$now = jdate('Ymd_His',time(),'','Asia/Tehran','en');
			$file_name = "Export_$now.txt";
			$file = fopen("../../config/$file_name",'w');
			$txt = '';
			$num = 1;
			fwrite($file,"ردیف,".implode(',',$columns));
			while($fetch = mysqli_fetch_assoc($getRows)){
				fwrite($file,"\n$num,".implode(',',array_values($fetch)));
				$num++;
			}
			fclose($file);
			SendFile($chat_id,'document',new CURLFile("../../config/$file_name"),"📥 $title

	<i><a href='https://www.sid.ir/blog/post/70546'>برای مشاهده آموزش باز کردن فایل با نرم افزار اکسل اینجا کلیک کنید</a></i>");
			unlink("../../config/$file_name");
		}else AnswerCallbackquery($callback_id,"⚠️ خطا! هیچ رکوردی یافت نشد",true);
	}
	//========================= [ جوین اجباری ] =============================
	elseif($text == '🔐 عضویت اجباری' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta-{$fetch['id']}"]];
			}
		}
		SendMessage($chat_id,"👈🏽 به بخش جوین اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
	}
	elseif($data == 'channels' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta-{$fetch['id']}"]];
			}
		}
		editMessageText($chat_id,"👈🏽 به بخش جوین اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand();
	}
	elseif(preg_match('/^delch+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		AnswerCallbackquery($callback_id,"کمی صبر کنید...");
		$id = str_replace('delch-','',$data);
		mysqli_query($sql,"DELETE FROM channels_tbl WHERE id='$id'");
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta-{$fetch['id']}"]];
			}
		}
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => $btn ]));
	}
	elseif(preg_match('/^etchn+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		AnswerCallbackquery($callback_id,"کمی صبر کنید...");
		$id = str_replace('etchn-','',$data);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels']];
		editMessageText($chat_id,"عنوان جدید این کانال را ارسال کنید:",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand($data);
	}
	elseif(preg_match('/^etchn+\-/',$command) and in_array($chat_id,$ADMINS)){
		$id = str_replace('etchn-','',$command);
		$text = mysqli_real_escape_string($sql,$text);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels']];
		SendMessage($chat_id,"✅ عنوان جدید تنظیم شد",json_encode(['inline_keyboard' => $btn ]));
		mysqli_query($sql,"UPDATE channels_tbl SET title='$text' WHERE id='$id'");
		setCommand();
	}
	elseif($data == 'addchannel' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		setCommand("addchannel");
		SendMessage($chat_id,"👈 ابتدا ربات را ادمین کانال یا گروه مورد نظر کرده و سپس یکی از روش های زیر را انجام دهید.
	1. ایدی عددی کانال یا گروه را ارسال کنید
	2. یک پیام از کانال مورد نظر فروارد کنید.
	3. کانال یا گروه مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
	}
	elseif($command == 'addchannel' and in_array($chat_id,$ADMINS)){
		if($chat_shared) $chatid = $chat_shared->chat_id;
		elseif($forward_from_chat) $chatid = $forward_from_chat->id;
		elseif(preg_match('/^\-+[0-9]+$/',$text)) $chatid = $text;
		else{
			SendMessage($chat_id,"👈 ابتدا ربات را ادمین کانال یا گروه مورد نظر کرده و سپس یکی از روش های زیر را انجام دهید.
	1. ایدی عددی کانال یا گروه را ارسال کنید
	2. یک پیام از کانال مورد نظر فروارد کنید.
	3. کانال یا گروه مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat,$message_id);
			return;
		}
		$botid = explode(":",$API_KEY)[0];
		$getChatMember = getChatMember($botid,$chatid);
		if($getChatMember->status == 'administrator'){
			if(mysqli_num_rows(mysqli_query($sql,"SELECT * FROM channels_tbl WHERE chat_id='$chatid'")) <= 0){
				$title = getChat($chatid)->title;
				$title_ = mysqli_real_escape_string($sql,$title);
				$link = createChatInviteLink($chatid)->result->invite_link;
				mysqli_query($sql,"INSERT INTO channels_tbl (chat_id,title,invite_link) VALUES ('$chatid','$title_','$link')");
				setCommand();
				SendMessage($chat_id,"✅ کانال قفل جدید با نام « $title » اضافه شد",$button_admin);
				$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel']]];
				$channels = mysqli_query($sql,"SELECT * FROM channels_tbl");
				if(mysqli_num_rows($channels) > 0){
					$btn[] = [['text' => "حذف",'callback_data' => "0"],
					['text' => "تغییر نام",'callback_data' => "0"],
					['text' => "ورود",'callback_data' => "0"],
					['text' => "📸 اینستاگرام",'callback_data' => "0"]];
					while($fetch = mysqli_fetch_assoc($channels)){
						$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
						$btn[] = [['text' => '🗑','callback_data' => "delch-{$fetch['id']}"],
						['text' => '✍️','callback_data' => "etchn-{$fetch['id']}"],
						['text' => $fetch['title'],'url' => $fetch['invite_link']],
						['text' => "📸 $instagram_status",'callback_data' => "insta-{$fetch['id']}"]];
					}
				}
				SendMessage($chat_id,"👈🏽 به بخش عضویت اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
			}else SendMessage($chat_id,"❗️ این کانال|گروه قبلا به ربات اضافه شده است",$button_add_chat);
		}else SendMessage($chat_id,"❗️ ابتدا ربات را در کانال ادمین کرده سپس پیام را فروارد کنید",$button_add_chat);
	}
	//========================= [ مدیریت لینک اینستاگرام ] =============================
	elseif(preg_match('/^insta+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('insta-','',$data);
		$getChannel = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM channels_tbl WHERE id='$id'"));
		$current_instagram = $getChannel['instagram_link'] ?: '';
		$btn = [
			[['text' => '➕ افزودن لینک اینستاگرام','callback_data' => "addinsta-$id"]],
			[['text' => '🗑 حذف لینک اینستاگرام','callback_data' => "delinsta-$id"]],
			[['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels']]
		];
		$status_text = (!empty($current_instagram)) ? "✅ تنظیم شده: $current_instagram" : "❌ تنظیم نشده";
		editMessageText($chat_id,"📸 مدیریت لینک اینستاگرام برای کانال « {$getChannel['title']} »

وضعیت فعلی: $status_text",json_encode(['inline_keyboard' => $btn ]),$message_id);
	}
	elseif(preg_match('/^addinsta+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('addinsta-','',$data);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => "insta-$id"]];
		editMessageText($chat_id,"📸 لینک اینستاگرام کانال را ارسال کنید:

مثال‌های معتبر:
• https://instagram.com/username
• https://www.instagram.com/username
• instagram.com/username",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand("addinsta-$id");
	}
	elseif(preg_match('/^addinsta+\-/',$command) and in_array($chat_id,$ADMINS)){
		$id = str_replace('addinsta-','',$command);
		$instagram_link = mysqli_real_escape_string($sql,$text);
		// Validate Instagram link - accept various formats
		if(preg_match('/^(https?:\/\/)?(www\.)?instagram\.com\//', $instagram_link)){
			// Ensure the link starts with http:// or https://
			if(!preg_match('/^https?:\/\//', $instagram_link)){
				$instagram_link = 'https://' . $instagram_link;
			}
			mysqli_query($sql,"UPDATE channels_tbl SET instagram_link='$instagram_link' WHERE id='$id'");
			$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels']];
			SendMessage($chat_id,"✅ لینک اینستاگرام با موفقیت اضافه شد",json_encode(['inline_keyboard' => $btn ]));
			setCommand();
		}else{
			$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => "insta-$id"]];
			SendMessage($chat_id,"❌ لینک نامعتبر است! لطفاً لینک معتبر اینستاگرام وارد کنید.

مثال‌های معتبر:
• https://instagram.com/username
• https://www.instagram.com/username
• instagram.com/username",json_encode(['inline_keyboard' => $btn ]));
			setCommand("addinsta-$id");
		}
	}
	elseif(preg_match('/^delinsta+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('delinsta-','',$data);
		mysqli_query($sql,"UPDATE channels_tbl SET instagram_link='' WHERE id='$id'");
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels']];
		SendMessage($chat_id,"✅ لینک اینستاگرام حذف شد",json_encode(['inline_keyboard' => $btn ]));
	}
	//========================= [ رفرال جوین اجباری ] =============================
	elseif($text == '🔐 عضویت اجباری رفرال' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel2']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels2_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch2-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn2-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta2-{$fetch['id']}"]];
			}
		}
		SendMessage($chat_id,"👈🏽 به بخش جوین اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
	}
	elseif($data == 'channels2' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel2']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels2_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch2-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn2-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta2-{$fetch['id']}"]];
			}
		}
		editMessageText($chat_id,"👈🏽 به بخش جوین اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand();
	}
	elseif(preg_match('/^delch2+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		AnswerCallbackquery($callback_id,"کمی صبر کنید...");
		$id = str_replace('delch2-','',$data);
		mysqli_query($sql,"DELETE FROM channels2_tbl WHERE id='$id'");
		$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel2']]];
		$channels = mysqli_query($sql,"SELECT * FROM channels2_tbl");
		if(mysqli_num_rows($channels) > 0){
			$btn[] = [['text' => "حذف",'callback_data' => "0"],
			['text' => "تغییر نام",'callback_data' => "0"],
			['text' => "ورود",'callback_data' => "0"],
			['text' => "📸 اینستاگرام",'callback_data' => "0"]];
			while($fetch = mysqli_fetch_assoc($channels)){
				$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
				$btn[] = [['text' => '🗑','callback_data' => "delch2-{$fetch['id']}"],
				['text' => '✍️','callback_data' => "etchn2-{$fetch['id']}"],
				['text' => $fetch['title'],'url' => $fetch['invite_link']],
				['text' => "📸 $instagram_status",'callback_data' => "insta2-{$fetch['id']}"]];
			}
		}
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => $btn ]));
	}
	elseif(preg_match('/^etchn2+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		AnswerCallbackquery($callback_id,"کمی صبر کنید...");
		$id = str_replace('etchn2-','',$data);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels2']];
		editMessageText($chat_id,"عنوان جدید این کانال را ارسال کنید:",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand($data);
	}
	elseif(preg_match('/^etchn2+\-/',$command) and in_array($chat_id,$ADMINS)){
		$id = str_replace('etchn2-','',$command);
		$text = mysqli_real_escape_string($sql,$text);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels2']];
		SendMessage($chat_id,"✅ عنوان جدید تنظیم شد",json_encode(['inline_keyboard' => $btn ]));
		mysqli_query($sql,"UPDATE channels2_tbl SET title='$text' WHERE id='$id'");
		setCommand();
	}
	elseif($data == 'addchannel2' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		setCommand("addchannel2");
		SendMessage($chat_id,"👈 ابتدا ربات را ادمین کانال یا گروه مورد نظر کرده و سپس یکی از روش های زیر را انجام دهید.
	1. ایدی عددی کانال یا گروه را ارسال کنید
	2. یک پیام از کانال مورد نظر فروارد کنید.
	3. کانال یا گروه مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
	}
	elseif($command == 'addchannel2' and in_array($chat_id,$ADMINS)){
		if($chat_shared) $chatid = $chat_shared->chat_id;
		elseif($forward_from_chat) $chatid = $forward_from_chat->id;
		elseif(preg_match('/^\-+[0-9]+$/',$text)) $chatid = $text;
		else{
			SendMessage($chat_id,"👈 ابتدا ربات را ادمین کانال یا گروه مورد نظر کرده و سپس یکی از روش های زیر را انجام دهید.
	1. ایدی عددی کانال یا گروه را ارسال کنید
	2. یک پیام از کانال مورد نظر فروارد کنید.
	3. کانال یا گروه مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat,$message_id);
			return;
		}
		$botid = explode(":",$REFRAL_API_KEY)[0];
		$Telegram = new \gold\Telegram($REFRAL_API_KEY);
		$getChatMember = $Telegram->getChatMember($botid,$chatid);
		if($getChatMember->status == 'administrator'){
			if(mysqli_num_rows(mysqli_query($sql,"SELECT * FROM channels2_tbl WHERE chat_id='$chatid'")) <= 0){
				$title = $Telegram->getChat($chatid)->title;
				$title_ = mysqli_real_escape_string($sql,$title);
				$link = $Telegram->createChatInviteLink($chatid)->result->invite_link;
				mysqli_query($sql,"INSERT INTO channels2_tbl (chat_id,title,invite_link) VALUES ('$chatid','$title_','$link')");
				setCommand();
				SendMessage($chat_id,"✅ کانال قفل جدید با نام « $title » اضافه شد",$button_admin);
				$btn = [[['text' => '➕ افزودن','callback_data' => 'addchannel2']]];
				$channels = mysqli_query($sql,"SELECT * FROM channels2_tbl");
				if(mysqli_num_rows($channels) > 0){
					$btn[] = [['text' => "حذف",'callback_data' => "0"],
					['text' => "تغییر نام",'callback_data' => "0"],
					['text' => "ورود",'callback_data' => "0"],
					['text' => "📸 اینستاگرام",'callback_data' => "0"]];
					while($fetch = mysqli_fetch_assoc($channels)){
						$instagram_status = (!empty($fetch['instagram_link'])) ? "✅" : "❌";
						$btn[] = [['text' => '🗑','callback_data' => "delch2-{$fetch['id']}"],
						['text' => '✍️','callback_data' => "etchn2-{$fetch['id']}"],
						['text' => $fetch['title'],'url' => $fetch['invite_link']],
						['text' => "📸 $instagram_status",'callback_data' => "insta2-{$fetch['id']}"]];
					}
				}
				SendMessage($chat_id,"👈🏽 به بخش عضویت اجباری خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
			}else SendMessage($chat_id,"❗️ این کانال|گروه قبلا به ربات اضافه شده است",$button_add_chat);
		}else SendMessage($chat_id,"❗️ ابتدا ربات @$REFRAL_BOTID  را در کانال ادمین کرده سپس پیام را فروارد کنید",$button_add_chat);
	}
	//========================= [ مدیریت لینک اینستاگرام رفرال ] =============================
	elseif(preg_match('/^insta2+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('insta2-','',$data);
		$getChannel = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM channels2_tbl WHERE id='$id'"));
		$current_instagram = $getChannel['instagram_link'] ?: '';
		$btn = [
			[['text' => '➕ افزودن لینک اینستاگرام','callback_data' => "addinsta2-$id"]],
			[['text' => '🗑 حذف لینک اینستاگرام','callback_data' => "delinsta2-$id"]],
			[['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels2']]
		];
		$status_text = (!empty($current_instagram)) ? "✅ تنظیم شده: $current_instagram" : "❌ تنظیم نشده";
		editMessageText($chat_id,"📸 مدیریت لینک اینستاگرام برای کانال « {$getChannel['title']} »

وضعیت فعلی: $status_text",json_encode(['inline_keyboard' => $btn ]),$message_id);
	}
	elseif(preg_match('/^addinsta2+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('addinsta2-','',$data);
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => "insta2-$id"]];
		editMessageText($chat_id,"📸 لینک اینستاگرام کانال را ارسال کنید:

مثال‌های معتبر:
• https://instagram.com/username
• https://www.instagram.com/username
• instagram.com/username",json_encode(['inline_keyboard' => $btn ]),$message_id);
		setCommand("addinsta2-$id");
	}
	elseif(preg_match('/^addinsta2+\-/',$command) and in_array($chat_id,$ADMINS)){
		$id = str_replace('addinsta2-','',$command);
		$instagram_link = mysqli_real_escape_string($sql,$text);
		// Validate Instagram link - accept various formats
		if(preg_match('/^(https?:\/\/)?(www\.)?instagram\.com\//', $instagram_link)){
			// Ensure the link starts with http:// or https://
			if(!preg_match('/^https?:\/\//', $instagram_link)){
				$instagram_link = 'https://' . $instagram_link;
			}
			mysqli_query($sql,"UPDATE channels2_tbl SET instagram_link='$instagram_link' WHERE id='$id'");
			$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels2']];
			SendMessage($chat_id,"✅ لینک اینستاگرام با موفقیت اضافه شد",json_encode(['inline_keyboard' => $btn ]));
			setCommand();
		}else{
			$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => "insta2-$id"]];
			SendMessage($chat_id,"❌ لینک نامعتبر است! لطفاً لینک معتبر اینستاگرام وارد کنید.

مثال‌های معتبر:
• https://instagram.com/username
• https://www.instagram.com/username
• instagram.com/username",json_encode(['inline_keyboard' => $btn ]));
			setCommand("addinsta2-$id");
		}
	}
	elseif(preg_match('/^delinsta2+\-/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("forcejoin") != true) return;
		$id = str_replace('delinsta2-','',$data);
		mysqli_query($sql,"UPDATE channels2_tbl SET instagram_link='' WHERE id='$id'");
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'channels2']];
		SendMessage($chat_id,"✅ لینک اینستاگرام حذف شد",json_encode(['inline_keyboard' => $btn ]));
	}
	//========================== [ ادمین ها ] ============================
	elseif($text == '👥 ادمین ها' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		$btn = [
		[['text' => '➕ افزودن','callback_data' => 'addadmin']],
		];
		$getall = mysqli_query($sql,"SELECT * FROM admins_tbl");
		if(mysqli_num_rows($getall) > 0){
			$btn[] = [['text' => 'حذف','callback_data' => '0'],['text' => 'دسترسی ها','callback_data' => '0'],['text' => 'نام','callback_data' => '0']];
			while($fetch = mysqli_fetch_assoc($getall)){
				$uname = $fetch['name'];
				$btn[] = [['text' => '🗑','callback_data' => 'deladmin-'.$fetch['id']],['text' => '⚙️','callback_data' => 'editadmin-'.$fetch['id']],['text' => $uname,'callback_data' => '0']];
			}
		}
		SendMessage($chat_id,"👈🏽 به بخش #ادمین_ها خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
	}
	elseif($data == 'admins' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		$btn = [
		[['text' => '➕ افزودن','callback_data' => 'addadmin']],
		];
		$getall = mysqli_query($sql,"SELECT * FROM admins_tbl");
		if(mysqli_num_rows($getall) > 0){
			$btn[] = [['text' => 'حذف','callback_data' => '0'],['text' => 'دسترسی ها','callback_data' => '0'],['text' => 'نام','callback_data' => '0']];
			while($fetch = mysqli_fetch_assoc($getall)){
				$uname = $fetch['name'];
				$btn[] = [['text' => '🗑','callback_data' => 'deladmin-'.$fetch['id']],['text' => '⚙️','callback_data' => 'editadmin-'.$fetch['id']],['text' => $uname,'callback_data' => '0']];
			}
		}
		editMessageText($chat_id,"👈🏽 به بخش #ادمین_ها خوش آمدید",json_encode(['inline_keyboard' => $btn ]),$message_id);
	}
	elseif(preg_match('/^deladmin+\-+[0-9]/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		$id = str_replace('deladmin-','',$data);
		mysqli_query($sql,"DELETE FROM admins_tbl WHERE id='$id'");
		$btn = [
		[['text' => '➕ افزودن','callback_data' => 'addadmin']],
		];
		$getall = mysqli_query($sql,"SELECT * FROM admins_tbl");
		if(mysqli_num_rows($getall) > 0){
			$btn[] = [['text' => 'حذف','callback_data' => '0'],['text' => 'دسترسی ها','callback_data' => '0'],['text' => 'نام','callback_data' => '0']];
			while($fetch = mysqli_fetch_assoc($getall)){
				$uname = $fetch['name'];
				$btn[] = [['text' => '🗑','callback_data' => 'deladmin-'.$fetch['id']],['text' => '⚙️','callback_data' => 'editadmin-'.$fetch['id']],['text' => $uname,'callback_data' => '0']];
			}
		}
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => $btn ]));
		AnswerCallbackquery($callback_id,"حذف شد",true);
	}
	elseif($data == 'addadmin' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		setCommand($data);
		SendMessage($chat_id,"🆔 ایدی عددی کاربر مورد نظر را با اعداد لاتین ارسال کنید و یا با استفاده از دکمه زیر کاربر مورد نظر را انتخاب کنید:",$button_adduser);
	}
	elseif($command == 'addadmin' and in_array($chat_id,$ADMINS)){
		if($users_shared) $text = $users_shared->user_ids[0];
		$text = mysqli_real_escape_string($sql,$text);
		$checkuser = mysqli_query($sql,"SELECT * FROM users_tbl WHERE user_id=$text");
		if(mysqli_num_rows($checkuser) > 0){
			if(!in_array($text,$ADMINS) and $text != $from_id){
				setCommand("addadmin-$text");
				SendMessage($chat_id,"🗣 نام ادمین را ارسال کنید:",$button_back_admin);
			}else SendMessage($chat_id,"⚠️ این کاربر از قبل ادمین بود",$button_adduser);
		}else SendMessage($chat_id,"⚠️ این کاربر عضو ربات نیست",$button_adduser);
	}
	elseif(preg_match('/^addadmin+\-+[0-9]+/',$command) and in_array($chat_id,$ADMINS)){
		$user_id = str_replace('addadmin-','',$command);
		$name = mysqli_real_escape_string($sql,$text);
		mysqli_query($sql,"INSERT INTO admins_tbl (user_id,name) VALUES ($user_id,'$name')");
		$getall = mysqli_query($sql,"SELECT * FROM admins_tbl");
		if(mysqli_num_rows($getall) > 0){
			$btn[] = [['text' => 'حذف','callback_data' => '0'],['text' => 'دسترسی ها','callback_data' => '0'],['text' => 'نام','callback_data' => '0']];
			while($fetch = mysqli_fetch_assoc($getall)){
				$uname = $fetch['name'];
				$btn[] = [['text' => '🗑','callback_data' => 'deladmin-'.$fetch['id']],['text' => '⚙️','callback_data' => 'editadmin-'.$fetch['id']],['text' => $uname,'callback_data' => '0']];
			}
		}
		$btn[] = [['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'admins']];
		SendMessage($chat_id,"✅ ادمین « <a href='tg://user?id=$user_id'>$name</a> » به لیست اضافه شد",$button_admin);
		SendMessage($chat_id,"👈🏽 به بخش #ادمین_ها خوش آمدید",json_encode(['inline_keyboard' => $btn ]));
		setCommand();
	}
	elseif(preg_match('/^editadmin+\-+[0-9]/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		$id = str_replace('editadmin-','',$data);
		$data = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM admins_tbl WHERE id=$id"));
		$user_id = $data['user_id'];
		if($user_id != $ADMIN and $from_id == $user_id){
			AnswerCallbackquery($callback_id,"امکان تغییر دسترسی برای خودتان وجود ندارد",true);
			return;
		}
		AnswerCallbackquery($callback_id,"کمی صبر کنید...");
		$name = $data['name'];
		$rights = unserialize($data['rights']) ?: [];
		$az = array(0,1);
		$be = array('⭕️','✅');
		$btn = [
		[['text' => "آمار ربات ".str_replace($az,$be,$rights['amar'] ?: 0),'callback_data' => "chas-$id-amar"],
		['text' => "ارسال همگانی ".str_replace($az,$be,$rights['sendtoall'] ?: 0),'callback_data' => "chas-$id-sendtoall"]],
		[['text' => "اطلاعات کاربر ".str_replace($az,$be,$rights['usersinfo'] ?: 0),'callback_data' => "chas-$id-usersinfo"],
		['text' => "تنظیمات ".str_replace($az,$be,$rights['setting'] ?: 0),'callback_data' => "chas-$id-setting"]],
		[['text' => "پیام ها ".str_replace($az,$be,$rights['messages'] ?: 0),'callback_data' => "chas-$id-messages"],
		['text' => "جوین اجباری ".str_replace($az,$be,$rights['forcejoin'] ?: 0),'callback_data' => "chas-$id-forcejoin"]],
		[['text' => "خروجی اطلاعات".str_replace($az,$be,$rights['export'] ?: 0),'callback_data' => "chas-$id-export"],
		['text' => "ادمین ها".str_replace($az,$be,$rights['admins'] ?: 0),'callback_data' => "chas-$id-admins"]],
		[['text' => "فروشگاه".str_replace($az,$be,$rights['shop'] ?: 0),'callback_data' => "chas-$id-shop"]],
		[['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'admins']],
		];
		editMessageText($chat_id,"🔐 دسترسی ادمین « <a href='tg://user?id=$user_id'>$name</a> » به ربات",json_encode(['inline_keyboard' => $btn]),$message_id);
	}
	elseif(preg_match('/^chas+\-+[0-9]/',$data) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("admins") != true) return;
		$ex = explode('-',$data);
		$part = $ex[2];
		$id = $ex[1];
		$data = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM admins_tbl WHERE id='$id'"));
		$rights = unserialize($data['rights']) ?: [];
		if($rights[$part] == 1) $rights[$part]=0;
		else $rights[$part]=1;
		$az = array(0,1);
		$be = array('⭕️','✅');
		$btn = [
		[['text' => "آمار ربات ".str_replace($az,$be,$rights['amar'] ?: 0),'callback_data' => "chas-$id-amar"],
		['text' => "ارسال همگانی ".str_replace($az,$be,$rights['sendtoall'] ?: 0),'callback_data' => "chas-$id-sendtoall"]],
		[['text' => "اطلاعات کاربر ".str_replace($az,$be,$rights['usersinfo'] ?: 0),'callback_data' => "chas-$id-usersinfo"],
		['text' => "تنظیمات ".str_replace($az,$be,$rights['setting'] ?: 0),'callback_data' => "chas-$id-setting"]],
		[['text' => "پیام ها ".str_replace($az,$be,$rights['messages'] ?: 0),'callback_data' => "chas-$id-messages"],
		['text' => "جوین اجباری ".str_replace($az,$be,$rights['forcejoin'] ?: 0),'callback_data' => "chas-$id-forcejoin"]],
		[['text' => "خروجی اطلاعات".str_replace($az,$be,$rights['export'] ?: 0),'callback_data' => "chas-$id-export"],
		['text' => "ادمین ها".str_replace($az,$be,$rights['admins'] ?: 0),'callback_data' => "chas-$id-admins"]],
		[['text' => "فروشگاه".str_replace($az,$be,$rights['shop'] ?: 0),'callback_data' => "chas-$id-shop"]],
		[['text' => $DEFAULT['btn_back_menu'],'callback_data' => 'admins']],
		];
		$rights = serialize($rights);
		mysqli_query($sql,"UPDATE admins_tbl SET rights='$rights' WHERE id=$id");
		editMessageReplyMarkup($chat_id,$message_id,json_encode(['inline_keyboard' => $btn]));
		AnswerCallbackquery($callback_id,"✔️ اعمال شد");
	}
	//=========================[سایز تنظیمات]============================
	elseif($text == '🛠 سایر تنظیمات' and in_array($chat_id,$ADMINS)){
		SendMessage($chat_id,"👈 یک گزینه را انتخاب کنید",$button_setting);
	}
	elseif($text == "📣 تنظیم کانال برداشت ها" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setWithdrawalChat");
		SendMessage($chat_id,"👈 چت مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
	}
	elseif($command == "setWithdrawalChat" and in_array($chat_id,$ADMINS)){
		if($chat_shared){
			$chatid = $chat_shared->chat_id;
			$botid = explode(":",$API_KEY)[0];
			$getChatMember = getChatMember($botid,$chatid);
			if($getChatMember->status == 'administrator'){
				$SETTING['withdrawal_chatid']=$chatid;
				file_put_contents("../../config/setting.json",json_encode($SETTING));
				setCommand();
				SendMessage($chat_id,"✅ تنظیم شد",$button_setting);
			}else{
				SendMessage($chat_id,"❗️ ربات ادمین چت مورد نظر نیست",$button_add_chat);
			}
		}else{
			SendMessage($chat_id,"👈 کانال مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
		}
	}
	elseif($text == "📣 تنظیم کانال گزارشات" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		SendMessage($chat_id,"👈 چت مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
		setCommand("setReportsChat");
	}
	elseif($command == "setReportsChat" and in_array($chat_id,$ADMINS)){
		if($chat_shared){
			$chatid = $chat_shared->chat_id;
			$botid = explode(":",$API_KEY)[0];
			$getChatMember = getChatMember($botid,$chatid);
			if($getChatMember->status == 'administrator'){
				$SETTING['reports_chatid']=$chatid;
				file_put_contents("../../config/setting.json",json_encode($SETTING));
				setCommand();
				SendMessage($chat_id,"✅ تنظیم شد",$button_setting);
			}else{
				SendMessage($chat_id,"❗️ ربات ادمین چت مورد نظر نیست",$button_add_chat);
			}
		}else{
			SendMessage($chat_id,"👈 چت مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
		}
	}
	elseif($text == "📣 تنظیم کانال ذخیره" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		SendMessage($chat_id,"👈 چت مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
		setCommand("setSaveChat");
	}
	elseif($command == "setSaveChat" and in_array($chat_id,$ADMINS)){
		if($chat_shared){
			$chatid = $chat_shared->chat_id;
			$botid = explode(":",$API_KEY)[0];
			$getChatMember = getChatMember($botid,$chatid);
			if($getChatMember->status == 'administrator'){
				$getChat = getChat($chatid);
				if($getChat->type == 'channel' and $getChat->username != null){
					$SETTING['save_chat']=$getChat->username;
					file_put_contents("../../config/setting.json",json_encode($SETTING));
					setCommand();
					SendMessage($chat_id,"✅ تنظیم شد",$button_setting);
				}else{
					SendMessage($chat_id,"❗️ چت مورد نظر باید کانال عمومی باشد",$button_add_chat);
				}
			}else{
				SendMessage($chat_id,"❗️ ربات ادمین چت مورد نظر نیست",$button_add_chat);
			}
		}else{
			SendMessage($chat_id,"👈 چت مورد نظر را با استفاده از دکمه های زیر انتخاب نمایید.",$button_add_chat);
		}
	}
	elseif($text == "🔑 تنظیم توکن زرین پال" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setZarinpal");
		$zarinpal_merchent = $SETTING['zarinpal_merchent'] ?: "تنظیم نشده است";
		SendMessage($chat_id,"👈 مرچنت کد خود را ارسال کنید:

	- توکن فعلی: <code>$zarinpal_merchent</code>",$button_back_admin);
	}
	elseif($command == "setZarinpal" and in_array($chat_id,$ADMINS)){
		if(preg_match('/^[a-zA-Z0-9_-]{36}+$/',$text)){
			$SETTING['zarinpal_merchent']=$text;
			file_put_contents("../../config/setting.json",json_encode($SETTING));
			setCommand();
			SendMessage($chat_id,"✅ تنظیم شد",$button_setting);
		}else{
			SendMessage($chat_id,"❗️ مرچنت کد وارد شده صحیح نیست",$button_back_admin, $message_id);
		}
	}
	elseif($text == "💳 تنظیم شماره کارت" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setCardNumber");
		$card_number = $SETTING['card_number'] ?: "تنظیم نشده است";
		SendMessage($chat_id,"👈 شماره کارت خود را ارسال کنید:

	- شماره کارت فعلی: <code>$card_number</code>",$button_back_admin);
	}
	elseif($command == "setCardNumber" and in_array($chat_id,$ADMINS)){
		if(preg_match('/^[0-9]{16}+$/',$text)){
			$SETTING['card_number']=$text;
			file_put_contents("../../config/setting.json",json_encode($SETTING));
			setCommand();
			SendMessage($chat_id,"✅ تنظیم شد",$button_setting);
		}else{
			SendMessage($chat_id,"❗️ شماره کارت وارد شده صحیح نیست (16 رقم)",$button_back_admin, $message_id);
		}
	}
	elseif($text == "👤 تنظیم ادمین پرداخت" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		setCommand("setPaymentAdmin");
		$payment_admin_id = $SETTING['payment_admin_id'] ?: "تنظیم نشده است";
		SendMessage($chat_id,"👈 شناسه (ID) ادمین پرداخت را ارسال کنید:

	- ادمین پرداخت فعلی: <code>$payment_admin_id</code>

	💡 این ادمین فقط می‌تواند رسیدهای کارت به کارت را تایید یا رد کند.",$button_back_admin);
	}
	elseif($command == "setPaymentAdmin" and in_array($chat_id,$ADMINS)){
		if(preg_match('/^[0-9]+$/',$text)){
			$SETTING['payment_admin_id']=$text;
			file_put_contents("../../config/setting.json",json_encode($SETTING));
			setCommand();
			SendMessage($chat_id,"✅ ادمین پرداخت تنظیم شد",$button_setting);
		}else{
			SendMessage($chat_id,"❗️ شناسه وارد شده صحیح نیست (فقط اعداد)",$button_back_admin, $message_id);
		}
	}
	elseif($text == "💰 تنظیم سکه ها" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		SendMessage($chat_id, "یک گزینه را انتخاب کنید :", $button_setCoins, $message_id);
	}
	elseif(preg_match('/^setCoins\-(.*)/', $data, $match) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		$value = $SETTING[$match[1]] ?: "تنظیم نشده است";
		SendMessage($chat_id, "مقدار فعلی: $value (سکه)
		
	مقدار جدید را با عدد انگلیسی وارد کنید:", $button_back_admin);
		setCommand($data);
	}
	elseif(preg_match('/^setCoins\-(.*)/', $command, $match) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		if(is_numeric($text) and $text >= 0){
			SendMessage($chat_id, "✅ مقدار جدید ثبت شد.", $button_setting, $message_id);
			setCommand();
			$SETTING[$match[1]]=$text;
			file_put_contents("../../config/setting.json", json_encode($SETTING));
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا! با عدد انگلیسی وارد کنید.", $button_back_admin, $message_id);
		}
	}
	elseif($text == "💸 تنظیم مبلغ ها" and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		SendMessage($chat_id, "یک گزینه را انتخاب کنید :", $button_setAmounts, $message_id);
	}
	elseif(preg_match('/^setAmounts\-(.*)/', $data, $match) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		$value = $SETTING[$match[1]] ?: "تنظیم نشده است";
		SendMessage($chat_id, "مقدار فعلی: $value (تومان)
		
	مقدار جدید را با عدد انگلیسی وارد کنید:", $button_back_admin);
		setCommand($data);
	}
	elseif(preg_match('/^setAmounts\-(.*)/', $command, $match) and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("setting") != true) return;
		if(is_numeric($text) and $text >= 0){
			SendMessage($chat_id, "✅ مقدار جدید ثبت شد.", $button_setting, $message_id);
			setCommand();
			$SETTING[$match[1]]=$text;
			file_put_contents("../../config/setting.json", json_encode($SETTING));
		}
		else
		{
			SendMessage($chat_id, "⚠️ خطا! با عدد انگلیسی وارد کنید.", $button_back_admin, $message_id);
		}
	}
	//====================== [فروشگاه] ==========================
	elseif($text == '🏧 تنظیمات فروشگاه' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("shop") != true) return;
		$btn[] = [['text' => "➕ افزودن پلن خرید", 'callback_data' => "addShopPlan"]];
		$getall = mysqli_query($sql, "SELECT * FROM shop_tbl");
		if(mysqli_num_rows($getall) > 0){
			while($fetch = mysqli_fetch_assoc($getall)){
				$btn[] = [['text' => $fetch['title'], 'callback_data' => "openShop-{$fetch['id']}"]];
			}
		}
		$btn[] = [['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "backadmin"]];
		SendMessage($chat_id, "یک گزینه را انتخاب کنید 👇", json_encode(['inline_keyboard' => $btn ]));
	}
	elseif($data == 'shops' and in_array($chat_id,$ADMINS)){
		if(ADMINS_ACCESS("shop") != true) return;
		$btn[] = [['text' => "➕ افزودن پلن خرید", 'callback_data' => "addShopPlan"]];
		$getall = mysqli_query($sql, "SELECT * FROM shop_tbl");
		if(mysqli_num_rows($getall) > 0){
			while($fetch = mysqli_fetch_assoc($getall)){
				$btn[] = [['text' => $fetch['title'], 'callback_data' => "openShop-{$fetch['id']}"]];
			}
		}
		$btn[] = [['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "backadmin"]];
		editMessageText($chat_id, "یک گزینه را انتخاب کنید 👇", json_encode(['inline_keyboard' => $btn ]), $message_id);
	}
	elseif (preg_match('/^openShop+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		$id = str_replace('openShop-', '', $data);
		$getChat = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM shop_tbl WHERE id=$id"));
		$title = $getChat['title'];
		$amount = $getChat['amount'];
		$coins = $getChat['coins'];
		editMessageText($chat_id, "▪️ <b>$title</b>

	💰 $coins سکه
	💳 $amount تومان
	.", json_encode(['inline_keyboard' => [
			[['text' => '✏️ تغییر عنوان', 'callback_data' => "editShopTitle-$id"],['text' => '✏️ تغییر قیمت', 'callback_data' => "editShopAmount-$id"],['text' => '✏️ تغییر سکه', 'callback_data' => "editShopCoins-$id"]],
			[['text' => '❌ حذف', 'callback_data' => "deleteShop-$id"]],
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "shops"]],
		]]), $message_id);
		setCommand();
	}
	// حذف
	elseif (preg_match('/^deleteShop+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		$id = str_replace('deleteShop-', '', $data);
		editMessageText($chat_id, "⁉️ آیا از حذف کامل این بخش اطمینان دارید؟", json_encode(['inline_keyboard' => [
			[['text' => '💯 بله، حذف کن', 'callback_data' => "dropShop-$id"]],
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
		]]), $message_id);
	}
	elseif (preg_match('/^dropShop+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		$id = str_replace('dropShop-', '', $data);
		mysqli_query($sql, "DELETE FROM shop_tbl WHERE id=$id");
		editMessageText($chat_id, "❌ این بخش با موفقیت حذف گردید.", json_encode(['inline_keyboard' => [
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "shops"]],
		]]), $message_id);
	}
	//تغییر عنوان
	elseif (preg_match('/^editShopTitle+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		$id = str_replace('editShopTitle-', '', $data);
		setCommand($data);
		editMessageText($chat_id, "♻️ عنوان جدید را ارسال کنید:", json_encode(['inline_keyboard' => [
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
		]]), $message_id);
	}
	elseif (preg_match('/^editShopTitle+\-+[0-9]+/', $command) and in_array($chat_id, $ADMINS)) {
		if ($text) {
			$id = str_replace('editShopTitle-', '', $command);
			$title = mysqli_real_escape_string($sql, $text);
			mysqli_query($sql, "UPDATE shop_tbl SET title='$title' WHERE id=$id");
			SendMessage($chat_id, "✅ عنوان با موفقیت تغییر کرد.", json_encode(['inline_keyboard' => [
				[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
			]]));
			setCommand();
		} else {
			SendMessage($chat_id, "❗️ عنوان جدید را ارسال کنید:");
		}
	}
	//تغییر قیمت
	elseif (preg_match('/^editShopAmount+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		$id = str_replace('editShopAmount-', '', $data);
		setCommand($data);
		editMessageText($chat_id, "♻️ مبلغ جدید را ارسال کنید:", json_encode(['inline_keyboard' => [
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
		]]), $message_id);
	}
	elseif (preg_match('/^editShopAmount+\-+[0-9]+/', $command) and in_array($chat_id, $ADMINS)) {
		if (is_numeric($text) and $text > 0) {
			$id = str_replace('editShopAmount-', '', $command);
			mysqli_query($sql, "UPDATE shop_tbl SET amount='$text' WHERE id=$id");
			SendMessage($chat_id, "✅ مبلغ با موفقیت تغییر کرد.", json_encode(['inline_keyboard' => [
				[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
			]]));
			setCommand();
		} else {
			SendMessage($chat_id, "❗️ با عدد انگلیسی ارسال کنید:");
		}
	}
	// تغییر میزان سکه
	elseif (preg_match('/^editShopCoins+\-+[0-9]+/', $data) and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		$id = str_replace('editShopCoins-', '', $data);
		setCommand($data);
		editMessageText($chat_id, "♻️ سکه جدید را ارسال کنید:", json_encode(['inline_keyboard' => [
			[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
		]]), $message_id);
	}
	elseif (preg_match('/^editShopCoins+\-+[0-9]+/', $command) and in_array($chat_id, $ADMINS)) {
		if (is_numeric($text) and $text > 0) {
			$id = str_replace('editShopCoins-', '', $command);
			mysqli_query($sql, "UPDATE shop_tbl SET coins='$text' WHERE id=$id");
			SendMessage($chat_id, "✅ میزان سکه با موفقیت تغییر کرد.", json_encode(['inline_keyboard' => [
				[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]],
			]]));
			setCommand();
		} else {
			SendMessage($chat_id, "❗️ با عدد انگلیسی ارسال کنید:");
		}
	}
	// افزودن پلن
	elseif ($data == 'addShopPlan' and in_array($chat_id, $ADMINS)) {
		if (ADMINS_ACCESS("shop") != true) return;
		SendMessage($chat_id, "1️⃣✏️ عنوان پلن را وارد کنید:
		
	مثال: 1000 سکه 50000 تومان", $button_back_admin);
		setCommand("addshopPlan1");
	}
	elseif ($command == 'addshopPlan1' and in_array($chat_id, $ADMINS)) {
		SendMessage($chat_id, "2️⃣🔢 سکه تعداد این پلن را با عدد انگلیسی وارد کنید
		
	مثال: 1000", $button_back_admin);
		$dt = ['title' => $text];
		$dt = serialize($dt);
		mysqli_query($sql, "UPDATE users_tbl SET command='addshopPlan2', data='$dt' WHERE user_id=$from_id");
	}
	elseif ($command == 'addshopPlan2' and in_array($chat_id, $ADMINS)) {
		if (is_numeric($text) and $text > 0) {
			SendMessage($chat_id, "3️⃣💰 قیمت پرداختی را با عدد انگلیسی وارد کنید:
			
	مثال: 50000", $button_back_admin);
			$dt = unserialize($getuser['data']);
			$dt['coins']=$text;
			$dt = serialize($dt);
			mysqli_query($sql, "UPDATE users_tbl SET command='addshopPlan3', data='$dt' WHERE user_id=$from_id");
		} else {
			SendMessage($chat_id, "❗️ با اعداد انگلیسی وارد کنید:", $button_back_admin, $message_id);
		}
	}
	elseif ($command == 'addshopPlan3' and in_array($chat_id, $ADMINS)) {
		if (is_numeric($text) and $text > 0) {
			$dt = unserialize($getuser['data']);
			$coins = $dt['coins'];
			$title = mysqli_real_escape_string($sql, $dt['title']);
			mysqli_query($sql, "INSERT INTO shop_tbl (title, coins, amount) VALUES ('$title', $coins, $text)");
			$id = mysqli_insert_id($sql);
			SendMessage($chat_id, "✅ پلن جدید با نام ' <b>$title</b> ' ایجاد شد.", json_encode(['inline_keyboard' => [
				[['text' => $DEFAULT['btn_back_menu'], 'callback_data' => "openShop-$id"]]
			]]));
			setCommand();
		} else {
			SendMessage($chat_id, "❗️ با اعداد انگلیسی وارد کنید:", $button_back_admin, $message_id);
		}
	}
	//====================== [تایید/رد پرداخت کارت به کارت] =========================
	elseif(preg_match('/^approveCardToCard\_([a-zA-Z0-9]+)/', $data, $match)){
		// Check if user is the configured payment admin
		$payment_admin_id = $SETTING['payment_admin_id'];
		if(empty($payment_admin_id) || $chat_id != $payment_admin_id){
			AnswerCallbackquery($callback_id, "❌ فقط ادمین پرداخت می‌تواند این عملیات را انجام دهد", true);
			return;
		}
		$order_id = $match[1];
		
		$getPayment = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM payments_tbl WHERE order_id='$order_id' AND status='pending'"));
		
		if($getPayment){
			// Extract coins and user_id from action
			preg_match('/addbalance_([0-9]+)_([0-9]+)/', $getPayment['action'], $action_match);
			$coins = $action_match[1];
			$user_id = $action_match[2];
			
			// Add coins to user balance
			mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$coins WHERE user_id=$user_id");
			
			// Update payment status
			mysqli_query($sql, "UPDATE payments_tbl SET status='done' WHERE order_id='$order_id'");
			
			// Notify user
			SendMessage($user_id, "✅ پرداخت شما تایید شد!
			
	💰 مبلغ: {$getPayment['amount']} تومان
	🪙 سکه اضافه شده: $coins سکه
	🆔 شماره سفارش: $order_id

	سکه‌ها به حساب شما اضافه شد.");
			
			// Notify admin
			AnswerCallbackquery($callback_id, "✅ پرداخت تایید شد", true);
			DeleteMessage($chat_id, $message_id);
		} else {
			AnswerCallbackquery($callback_id, "❌ پرداخت یافت نشد", true);
		}
	}
	elseif(preg_match('/^rejectCardToCard\_([a-zA-Z0-9]+)/', $data, $match)){
		// Check if user is the configured payment admin
		$payment_admin_id = $SETTING['payment_admin_id'];
		if(empty($payment_admin_id) || $chat_id != $payment_admin_id){
			AnswerCallbackquery($callback_id, "❌ فقط ادمین پرداخت می‌تواند این عملیات را انجام دهد", true);
			return;
		}
		$order_id = $match[1];
		$getPayment = mysqli_fetch_assoc(mysqli_query($sql, "SELECT * FROM payments_tbl WHERE order_id='$order_id' AND status='pending'"));
		if($getPayment){
			// Update payment status
			mysqli_query($sql, "UPDATE payments_tbl SET status='rejected' WHERE order_id='$order_id'");
			
			// Notify user
			SendMessage($getPayment['user_id'], "❌ پرداخت شما رد شد!
			
	💰 مبلغ: {$getPayment['amount']} تومان
	🆔 شماره سفارش: $order_id

	در صورت بروز مشکل با پشتیبانی تماس بگیرید.");
			
			// Notify admin
			AnswerCallbackquery($callback_id, "❌ پرداخت رد شد", true);
			DeleteMessage($chat_id, $message_id);
		} else {
			AnswerCallbackquery($callback_id, "❌ پرداخت یافت نشد", true);
		}
	}

	// =================== [پیام غیره] ========================
	elseif(true)
	{
		SendMessageByName($chat_id, "other", $DEFAULT['message_other'], $button_official, $message_id);
	}
	// آپدیت اخرین بازدید
	if($getuser['last_seen'] ?: $time <= ($time - 30)) {
		mysqli_query($sql, "UPDATE users_tbl SET last_seen=$time WHERE user_id=$from_id");
		// بررسی کاربران در انتظار دریافت هشدار آنلاین شدن
		$online_checkers = mysqli_query($sql, "SELECT online_reminder.*, users_tbl.refralCode, users_tbl.botid, bots_tbl.api_key FROM online_reminder INNER JOIN users_tbl ON online_reminder.user_id=users_tbl.user_id INNER JOIN bots_tbl ON users_tbl.botid=bots_tbl.botid WHERE online_reminder.target=$from_id LIMIT 10");
		if(mysqli_num_rows($online_checkers) > 0){
			$botid = null;
			$ids = [];
			while($fetch = mysqli_fetch_assoc($online_checkers)){
				if($fetch['botid'] != $botid){
					$Telegram = new \gold\Telegram($fetch['api_key']);
				}
				$Telegram->SendMessage($fetch['user_id'], "🔔کاربر مورد نظر شما با ایدی /user_{$fetch['refralCode']} هم اکنون انلاین و در دسترس است .");
				$ids[] = $fetch['id'];
			}
			mysqli_query($sql, "DELETE FROM online_reminder WHERE id IN (". implode(",", $ids) .")");
		}
	}
	// آپدیت ایدی ربات استفاده کننده
	if($getuser['botid'] != $BOTID) {
		mysqli_query($sql, "UPDATE users_tbl SET botid='$BOTID' WHERE user_id=$from_id");
	}
	// آپدیت یوزرنیم کاربر
	if($getuser['username'] != $username) {
		mysqli_query($sql, "UPDATE users_tbl SET username='$username' WHERE user_id=$from_id");
	}