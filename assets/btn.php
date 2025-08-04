<?php
# Source by A
# About Me: https://zil.ink/gold
# Tg Pv: @Gold
# Tg Ch: @
# Copy & Rights @2024
#-----------------------------
$botCommands = [
	['command' => 'start', 'description' => 'منوی اصلی ربات'],
	['command' => 'link', 'description' => 'ساخت لینک اختصاصی من'],
	['command' => 'profile', 'description' => 'پروفایل من'],
	//['command' => 'contacts', 'description' => 'لیست مخاطبین'],
	['command' => 'silent', 'description' => 'فعال یا غیرفعال کردن درخواست چت'],
	['command' => 'credit', 'description' => 'سکه های من'],
	['command' => 'help', 'description' => 'راهنمای ربات'],
];
$main_menu = [
	[['text' => $DEFAULT['btn_connect_unknow']]],
	[['text' => $DEFAULT['btn_search_users']],['text' => $DEFAULT['btn_near_peoples']]],
	[['text' => $DEFAULT['btn_coins']],['text' => $DEFAULT['btn_profile']],['text' => $DEFAULT['btn_guide']]],
	[['text' => $DEFAULT['btn_invite']]],
	[['text' => $DEFAULT['btn_unknow_link']],['text' => $DEFAULT['btn_support']]],
];
$button_back = json_encode(['keyboard' => [
	[['text' => $DEFAULT['btn_back']]]
], 'resize_keyboard' => true ]);
$button_search_unknow = json_encode(['inline_keyboard' => [
	[['text' => $DEFAULT['btn_search_by_chance'], 'callback_data' => "connect_all_0"]],
	[['text' => $DEFAULT['btn_search_girls'], 'callback_data' => "connect_girl_0"],['text' => $DEFAULT['btn_search_boys'], 'callback_data' => "connect_boy_0"]],
	[['text' => $DEFAULT['btn_search_near'], 'callback_data' => "connect_by_gps"]]
]]);
$button_search_unknow_with_register = json_encode(['inline_keyboard' => [
	[['text' => $DEFAULT['btn_search_by_chance'], 'callback_data' => "connect_all_0"]],
	[['text' => $DEFAULT['btn_search_girls'], 'callback_data' => "connect_girl_0"],['text' => $DEFAULT['btn_search_boys'], 'callback_data' => "connect_boy_0"]],
	[['text' => $DEFAULT['btn_search_near'], 'callback_data' => "connect_by_gps"]],
	[['text' => "📝 ثبت‌نام در ربات", 'callback_data' => "register_user"]]
]]);
$button_near_peoples = json_encode(['inline_keyboard' => [
	[['text' => "📍0-5KM", 'callback_data' => "nearusers_5"],['text' => "📍0-10KM", 'callback_data' => "nearusers_10"]],
	[['text' => "📍0-30KM", 'callback_data' => "nearusers_30"],['text' => "📍0-50KM", 'callback_data' => "nearusers_50"]],
	[['text' => "📍0-80KM", 'callback_data' => "nearusers_80"]]
]]);
$button_search_users = json_encode(['inline_keyboard' => [
	[['text' => $DEFAULT['btn_search_same_age'], 'callback_data' => "search-same-age"],['text' => $DEFAULT['btn_search_same_province'], 'callback_data' => "search-same-province"]],
	[['text' => $DEFAULT['btn_search_advance'], 'callback_data' => "search_advance"]],
	[['text' => $DEFAULT['btn_search_new_chats'], 'callback_data' => "search_new_chats"],['text' => $DEFAULT['btn_search_new_users'], 'callback_data' => "search_new_users"]],
	[['text' => $DEFAULT['btn_search_recent_chats'], 'callback_data' => "search_recent_chats"]],
	[['text' => $DEFAULT['btn_search_by_gps'], 'callback_data' => "search_by_gps"]]
]]);
$button_select_gender = json_encode(['inline_keyboard' => [
	[['text' => "من 🙍🏻‍♀️ دخترم", 'callback_data' => "setGender_0"],['text' => "من 🙎‍♂️ پسرم", 'callback_data' => "setGender_1"]]
]]);
$button_location = json_encode(['keyboard' => [
	[['text' => "📍 برای ارسال موقعیت GPS اینجا را بزنید", 'request_location' => true]],
	[['text' => $DEFAULT['btn_back']]]
], 'resize_keyboard' => true ]);
//============================= [کسب درامد] ==================================
$button_official_refral = json_encode(['keyboard' => [
[['text' => $DEFAULT['btn_refral_baner'] ]],
[['text' => $DEFAULT['btn_refral_balance'] ],['text' => $DEFAULT['btn_refral_amar'] ]],
[['text' => $DEFAULT['btn_refral_bank'] ]],
[['text' => $DEFAULT['btn_refral_withdrawal'] ]],
[['text' => $DEFAULT['btn_refral_guide'] ],['text' => $DEFAULT['btn_refral_notify'] ]],
], 'resize_keyboard' => true ]);
$button_withdrawal_refral = json_encode(['keyboard' => [
[['text' => $DEFAULT['btn_refral_new_withdrawal'] ]],
[['text' => $DEFAULT['btn_back'] ]],
], 'resize_keyboard' => true ]);
$button_withdrawal_confirm = json_encode(['keyboard' => [
[['text' => $DEFAULT['btn_refral_confirm'] ]],
[['text' => $DEFAULT['btn_back'] ]],
], 'resize_keyboard' => true ]);

//============================== [دکمه های مدیریتی] ============================
$button_admin = json_encode(['keyboard' => [
[['text' => '⤴️ پنل کاربر']],
[['text' => '👥 ادمین ها'],['text' => '📊 آمار ربات']],
[['text' => '📈 پیگیری همگانی'],['text' => '📨 ارسال همگانی']],
[['text' => '🔍 اطلاعات کاربر'],['text' => '📝 تنظیم پیام ها']],
[['text' => '🛠 سایر تنظیمات'],['text' => '⚙️ تنظیمات']],
[['text' => '🔐 عضویت اجباری رفرال'],['text' => '🔐 عضویت اجباری']],
[['text' => '🏧 تنظیمات فروشگاه'],['text' => "➕💰 سکه همگانی"]],
[['text' => '📥 خروجی از اعضا'],['text' => '⏰ ارسال یادآوری']]
],'resize_keyboard' => true ]);
$button_setting = json_encode(['keyboard' => [
[['text' => "📣 تنظیم کانال گزارشات"],['text' => "📣 تنظیم کانال برداشت ها"]],
[['text' => "🔑 تنظیم توکن زرین پال"],['text' => "📣 تنظیم کانال ذخیره"]],
[['text' => "💳 تنظیم شماره کارت"],['text' => "💸 تنظیم مبلغ ها"]],
[['text' => "💰 تنظیم سکه ها"],['text' => "👤 تنظیم ادمین پرداخت"]],
[['text' => '⬅️ بازگشت']],
],'resize_keyboard' => true ]);
$button_setCoins = json_encode(['inline_keyboard' => [
[['text' => "پیشفرض عضویت", 'callback_data' => "setCoins-defaultl_balance"],
['text' => "استارت زیرمجموعه", 'callback_data' => "setCoins-first_invite_gift"]],
[['text' => "تکمیل پروفایل زیرمجموعه", 'callback_data' => "setCoins-second_invite_gift"],
['text' => "یاداوری آنلاین شدن", 'callback_data' => "setCoins-online_reminder_fee"]],
[['text' => "درخواست چت", 'callback_data' => "setCoins-chatRequest_fee"],
['text' => "پیام دایرکت", 'callback_data' => "setCoins-direct_fee"]],
[['text' => "تکمیل پروفایل", 'callback_data' => "setCoins-complete_profile_gift"],
['text' => "اتصال پسر", 'callback_data' => "setCoins-connect_boy_0_fee"]],
[['text' => "اتصال دختر", 'callback_data' => "setCoins-connect_girl_0_fee"],
['text' => "اتصال همه", 'callback_data' => "setCoins-connect_all_0_fee"]],
[['text' => "اتصال پسر اطراف", 'callback_data' => "setCoins-connect_boy_1_fee"],
['text' => "اتصال دختر اطراف", 'callback_data' => "setCoins-connect_girl_1_fee"]],
[['text' => "اتصال همه اطراف", 'callback_data' => "setCoins-connect_all_1_fee"]],
[['text' => "بازگشت", 'callback_data' => "backadmin"]],
]]);
$button_setAmounts = json_encode(['inline_keyboard' => [
[['text' => "حداقل برداشت", 'callback_data' => "setAmounts-min_withdrawal"]],
[['text' => "کمیسیون عضویت در کانال ها", 'callback_data' => "setAmounts-joined_commission"]],
[['text' => "کمیسیون تکمیل پروفایل", 'callback_data' => "setAmounts-profile_completed_commission"]],
[['text' => "حذف اکانت", 'callback_data' => "setAmounts-delete_account_fee"]],
[['text' => "بازگشت", 'callback_data' => "backadmin"]],
]]);
$button_back_admin = json_encode(['keyboard' => [
[['text' => '⬅️ بازگشت']],
],'resize_keyboard' => true ]);
$button_adduser = json_encode(['keyboard' => [
[['text' => "👤 انتخاب کاربر", 'request_user' => ['request_id' => time(), 'user_is_bot' => false] ]],
[['text' => '⬅️ بازگشت']],
],'resize_keyboard' => true ]);
$button_add_chat = json_encode(['keyboard' => [
[
	['text' => "⤴️ انتخاب گروه", 'request_chat' => [
		'request_id' => time() + 1,
		'user_administrator_rights' => [
			'can_manage_chat' => true,
			'can_invite_users' => true,
			'can_delete_messages' => true,
		],
		'bot_administrator_rights' => [
			'can_manage_chat' => true,
			'can_invite_users' => true,
			'can_delete_messages' => true,
		]
		]
	],
	['text' => "⤴️ انتخاب کانال", 'request_chat' => [
		'request_id' => time(),
		'chat_is_channel' => true,
		'user_administrator_rights' => [
			'can_post_messages' => true,
			'can_edit_messages' => true,
			'can_delete_messages' => true,
			'can_manage_chat' => true,
			'can_invite_users' => true,
			'can_invite_users' => true
		],
		'bot_administrator_rights' => [
			'can_post_messages' => true,
			'can_edit_messages' => true,
			'can_delete_messages' => true,
			'can_manage_chat' => true,
			'can_invite_users' => true,
			'can_invite_users' => true
		]
	]
	]
],
[['text' => '⬅️ بازگشت']],
],'resize_keyboard' => true ]);
$button_add_group = json_encode(['keyboard' => [
[['text' => "⤴️ انتخاب گروه", 'request_chat' => ['request_id' => time()+1 ,'user_administrator_rights' => ['can_manage_chat' => true, 'can_invite_users' => true],'bot_administrator_rights' => ['can_manage_chat' => true, 'can_invite_users' => true]]]],
[['text' => '⬅️ بازگشت']],
],'resize_keyboard' => true ]);
$button_editText = json_encode(['inline_keyboard' => [
[
['text' => 'استارت', 'callback_data' => "editText-start"],
['text' => 'استارت اولیه', 'callback_data' => "editText-first_start"]
],
[
['text' => 'بازگشت به منو', 'callback_data' => "editText-back"],
['text' => 'راهنما', 'callback_data' => "editText-guide"]
],
[
['text' => 'اتصال ناشناس', 'callback_data' => "editText-connect_unknow"],
['text' => 'ربات خاموش', 'callback_data' => "editText-bot_off"]
],
[
['text' => 'بلاک بودن', 'callback_data' => "editText-user_block"],
['text' => 'سکه رایگان (دعوت)', 'callback_data' => "editText-invite"]
],
[
['text' => 'اتصال افراد نزدیک', 'callback_data' => "editText-near_peoples"]
],
[
['text' => 'تکمیل پروفایل', 'callback_data' => "editText-profile_completed"],
['text' => 'جستجو کاربران', 'callback_data' => "editText-search_users"]
],
[
['text' => 'تکمیل پروفایل زیرمجموعه', 'callback_data' => "editText-second_invite_gift"],
['text' => 'استارت زیرمجموعه', 'callback_data' => "editText-first_invite_gift"]
],
[
['text' => 'بخش سکه ها', 'callback_data' => "editText-coins"],
['text' => 'یادآور تراکنش', 'callback_data' => "editText-remind_transactions"]
],
[
['text' => 'تایید عضویت اجباری', 'callback_data' => "editText-confirm_forcejoin"],
['text' => 'عضویت اجباری', 'callback_data' => "editText-forcejoin"]
],
[
['text' => 'لینک پرداخت', 'callback_data' => "editText-payment"],
['text' => 'پرداخت کارت به کارت', 'callback_data' => "editText-card_to_card"],
],
[
['text' => 'دیلیت اکانت', 'callback_data' => "editText-delete_account"],
['text' => 'یادآور کاربران غیرفعال', 'callback_data' => "editText-inactive_reminder"],
],
[
['text' => 'یادآور تراکنش', 'callback_data' => "editText-notpayed_transactions"],
['text' => 'پرداخت دیلیت اکانت', 'callback_data' => "editText-payment_delete_account"],
],
[
['text' => 'ثبت لوکیشن', 'callback_data' => "editText-editprofile_location"],
['text' => 'حذف اکانت', 'callback_data' => "editText-delete_account"],
],
[
['text' => 'پیام غیرمرتبط', 'callback_data' => "editText-other"],
['text' => 'دریافت لوکیشن برای جستجو', 'callback_data' => "editText-search_by_location"],
],
[
['text' => 'پیدا نشدن مخاطب', 'callback_data' => "editText-not_found"],
['text' => 'استارت اولیه کسب درآمد', 'callback_data' => "editText-first_start_refral"],
],
[
['text' => 'استارت کسب درآمد', 'callback_data' => "editText-start_refral"],
['text' => 'راهنما کسب درآمد', 'callback_data' => "editText-guide_refral"],
],
[
['text' => 'رد درخواست برداشت', 'callback_data' => "editText-rejWithd"],
['text' => 'قبول درخواست برداشت', 'callback_data' => "editText-accWithd"],
],
[
['text' => 'بنر کسب درآمد', 'callback_data' => "editText-refral_baner"],
['text' => 'لینک ناشناس', 'callback_data' => "editText-unknow_link"],
],
[
['text' => 'پیام پشتیبانی', 'callback_data' => "editText-support"],
],

]]);












