<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------
if(!isset($_GET['Status']) or !isset($_GET['Authority'])) die;
//======================= [ فایل های موردنیاز ]====================
//error_reporting(0);
date_default_timezone_set('Asia/Tehran');
require_once '../assets/config.php';
require_once '../assets/class.php';
require_once '../assets/Zarinpal.php';
require_once '../assets/Telegram.php';
require_once '../assets/jdf.php';
require_once '../assets/values.php';
//=========================================
$time = time();
$sql = DBconnect();
$order_id = $_GET['order_id'];
$Authority = $_GET['Authority'];
$getPayment = mysqli_query($sql,"SELECT * FROM payments_tbl WHERE payment_id='".mysqli_real_escape_string($sql,$Authority)."' AND order_id='".mysqli_real_escape_string($sql,$order_id)."' LIMIT 1");
//====================================
if(mysqli_num_rows($getPayment) > 0){
	$fetch = mysqli_fetch_assoc($getPayment);
	$id = $fetch['id'];
	$amount = $fetch['amount'];
	$user_id = $fetch['user_id'];
	$action = $fetch['action'];
	$status = $fetch['status'];
	$amount_ = number_format($amount);
	$getuser = mysqli_fetch_assoc(mysqli_query($sql, "SELECT user.user_id, user.balance, user.botid, user.inviter_refral, bots_tbl.api_key FROM users_tbl AS user INNER JOIN bots_tbl ON user.botid=bots_tbl.botid WHERE user.user_id=$user_id"));
	$BOTID = $getuser['botid'];
	$API_KEY = $getuser['api_key'];
	$data = [
		'time' => jdate('Y/m/d - H:i:s'),
		'order_id' => $order_id,
		'amount' => $amount_,
		'bot_url' => "http://t.me/$BOTID"
	];
	if($_GET['Status'] == 'OK'){ 
		$CONFIG = json_decode(file_get_contents("../config/config.json"),true);
		$SETTING = json_decode(file_get_contents("../config/setting.json"),true);
		$Zarinpal = new \gold\Zarinpal($SETTING['zarinpal_merchent']);
		$REPORTS = $SETTING['reports_chatid'] ?: $ADMIN; // ایدی عددی گزارشات
		$verify = $Zarinpal->zarinpalVerify($amount,$Authority);
		$Status = $verify->data->code;
		if($Status == 100 and $status == 'pending'){
			mysqli_query($sql,"UPDATE payments_tbl SET status='done' WHERE id='$id'");
			
			SendMessage($user_id,"✅ پرداخت با موفقیت انجام شد.

💰 مبلغ: <b>$amount_</b> تومان
🔖 کد پیگیری: <code>$order_id</code>");
			SendMessage($REPORTS,"✅ #پرداخت_با_درگاه

👤 آیدی عددی کاربر: <code>$user_id</code>
💰 مبلغ پرداخت شده: $amount_ تومان
🏷 کد پیگیری: <code>$order_id</code>");

			if(preg_match('/^addbalance\_([0-9]*)\_([0-9]*)/',$action, $match)){
				$coins = $match[1];
				mysqli_query($sql, "UPDATE users_tbl SET balance=balance+$coins WHERE user_id={$match[2]}");
				SendMessage($match[2],"✅💰 تعداد $coins سکه با موفقیت به حساب شما اضافه گردید.");
				$data['description']="تعداد $coins سکه به حساب کاربری اضافه شد";
				
				// هدیه دعوت کننده کسب درامد
				if($getuser['inviter_refral'] != null){
				    if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM payments_tbl WHERE user_id=$user_id AND status='done'")) <= 1){
				        $getInviter = mysqli_fetch_assoc(mysqli_query($sql, "SELECT users_tbl.user_id, users_tbl.balance_refral, users_tbl.new_commission_alarm FROM users_tbl WHERE users_tbl.user_id='{$getuser['inviter_refral']}'"));
	
                    	$gift_amount = ($amount * 80) / 100;
				        $gift_amount_ = number_format($gift_amount);
                    	$inviterBalance = $getInviter['balance_refral'] = $gift_amount;
                    	$inviterBalance = number_format($inviterBalance);
                    	
                    	mysqli_query($sql, "UPDATE users_tbl SET balance_refral=balance_refral+$gift_amount WHERE user_id={$getInviter['user_id']}");
                    	
                    	if($getInviter['new_commission_alarm'] == 1){
                    		$Telegram = new \gold\Telegram($REFRAL_API_KEY);
                    		$Telegram->SendMessageByName($getInviter['user_id'], 'first_transaction_commission', $DEFAULT['message_first_transaction_commission'], null, null, ['BALANCE' => number_format($inviterBalance), 'AMOUNT' => $gift_amount_ ]);
                    	}
				    }
				}
			}
			elseif($action == 'delete_account'){
				$data['description']="حساب کاربری شما از ربات حذف گردید";
				mysqli_query($sql, "DELETE FROM users_tbl WHERE user_id=$user_id");
				mysqli_query($sql, "DELETE FROM chats WHERE user_id=$user_id OR target=$user_id");
				mysqli_query($sql, "DELETE FROM chat_requests WHERE user_id=$user_id OR target=$user_id");
				mysqli_query($sql, "DELETE FROM likes WHERE user_id=$user_id OR target=$user_id");
				mysqli_query($sql, "DELETE FROM blocklist WHERE user_id=$user_id OR target=$user_id");
				mysqli_query($sql, "DELETE FROM direct WHERE user_id=$user_id OR target=$user_id");
				mysqli_query($sql, "DELETE FROM online_reminder WHERE user_id=$user_id OR target=$user_id");
			}
			else
			{
				$data['description']="خطای -0";
			}

			header("Location: https://$DOMIN/payments/paymentResult/success.php?".http_build_query($data));
		}
		elseif($Status == 101){
		    SendMessage($user_id,"❌ پرداخت ناموفق بود.

در صورت کسر وجه از حساب بانکی شما حداکثر 48 ساعت اینده به حساب شما برگشت خواهد خورد.

کدپیگیری: <code>$order_id</code>");
			$data['description']="این تراکنش قبلا تایید شده است";
			header("Location: https://$DOMIN/payments/paymentResult/success.php?".http_build_query($data));
		}
		else{
			mysqli_query($sql,"UPDATE payments_tbl SET status='unsuccess' WHERE id='$id'");
			SendMessage($user_id,"❌ پرداخت ناموفق بود.

در صورت کسر وجه از حساب بانکی شما حداکثر 48 ساعت اینده به حساب شما برگشت خواهد خورد.

کدپیگیری: <code>$order_id</code>");
			$data['description']="پرداخت ناموفق | {$verify->errors->code}";
			header("Location: https://$DOMIN/payments/paymentResult/unsuccess.php?".http_build_query($data));
		}
	}else{
		mysqli_query($sql,"UPDATE payments_tbl SET status='canceled' WHERE id='$id'");
		SendMessage($user_id,"❌ تراکنش توسط شما لغو شد

در صورت کسر وجه از حساب بانکی شما حداکثر 48 ساعت اینده به حساب شما برگشت خواهد خورد.

کدپیگیری: <code>$order_id</code>");
		$data['description']="لغو تراکنش توسط کاربر";
			header("Location: https://$DOMIN/payments/paymentResult/unsuccess.php?".http_build_query($data));
	}
}else{
    $data = [
		'time' => jdate('Y/m/d - H:i:s'),
		'order_id' => $order_id,
		'amount' => 0,
		'bot_url' => "http://t.me/$BOTID",
		'description' => "تراکنش نامعتبر است"
	];
    header("Location: https://$DOMIN/payments/paymentResult/unsuccess.php?".http_build_query($data));
}
?>			