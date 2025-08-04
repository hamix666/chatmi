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
//require_once '../assets/Telegram.php';
//require_once '../assets/jdf.php';
//require_once '../assets/values.php';
//require_once '../assets/btn.php';
//=============================================================
$sql = DBconnect();
$time = time();
//=============================================================
mysqli_query($sql, "DELETE FROM chats WHERE time <= ". ($time - (30 * 60)) ); // حذف پیام های چت
$search_timeout = $SETTING['search_timeout'] ?: 120; // زمان حذف جستجو از تنظیمات
$chat_request_timeout = $SETTING['chat_request_timeout'] ?: 120; // زمان انتظار درخواست چت
mysqli_query($sql, "DELETE FROM chat_requests WHERE time <= ". ($time - $chat_request_timeout) ); // حذف درخواست های چت
echo "OK";
