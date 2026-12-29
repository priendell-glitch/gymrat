USE gymrat_db;

-- Add a schedule field safely when upgrading an existing workout_plans table.
SET @gymrat_schedule_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'workout_plans'
      AND COLUMN_NAME = 'schedule'
);

SET @gymrat_schedule_migration = IF(
    @gymrat_schedule_exists = 0,
    'ALTER TABLE workout_plans ADD COLUMN schedule VARCHAR(100) NULL AFTER target',
    'SELECT ''workout_plans.schedule already exists'' AS migration_status'
);

PREPARE gymrat_schedule_statement FROM @gymrat_schedule_migration;
EXECUTE gymrat_schedule_statement;
DEALLOCATE PREPARE gymrat_schedule_statement;
