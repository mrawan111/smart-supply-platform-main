<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("DROP VIEW IF EXISTS product_infos");
        
        DB::statement("
            CREATE VIEW product_infos AS
            SELECT 
                -- UNIQUE IDENTIFIERS
                s.id AS unique_row_id,
                p.id AS product_id,
                pc.id AS product_children_id,
                pc.organization_id,
                w.id AS warehouse_id,
                w.branch_id AS branch_id,
                
                -- ORGANIZATION DETAILS
                o.name AS organization_name,
                o.organization_number AS organization_number,
                o.status AS organization_status,
                
                -- PRODUCT DETAILS (from parent product)
                p.sku AS parent_sku,
                p.name AS parent_product_name,
                p.description AS parent_product_description,
                p.price AS parent_product_price,
                p.discount AS parent_product_discount,
                p.is_feature AS parent_is_feature,
                p.unit AS parent_product_unit,
                p.image AS parent_product_image,
                p.status AS parent_product_status,
                p.attributes AS parent_product_attributes,
                p.created_at AS parent_product_created_at,
                p.updated_at AS parent_product_updated_at,
                
                -- PRODUCT CHILDREN DETAILS (actual product variant)
                COALESCE(pc.sku, p.sku) AS sku,
                COALESCE(pc.name, p.name) AS product_name,
                COALESCE(pc.price, p.price) AS product_price,
                COALESCE(pc.discount, p.discount) AS discount,
                COALESCE(pc.is_feature, p.is_feature) AS is_feature,
                COALESCE(pc.unit, p.unit) AS product_unit,
                COALESCE(pc.image, p.image) AS product_image,
                COALESCE(pc.status, p.status) AS product_status,
                pc.created_at AS product_children_created_at,
                pc.updated_at AS product_children_updated_at,
                
                -- DISCOUNT CALCULATIONS (using children price/discount)
                CASE 
                    WHEN COALESCE(pc.discount, p.discount) > 0 THEN 1
                    ELSE 0
                END AS has_discount,
                
                CASE 
                    WHEN COALESCE(pc.discount, p.discount) > 0 
                    THEN ROUND(COALESCE(pc.price, p.price) / (1 - (COALESCE(pc.discount, p.discount) / 100)), 2)
                    ELSE NULL
                END AS product_price_before_discount,
                
                CASE 
                    WHEN COALESCE(pc.discount, p.discount) > 0 
                    THEN COALESCE(pc.discount, p.discount)
                    ELSE 0
                END AS discount_percentage,
                
                CASE 
                    WHEN COALESCE(pc.discount, p.discount) > 0 
                    THEN ROUND((COALESCE(pc.price, p.price) / (1 - (COALESCE(pc.discount, p.discount) / 100))) - COALESCE(pc.price, p.price), 2)
                    ELSE 0
                END AS discount_amount,
                
                -- CATEGORY
                p.category_id,
                c.name AS category_name,
                c.description AS category_description,
                
                -- BRAND
                p.brand_id,
                b.name AS brand_name,
                b.description AS brand_description,
                
                -- PRODUCT BRANCH DETAILS
                ob.name AS branch_name,
                ob.branche_number AS branche_number,
                ob.description AS branch_description,
                ob.city_id AS branch_city_id,
                ob.city AS branch_city,
                ob.state AS branch_state,
                ob.country AS branch_country,
                ob.address AS branch_address,
                ob.postal_code AS branch_postal_code,
                ob.latitude AS branch_latitude,
                ob.longitude AS branch_longitude,
                ob.phone AS branch_phone,
                ob.email AS branch_email,
                ob.contact_info AS branch_contact_info,
                ob.status AS branch_status,
                
                -- PRODUCT BRANCH MANAGER
                ob.manager_id AS branch_manager_id,
                u.name AS branch_manager_name,
                u.email AS branch_manager_email,
                
                -- WAREHOUSE DETAILS
                w.name AS warehouse_name,
                w.code AS warehouse_code,
                w.branch_id AS warehouse_branch_id,
                w.address AS warehouse_address,
                w.phone AS warehouse_phone,
                w.latitude AS warehouse_latitude,
                w.longitude AS warehouse_longitude,
                
                -- STOCK INFORMATION
                s.negotiation,
                s.quantity AS stock_quantity,
                s.min_threshold AS stock_min_threshold,
                s.updated_at AS stock_last_updated,
                
                CASE 
                    WHEN s.quantity = 0 THEN 'OUT_OF_STOCK'
                    WHEN s.quantity < s.min_threshold THEN 'LOW_STOCK'
                    ELSE 'IN_STOCK'
                END AS stock_status,
                
                CASE 
                    WHEN s.quantity = 0 THEN 1
                    ELSE 0
                END AS is_out_of_stock,
                
                CASE 
                    WHEN s.quantity < s.min_threshold AND s.quantity > 0 THEN 1
                    ELSE 0
                END AS is_low_stock,
                
                ROUND((s.quantity * 100.0 / NULLIF(s.min_threshold, 0)), 2) AS stock_percentage,
                
                -- WEEKLY COVERAGE INFORMATION
                COALESCE(branch_coverage.coverage_count, 0) AS branch_coverage_count,
                branch_coverage.coverage_days AS branch_coverage_days,
                branch_coverage.coverage_ids AS branch_coverage_ids,
                branch_coverage.coverage_addresses AS branch_coverage_addresses,
                branch_coverage.coverage_distances AS branch_coverage_distances,
                branch_coverage.coverage_times AS branch_coverage_times,
                branch_coverage.coverage_locations AS branch_coverage_locations,
                branch_coverage.coverage_collection AS branch_coverage_collection,
                
                -- STOCK SUMMARY - ALL WAREHOUSES (for this product_children)
                COALESCE(stock_summary.total_quantity, 0) AS product_total_stock_all_warehouses,
                COALESCE(stock_summary.warehouse_count, 0) AS product_warehouses_count,
                COALESCE(stock_summary.min_quantity, 0) AS product_lowest_warehouse_stock,
                COALESCE(stock_summary.max_quantity, 0) AS product_highest_warehouse_stock,
                ROUND(COALESCE(stock_summary.avg_quantity, 0), 2) AS product_average_warehouse_stock,
                
                -- STOCK SUMMARY - BRANCH WAREHOUSES (for this product_children)
                COALESCE(branch_stock.branch_total_quantity, 0) AS product_branch_total_stock,
                COALESCE(branch_stock.branch_warehouse_count, 0) AS product_branch_warehouses_count,
                
                -- OTHER WAREHOUSES (for this product_children)
                other_warehouses.other_warehouse_ids,
                other_warehouses.other_warehouse_names,
                other_warehouses.other_warehouse_quantities,
                other_warehouses.other_warehouse_cities,
                
                -- INSTITUTIONAL WORKS
                COALESCE(institutional_works.work_count, 0) AS institutional_works_count,
                institutional_works.work_ids AS institutional_work_ids,
                institutional_works.work_titles AS institutional_work_titles,
                institutional_works.work_descriptions AS institutional_work_descriptions,
                institutional_works.work_pricing_types AS institutional_work_pricing_types,
                institutional_works.parent_work_titles AS institutional_parent_work_titles,
                institutional_works.institutional_works_collection AS institutional_works_collection,
                
                -- FINANCIAL CALCULATIONS (using children price)
                ROUND(COALESCE(pc.price, p.price) * s.quantity, 2) AS warehouse_inventory_value,
                ROUND(COALESCE(pc.price, p.price) * COALESCE(stock_summary.total_quantity, 0), 2) AS product_total_inventory_value,
                ROUND(COALESCE(pc.price, p.price) * COALESCE(branch_stock.branch_total_quantity, 0), 2) AS product_branch_inventory_value,
                
                -- PARENT PRODUCT VARIANTS (all children of same parent)
                COALESCE(parent_variants.total_variants, 1) AS parent_product_variants_count,
                parent_variants.variant_ids AS parent_variant_ids,
                parent_variants.variant_skus AS parent_variant_skus,
                parent_variants.variant_names AS parent_variant_names,
                parent_variants.variant_prices AS parent_variant_prices,
                
                -- SAME PRODUCT CHILDREN IN OTHER BRANCHES
                COALESCE(product_branches.total_branches, 1) AS product_in_branches_count,
                product_branches.branch_ids AS product_branch_ids,
                product_branches.branch_names AS product_branch_names,
                product_branches.branch_cities AS product_branch_cities

            FROM stocks s

            INNER JOIN products p 
                ON s.product_id = p.id 
                AND p.deleted_at IS NULL
                AND p.status = 'active'

            LEFT JOIN product_childerns pc
                ON s.product_childern_id = pc.id
                AND pc.status = 'active'
        
            LEFT JOIN organizations o
                ON pc.organization_id = o.id
                AND o.deleted_at IS NULL

            INNER JOIN warehouses w 
                ON s.warehouse_id = w.id 
                AND w.deleted_at IS NULL

            LEFT JOIN organization_branches ob 
                ON w.branch_id = ob.id 
                AND ob.deleted_at IS NULL

            LEFT JOIN users u 
                ON ob.manager_id = u.id

            LEFT JOIN categories c 
                ON p.category_id = c.id 
                AND c.deleted_at IS NULL

            LEFT JOIN brands b 
                ON p.brand_id = b.id 
                AND b.deleted_at IS NULL

            -- WEEKLY COVERAGE BY BRANCH
            LEFT JOIN (
                SELECT 
                    wc.branch_id,
                    wc.organization_id,
                    COUNT(DISTINCT wc.id) AS coverage_count,
                    GROUP_CONCAT(DISTINCT wc.id ORDER BY wc.day_of_week, wc.coverage_from SEPARATOR ',') AS coverage_ids,
                    GROUP_CONCAT(DISTINCT 
                        CASE wc.day_of_week
                            WHEN 1 THEN 'Saturday'
                            WHEN 2 THEN 'Sunday'
                            WHEN 3 THEN 'Monday'
                            WHEN 4 THEN 'Tuesday'
                            WHEN 5 THEN 'Wednesday'
                            WHEN 6 THEN 'Thursday'
                            WHEN 7 THEN 'Friday'
                        END
                        ORDER BY wc.day_of_week 
                        SEPARATOR ' | '
                    ) AS coverage_days,
                    GROUP_CONCAT(DISTINCT wc.address ORDER BY wc.day_of_week SEPARATOR ' | ') AS coverage_addresses,
                    GROUP_CONCAT(DISTINCT CONCAT(wc.distance, ' km') ORDER BY wc.day_of_week SEPARATOR ' | ') AS coverage_distances,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT(
                            TIME_FORMAT(wc.coverage_from, '%H:%i'), 
                            ' - ', 
                            TIME_FORMAT(wc.coverage_to, '%H:%i')
                        ) 
                        ORDER BY wc.day_of_week 
                        SEPARATOR ' | '
                    ) AS coverage_times,
                    GROUP_CONCAT(DISTINCT 
                        CONCAT('Lat:', wc.latitude, ',Lng:', wc.longitude) 
                        ORDER BY wc.day_of_week 
                        SEPARATOR ' | '
                    ) AS coverage_locations,
                    CONCAT('[',
                        GROUP_CONCAT(
                            DISTINCT CONCAT(
                                '{\"id\":', wc.id,
                                ',\"day\":', wc.day_of_week,
                                ',\"day_name\":\"',
                                CASE wc.day_of_week
                                    WHEN 1 THEN 'Saturday'
                                    WHEN 2 THEN 'Sunday'
                                    WHEN 3 THEN 'Monday'
                                    WHEN 4 THEN 'Tuesday'
                                    WHEN 5 THEN 'Wednesday'
                                    WHEN 6 THEN 'Thursday'
                                    WHEN 7 THEN 'Friday'
                                END,
                                '\",\"from\":\"', TIME_FORMAT(wc.coverage_from, '%H:%i'),
                                '\",\"to\":\"', TIME_FORMAT(wc.coverage_to, '%H:%i'),
                                '\",\"latitude\":', wc.latitude,
                                ',\"longitude\":', wc.longitude,
                                ',\"address\":\"', IFNULL(REPLACE(wc.address, '\"', '\\\\\"'), ''),
                                '\",\"distance\":', IFNULL(wc.distance, 0),
                                ',\"is_active\":', wc.is_active,
                                '}'
                            )
                            ORDER BY wc.day_of_week, wc.coverage_from
                            SEPARATOR ','
                        ),
                    ']') AS coverage_collection
                FROM weekly_coverages wc
                WHERE wc.deleted_at IS NULL
                  AND wc.is_active = 1
                GROUP BY wc.branch_id, wc.organization_id
            ) branch_coverage
                ON w.branch_id = branch_coverage.branch_id
                AND pc.organization_id = branch_coverage.organization_id

            -- STOCK SUMMARY FOR THIS PRODUCT_CHILDREN
            LEFT JOIN (
                SELECT 
                    s2.product_childern_id,
                    SUM(s2.quantity) AS total_quantity,
                    COUNT(DISTINCT s2.warehouse_id) AS warehouse_count,
                    MIN(s2.quantity) AS min_quantity,
                    MAX(s2.quantity) AS max_quantity,
                    AVG(s2.quantity) AS avg_quantity
                FROM stocks s2
                WHERE s2.deleted_at IS NULL
                GROUP BY s2.product_childern_id
            ) stock_summary 
                ON pc.id = stock_summary.product_childern_id

            -- BRANCH STOCK FOR THIS PRODUCT_CHILDREN
            LEFT JOIN (
                SELECT 
                    s3.product_childern_id,
                    w3.branch_id,
                    SUM(s3.quantity) AS branch_total_quantity,
                    COUNT(DISTINCT s3.warehouse_id) AS branch_warehouse_count
                FROM stocks s3
                INNER JOIN warehouses w3 
                    ON s3.warehouse_id = w3.id 
                    AND w3.deleted_at IS NULL
                WHERE s3.deleted_at IS NULL
                GROUP BY s3.product_childern_id, w3.branch_id
            ) branch_stock 
                ON pc.id = branch_stock.product_childern_id 
                AND w.branch_id = branch_stock.branch_id

            -- OTHER WAREHOUSES FOR THIS PRODUCT_CHILDREN
            LEFT JOIN (
                SELECT 
                    s4.product_childern_id,
                    s4.warehouse_id AS current_warehouse_id,
                    GROUP_CONCAT(DISTINCT w4.id ORDER BY w4.id SEPARATOR ',') AS other_warehouse_ids,
                    GROUP_CONCAT(DISTINCT w4.name ORDER BY w4.name SEPARATOR ' | ') AS other_warehouse_names,
                    GROUP_CONCAT(DISTINCT CONCAT(w4.name, ':', s4_other.quantity) ORDER BY w4.name SEPARATOR ' | ') AS other_warehouse_quantities,
                    GROUP_CONCAT(DISTINCT wb4.city SEPARATOR ' | ') AS other_warehouse_cities
                FROM stocks s4
                INNER JOIN stocks s4_other 
                    ON s4.product_childern_id = s4_other.product_childern_id 
                    AND s4.warehouse_id != s4_other.warehouse_id
                    AND s4_other.deleted_at IS NULL
                INNER JOIN warehouses w4 
                    ON s4_other.warehouse_id = w4.id 
                    AND w4.deleted_at IS NULL
                LEFT JOIN organization_branches wb4 
                    ON w4.branch_id = wb4.id 
                    AND wb4.deleted_at IS NULL
                WHERE s4.deleted_at IS NULL
                GROUP BY s4.product_childern_id, s4.warehouse_id
            ) other_warehouses 
                ON pc.id = other_warehouses.product_childern_id 
                AND s.warehouse_id = other_warehouses.current_warehouse_id

            -- INSTITUTIONAL WORKS BY BRANCH
            LEFT JOIN (
                SELECT 
                    w5.branch_id,
                    COUNT(DISTINCT iw.id) AS work_count,
                    GROUP_CONCAT(DISTINCT iw.id ORDER BY iw.id SEPARATOR ',') AS work_ids,
                    GROUP_CONCAT(DISTINCT iw.title SEPARATOR ' | ') AS work_titles,
                    GROUP_CONCAT(DISTINCT iw.description SEPARATOR ' | ') AS work_descriptions,
                    GROUP_CONCAT(DISTINCT iw.pricing_type SEPARATOR ' | ') AS work_pricing_types,
                    GROUP_CONCAT(DISTINCT parent_iw.title SEPARATOR ' | ') AS parent_work_titles,
                    CONCAT('[',
                        GROUP_CONCAT(
                            DISTINCT CONCAT(
                                '{\"id\":', iw.id, 
                                ',\"name\":\"', REPLACE(iw.title, '\"', '\\\\\"'), '\"',
                                ',\"pricing_type\":\"', iw.pricing_type, '\"',
                                '}'
                            )
                            ORDER BY iw.id
                            SEPARATOR ','
                        ),
                    ']') AS institutional_works_collection
                FROM warehouses w5
                INNER JOIN organization_branches ob2
                    ON w5.branch_id = ob2.id
                    AND ob2.deleted_at IS NULL
                INNER JOIN branch_institutional_works biw 
                    ON ob2.id = biw.organization_branch_id 
                    AND biw.deleted_at IS NULL
                INNER JOIN institutional_works iw 
                    ON biw.institutional_work_id = iw.id 
                    AND iw.deleted_at IS NULL 
                    AND iw.is_active = 1
                LEFT JOIN institutional_works parent_iw 
                    ON iw.parent_id = parent_iw.id 
                    AND parent_iw.deleted_at IS NULL
                WHERE w5.deleted_at IS NULL
                GROUP BY w5.branch_id
            ) institutional_works 
                ON w.branch_id = institutional_works.branch_id

            -- ALL VARIANTS OF PARENT PRODUCT
            LEFT JOIN (
                SELECT 
                    pc2.product_id,
                    COUNT(DISTINCT pc2.id) AS total_variants,
                    GROUP_CONCAT(DISTINCT pc2.id ORDER BY pc2.id SEPARATOR ',') AS variant_ids,
                    GROUP_CONCAT(DISTINCT pc2.sku ORDER BY pc2.sku SEPARATOR ',') AS variant_skus,
                    GROUP_CONCAT(DISTINCT pc2.name SEPARATOR ' | ') AS variant_names,
                    GROUP_CONCAT(DISTINCT pc2.price ORDER BY pc2.price SEPARATOR ',') AS variant_prices
                FROM product_childerns pc2
                WHERE pc2.status = 'active'
                GROUP BY pc2.product_id
            ) parent_variants 
                ON p.id = parent_variants.product_id

            -- SAME PRODUCT_CHILDREN IN OTHER BRANCHES
            LEFT JOIN (
                SELECT 
                    s2.product_childern_id,
                    COUNT(DISTINCT w2.branch_id) AS total_branches,
                    GROUP_CONCAT(DISTINCT w2.branch_id ORDER BY w2.branch_id SEPARATOR ',') AS branch_ids,
                    GROUP_CONCAT(DISTINCT ob2.name ORDER BY ob2.name SEPARATOR ' | ') AS branch_names,
                    GROUP_CONCAT(DISTINCT ob2.city ORDER BY ob2.city SEPARATOR ' | ') AS branch_cities
                FROM stocks s2
                INNER JOIN warehouses w2 
                    ON s2.warehouse_id = w2.id 
                    AND w2.deleted_at IS NULL
                LEFT JOIN organization_branches ob2 
                    ON w2.branch_id = ob2.id 
                    AND ob2.deleted_at IS NULL
                WHERE s2.deleted_at IS NULL
                GROUP BY s2.product_childern_id
            ) product_branches 
                ON pc.id = product_branches.product_childern_id

            WHERE s.deleted_at IS NULL

            ORDER BY s.id DESC
        ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("DROP VIEW IF EXISTS product_infos");
    }
};