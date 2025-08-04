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
require_once 'assets/config.php';
require_once 'assets/class.php';
require_once 'assets/Telegram.php';
//============================================================
if(isset($_GET['password']) and isset($_GET['token']) and isset($_GET['action'])){
	
	if($_GET['password'] == $PASS_){
		
		if(preg_match('/^[0-9]+\:+[a-zA-Z0-9-_]+$/', $_GET['token'])){
			
			$action = $_GET['action'];
			$token = $_GET['token'];
			$Telegram = new \gold\Telegram($token);
			$getMe = $Telegram->getMe();
			
			if($getMe->ok == true){
				
				$botid = $getMe->result->username;
				$sql = DBconnect();
				
				if($action == 'create'){
					if(mysqli_num_rows(mysqli_query($sql, "SELECT id FROM bots_tbl WHERE botid='$botid'")) < 1){
						
						mkdir("bots/$botid");
						file_put_contents("bots/$botid/botid.txt", $botid);
						copy("assets/bot_webhook.php", "bots/$botid/index.php");
						
						$webhook = $Telegram->setWebhook( "https://$DOMIN/bots/$botid/index.php", $IP, 100);
						
						if($webhook->ok == true){
							
							mysqli_query($sql, "INSERT INTO bots_tbl (botid, api_key) VALUES ('$botid', '$token')");
							echo "<center><h1><a href='https://t.me/$botid'>ربات ساخته شد</a></h1></center>";
							
						}
						else
						{
							echo "خطایی رخ داد: ". $webhook->description;
						}
					}
					else
					{
						echo "این ربات از قبل ساخته شده است";
					}
				}
				
				elseif($action == 'delete'){
					
					$getBot = mysqli_query($sql, "SELECT id FROM bots_tbl WHERE botid='$botid'");
					
					if(mysqli_num_rows($getBot) > 0){
						
						$fetch = mysqli_fetch_assoc($getBot);
						
						$Telegram->deleteWebhook();
						deleteFolder("bots/$botid");
						rmdir("bots/$botid");
						mysqli_query($sql, "DELETE FROM bots_tbl WHERE id={$fetch['id']}");
						echo "<center><h1><a href='https://t.me/$botid'>ربات حذف شد</a></h1></center>";
						
					}
					else
					{
					    echo "ربات در سیستم یافت نشد";
					}
						
				}
				
				else
				{
					echo "دستور یافت نشد";
				}
			}
			else
			{
				echo "توکن نادرست است: ". $webhook->description;
			}
		}
		else
		{
			echo "ساختار توکن اشتباه است";
		}
	}
	else
	{
		echo "دسترسی غیرمجاز است";
	}
}
else
{
	echo "ساختار لینک اشتباه است";
}				
					
								
				
				
				