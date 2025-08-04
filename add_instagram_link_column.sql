-- Add Instagram link column to channels_tbl table
ALTER TABLE channels_tbl ADD COLUMN instagram_link VARCHAR(255) DEFAULT NULL AFTER invite_link;

-- Add comment to explain the column
ALTER TABLE channels_tbl MODIFY COLUMN instagram_link VARCHAR(255) DEFAULT NULL COMMENT 'Instagram link for the channel'; 