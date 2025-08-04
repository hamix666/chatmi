<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------------

namespace gold;

class Telegram {
	
	// get Bot Apikey
	function __construct($API_KEY){
		$this->API_KEY = $API_KEY;
	}
	
	// send Request
	private function bot($method, $datas = []){
		$url = "https://api.telegram.org/bot" . $this->API_KEY . "/" . $method;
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
	
	public function getMe(){
		return $this->bot('getMe');
	}
	public function SendMessage($chat_id,$text,$keyboard = null,$message = null, $parse_mode = 'html', $protect_content = false){
		return $this->bot('sendMessage',[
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
	public function SendFile($chat_id,$type,$file_id,$caption = null,$key = null,$message = null, $parse_mode = 'html', $protect_content = false){
		return $this->bot("send".str_replace("_",'',$type),[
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
	public function editMessageText($chat_id,$text,$keyboard,$message_id, $mode = 'HTML', $preview){
		return $this->bot('editmessagetext',[
		'chat_id' => $chat_id,
		'text' => $text,
		'reply_markup' => $keyboard,
		'message_id' => $message_id,
		'parse_mode' => $mode,
		'disable_web_page_preview' => $preview
		]);
	}
	public function editMessageReplyMarkup($chat_id,$message_id,$keyboard){
		return $this->bot('editMessageReplyMarkup',[
		'chat_id' => $chat_id,
		'reply_markup' => $keyboard,
		'message_id' => $message_id
		]);
	}
	public function getChatMember($user_id,$chat_id){
		return $this->bot('getChatMember',[
		'chat_id' => $chat_id,
		'user_id' => $user_id
		])->result;
	}
	public function getChat($chat_id){
		return $this->bot('getChat',[
		'chat_id' => $chat_id,
		])->result;
	}
	public function leaveChat($chat_id){
		return $this->bot('leaveChat',[
		'chat_id' => $chat_id,
		]);
	}
	public function getUserInfo($user_id,$chat_id){
		return $this->bot('getChatMember',[
		'chat_id' => $chat_id,
		'user_id' => $user_id
		])->result->user;
	}
	public function DeleteMessage($chat_id,$message_id){
		return $this->bot('deletemessage',[
		'chat_id' => $chat_id,
		'message_id' => $message_id
		]);
	}
	public function DeleteMessages($chat_id,$message_ids){
		return $this->bot('deletemessages',[
		'chat_id' => $chat_id,
		'message_ids' => $message_ids
		]);
	}
	public function AnswerCallbackquery($chat_id,$text,$alert = false, $url = null){
		return $this->bot('answercallbackquery',[
		'callback_query_id' => $chat_id,
		'text' => $text,
		'show_alert' => $alert,
		'url' => $url
		]);
	}
	public function ForwardMessage($chat_id,$from_chat_id,$message_id){
		return $this->bot('forwardmessage',[
		'chat_id' => $chat_id,
		'from_chat_id' => $from_chat_id,
		'message_id' => $message_id
		]);
	}
	public function CopyMessage($chat_id,$from_chat_id,$message_id, $keyboard = null, $reply_to_message_id = null, $protect_content = false){
		return $this->bot('copyMessage',[
		'chat_id' => $chat_id,
		'from_chat_id' => $from_chat_id,
		'message_id' => $message_id,
		'reply_markup' => $keyboard,
		'reply_to_message_id' => $reply_to_message_id,
		'protect_content' => $protect_content,
		'allow_sending_without_reply' => true
		]);
	}
	public function setWebhook($url,$ip_address = null, $max_connections = 40, $allowed_updates = null, $secret_token = null ){
		return $this->bot('setWebhook',[
			'url' => $url,
			'ip_address' => $ip_address,
			'max_connections' => $max_connections,
			'allowed_updates' => $allowed_updates,
			'secret_token' => $secret_token,
			'drop_pending_updates' => true
			]);
	}
	public function deleteWebhook(){
		return $this->bot('deleteWebhook',[
			'drop_pending_updates' => true
			]);
	}
	public function createChatInviteLink($chat_id,$limit = null,$time = null, $name = null){
		return $this->bot('createchatinvitelink',[
		'chat_id' => $chat_id,
		'member_limit' => $limit,
		'expire_date' => $time,
		'name' => $name
		]);
	}
	public function editChatInviteLink($chat_id,$invite_link){
		return $this->bot('editchatinvitelink',[
		'chat_id' => $chat_id,
		'invite_link' => $invite_link,
		]);
	}
	public function revokeChatInviteLink($chat_id,$invite_link){
		return $this->bot('revokeChatInviteLink',[
		'chat_id' => $chat_id,
		'invite_link' => $invite_link,
		]);
	}
	
	public function pinChatMessage($chat_id,$message_id,$notification = false){
		return $this->bot('pinChatMessage',[
		'chat_id' => $chat_id,
		'message_id' => $message_id,
		'disable_notification' => $notification
		]);
	}
	
	public function SendMessageByName($chat_id,$name,$defualt = 'پیام تنظیم نشده است',$btn = null,$message_id = null,$replace = []){
		global $sql;
		$getMsg = mysqli_query($sql,"SELECT * FROM messages_tbl WHERE name='$name'");
		$count_msg = mysqli_num_rows($getMsg);
		if($count_msg > 0){
			$i = 1;
			while($fetch = mysqli_fetch_assoc($getMsg)){
				if($i >= $count_msg) $button = $btn; else $button = null;
				if($fetch['type'] == 'text'){
					$text = str_replace(array_keys($replace),array_values($replace),$fetch['text']);
					$s = $this->SendMessage($chat_id,$text,$button,$message_id, 'html');
				}
				else{
					$caption = str_replace(array_keys($replace),array_values($replace),$fetch['caption']);
					$s = $this->SendFile($chat_id,$fetch['type'],$fetch['file_id'],$caption,$button,$message_id, 'html');
				}
				if($fetch['pin'] == 1 and $s->ok == true){
					$this->pinChatMessage($chat_id, $s->result->message_id);
				}
				$i++;
			}
		}
		elseif($defualt != null) {
			$defualt = str_replace(array_keys($replace),array_values($replace),$defualt);
			$s = $this->SendMessage($chat_id,$defualt,$btn,$message_id, 'html');
		}
		else $s = null;
		
		return $s;
	}
	
}
?>