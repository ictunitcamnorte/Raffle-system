-- Migration script to add prize_name column to existing raffle_events table
-- This script adds the prize_name column to existing databases

USE raffle_db;

-- Check if prize_name column exists in raffle_events table
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'raffle_events'
    AND COLUMN_NAME = 'prize_name'
);

-- Add prize_name column if it doesn't exist
SET @sql = IF(@column_exists = 0,
    'ALTER TABLE raffle_events ADD COLUMN prize_name VARCHAR(255) NOT NULL DEFAULT "General Prize"',
    'SELECT "Column prize_name already exists"'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Update existing events to have a default prize name if they don't have one
UPDATE raffle_events
SET prize_name = 'General Prize'
WHERE prize_name IS NULL OR prize_name = '';

SELECT 'Migration completed successfully!' as status;
