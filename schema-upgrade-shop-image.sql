USE gymrat_db;

-- Add an optional product image path safely to existing shop tables.
SET @gymrat_shop_image_exists = (
    SELECT COUNT(*)
    FROM information_schema.COLUMNS
    WHERE TABLE_SCHEMA = DATABASE()
      AND TABLE_NAME = 'shop_products'
      AND COLUMN_NAME = 'image_path'
);

SET @gymrat_shop_image_migration = IF(
    @gymrat_shop_image_exists = 0,
    'ALTER TABLE shop_products ADD COLUMN image_path VARCHAR(255) NULL AFTER stock_quantity',
    'SELECT ''shop_products.image_path already exists'' AS migration_status'
);

PREPARE gymrat_shop_image_statement FROM @gymrat_shop_image_migration;
EXECUTE gymrat_shop_image_statement;
DEALLOCATE PREPARE gymrat_shop_image_statement;
