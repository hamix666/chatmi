-- Add Instagram link column to channels2_tbl table
ALTER TABLE channels2_tbl ADD COLUMN instagram_link VARCHAR(255) DEFAULT NULL AFTER invite_link;

-- Add comment to explain the column
ALTER TABLE channels2_tbl MODIFY COLUMN instagram_link VARCHAR(255) DEFAULT NULL COMMENT 'Instagram link for the channel'; 