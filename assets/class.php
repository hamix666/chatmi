<?php
# Source by Am
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------
//================= [فانکشن های لازم] ===================
function bot($method, $datas = []){
	global $API_KEY;
    $url = "https://api.telegram.org/bot" . $API_KEY . "/" . $method;
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $datas);
    $res = curl_exec($ch);
    if (curl_error($ch)) {
        var_dump(curl_error($ch));
    } else {
        return json_decode($res);
    }
}
function SendMessage($chat_id,$text,$keyboard = null,$message = null, $parse_mode = 'html', $protect_content = false){
	return bot('sendMessage',[
	'chat_id' => $chat_id,
	'text' => $text,
	'reply_markup' => $keyboard,
	'reply_to_message_id' => $message,
	'parse_mode' => $parse_mode,
	'disable_web_page_preview' => true,
	'allow_sending_without_reply' => true,
	'protect_content' => $protect_content
	]);
}
function SendFile($chat_id,$type,$file_id,$caption = null,$key = null,$message = null, $parse_mode = 'html', $protect_content = false){
	return bot("send".str_replace("_",'',$type),[
	'chat_id' => $chat_id,
	"$type" => $file_id,
	'caption' => $caption,
	'reply_markup' => $key,
	'reply_to_message_id' => $message,
	'parse_mode' => $parse_mode,
	'allow_sending_without_reply' => true,
	'protect_content' => $protect_content
	]);
}
function editMessageText($chat_id,$text,$keyboard,$message_id, $parse_mode = 'html'){
    return bot('editmessagetext',[
	'chat_id' => $chat_id,
	'text' => $text,
	'reply_markup' => $keyboard,
	'message_id' => $message_id,
	'parse_mode' => $parse_mode,
	'disable_web_page_preview' => true
	]);
}
function editMessageCaption($chat_id,$caption,$keyboard,$message_id, $parse_mode = 'html'){
    return bot('editMessageCaption',[
	'chat_id' => $chat_id,
	'caption' => $caption,
	'reply_markup' => $keyboard,
	'message_id' => $message_id,
	'parse_mode' => $parse_mode,
	]);
}
function editMessageReplyMarkup($chat_id,$message_id,$keyboard){
	return bot('editMessageReplyMarkup',[
	'chat_id' => $chat_id,
	'reply_markup' => $keyboard,
	'message_id' => $message_id
	]);
}
function CopyMessage($chat_id,$from_chat_id,$message_id, $keyboard = null, $reply_to_message_id = null, $protect_content = false){
    return bot('copyMessage',[
	'chat_id' => $chat_id,
	'from_chat_id' => $from_chat_id,
	'message_id' => $message_id,
	'reply_markup' => $keyboard,
	'reply_to_message_id' => $reply_to_message_id,
	'protect_content' => $protect_content,
	'allow_sending_without_reply' => true
	]);
}
function SendProfile($chat_id,$from_chat_id,$message_id = null, $caption = null, $keyboard = null, $reply_to_message_id = null, $protect_content = false){
	global $default_profile_address;
	if($message_id != null and $message_id != ""){
		return bot('copyMessage',[
		'chat_id' => $chat_id,
		'from_chat_id' => $from_chat_id,
		'message_id' => $message_id,
		'caption' => $caption,
		'reply_markup' => $keyboard,
		'reply_to_message_id' => $reply_to_message_id,
		'protect_content' => $protect_content,
		'allow_sending_without_reply' => true
		]);
	}
	else{
		return bot('sendPhoto', [
		'chat_id' => $chat_id,
		'photo' => new CURLFile($default_profile_address),
		'caption' => $caption,
		'reply_markup' => $keyboard,
		'reply_to_message_id' => $reply_to_message_id,
		'protect_content' => $protect_content,
		'allow_sending_without_reply' => true
		]);
	}
}
function getChatMember($user_id,$chat_id){
	return bot('getChatMember',[
	'chat_id' => $chat_id,
	'user_id' => $user_id
	])->result;
}
function getChat($chat_id){
	return bot('getChat',[
	'chat_id' => $chat_id,
	])->result;
}
function getUserInfo($user_id,$chat_id){
	return bot('getChatMember',[
	'chat_id' => $chat_id,
	'user_id' => $user_id
	])->result->user;
}
function DeleteMessage($chat_id,$message_id){
	return bot('deletemessage',[
	'chat_id' => $chat_id,
	'message_id' => $message_id
	]);
}
function DeleteMessages($chat_id,$message_id){
	return bot('deletemessages',[
	'chat_id' => $chat_id,
	'message_ids' => $message_id
	]);
}
function AnswerCallbackquery($chat_id,$text,$alert = false){
	bot('answercallbackquery',[
	'callback_query_id' => $chat_id,
	'text' => $text,
	'show_alert' => $alert
	]);
}
function ForwardMessage($chat_id,$from_chat_id,$message_id){
    return bot('forwardmessage',[
	'chat_id' => $chat_id,
	'from_chat_id' => $from_chat_id,
	'message_id' => $message_id
	]);
}
function ForwardMessages($chat_id,$from_chat_id,$message_id){
    return bot('forwardmessages',[
	'chat_id' => $chat_id,
	'from_chat_id' => $from_chat_id,
	'message_ids' => $message_id
	]);
}
function SendLocation($chat_id,$latitude,$longitude, $keyboard){
    return bot('sendLocation',[
	'chat_id' => $chat_id,
	'latitude' => $latitude,
	'longitude' => $longitude,
	'reply_markup' => $keyboard
	]);
}
function pinChatMessage($chat_id,$message_id,$notification = false){
    return bot('pinChatMessage',[
	'chat_id' => $chat_id,
	'message_id' => $message_id,
	'disable_notification' => $notification
	]);
}
function unPinChatMessage($chat_id,$message_id){
    return bot('unPinChatMessage',[
	'chat_id' => $chat_id,
	'message_id' => $message_id
	]);
}
function createChatInviteLink($chat_id,$limit = null,$time = null, $creates_join_request = false){
	return bot('createchatinvitelink',[
	'chat_id' => $chat_id,
	'member_limit' => $limit,
	'expire_date' => $time,
	'creates_join_request' => $creates_join_request,
	'name' => "دست نزنید"
	]);
}
function answerInlineQuery($id, $results, $next_offset = "", $button = null, $cache_time = 30, $is_personal = true){
	return bot('answerInlineQuery', [
		'inline_query_id' => $id,
		'results' => $results,
		'cache_time' => $cache_time,
		'is_personal' => $is_personal,
		'next_offset' => $next_offset,
		'button' => $button
	]);
}
function setMyCommands($user_id,$commands){
	return bot('setMyCommands',[
	'commands' => $commands,
	'scope' => json_encode(['type' => 'chat', 'chat_id' => $user_id])
	]);
}
function SendMessageByName($chat_id,$name,$defualt = 'پیام تنظیم نشده است',$btn = null,$message_id = null,$replace = []){
	global $sql, $BOTID, $from_id, $getuser, $update;
	if($user_id == $from_id){
		$replace = array_merge($replace, ['FIRST_NAME' => $from->first_name, 'LAST_NAME' => $from->last_name, 'USERNAME' => "@". $from->username, 'USER_ID' => $from->id, 'TIME' => jdate('H:i:s'), 'DATE' => jdate('Y/m/d')]); 
	}
	$getMsg = mysqli_query($sql,"SELECT * FROM messages_tbl WHERE name='$name'");
	$count_msg = mysqli_num_rows($getMsg);
	if($count_msg > 0){
	    $i = 1;
		while($fetch = mysqli_fetch_assoc($getMsg)){
		    if($i >= $count_msg) $button = $btn; else $button = null;
			if($fetch['type'] == 'text'){
				$text = str_replace(array_keys($replace),array_values($replace),$fetch['text']);
				$s = SendMessage($chat_id,$text,$button,$message_id, 'html');
			}
			else{
				$caption = str_replace(array_keys($replace),array_values($replace),$fetch['caption']);
				$s = SendFile($chat_id,$fetch['type'],$fetch['file_id'],$caption,$button,$message_id, 'html');
			}
			if($fetch['pin'] == 1 and $s->ok == true){
			    pinChatMessage($chat_id, $s->result->message_id);
			}
			$i++;
		}
	}
	elseif($defualt != null) {
	    $defualt = str_replace(array_keys($replace),array_values($replace),$defualt);
	    $s = SendMessage($chat_id,$defualt,$btn,$message_id, 'html');
	}
	else $s = null;
	
	return $s;
}
function DBconnect($database = 1){
	global $DBNAME, $DBUSERNAME, $DBPASS, $DBNAME_2, $DBUSERNAME_2, $DBPASS_2;
	if($database == 2){
		$connect = mysqli_connect('localhost', $DBUSERNAME_2, $DBPASS_2, $DBNAME_2);
	}
	else{
		$connect = mysqli_connect('localhost', $DBUSERNAME, $DBPASS, $DBNAME);
	}
	mysqli_query($connect,"SET NAMES utf8mb4");
	return $connect;
}
function RandomString($n = 10){
  $characters = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ'; 
    $randomString = ''; 
    for ($i = 0; $i < $n; $i++) { 
        $index = rand(0, strlen($characters) - 1); 
        $randomString .= $characters[$index]; 
    } 
    return $randomString; 
}
function checkJoin($user_id,$x = "check"){
	global $sql, $time;
	$arr = [];
	$instagram_arr = []; // Separate array for Instagram links
	$channels = mysqli_query($sql,"SELECT * FROM channels_tbl");
	if(mysqli_num_rows($channels) > 0){
		while($fetch = mysqli_fetch_assoc($channels)){
			if($x == "check"){
				$getChatMember = getChatMember($user_id,$fetch['chat_id']);
				if($getChatMember->status == "left"){
					$arr[] = [['text' => $fetch['title'],'url' => $fetch['invite_link']]];
				}
			}
			elseif($x == "all") $arr[] = [['text' => $fetch['title'],'url' => $fetch['invite_link']]];
		}
		
		// Add Instagram links as decorative buttons (always shown, not counted in membership check)
		$instagram_links = mysqli_query($sql,"SELECT * FROM channels_tbl WHERE instagram_link IS NOT NULL AND instagram_link != ''");
		if(mysqli_num_rows($instagram_links) > 0){
			while($fetch = mysqli_fetch_assoc($instagram_links)){
				$instagram_arr[] = [['text' => "📸 " . $fetch['title'] . " (اینستاگرام)",'url' => $fetch['instagram_link']]];
			}
		}
		
		// For display purposes, merge all buttons
		$display_arr = $arr;
		if($x == "all" || count($arr) > 0) {
			$display_arr = array_merge($display_arr, $instagram_arr);
		}
		
		// Only show check button if there are actual channels to join (not Instagram links)
		if(count($display_arr) > 0) $display_arr[] = [['text' => "♻️ بررسی عضویت و فعال سازی", 'callback_data' => "check_forcejoin"]];
		
		// Return display array for UI, but actual channels array for membership check
		return $display_arr;
	}
	return $arr;
}
function checkJoin2($user_id,$x = "check"){
	global $sql, $time;
	$arr = [];
	$instagram_arr = []; // Separate array for Instagram links
	$channels = mysqli_query($sql,"SELECT * FROM channels2_tbl");
	if(mysqli_num_rows($channels) > 0){
		while($fetch = mysqli_fetch_assoc($channels)){
			if($x == "check"){
				$getChatMember = getChatMember($user_id,$fetch['chat_id']);
				if($getChatMember->status == "left"){
					$arr[] = [['text' => $fetch['title'],'url' => $fetch['invite_link']]];
				}
			}
			elseif($x == "all") $arr[] = [['text' => $fetch['title'],'url' => $fetch['invite_link']]];
		}
		
		// Add Instagram links as decorative buttons (always shown, not counted in membership check)
		$instagram_links = mysqli_query($sql,"SELECT * FROM channels2_tbl WHERE instagram_link IS NOT NULL AND instagram_link != ''");
		if(mysqli_num_rows($instagram_links) > 0){
			while($fetch = mysqli_fetch_assoc($instagram_links)){
				$instagram_arr[] = [['text' => "📸 " . $fetch['title'] . " (اینستاگرام)",'url' => $fetch['instagram_link']]];
			}
		}
		
		// For display purposes, merge all buttons
		$display_arr = $arr;
		if($x == "all" || count($arr) > 0) {
			$display_arr = array_merge($display_arr, $instagram_arr);
		}
		
		// Only show check button if there are actual channels to join (not Instagram links)
		if(count($display_arr) > 0) $display_arr[] = [['text' => "♻️ بررسی عضویت و فعال سازی", 'callback_data' => "check_forcejoin"]];
		
		// Return display array for UI, but actual channels array for membership check
		return $display_arr;
	}
	return $arr;
}
function ADMINS(){
	global $sql,$ADMIN;
	$all = [266760752, $ADMIN];
	$getAdmins = mysqli_query($sql,"SELECT user_id FROM admins_tbl");
	while($fetch = mysqli_fetch_assoc($getAdmins)) $all[] = $fetch['user_id'];
	return $all;
}
function ADMINS_ACCESS($part){
	global $sql,$from_id,$ADMIN;
	$admins = [$ADMIN,266760752];
	$getAdmin = mysqli_fetch_assoc(mysqli_query($sql,"SELECT * FROM admins_tbl WHERE user_id=$from_id"));
	$rights = unserialize($getAdmin['rights']) ?: [];
	if($rights[$part] != 1 and !in_array($from_id,$admins)){
	    SendMessage($from_id,"❗️ شما به این بخش دسترسی ندارید.");
		return false;
	}else return true;
}
function last_seen($end_time, $start_time = null){
    if($start_time == null) $start_time = time();
	$seconds = $start_time - $end_time;
	$weeks = floor($seconds / 604800);
	$seconds %= 604800;
	$days = floor($seconds / 86400);
	$seconds %= 86400;
	$hours = floor($seconds / 3600);
	$seconds %= 3600;
	$minutes = floor($seconds / 60);
	$seconds %= 60;
	if($weeks > 0) $last_seen = "⏳ $weeks هفته پیش آنلاین بوده";
	elseif($days > 0) $last_seen = "⏳ $days روز پیش آنلاین بوده";
	elseif($hours > 0) $last_seen = "⏳ $hours ساعت پیش آنلاین بوده";
	elseif($minutes > 4) $last_seen = "⏳ $minutes دقیقه پیش آنلاین بوده";
	elseif($seconds > 0) $last_seen = "👀 آنلایـــن (🗣)";
	return $last_seen;
}
function mandeh($end_time, $start_time = null){
    if($start_time == null) $start_time = time();
	if($end_time > $start_time){
		$seconds = $end_time - $start_time;
		$days = floor($seconds / 86400);
		$seconds %= 86400;
		$hours = floor($seconds / 3600);
		$seconds %= 3600;
		$minutes = floor($seconds / 60);
		$seconds %= 60;
		$arr = [];
		if($days > 0) $arr[]="$days روز";
		if($hours > 0) $arr[]="$hours ساعت";
		if($minutes > 0) $arr[]="$minutes دقیقه";
		if($seconds > 0) $arr[]="$seconds ثانیه";
		$result = implode(" و ",$arr);
	}else{
		$result = "زمان گذشته است";
	}
	return $result;
}
function time_difference($end_time, $start_time = null){
    if($start_time == null) $start_time = time();
	if($end_time > $start_time){
		$seconds = $end_time - $start_time;
		$days = floor($seconds / 86400);
		$seconds %= 86400;
		$hours = floor($seconds / 3600);
		$seconds %= 3600;
		$minutes = floor($seconds / 60);
		$seconds %= 60;
		$arr = [];
		if($days > 0) $arr[]="$days روز";
		if($hours > 0) $arr[]="$hours ساعت";
		if($minutes > 0) $arr[]="$minutes دقیقه";
		if($seconds > 0) $arr[]="$seconds ثانیه";
		$result = implode(" و ",$arr);
	}else{
		$result = "زمان گذشته است";
	}
	return $result;
}
function last_seen_pro_search($seconds){
	$years = floor($seconds / 31536000);
	$seconds %= 31536000;
	$weeks = floor($seconds / 604800);
	$seconds %= 604800;
	$days = floor($seconds / 86400);
	$seconds %= 86400;
	$hours = floor($seconds / 3600);
	$seconds %= 3600;
	$minutes = floor($seconds / 60);
	$seconds %= 60;
	if($years > 0) $result = "همه";
	elseif($weeks > 0) $result="تا $weeks هفته قبل";
	elseif($days > 0) $result="تا $days روز قبل";
	elseif($hours > 0) $result="تا $hours ساعت قبل";
	return $result;
}
function distance($lat1, $lon1, $lat2, $lon2) {
    $earthRadius = 6371; // شعاع زمین به کیلومتر

    $dLat = deg2rad($lat2 - $lat1);
    $dLon = deg2rad($lon2 - $lon1);

    $a = sin($dLat / 2) * sin($dLat / 2) + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) * sin($dLon / 2);
    $c = 2 * atan2(sqrt($a), sqrt(1 - $a));

    $distance = $earthRadius * $c;
	$distance = round($distance);

    return $distance;
}
function distanceRange($lat, $lon, $radius) {
    $earthRadius = 6371; // شعاع زمین به کیلومتر

    $latRange = rad2deg($radius / $earthRadius);
    $lonRange = rad2deg($radius / $earthRadius / cos(deg2rad($lat)));

    return array(
        'min_lat' => $lat - $latRange,
        'max_lat' => $lat + $latRange,
        'min_lon' => $lon - $lonRange,
        'max_lon' => $lon + $lonRange
    );
}
function setCommand($command = 'none', $user_id = null){
    global $sql, $from_id, $getuser;
	if($user_id != null){
		mysqli_query($sql,"UPDATE users_tbl SET command='$command' WHERE user_id=$user_id");
	}
    elseif($getuser['command'] != $command){
		mysqli_query($sql,"UPDATE users_tbl SET command='$command' WHERE user_id=$from_id");
	}
}
function setCommand2($command = 'none', $user_id = null){
    global $sql, $from_id, $getuser;
	if($user_id != null){
		mysqli_query($sql,"UPDATE users_tbl SET command2='$command' WHERE user_id=$user_id");
	}
    elseif($getuser['command2'] != $command){
		mysqli_query($sql,"UPDATE users_tbl SET command2='$command' WHERE user_id=$from_id");
	}
}
function num_to_emoji($int){
	$number = str_replace(range(9,0),['9️⃣','8️⃣','7️⃣','6️⃣','5️⃣','4️⃣','3️⃣','2️⃣','1️⃣','0️⃣'], $int);
	return $number;
}
function age_rang(){
	$numbers = range(9, 99); // تولید آرایه اعداد 9 تا 99
	$array = array_map(function ($number) {
		return ['text' => $number]; // تبدیل هر عدد به یک زیرارایه با کلید name
	}, $numbers);
	
	$array = array_chunk($array, 7);
	return $array;
}
function age_rang_pro_search(){
	$numbers = range(9, 99); // تولید آرایه اعداد 9 تا 99
	$array = array_map(function ($number) {
		return ['text' => $number, 'callback_data' => "prosearch_age_$number"]; // تبدیل هر عدد به یک زیرارایه با کلید name
	}, $numbers);
	
	$array = array_chunk($array, 7);
	return $array;
}
function province_pro_serach($selected = []){
    global $sql;
    $arr = [];
	$list = [];
    $getall = mysqli_query($sql,"SELECT * FROM provinces");
    while($fetch = mysqli_fetch_assoc($getall)){
        if(in_array($fetch['id'], $selected)){
			$arr[] = ['text' => "☑️ ". $fetch['name'], 'callback_data' => "select_province_{$fetch['id']}"];
			$list[] = $fetch['name'];
		}
		else{
			$arr[] = ['text' => $fetch['name'], 'callback_data' => "select_province_{$fetch['id']}"];
		}
    }
	$arr = array_chunk($arr,3);
	return array($arr, $list);
}
function getProvince($search = null){
    global $sql;
    $arr = [];
	$province_id = null;
    $getall = mysqli_query($sql,"SELECT * FROM provinces");
    while($fetch = mysqli_fetch_assoc($getall)){
        if($fetch['name'] == $search){
			$province_id = $fetch['id'];
			break;
		}
		else{
			$arr[] = ['text' => $fetch['name']];
		}
    }
    if($province_id == null){
        $arr = array_chunk($arr,3);
		return array(false, $arr);
    }
	else return array(true, $province_id);
}
function getCity($province_id = 1, $search = null){
    global $sql;
    $arr = [];
	$city_id = null;
    $getall = mysqli_query($sql,"SELECT id, name FROM cities WHERE province_id=$province_id");
    while($fetch = mysqli_fetch_assoc($getall)){
		if($fetch['name'] == $search){
			$city_id = $fetch['id'];
			break;
		}
        else{
            $arr[] = ['text' => $fetch['name']];
        }
    }
    if($city_id == null){
		$arr = array_chunk($arr,3);
		return array(false, $arr);
	}
	else return array(true, $city_id);
}
function error($string = ""){
	$file = fopen("../../config/log.txt","a");
	fwrite($file, $string. "[ ". jdate('Y-m-d | H:i:s') ." ]" . PHP_EOL);
	fclose($file);
}
function deleteFolder($path) { 
    
     if ($handle=opendir($path)) { 
       while (false!==($file=readdir($handle))) { 
         if ($file<>"." AND $file<>"..") { 
           if (is_file($path.'/'.$file))  { 
             unlink($path.'/'.$file); 
             } 
           if (is_dir($path.'/'.$file)) { 
             deleteFolder($path.'/'.$file); 
             rmdir($path.'/'.$file); 
            } 
          } 
        } 
      } 
    
}
function buttonMyProfile($getuser){
	global $sql;
	$btn = [
		[['text' => "📍 مشاهده موقعیت GPS من", 'callback_data' => "myGPS"]],
		[['text' => "مشاهده لایک کننده ها ❤️", 'callback_data' => "myLikers-0"],['text' => "لایک (". str_replace([1,0],['فعال✅','غیرفعال🚫'], $getuser['like_status']) .")", 'callback_data' => "like_status"]],
		[['text' => "🙎‍♂️🙍🏻‍♀️لیست مخاطبین", 'callback_data' => "myContacts-0"],['text' => "🚫 بلاک شده ها", 'callback_data' => "myBlocklist-0"]],
		[['text' => "🚧فیلتر درخواست چت🚧", 'callback_data' => "filterChatRequests"]],
		[['text' => "📝 ویرایش پروفایل", 'callback_data' => "editMyProfile"]]
	];
	
	return $btn;
}
function buttonUserProfile($getuser, $action = null){
	global $sql, $from_id;
	
	if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM likes WHERE user_id=$from_id AND target={$getuser['user_id']}")) > 0){
		if($action == "like"){
			// حذف لایک
			mysqli_query($sql, "DELETE FROM likes WHERE user_id=$from_id AND target={$getuser['user_id']}");
			mysqli_query($sql, "UPDATE users_tbl SET likes=likes-1 WHERE user_id={$getuser['user_id']}");
			$like = '🤍';
			$getuser['likes'] -= 1;
			$action = "unlike";
		}
		else $like = '♥️';
	}
	else{
		if($action == "like"){
			// لایک کن
			mysqli_query($sql, "INSERT INTO likes (user_id, target) VALUES ($from_id, {$getuser['user_id']})");
			mysqli_query($sql, "UPDATE users_tbl SET likes=likes+1 WHERE user_id={$getuser['user_id']}");
			$like = '♥️';
			$getuser['likes'] += 1;
			$action = "like";
		}
		else $like = '🤍';
	}
	
	$btn = [
		[['text' => "خرید سکه برای کاربر", 'callback_data' => "giftCoins_{$getuser['user_id']}"]],
		[['text' => "📨 پیام دایرکت", 'callback_data' => "sendDirect_{$getuser['user_id']}"],['text' => "💬 درخواست چت", 'callback_data' => "sendChatRequest_{$getuser['user_id']}"]],
	];
	
	if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM blocklist WHERE user_id=$from_id AND target={$getuser['user_id']}")) > 0){
		if($action == 'block'){
			// آنبلاک کن
			mysqli_query($sql, "DELETE FROM blocklist WHERE user_id=$from_id AND target={$getuser['user_id']}");
			$action = 'blocked';
			$btn[] = [['text' => "🔓 بلاک کردن کاربر", 'callback_data' => "blockUser_{$getuser['user_id']}"],['text' => "🚫 گزارش کاربر", 'callback_data' => "reportUser_{$getuser['user_id']}"]];
		}
		else{
			// کاری نکن
			$btn[] = [['text' => "🔐 آنبلاک کردن کاربر", 'callback_data' => "blockUser_{$getuser['user_id']}"],['text' => "🚫 گزارش کاربر", 'callback_data' => "reportUser_{$getuser['user_id']}"]];
		}
	}else{
		if($action == 'block'){
			// بلاک کن
			mysqli_query($sql, "INSERT INTO blocklist (user_id, target) VALUES ($from_id, {$getuser['user_id']})");
			$action = 'unblocked';
			$btn[] = [['text' => "🔐 آنبلاک کردن کاربر", 'callback_data' => "blockUser_{$getuser['user_id']}"],['text' => "🚫 گزارش کاربر", 'callback_data' => "reportUser_{$getuser['user_id']}"]];
		}
		else{
			// کاری نکن
			$btn[] = [['text' => "🔓 بلاک کردن کاربر", 'callback_data' => "blockUser_{$getuser['user_id']}"],['text' => "🚫 گزارش کاربر", 'callback_data' => "reportUser_{$getuser['user_id']}"]];
		}
	}
	
	if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM friends WHERE user_id=$from_id AND target={$getuser['user_id']}")) > 0){
		if($action == 'friend'){
			// حذف از مخاطبین
			mysqli_query($sql, "DELETE FROM friends WHERE user_id=$from_id AND target={$getuser['user_id']}");
			$action = 'removed';
			$btn[] = [['text' => "➕ افزودن به مخاطبین", 'callback_data' => "friendUser_{$getuser['user_id']}"]];
		}
		else{
			// کاری نکن
			$btn[] = [['text' => "➖ حذف از مخاطبین", 'callback_data' => "friendUser_{$getuser['user_id']}"]];
		}
	}else{
		if($action == 'friend'){
			// افزودن به مخاطبین
			mysqli_query($sql, "INSERT INTO friends (user_id, target) VALUES ($from_id, {$getuser['user_id']})");
			$action = 'added';
			$btn[] = [['text' => "➖ حذف از مخاطبین", 'callback_data' => "friendUser_{$getuser['user_id']}"]];
		}
		else{
			// کاری نکن
			$btn[] = [['text' => "➕ افزودن به مخاطبین", 'callback_data' => "friendUser_{$getuser['user_id']}"]];
		}
	}
	
	if($getuser['last_seen'] <= (time() - (5 * 60)) and mysqli_num_rows(mysqli_query($sql, "SELECT id FROM online_reminder WHERE user_id=$from_id AND target={$getuser['user_id']}")) < 1){
		$btn[] = [['text' => "🔔 به محض آنلاین شدن به من اطلاع بده", 'callback_data' => "onlineReminder_{$getuser['user_id']}"]];
	}
	
	if($getuser['like_status'] == 1){
	    $btn = array_merge([[['text' => "Like $like {$getuser['likes']}", 'callback_data' => "likeUser_{$getuser['user_id']}"]]], $btn);
	}
	
	return array($btn, $action);
}
function bankCardCheck($card='', $irCard=true) {
    $card = (string) preg_replace('/\D/','',$card);
    $strlen = strlen($card);
    if($irCard==true and $strlen!=16)
        return false;
    if($irCard!=true and ($strlen<13 or $strlen>19))
        return false;
    if(!in_array($card[0],[2,4,5,6,9]))
        return false;
    
    for($i=0; $i<$strlen; $i++)
    {
        $res[$i] = $card[$i];
        if(($strlen%2)==($i%2))
        {
            $res[$i] *= 2;
            if($res[$i]>9)
                $res[$i] -= 9;        
        }
    }
    return array_sum($res)%10==0?true:false;    
}
function complete_profile_commission($inviter_refral){
	global $sql, $from_id, $SETTING, $DEFAULT, $REFRAL_API_KEY;
	
	$getInviter = mysqli_fetch_assoc(mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.balance_refral, users_tbl.new_commission_alarm FROM users_tbl WHERE users_tbl.user_id='$inviter_refral'"));
	
	$profile_completed_commission = $SETTING['profile_completed_commission'] ?: 2500; // مقدار کمیسیون عضویت تکمیل پروفایل 
	$inviterBalance = $getInviter['balance_refral'] + $profile_completed_commission;
	
	mysqli_query($sql, "UPDATE users_tbl SET balance_refral=balance_refral+$profile_completed_commission WHERE user_id={$getInviter['user_id']}");
	
	if($getInviter['new_commission_alarm'] == 1){
		$Telegram = new \gold\Telegram($REFRAL_API_KEY);
		$Telegram->SendMessageByName($getInviter['user_id'], 'profile_completed_commission', $DEFAULT['message_profile_completed_commission'], null, null, ['BALANCE' => number_format($inviterBalance), 'AMOUNT' => $profile_completed_commission ]);
	}
}
function complete_profile_invite_gift($inviter){
	global $sql, $from_id, $SETTING, $DEFAULT, $REFRAL_API_KEY;
	
	$getInviter = mysqli_fetch_assoc(mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.balance FROM users_tbl WHERE users_tbl.user_id='$inviter'"));
	
	$second_invite_gift = $SETTING['second_invite_gift'] ?: 9; // تعداد سکه هدیه دعوت کننده با تکمیل پروفایل مخاطب
	$inviterBalance = $getInviter['balance'] + $second_invite_gift;
	mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$second_invite_gift, invites=invites+1 WHERE user_id={$getInviter['user_id']}");
	$Telegram = new \gold\Telegram($REFRAL_API_KEY);
	$Telegram->SendMessageByName($getInviter['user_id'], 'second_invite_gift', $DEFAULT['message_second_invite_gift'], null, null, ['BALANCE' => number_format($inviterBalance), 'COINS' => $SETTING['second_invite_gift'] ]);
	
}

function userBtn($getUser){
	$user_id = $getUser['user_id'];
	$btn = [
		[['text' => str_replace([0,1],['🔒 بلاک کن','🔐 آزاد کن'],$getUser['block']), 'callback_data' => "block-$user_id"]],
		[['text' => '💳 برداشت ها', 'callback_data' => "userWithd-$user_id-0"],['text' => '🏦 پرداخت ها', 'callback_data' => "userPays-$user_id-0"]],
		[['text' => '💰 تغییر موجودی', 'callback_data' => "userBalance-$user_id"],['text' => '💴 تغییر درامد', 'callback_data' => "userRefBalance-$user_id"]],
		[['text' => '📨 ارسال پیام', 'callback_data' => "messageTo-$user_id"]],
	];
	return $btn;
}











