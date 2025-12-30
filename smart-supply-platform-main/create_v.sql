DROP VIEW IF EXISTS `products_view`;

CREATE VIEW `products_view` AS 

SELECT 
    `s`.`id` AS `unique_row_id`,
    `p`.`id` AS `product_id`,
    `p`.`organization_id` AS `organization_id`,
    `p`.`branch_id` AS `branch_id`,
    `w`.`id` AS `warehouse_id`,
    
    -- Product basic info
    `p`.`sku` AS `sku`,
    `p`.`name` AS `product_name`,
    `p`.`description` AS `product_description`,
    `p`.`price` AS `product_price`,
    `p`.`discount` AS `product_price_discount`,
    `p`.`discount` AS `discount`,
    `p`.`is_feature` AS `is_feature`,
    
    -- Discount calculations
    CASE WHEN `p`.`discount` > 0 THEN 1 ELSE 0 END AS `has_discount`,
    CASE WHEN `p`.`discount` > 0 
         THEN ROUND(`p`.`price` / (1 - `p`.`discount` / 100), 2) 
         ELSE NULL 
    END AS `product_price_before_discount`,
    CASE WHEN `p`.`discount` > 0 THEN `p`.`discount` ELSE 0 END AS `discount_percentage`,
    CASE WHEN `p`.`discount` > 0 
         THEN ROUND(`p`.`price` / (1 - `p`.`discount` / 100) - `p`.`price`, 2) 
         ELSE 0 
    END AS `discount_amount`,
    
    -- Product details
    `p`.`unit` AS `product_unit`,
    `p`.`image` AS `product_image`,
    `p`.`status` AS `product_status`,
    `p`.`attributes` AS `product_attributes`,
    `p`.`created_at` AS `product_created_at`,
    `p`.`updated_at` AS `product_updated_at`,
    
    -- Category info
    `p`.`category_id` AS `category_id`,
    `c`.`name` AS `category_name`,
    `c`.`description` AS `category_description`,
    
    -- Brand info
    `p`.`brand_id` AS `brand_id`,
    `b`.`name` AS `brand_name`,
    `b`.`description` AS `brand_description`,
    
    -- Branch info
    `ob`.`name` AS `branch_name`,
    `ob`.`description` AS `branch_description`,
    `ob`.`city_id` AS `branch_city_id`,
    `ob`.`city` AS `branch_city`,
    `ob`.`state` AS `branch_state`,
    `ob`.`country` AS `branch_country`,
    `ob`.`address` AS `branch_address`,
    `ob`.`postal_code` AS `branch_postal_code`,
    `ob`.`latitude` AS `branch_latitude`,
    `ob`.`longitude` AS `branch_longitude`,
    `ob`.`phone` AS `branch_phone`,
    `ob`.`email` AS `branch_email`,
    `ob`.`contact_info` AS `branch_contact_info`,
    `ob`.`status` AS `branch_status`,
    `ob`.`manager_id` AS `branch_manager_id`,
    `u`.`name` AS `branch_manager_name`,
    `u`.`email` AS `branch_manager_email`,
    
    -- Warehouse info
    `w`.`name` AS `warehouse_name`,
    `w`.`code` AS `warehouse_code`,
    `w`.`address` AS `warehouse_address`,
    `w`.`phone` AS `warehouse_phone`,
    `w`.`latitude` AS `warehouse_latitude`,
    `w`.`longitude` AS `warehouse_longitude`,
    `w`.`branch_id` AS `warehouse_branch_id`,
    `wb`.`name` AS `warehouse_branch_name`,
    `wb`.`city` AS `warehouse_branch_city`,
    
    -- Stock info
    `s`.`quantity` AS `stock_quantity`,
    `s`.`min_threshold` AS `stock_min_threshold`,
    `s`.`updated_at` AS `stock_last_updated`,
    CASE 
        WHEN `s`.`quantity` = 0 THEN 'OUT_OF_STOCK'
        WHEN `s`.`quantity` < `s`.`min_threshold` THEN 'LOW_STOCK'
        ELSE 'IN_STOCK'
    END AS `stock_status`,
    CASE WHEN `s`.`quantity` = 0 THEN 1 ELSE 0 END AS `is_out_of_stock`,
    CASE WHEN `s`.`quantity` < `s`.`min_threshold` AND `s`.`quantity` > 0 THEN 1 ELSE 0 END AS `is_low_stock`,
    ROUND(`s`.`quantity` * 100.0 / NULLIF(`s`.`min_threshold`, 0), 2) AS `stock_percentage`,
    
    -- Stock summary across all warehouses
    COALESCE(`stock_summary`.`total_quantity`, 0) AS `product_total_stock_all_warehouses`,
    COALESCE(`stock_summary`.`warehouse_count`, 0) AS `product_warehouses_count`,
    COALESCE(`stock_summary`.`min_quantity`, 0) AS `product_lowest_warehouse_stock`,
    COALESCE(`stock_summary`.`max_quantity`, 0) AS `product_highest_warehouse_stock`,
    ROUND(COALESCE(`stock_summary`.`avg_quantity`, 0), 2) AS `product_average_warehouse_stock`,
    
    -- Branch stock summary
    COALESCE(`branch_stock`.`branch_total_quantity`, 0) AS `product_branch_total_stock`,
    COALESCE(`branch_stock`.`branch_warehouse_count`, 0) AS `product_branch_warehouses_count`,
    
    -- Other warehouses info
    `other_warehouses`.`other_warehouse_ids` AS `other_warehouse_ids`,
    `other_warehouses`.`other_warehouse_names` AS `other_warehouse_names`,
    `other_warehouses`.`other_warehouse_quantities` AS `other_warehouse_quantities`,
    `other_warehouses`.`other_warehouse_cities` AS `other_warehouse_cities`,
    
    -- Institutional works info
    COALESCE(`institutional_works`.`work_count`, 0) AS `institutional_works_count`,
    `institutional_works`.`work_ids` AS `institutional_work_ids`,
    `institutional_works`.`work_titles` AS `institutional_work_titles`,
    `institutional_works`.`work_descriptions` AS `institutional_work_descriptions`,
    `institutional_works`.`work_pricing_types` AS `institutional_work_pricing_types`,
    `institutional_works`.`parent_work_titles` AS `institutional_parent_work_titles`,
    `institutional_works`.`institutional_works_collection` AS `institutional_works_collection`,
    
    -- Inventory values
    ROUND(`p`.`price` * `s`.`quantity`, 2) AS `warehouse_inventory_value`,
    ROUND(`p`.`price` * COALESCE(`stock_summary`.`total_quantity`, 0), 2) AS `product_total_inventory_value`,
    ROUND(`p`.`price` * COALESCE(`branch_stock`.`branch_total_quantity`, 0), 2) AS `product_branch_inventory_value`,
    
    -- Product branch distribution
    COALESCE(`product_branches`.`total_branches`, 1) AS `product_in_branches_count`,
    `product_branches`.`branch_ids` AS `product_branch_ids`,
    `product_branches`.`branch_names` AS `product_branch_names`,
    `product_branches`.`branch_cities` AS `product_branch_cities`,
    `product_branches`.`branch_skus` AS `product_branch_skus`,
    
    -- SKU variants
    COALESCE(`variant_info`.`variant_count`, 1) AS `sku_variant_count`,
    `variant_info`.`variant_ids` AS `sku_variant_ids`,
    `variant_info`.`variant_prices` AS `sku_variant_prices`,
    `variant_info`.`variant_attributes` AS `sku_variant_attributes`

FROM `stocks` `s`

-- Main product join
INNER JOIN `products` `p` 
    ON `s`.`product_id` = `p`.`id` 
    AND `p`.`deleted_at` IS NULL 
    AND `p`.`status` = 'active'

-- Warehouse join
INNER JOIN `warehouses` `w` 
    ON `s`.`warehouse_id` = `w`.`id` 
    AND `w`.`deleted_at` IS NULL

-- Warehouse branch
LEFT JOIN `organization_branches` `wb` 
    ON `w`.`branch_id` = `wb`.`id` 
    AND `wb`.`deleted_at` IS NULL

-- Product branch
LEFT JOIN `organization_branches` `ob` 
    ON `p`.`branch_id` = `ob`.`id` 
    AND `ob`.`deleted_at` IS NULL

-- Branch manager
LEFT JOIN `users` `u` 
    ON `ob`.`manager_id` = `u`.`id`

-- Category
LEFT JOIN `categories` `c` 
    ON `p`.`category_id` = `c`.`id` 
    AND `c`.`deleted_at` IS NULL

-- Brand
LEFT JOIN `brands` `b` 
    ON `p`.`brand_id` = `b`.`id` 
    AND `b`.`deleted_at` IS NULL

-- Stock summary subquery
LEFT JOIN (
    SELECT 
        `s2`.`product_id` AS `product_id`,
        SUM(`s2`.`quantity`) AS `total_quantity`,
        COUNT(DISTINCT `s2`.`warehouse_id`) AS `warehouse_count`,
        MIN(`s2`.`quantity`) AS `min_quantity`,
        MAX(`s2`.`quantity`) AS `max_quantity`,
        AVG(`s2`.`quantity`) AS `avg_quantity`
    FROM `stocks` `s2`
    WHERE `s2`.`deleted_at` IS NULL
    GROUP BY `s2`.`product_id`
) `stock_summary` 
    ON `p`.`id` = `stock_summary`.`product_id`

-- Branch stock subquery
LEFT JOIN (
    SELECT 
        `s3`.`product_id` AS `product_id`,
        `w3`.`branch_id` AS `branch_id`,
        SUM(`s3`.`quantity`) AS `branch_total_quantity`,
        COUNT(DISTINCT `s3`.`warehouse_id`) AS `branch_warehouse_count`
    FROM `stocks` `s3`
    INNER JOIN `warehouses` `w3` 
        ON `s3`.`warehouse_id` = `w3`.`id` 
        AND `w3`.`deleted_at` IS NULL
    WHERE `s3`.`deleted_at` IS NULL
    GROUP BY `s3`.`product_id`, `w3`.`branch_id`
) `branch_stock` 
    ON `p`.`id` = `branch_stock`.`product_id` 
    AND `p`.`branch_id` = `branch_stock`.`branch_id`

-- Other warehouses subquery
LEFT JOIN (
    SELECT 
        `s4`.`product_id` AS `product_id`,
        `s4`.`warehouse_id` AS `current_warehouse_id`,
        GROUP_CONCAT(DISTINCT `w4`.`id` ORDER BY `w4`.`id` ASC SEPARATOR ',') AS `other_warehouse_ids`,
        GROUP_CONCAT(DISTINCT `w4`.`name` ORDER BY `w4`.`name` ASC SEPARATOR ' | ') AS `other_warehouse_names`,
        GROUP_CONCAT(DISTINCT CONCAT(`w4`.`name`, ':', `s4_other`.`quantity`) ORDER BY `w4`.`name` ASC SEPARATOR ' | ') AS `other_warehouse_quantities`,
        GROUP_CONCAT(DISTINCT `wb4`.`city` SEPARATOR ' | ') AS `other_warehouse_cities`
    FROM `stocks` `s4`
    INNER JOIN `stocks` `s4_other` 
        ON `s4`.`product_id` = `s4_other`.`product_id` 
        AND `s4`.`warehouse_id` <> `s4_other`.`warehouse_id` 
        AND `s4_other`.`deleted_at` IS NULL
    INNER JOIN `warehouses` `w4` 
        ON `s4_other`.`warehouse_id` = `w4`.`id` 
        AND `w4`.`deleted_at` IS NULL
    LEFT JOIN `organization_branches` `wb4` 
        ON `w4`.`branch_id` = `wb4`.`id` 
        AND `wb4`.`deleted_at` IS NULL
    WHERE `s4`.`deleted_at` IS NULL
    GROUP BY `s4`.`product_id`, `s4`.`warehouse_id`
) `other_warehouses` 
    ON `p`.`id` = `other_warehouses`.`product_id` 
    AND `s`.`warehouse_id` = `other_warehouses`.`current_warehouse_id`

-- Institutional works subquery (FIXED JSON FORMAT)
LEFT JOIN (
    SELECT 
        `ob2`.`id` AS `branch_id`,
        COUNT(DISTINCT `iw`.`id`) AS `work_count`,
        GROUP_CONCAT(DISTINCT `iw`.`id` ORDER BY `iw`.`id` ASC SEPARATOR ',') AS `work_ids`,
        GROUP_CONCAT(DISTINCT `iw`.`title` SEPARATOR ' | ') AS `work_titles`,
        GROUP_CONCAT(DISTINCT `iw`.`description` SEPARATOR ' | ') AS `work_descriptions`,
        GROUP_CONCAT(DISTINCT `iw`.`pricing_type` SEPARATOR ' | ') AS `work_pricing_types`,
        GROUP_CONCAT(DISTINCT `parent_iw`.`title` SEPARATOR ' | ') AS `parent_work_titles`,
        CONCAT('[', 
            GROUP_CONCAT(
                DISTINCT CONCAT(
                    '{"id":', `iw`.`id`, 
                    ',"name":"', REPLACE(COALESCE(`iw`.`title`, ''), '"', '\\"'), 
                    '","pricing_type":"', COALESCE(`iw`.`pricing_type`, ''), 
                    '"}'
                ) 
                ORDER BY `iw`.`id` ASC 
                SEPARATOR ','
            ), 
        ']') AS `institutional_works_collection`
    FROM `organization_branches` `ob2`
    INNER JOIN `branch_institutional_works` `biw` 
        ON `ob2`.`id` = `biw`.`organization_branch_id` 
        AND `biw`.`deleted_at` IS NULL
    INNER JOIN `institutional_works` `iw` 
        ON `biw`.`institutional_work_id` = `iw`.`id` 
        AND `iw`.`deleted_at` IS NULL 
        AND `iw`.`is_active` = 1
    LEFT JOIN `institutional_works` `parent_iw` 
        ON `iw`.`parent_id` = `parent_iw`.`id` 
        AND `parent_iw`.`deleted_at` IS NULL
    WHERE `ob2`.`deleted_at` IS NULL
    GROUP BY `ob2`.`id`
) `institutional_works` 
    ON `p`.`branch_id` = `institutional_works`.`branch_id`

-- Product branches subquery
LEFT JOIN (
    SELECT 
        `p2`.`sku` AS `sku`,
        COUNT(DISTINCT `p2`.`branch_id`) AS `total_branches`,
        GROUP_CONCAT(DISTINCT `p2`.`id` ORDER BY `p2`.`id` ASC SEPARATOR ',') AS `branch_ids`,
        GROUP_CONCAT(DISTINCT `ob2`.`name` ORDER BY `ob2`.`name` ASC SEPARATOR ' | ') AS `branch_names`,
        GROUP_CONCAT(DISTINCT `ob2`.`city` ORDER BY `ob2`.`city` ASC SEPARATOR ' | ') AS `branch_cities`,
        GROUP_CONCAT(DISTINCT `p2`.`sku` ORDER BY `p2`.`sku` ASC SEPARATOR ' | ') AS `branch_skus`
    FROM `products` `p2`
    LEFT JOIN `organization_branches` `ob2` 
        ON `p2`.`branch_id` = `ob2`.`id` 
        AND `ob2`.`deleted_at` IS NULL
    WHERE `p2`.`deleted_at` IS NULL
    GROUP BY `p2`.`sku`
) `product_branches` 
    ON `p`.`sku` = `product_branches`.`sku`

LEFT JOIN (
    SELECT 
        `p3`.`sku` AS `sku`,
        COUNT(DISTINCT `p3`.`id`) AS `variant_count`,
        GROUP_CONCAT(DISTINCT `p3`.`id` ORDER BY `p3`.`id` ASC SEPARATOR ',') AS `variant_ids`,
        GROUP_CONCAT(DISTINCT `p3`.`price` ORDER BY `p3`.`price` ASC SEPARATOR ',') AS `variant_prices`,
        GROUP_CONCAT(DISTINCT `p3`.`attributes` SEPARATOR ' | ') AS `variant_attributes`
    FROM `products` `p3`
    WHERE `p3`.`deleted_at` IS NULL
    GROUP BY `p3`.`sku`
) `variant_info` 
    ON `p`.`sku` = `variant_info`.`sku`

WHERE `s`.`deleted_at` IS NULL
ORDER BY `s`.`id` DESC;


-- AAAAABBBBBB

DROP VIEW IF EXISTS `products_view`;

CREATE VIEW `products_view` AS 

SELECT 
    `s`.`id` AS `unique_row_id`,
    `p`.`id` AS `product_id`,
    `p`.`organization_id` AS `organization_id`,
    `p`.`branch_id` AS `branch_id`,
    `w`.`id` AS `warehouse_id`,
    
    -- Product basic info
    `p`.`sku` AS `sku`,
    `p`.`name` AS `product_name`,
    `p`.`description` AS `product_description`,
    `p`.`price` AS `product_price`,
    `p`.`discount` AS `product_price_discount`,
    `p`.`discount` AS `discount`,
    `p`.`is_feature` AS `is_feature`,
    
    -- Discount calculations
    CASE WHEN `p`.`discount` > 0 THEN 1 ELSE 0 END AS `has_discount`,
    CASE WHEN `p`.`discount` > 0 
         THEN ROUND(`p`.`price` / (1 - `p`.`discount` / 100), 2) 
         ELSE NULL 
    END AS `product_price_before_discount`,
    CASE WHEN `p`.`discount` > 0 THEN `p`.`discount` ELSE 0 END AS `discount_percentage`,
    CASE WHEN `p`.`discount` > 0 
         THEN ROUND(`p`.`price` / (1 - `p`.`discount` / 100) - `p`.`price`, 2) 
         ELSE 0 
    END AS `discount_amount`,
    
    -- Product details
    `p`.`unit` AS `product_unit`,
    `p`.`image` AS `product_image`,
    `p`.`status` AS `product_status`,
    `p`.`attributes` AS `product_attributes`,
    `p`.`created_at` AS `product_created_at`,
    `p`.`updated_at` AS `product_updated_at`,
    
    -- Category info
    `p`.`category_id` AS `category_id`,
    `c`.`name` AS `category_name`,
    `c`.`description` AS `category_description`,
    
    -- Brand info
    `p`.`brand_id` AS `brand_id`,
    `b`.`name` AS `brand_name`,
    `b`.`description` AS `brand_description`,
    
    -- Branch info
    `ob`.`name` AS `branch_name`,
    `ob`.`description` AS `branch_description`,
    `ob`.`city_id` AS `branch_city_id`,
    `ob`.`city` AS `branch_city`,
    `ob`.`state` AS `branch_state`,
    `ob`.`country` AS `branch_country`,
    `ob`.`address` AS `branch_address`,
    `ob`.`postal_code` AS `branch_postal_code`,
    `ob`.`latitude` AS `branch_latitude`,
    `ob`.`longitude` AS `branch_longitude`,
    `ob`.`phone` AS `branch_phone`,
    `ob`.`email` AS `branch_email`,
    `ob`.`contact_info` AS `branch_contact_info`,
    `ob`.`status` AS `branch_status`,
    `ob`.`manager_id` AS `branch_manager_id`,
    `u`.`name` AS `branch_manager_name`,
    `u`.`email` AS `branch_manager_email`,
    
    -- Warehouse info
    `w`.`name` AS `warehouse_name`,
    `w`.`code` AS `warehouse_code`,
    `w`.`address` AS `warehouse_address`,
    `w`.`phone` AS `warehouse_phone`,
    `w`.`latitude` AS `warehouse_latitude`,
    `w`.`longitude` AS `warehouse_longitude`,
    `w`.`branch_id` AS `warehouse_branch_id`,
    `wb`.`name` AS `warehouse_branch_name`,
    `wb`.`city` AS `warehouse_branch_city`,
    
    -- Stock info
    `s`.`quantity` AS `stock_quantity`,
    `s`.`min_threshold` AS `stock_min_threshold`,
    `s`.`updated_at` AS `stock_last_updated`,
    CASE 
        WHEN `s`.`quantity` = 0 THEN 'OUT_OF_STOCK'
        WHEN `s`.`quantity` < `s`.`min_threshold` THEN 'LOW_STOCK'
        ELSE 'IN_STOCK'
    END AS `stock_status`,
    CASE WHEN `s`.`quantity` = 0 THEN 1 ELSE 0 END AS `is_out_of_stock`,
    CASE WHEN `s`.`quantity` < `s`.`min_threshold` AND `s`.`quantity` > 0 THEN 1 ELSE 0 END AS `is_low_stock`,
    ROUND(`s`.`quantity` * 100.0 / NULLIF(`s`.`min_threshold`, 0), 2) AS `stock_percentage`,
    
    -- Stock summary across all warehouses
    COALESCE(`stock_summary`.`total_quantity`, 0) AS `product_total_stock_all_warehouses`,
    COALESCE(`stock_summary`.`warehouse_count`, 0) AS `product_warehouses_count`,
    COALESCE(`stock_summary`.`min_quantity`, 0) AS `product_lowest_warehouse_stock`,
    COALESCE(`stock_summary`.`max_quantity`, 0) AS `product_highest_warehouse_stock`,
    ROUND(COALESCE(`stock_summary`.`avg_quantity`, 0), 2) AS `product_average_warehouse_stock`,
    
    -- Branch stock summary
    COALESCE(`branch_stock`.`branch_total_quantity`, 0) AS `product_branch_total_stock`,
    COALESCE(`branch_stock`.`branch_warehouse_count`, 0) AS `product_branch_warehouses_count`,
    
    -- Other warehouses info
    `other_warehouses`.`other_warehouse_ids` AS `other_warehouse_ids`,
    `other_warehouses`.`other_warehouse_names` AS `other_warehouse_names`,
    `other_warehouses`.`other_warehouse_quantities` AS `other_warehouse_quantities`,
    `other_warehouses`.`other_warehouse_cities` AS `other_warehouse_cities`,
    
    -- Institutional works info
    COALESCE(`institutional_works`.`work_count`, 0) AS `institutional_works_count`,
    `institutional_works`.`work_ids` AS `institutional_work_ids`,
    `institutional_works`.`work_titles` AS `institutional_work_titles`,
    `institutional_works`.`work_descriptions` AS `institutional_work_descriptions`,
    `institutional_works`.`work_pricing_types` AS `institutional_work_pricing_types`,
    `institutional_works`.`parent_work_titles` AS `institutional_parent_work_titles`,
    `institutional_works`.`institutional_works_collection` AS `institutional_works_collection`,
    
    -- Inventory values
    ROUND(`p`.`price` * `s`.`quantity`, 2) AS `warehouse_inventory_value`,
    ROUND(`p`.`price` * COALESCE(`stock_summary`.`total_quantity`, 0), 2) AS `product_total_inventory_value`,
    ROUND(`p`.`price` * COALESCE(`branch_stock`.`branch_total_quantity`, 0), 2) AS `product_branch_inventory_value`,
    
    -- Product branch distribution
    COALESCE(`product_branches`.`total_branches`, 1) AS `product_in_branches_count`,
    `product_branches`.`branch_ids` AS `product_branch_ids`,
    `product_branches`.`branch_names` AS `product_branch_names`,
    `product_branches`.`branch_cities` AS `product_branch_cities`,
    `product_branches`.`branch_skus` AS `product_branch_skus`,
    
    -- SKU variants
    COALESCE(`variant_info`.`variant_count`, 1) AS `sku_variant_count`,
    `variant_info`.`variant_ids` AS `sku_variant_ids`,
    `variant_info`.`variant_prices` AS `sku_variant_prices`,
    `variant_info`.`variant_attributes` AS `sku_variant_attributes`

FROM `stocks` `s`

-- Main product join
INNER JOIN `products` `p` 
    ON `s`.`product_id` = `p`.`id` 
    AND `p`.`deleted_at` IS NULL 
    AND `p`.`status` = 'active'

-- Warehouse join
INNER JOIN `warehouses` `w` 
    ON `s`.`warehouse_id` = `w`.`id` 
    AND `w`.`deleted_at` IS NULL

-- Warehouse branch
LEFT JOIN `organization_branches` `wb` 
    ON `w`.`branch_id` = `wb`.`id` 
    AND `wb`.`deleted_at` IS NULL

-- Product branch
LEFT JOIN `organization_branches` `ob` 
    ON `p`.`branch_id` = `ob`.`id` 
    AND `ob`.`deleted_at` IS NULL

-- Branch manager
LEFT JOIN `users` `u` 
    ON `ob`.`manager_id` = `u`.`id`

-- Category
LEFT JOIN `categories` `c` 
    ON `p`.`category_id` = `c`.`id` 
    AND `c`.`deleted_at` IS NULL

-- Brand
LEFT JOIN `brands` `b` 
    ON `p`.`brand_id` = `b`.`id` 
    AND `b`.`deleted_at` IS NULL

-- Stock summary subquery
LEFT JOIN (
    SELECT 
        `s2`.`product_id` AS `product_id`,
        SUM(`s2`.`quantity`) AS `total_quantity`,
        COUNT(DISTINCT `s2`.`warehouse_id`) AS `warehouse_count`,
        MIN(`s2`.`quantity`) AS `min_quantity`,
        MAX(`s2`.`quantity`) AS `max_quantity`,
        AVG(`s2`.`quantity`) AS `avg_quantity`
    FROM `stocks` `s2`
    WHERE `s2`.`deleted_at` IS NULL
    GROUP BY `s2`.`product_id`
) `stock_summary` 
    ON `p`.`id` = `stock_summary`.`product_id`

-- Branch stock subquery
LEFT JOIN (
    SELECT 
        `s3`.`product_id` AS `product_id`,
        `w3`.`branch_id` AS `branch_id`,
        SUM(`s3`.`quantity`) AS `branch_total_quantity`,
        COUNT(DISTINCT `s3`.`warehouse_id`) AS `branch_warehouse_count`
    FROM `stocks` `s3`
    INNER JOIN `warehouses` `w3` 
        ON `s3`.`warehouse_id` = `w3`.`id` 
        AND `w3`.`deleted_at` IS NULL
    WHERE `s3`.`deleted_at` IS NULL
    GROUP BY `s3`.`product_id`, `w3`.`branch_id`
) `branch_stock` 
    ON `p`.`id` = `branch_stock`.`product_id` 
    AND `p`.`branch_id` = `branch_stock`.`branch_id`

-- Other warehouses subquery
LEFT JOIN (
    SELECT 
        `s4`.`product_id` AS `product_id`,
        `s4`.`warehouse_id` AS `current_warehouse_id`,
        GROUP_CONCAT(DISTINCT `w4`.`id` ORDER BY `w4`.`id` ASC SEPARATOR ',') AS `other_warehouse_ids`,
        GROUP_CONCAT(DISTINCT `w4`.`name` ORDER BY `w4`.`name` ASC SEPARATOR ' | ') AS `other_warehouse_names`,
        GROUP_CONCAT(DISTINCT CONCAT(`w4`.`name`, ':', `s4_other`.`quantity`) ORDER BY `w4`.`name` ASC SEPARATOR ' | ') AS `other_warehouse_quantities`,
        GROUP_CONCAT(DISTINCT `wb4`.`city` SEPARATOR ' | ') AS `other_warehouse_cities`
    FROM `stocks` `s4`
    INNER JOIN `stocks` `s4_other` 
        ON `s4`.`product_id` = `s4_other`.`product_id` 
        AND `s4`.`warehouse_id` <> `s4_other`.`warehouse_id` 
        AND `s4_other`.`deleted_at` IS NULL
    INNER JOIN `warehouses` `w4` 
        ON `s4_other`.`warehouse_id` = `w4`.`id` 
        AND `w4`.`deleted_at` IS NULL
    LEFT JOIN `organization_branches` `wb4` 
        ON `w4`.`branch_id` = `wb4`.`id` 
        AND `wb4`.`deleted_at` IS NULL
    WHERE `s4`.`deleted_at` IS NULL
    GROUP BY `s4`.`product_id`, `s4`.`warehouse_id`
) `other_warehouses` 
    ON `p`.`id` = `other_warehouses`.`product_id` 
    AND `s`.`warehouse_id` = `other_warehouses`.`current_warehouse_id`

-- Institutional works subquery (FIXED JSON FORMAT)
LEFT JOIN (
    SELECT 
        `ob2`.`id` AS `branch_id`,
        COUNT(DISTINCT `iw`.`id`) AS `work_count`,
        GROUP_CONCAT(DISTINCT `iw`.`id` ORDER BY `iw`.`id` ASC SEPARATOR ',') AS `work_ids`,
        GROUP_CONCAT(DISTINCT `iw`.`title` SEPARATOR ' | ') AS `work_titles`,
        GROUP_CONCAT(DISTINCT `iw`.`description` SEPARATOR ' | ') AS `work_descriptions`,
        GROUP_CONCAT(DISTINCT `iw`.`pricing_type` SEPARATOR ' | ') AS `work_pricing_types`,
        GROUP_CONCAT(DISTINCT `parent_iw`.`title` SEPARATOR ' | ') AS `parent_work_titles`,
        CONCAT('[', 
            GROUP_CONCAT(
                DISTINCT CONCAT(
                    '{"id":', `iw`.`id`, 
                    ',"name":"', REPLACE(COALESCE(`iw`.`title`, ''), '"', '\\"'), 
                    '","pricing_type":"', COALESCE(`iw`.`pricing_type`, ''), 
                    '"}'
                ) 
                ORDER BY `iw`.`id` ASC 
                SEPARATOR ','
            ), 
        ']') AS `institutional_works_collection`
    FROM `organization_branches` `ob2`
    INNER JOIN `branch_institutional_works` `biw` 
        ON `ob2`.`id` = `biw`.`organization_branch_id` 
        AND `biw`.`deleted_at` IS NULL
    INNER JOIN `institutional_works` `iw` 
        ON `biw`.`institutional_work_id` = `iw`.`id` 
        AND `iw`.`deleted_at` IS NULL 
        AND `iw`.`is_active` = 1
    LEFT JOIN `institutional_works` `parent_iw` 
        ON `iw`.`parent_id` = `parent_iw`.`id` 
        AND `parent_iw`.`deleted_at` IS NULL
    WHERE `ob2`.`deleted_at` IS NULL
    GROUP BY `ob2`.`id`
) `institutional_works` 
    ON `p`.`branch_id` = `institutional_works`.`branch_id`

-- Product branches subquery
LEFT JOIN (
    SELECT 
        `p2`.`sku` AS `sku`,
        COUNT(DISTINCT `p2`.`branch_id`) AS `total_branches`,
        GROUP_CONCAT(DISTINCT `p2`.`id` ORDER BY `p2`.`id` ASC SEPARATOR ',') AS `branch_ids`,
        GROUP_CONCAT(DISTINCT `ob2`.`name` ORDER BY `ob2`.`name` ASC SEPARATOR ' | ') AS `branch_names`,
        GROUP_CONCAT(DISTINCT `ob2`.`city` ORDER BY `ob2`.`city` ASC SEPARATOR ' | ') AS `branch_cities`,
        GROUP_CONCAT(DISTINCT `p2`.`sku` ORDER BY `p2`.`sku` ASC SEPARATOR ' | ') AS `branch_skus`
    FROM `products` `p2`
    LEFT JOIN `organization_branches` `ob2` 
        ON `p2`.`branch_id` = `ob2`.`id` 
        AND `ob2`.`deleted_at` IS NULL
    WHERE `p2`.`deleted_at` IS NULL
    GROUP BY `p2`.`sku`
) `product_branches` 
    ON `p`.`sku` = `product_branches`.`sku`

LEFT JOIN (
    SELECT 
        `p3`.`sku` AS `sku`,
        COUNT(DISTINCT `p3`.`id`) AS `variant_count`,
        GROUP_CONCAT(DISTINCT `p3`.`id` ORDER BY `p3`.`id` ASC SEPARATOR ',') AS `variant_ids`,
        GROUP_CONCAT(DISTINCT `p3`.`price` ORDER BY `p3`.`price` ASC SEPARATOR ',') AS `variant_prices`,
        GROUP_CONCAT(DISTINCT `p3`.`attributes` SEPARATOR ' | ') AS `variant_attributes`
    FROM `products` `p3`
    WHERE `p3`.`deleted_at` IS NULL
    GROUP BY `p3`.`sku`
) `variant_info` 
    ON `p`.`sku` = `variant_info`.`sku`

WHERE `s`.`deleted_at` IS NULL
ORDER BY `s`.`id` DESC;