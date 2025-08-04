# Support Button Implementation

## Overview
This implementation adds a "Support" button to the Telegram bot that allows users to access support information. The support message can be customized by administrators through the admin panel.

## Features
- ✅ Support button added to main menu
- ✅ Dynamic message system integration
- ✅ Admin panel configuration
- ✅ Default support message initialization
- ✅ Support for text and media messages
- ✅ Message pinning functionality

## Implementation Details

### 1. Button Addition
- Added support button to main menu in `assets/btn.php`
- Button text defined in `assets/values.php`
- Button handler added in `assets/bot.php`

### 2. Message System
- Uses existing `messages_tbl` database table
- Supports text, photo, video, audio, voice, document, and sticker messages
- Messages can be pinned for priority display

### 3. Admin Panel Integration
- Added "پیام پشتیبانی" option to admin panel
- Admins can add, edit, and manage support messages
- Support for multiple message types

### 4. Database Structure
The support messages are stored in the `messages_tbl` table:
```sql
CREATE TABLE messages_tbl (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255), -- 'support'
    type VARCHAR(50),  -- 'text', 'photo', 'video', etc.
    text TEXT,         -- for text messages
    file_id VARCHAR(255), -- for media messages
    caption TEXT,      -- for media messages
    pin TINYINT(1)    -- 0 or 1 for pinning
);
```

## Usage

### For Users
1. Send `/start` to the bot
2. Click the "📞 پشتیبانی" button
3. View support information

### For Administrators
1. Access admin panel
2. Go to "📝 تنظیم پیام ها"
3. Click "پیام پشتیبانی"
4. Choose to view current messages or add new ones
5. Send the new support message (text, photo, video, etc.)
6. Pin the message if needed

## Default Support Message
The default support message includes:
- Contact information (channel, email, phone)
- Working hours
- Professional formatting

## Files Modified
1. `assets/btn.php` - Added support button to main menu
2. `assets/values.php` - Added button text and default message
3. `assets/bot.php` - Added button handler and initialization
4. `test_support.php` - Test script for verification

## Testing
Run the test script to verify implementation:
```bash
php test_support.php
```

## Customization
Administrators can customize the support message through the admin panel:
1. Access admin panel
2. Navigate to message settings
3. Add or edit support messages
4. Set message priority (pin/unpin)

## Technical Notes
- The system uses the existing message infrastructure
- Support messages are stored in the database
- Fallback to default message if no custom message exists
- Supports all Telegram message types
- Integrates with existing admin permissions system 