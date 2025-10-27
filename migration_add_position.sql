-- Migration script to add position column to existing participants table
-- This script adds the position column to existing databases

USE raffle_db;

-- Check if position column exists in participants table
SET @column_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'participants'
    AND COLUMN_NAME = 'position'
);

-- Add position column if it doesn't exist
SET @sql = IF(@column_exists = 0,
    'ALTER TABLE participants ADD COLUMN position VARCHAR(100) AFTER school_id',
    'SELECT "Column position already exists"'
);

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

SELECT 'Migration completed successfully!' as status;
