-- اضافه کردن ستون inactive_reminder به جدول users_tbl
-- این ستون برای جلوگیری از ارسال پیام تکراری به کاربران غیرفعال استفاده می‌شود

ALTER TABLE users_tbl ADD COLUMN inactive_reminder TINYINT(1) DEFAULT 0;

-- توضیح:
-- 0 = هنوز پیام ارسال نشده
-- 1 = پیام ارسال شده 