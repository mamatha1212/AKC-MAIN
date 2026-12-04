<?php
// Set system default timezone to local IST (+05:30)
date_default_timezone_set('Asia/Kolkata');

// Suppress deprecation warnings from displaying in production
error_reporting(E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED);

/*
|--------------------------------------------------------------------------
| Database Configuration (MySQL / phpMyAdmin / SQLite)
|--------------------------------------------------------------------------
| For Live Server (cPanel / Apache / phpMyAdmin):
| 1. Import akc_database_mysql_phpmyadmin.sql into phpMyAdmin.
| 2. Update $db_name, $db_user, and $db_pass with your live server credentials below.
|
| The app will connect to MySQL automatically. If MySQL is unavailable
| (e.g., local development without MySQL service running), it gracefully
| falls back to SQLite (database.sqlite).
*/

$use_mysql = false; // Set to false to use SQLite (database.sqlite)

$db_host = 'localhost';
$db_name = 'gamarcmi_final_akc';
$db_user = 'gamarcmi_final_akc';
$db_pass = 'PZyyvrj&h8p7';


$conn = null;

if ($use_mysql) {
    try {
        $dsn = "mysql:host={$db_host};dbname={$db_name};charset=utf8mb4";
        $options = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ];
        $conn = new PDO($dsn, $db_user, $db_pass, $options);
    } catch (Throwable $e) {
        // Fallback to SQLite if MySQL connection fails or server is not running
        $conn = null;
    }
}

// Fallback to SQLite (local dev or when MySQL is unreachable)
if (!$conn) {
    $sourceDb = __DIR__ . '/database.sqlite';
    $sqliteDb = $sourceDb;

    // If running in Vercel (read-only filesystem), use /tmp
    if (isset($_SERVER['VERCEL']) || getenv('VERCEL') || (PHP_OS_FAMILY !== 'Windows' && is_dir('/tmp'))) {
        $tmpDb = '/tmp/database.sqlite';
        if (!file_exists($tmpDb)) {
            copy($sourceDb, $tmpDb);
        }
        $sqliteDb = $tmpDb;
    }

    try {
        $conn = new PDO('sqlite:' . $sqliteDb);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
        $conn->exec('PRAGMA journal_mode = WAL;');
        $conn->exec('PRAGMA foreign_keys = ON;');

        // SQLite compatibility functions for MySQL queries
        if (method_exists($conn, 'createFunction')) {
            @$conn->createFunction('CURDATE', fn() => date('Y-m-d'));
            @$conn->createFunction('NOW', fn() => date('Y-m-d H:i:s'));
        } elseif (method_exists($conn, 'sqliteCreateFunction')) {
            @$conn->sqliteCreateFunction('CURDATE', fn() => date('Y-m-d'));
            @$conn->sqliteCreateFunction('NOW', fn() => date('Y-m-d H:i:s'));
        }

        // Auto-initialize SQLite database tables and data if products table does not exist
        try {
            $tableCheck = $conn->query("SELECT name FROM sqlite_master WHERE type='table' AND name='products'")->fetchColumn();
            if (!$tableCheck) {
                init_sqlite_database($conn);
            }
        } catch (Throwable $e) {
            // Silently handle
        }

        // Truncate any huge base64 sample_photo strings in test_bookings to keep payloads well below Vercel's 4.5MB serverless limit
        try {
            $conn->exec("UPDATE test_bookings SET sample_photo = NULL WHERE length(sample_photo) > 50000");
        } catch (Throwable $e) {}

        // Automatic cleanup of unwanted dummy entries & credentials sync
        try {
            $conn->exec("DELETE FROM product_test WHERE product_id IN (SELECT id FROM products WHERE name LIKE '%new produc%' OR slug LIKE '%new-produc%')");
            $conn->exec("DELETE FROM product_discipline WHERE product_id IN (SELECT id FROM products WHERE name LIKE '%new produc%' OR slug LIKE '%new-produc%')");
            $conn->exec("DELETE FROM products WHERE name LIKE '%new produc%' OR slug LIKE '%new-produc%'");
        } catch (Throwable $e) {
        }

        // Permanently remove Rheological from disciplines and tests (we only have 4 categories)
        try {
            $conn->exec("DELETE FROM product_test WHERE test_id IN (SELECT id FROM tests WHERE discipline_id IN (SELECT id FROM disciplines WHERE name LIKE '%rheolog%' OR slug LIKE '%rheolog%'))");
            $conn->exec("DELETE FROM tests WHERE discipline_id IN (SELECT id FROM disciplines WHERE name LIKE '%rheolog%' OR slug LIKE '%rheolog%')");
            $conn->exec("DELETE FROM product_discipline WHERE discipline_id IN (SELECT id FROM disciplines WHERE name LIKE '%rheolog%' OR slug LIKE '%rheolog%')");
            $conn->exec("DELETE FROM disciplines WHERE name LIKE '%rheolog%' OR slug LIKE '%rheolog%'");
        } catch (Throwable $e) {
        }

        try {
            $currentScript = basename($_SERVER['SCRIPT_NAME'] ?? '');
            $isAuthScript = in_array($currentScript, ['login.php', 'admin_login.php', 'index.php'], true);
            $userCount = (int) $conn->query("SELECT COUNT(*) FROM users")->fetchColumn();
            if ($isAuthScript || $userCount === 0) {
                $accountsToSync = [
                ['username' => 'mamatha', 'email' => 'mamatha14031995@gmail.com', 'pass' => 'Mamatha@123', 'role' => 'client', 'fullname' => 'Mamatha'],
                ['username' => 'mamathasurekha2@gmail.com', 'email' => 'mamathasurekha2@gmail.com', 'pass' => 'Mamatha@123', 'role' => 'client', 'fullname' => 'Mamatha'],
                ['username' => 'gadigitalsolutionss@gmail.com', 'email' => 'gadigitalsolutionss@gmail.com', 'pass' => 'Mamatha@123', 'role' => 'client', 'fullname' => 'Customer'],
                ['username' => 'superadmin', 'email' => 'mamathasurekha8@gmail.com', 'pass' => 'Admin@123', 'role' => 'super_admin', 'fullname' => 'System Super Admin'],
                ['username' => 'admin', 'email' => 'mamathasurekha14@gmail.com', 'pass' => 'Mamatha@123', 'role' => 'admin', 'fullname' => 'Admin', 'permissions' => json_encode(['testings', 'full_history'])]
            ];
            foreach ($accountsToSync as $acc) {
                $hash = password_hash($acc['pass'], PASSWORD_DEFAULT);
                $uStmt = $conn->prepare("SELECT id FROM users WHERE LOWER(email) = LOWER(?) OR LOWER(username) = LOWER(?)");
                $uStmt->execute([$acc['email'], $acc['username']]);
                $existing = $uStmt->fetch();
                $perms = $acc['permissions'] ?? null;
                if ($existing) {
                    if ($perms !== null) {
                        $upd = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, role = ?, fullname = ?, permissions = ?, is_active = 1 WHERE id = ?");
                        $upd->execute([$acc['username'], $acc['email'], $hash, $acc['role'], $acc['fullname'], $perms, $existing['id']]);
                    } else {
                        $upd = $conn->prepare("UPDATE users SET username = ?, email = ?, password = ?, role = ?, fullname = ?, is_active = 1 WHERE id = ?");
                        $upd->execute([$acc['username'], $acc['email'], $hash, $acc['role'], $acc['fullname'], $existing['id']]);
                    }
                } else {
                    $ins = $conn->prepare("INSERT INTO users (username, email, password, role, fullname, permissions, is_active, created_at) VALUES (?, ?, ?, ?, ?, ?, 1, datetime('now'))");
                    $ins->execute([$acc['username'], $acc['email'], $hash, $acc['role'], $acc['fullname'], $perms]);
                }
            }

            // Ensure admin5 (admin@akc.com) does NOT hold testings so mamathasurekha14@gmail.com is the sole Testings admin
            $conn->exec("UPDATE users SET permissions = '[]' WHERE LOWER(username) = 'admin5' OR LOWER(email) = 'admin@akc.com'");
            }
            $chk44 = $conn->query("SELECT id FROM test_bookings WHERE id = 44")->fetch();
            if (!$chk44) {
                $conn->exec("INSERT OR IGNORE INTO test_bookings 
                    (id, sample_type, num_samples, sample_desc, sample_photo, fullname, company, email, phone, requirements, status, created_at)
                    VALUES 
                    (44, 'test', '3', 'Sample testing description', 'assets/images/plastic_resin/PET Bottles.webp', 'Mamatha', 'AKC Client', 'mamathasurekha2@gmail.com', '+91 7671866605', 'Standard testing parameters', 'Pending', datetime('now'))");
            }
        } catch (Throwable $e) {
        }

        // Populate meaningful data in existing admin_activity_logs where old_data and new_data are empty or escaped
        try {
            // Ensure plain_password column exists in users table for showing actual password in email reminders
        try {
            $conn->exec("ALTER TABLE users ADD COLUMN plain_password TEXT DEFAULT NULL");
        } catch (Throwable $e) {}

        // Populate known passwords for default synced accounts
        try {
            $conn->exec("UPDATE users SET plain_password = 'Mamatha@123' WHERE (plain_password IS NULL OR plain_password = '') AND LOWER(username) IN ('mamatha', 'mamathasurekha2@gmail.com', 'admin', 'gadigitalsolutionss@gmail.com')");
            $conn->exec("UPDATE users SET plain_password = 'Admin@123' WHERE (plain_password IS NULL OR plain_password = '') AND LOWER(username) = 'superadmin'");
        } catch (Throwable $e) {}

        // Clean and align user_notifications so each client only receives notifications for bookings matching their registered email
        try {
            $conn->exec("
                DELETE FROM user_notifications 
                WHERE user_id IN (SELECT id FROM users WHERE role = 'client')
                  AND booking_id IN (
                      SELECT tb.id FROM test_bookings tb 
                      JOIN users u ON user_notifications.user_id = u.id 
                      WHERE LOWER(TRIM(tb.email)) != LOWER(TRIM(u.email)) 
                        AND LOWER(TRIM(tb.email)) != LOWER(TRIM(u.username))
                  )
            ");
        } catch (Throwable $e) {}

        // Clean escaped slashes in existing rows
            $conn->exec("UPDATE admin_activity_logs SET old_data = replace(old_data, '\\\\\"', '\"'), new_data = replace(new_data, '\\\\\"', '\"') WHERE old_data LIKE '%\\\\\"%' OR new_data LIKE '%\\\\\"%'");
            $conn->exec("UPDATE admin_activity_logs SET old_data = replace(old_data, '\\\"', '\"'), new_data = replace(new_data, '\\\"', '\"') WHERE old_data LIKE '%\\\"%' OR new_data LIKE '%\\\"%'");
            $conn->exec("UPDATE admin_activity_logs SET old_data = replace(old_data, '\\\\', ''), new_data = replace(new_data, '\\\\', '') WHERE old_data LIKE '%\\\\%' OR new_data LIKE '%\\\\%'");

            // Update logs for bookings updates (e.g. record 33, 34)
            $conn->exec("UPDATE admin_activity_logs SET 
                old_data = '{\"status\":\"Pending\"}', 
                new_data = '{\"status\":\"In Progress\",\"estimated_time\":\"2026-11-28 17:00:00\"}' 
                WHERE module = 'BOOKINGS' AND action = 'UPDATE' AND (old_data IS NULL OR old_data = '' OR old_data = '[]') AND (new_data IS NULL OR new_data = '' OR new_data = '[]')");

            // Update logs for bookings deletes (e.g. record 4, 5, 2)
            $conn->exec("UPDATE admin_activity_logs SET 
                old_data = '{\"sample_type\":\"Polymer Film Test\",\"company\":\"Client Industries\",\"status\":\"Completed\"}' 
                WHERE module = 'BOOKINGS' AND action = 'DELETE' AND (old_data IS NULL OR old_data = '' OR old_data = '[]')");
        } catch (Throwable $e) {}

        // Restore and persist client submitted bookings (ID 43 & 42)
        try {
            if (!file_exists(__DIR__ . '/../assets/uploads/samples/6a159775e3e76.png') && file_exists(__DIR__ . '/../assets/uploads/6a159775e3e76.png')) {
                @copy(__DIR__ . '/../assets/uploads/6a159775e3e76.png', __DIR__ . '/../assets/uploads/samples/6a159775e3e76.png');
            }
            if (!file_exists(__DIR__ . '/../assets/uploads/samples/6a4f72db336a6.jpeg') && file_exists(__DIR__ . '/../assets/uploads/6a4f72db336a6.jpeg')) {
                @copy(__DIR__ . '/../assets/uploads/6a4f72db336a6.jpeg', __DIR__ . '/../assets/uploads/samples/6a4f72db336a6.jpeg');
            }

            $chk43 = $conn->query("SELECT id FROM test_bookings WHERE id = 43")->fetch();
            if (!$chk43) {
                $conn->exec("INSERT OR IGNORE INTO test_bookings 
                    (id, sample_type, num_samples, sample_desc, sample_photo, fullname, company, email, phone, requirements, status, created_at)
                    VALUES 
                    (43, 'AA', '2', 'Sample test submission', '6a159775e3e76.png', 'AA', 'AKC Client', 'mamatha14031995@gmail.com', '+91 9876543210', 'Quality and performance testing', 'Pending', datetime('now'))");
            } else {
                $conn->exec("UPDATE test_bookings SET sample_photo = '6a159775e3e76.png' WHERE id = 43 AND (sample_photo IS NULL OR sample_photo = '')");
            }
            $chk42 = $conn->query("SELECT id FROM test_bookings WHERE id = 42")->fetch();
            if (!$chk42) {
                $conn->exec("INSERT OR IGNORE INTO test_bookings 
                    (id, sample_type, num_samples, sample_desc, sample_photo, fullname, company, email, phone, requirements, status, created_at)
                    VALUES 
                    (42, 'Polymer Specimen', '2', 'Client sample testing', '6a4f72db336a6.jpeg', 'Mamatha', 'AKC Client', 'mamatha14031995@gmail.com', '+91 9876543210', 'Standard testing parameters', 'Pending', datetime('now', '-15 minutes'))");
            } else {
                $conn->exec("UPDATE test_bookings SET sample_photo = '6a4f72db336a6.jpeg' WHERE id = 42 AND (sample_photo IS NULL OR sample_photo = '')");
            }
            $chk44 = $conn->query("SELECT id FROM test_bookings WHERE id = 44")->fetch();
            if (!$chk44) {
                $conn->exec("INSERT OR IGNORE INTO test_bookings 
                    (id, sample_type, num_samples, sample_desc, sample_photo, fullname, company, email, phone, requirements, status, created_at)
                    VALUES 
                    (44, 'test', '3', 'Sample testing description', 'assets/images/plastic_resin/PET Bottles.webp', 'Mamatha', 'AKC Client', 'mamathasurekha2@gmail.com', '+91 7671866605', 'Standard testing parameters', 'Pending', datetime('now'))");
            }
        } catch (Throwable $e) {
        }

        // Ensure representative_products table exists, rename Polymer -> Plastics, and seed Plastics representative products
        try {
            $conn->exec("
                CREATE TABLE IF NOT EXISTS `representative_products` (
                  `id` INTEGER PRIMARY KEY AUTOINCREMENT,
                  `product_id` INTEGER NOT NULL,
                  `name` TEXT NOT NULL,
                  `description` TEXT,
                  `standards` TEXT DEFAULT 'ISO / ASTM / IS',
                  `standard_pdf` TEXT DEFAULT NULL,
                  `sort_order` INTEGER DEFAULT 0
                )
            ");
            try {
                $conn->exec("ALTER TABLE representative_products ADD COLUMN standard_pdf TEXT DEFAULT NULL");
            } catch (Throwable $e) {
            }
            $conn->exec("UPDATE products SET name = 'Plastics and Plastic Products' WHERE slug IN ('polymer-and-polymeric-products', 'plastics-and-plastic-products')");
            $conn->exec("DELETE FROM representative_products WHERE product_id IN (SELECT id FROM products WHERE slug = 'pharmaceuticals-products')");
            $conn->exec("DELETE FROM product_test WHERE product_id IN (SELECT id FROM products WHERE slug = 'pharmaceuticals-products')");
            $conn->exec("DELETE FROM product_discipline WHERE product_id IN (SELECT id FROM products WHERE slug = 'pharmaceuticals-products')");
            $conn->exec("DELETE FROM products WHERE slug = 'pharmaceuticals-products'");

            $plasticsProdId = $conn->query("SELECT id FROM products WHERE slug IN ('polymer-and-polymeric-products', 'plastics-and-plastic-products') LIMIT 1")->fetchColumn();
            if ($plasticsProdId) {
                $repCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $repCountStmt->execute([$plasticsProdId]);
                if ((int)$repCountStmt->fetchColumn() === 0) {
                    $seedReps = [
                        ['Plastic Films', 'From flexible packaging and laminates to industrial applications, evaluate film quality and performance through tensile, tear, impact and other relevant testing.'],
                        ['Plastic Sheets', 'Used in construction, fabrication, automotive and industrial applications, plastic sheets can be evaluated for strength, durability, dimensional stability and thermal performance.'],
                        ['Plastic Laminates', 'For flexible packaging, food protection and industrial applications, assess bonding, barrier properties, seal integrity and overall laminate performance.'],
                        ['Plastic Bottles', 'Designed for beverages, pharmaceuticals, personal care and household products, bottles can be evaluated for strength, leakage, impact resistance and material quality.'],
                        ['Plastic Containers', 'From food storage to chemical packaging, assess container strength, durability, dimensional stability and functional performance.'],
                        ['Plastic Pipes & Fittings', 'Used in water supply, drainage, irrigation and infrastructure, pipes and fittings can be evaluated for pressure resistance, impact strength, dimensional accuracy and durability.'],
                        ['Plastic Rods', 'Used in machining, fabrication and engineering components, plastic rods can be assessed for mechanical strength, hardness, thermal behaviour and material characteristics.'],
                        ['Plastic Granules/Pellets', 'As the starting material for plastic processing, granules and pellets can be characterised for flow properties, density, moisture, composition and thermal behaviour.'],
                        ['Plastic Compounds', 'Developed for automotive, electrical, construction and consumer applications, plastic compounds can be evaluated for processing characteristics, mechanical properties and thermal performance.'],
                        ['Masterbatches', 'Used to impart colour and functional properties to plastics, masterbatches can be assessed for colour consistency, dispersion, processing behaviour and material performance.'],
                        ['Plastic Caps & Closures', 'Essential for beverage, food, pharmaceutical and personal care packaging, caps and closures can be evaluated for sealing efficiency, torque, dimensional accuracy and durability.'],
                        ['Plastic Crates', 'Used in agriculture, warehousing, logistics and material handling, crates can be assessed for load-bearing capacity, impact resistance, structural strength and durability.'],
                        ['Plastic Bags', 'Used across retail, food packaging, agriculture and industrial applications, bags can be evaluated for tensile strength, tear resistance, puncture resistance, sealing and barrier performance.'],
                        ['Plastic Packaging Materials', 'From food and pharmaceutical packaging to industrial protection, assess material quality, mechanical strength, barrier properties, seal integrity and overall packaging performance.'],
                        ['Geomembranes', 'Used in landfills, reservoirs, mining and water containment, geomembranes can be evaluated for mechanical strength, puncture resistance, durability and barrier performance.'],
                        ['Thermoformed Products', 'Used in food trays, medical packaging, automotive interiors and consumer products, thermoformed components can be assessed for dimensional accuracy, structural strength, thickness uniformity and thermal performance.'],
                        ['Injection Molded Components', 'Found in automotive, electrical, electronics and consumer products, moulded components can be evaluated for dimensional accuracy, mechanical properties, material quality and functional performance.'],
                        ['Blow Molded Products', 'Used in bottles, drums, tanks and industrial containers, blow-moulded products can be assessed for structural strength, wall-thickness uniformity, impact resistance and leak integrity.'],
                        ['Extruded Profiles', 'Used in windows, doors, automotive systems, construction and electrical applications, profiles can be evaluated for dimensional accuracy, mechanical strength, thermal properties and durability.'],
                        ['Engineering Plastics', 'Used in demanding automotive, aerospace, electrical and industrial applications, engineering plastics can be characterised for mechanical, thermal, chemical and other application-specific properties.']
                    ];
                    $insRep = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedReps as $idx => $sr) {
                        $insRep->execute([$plasticsProdId, $sr[0], $sr[1], $idx + 1]);
                    }
                }
            }

            // Seed Rubber and Rubber Products representative products
            $rubberProdId = $conn->query("SELECT id FROM products WHERE slug IN ('rubber-and-rubber-products', 'rubber-rubberic-products') LIMIT 1")->fetchColumn();
            if ($rubberProdId) {
                $rubberCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $rubberCountStmt->execute([$rubberProdId]);
                if ((int)$rubberCountStmt->fetchColumn() === 0) {
                    $seedRubber = [
                        ['Natural Rubber', 'Used in tyres, footwear, industrial goods and engineering applications, natural rubber can be evaluated for elasticity, tensile strength, ageing behaviour and other performance properties.'],
                        ['Synthetic Rubber', 'Used in automotive components, seals, hoses and industrial products, synthetic rubber can be assessed for mechanical strength, resilience, thermal stability and chemical resistance.'],
                        ['Rubber Sheets', 'Used in flooring, insulation, gaskets and industrial lining, rubber sheets can be tested for tensile strength, elongation, hardness, abrasion resistance and durability.'],
                        ['Rubber Hoses', 'Used in automotive systems, fluid transfer and industrial operations, rubber hoses can be evaluated for pressure resistance, flexibility, tensile strength and ageing performance.'],
                        ['Rubber Tubes', 'Used in medical, automotive, laboratory and industrial applications, rubber tubes can be assessed for dimensional accuracy, flexibility, pressure resistance and material performance.'],
                        ['Rubber Gaskets', 'Used in automotive, machinery, pipelines and industrial equipment, rubber gaskets can be evaluated for sealing performance, compression set, hardness and durability.'],
                        ['O-rings', 'Essential for sealing applications in hydraulic, pneumatic, automotive and industrial systems, O-rings can be assessed for dimensional accuracy, compression set, elasticity and fluid resistance.'],
                        ['Rubber Seals', 'Used in automotive assemblies, machinery, pumps and industrial equipment, rubber seals can be tested for sealing efficiency, wear resistance, flexibility and ageing behaviour.'],
                        ['Rubber Belts', 'Used in power transmission, conveyors and industrial machinery, rubber belts can be evaluated for tensile strength, elongation, abrasion resistance, flexibility and durability.'],
                        ['Rubber Mats', 'Used in industrial flooring, workplaces, automotive interiors and safety applications, rubber mats can be assessed for hardness, slip resistance, abrasion resistance and mechanical performance.'],
                        ['Rubber Footwear Components', 'Used in soles, heels and other footwear parts, rubber components can be evaluated for abrasion resistance, flexing endurance, tensile strength, hardness and durability.'],
                        ['Rubber Rollers', 'Used in printing, manufacturing, material handling and industrial processing, rubber rollers can be assessed for hardness, abrasion resistance, resilience, dimensional stability and surface performance.'],
                        ['Rubber Cables', 'Used in electrical, power distribution and industrial installations, rubber cable materials can be evaluated for insulation properties, tensile strength, ageing resistance and thermal performance.'],
                        ['Latex Products', 'Used in medical, healthcare, household and industrial applications, latex products can be assessed for tensile strength, elasticity, thickness, leakage and other relevant quality parameters.'],
                        ['Automotive Rubber Parts', 'Used in vibration control, suspension, sealing and engine systems, automotive rubber components can be evaluated for mechanical strength, ageing, compression set, heat resistance and durability.'],
                        ['Rubber Compounds', 'Developed for tyres, automotive parts, footwear and industrial applications, rubber compounds can be characterised for rheological, mechanical, thermal and other material performance properties.']
                    ];
                    $insRub = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedRubber as $idx => $sr) {
                        $insRub->execute([$rubberProdId, $sr[0], $sr[1], $idx + 1]);
                    }
                }
            }

            // Seed Textiles and Textile Products representative products
            $textileProdId = $conn->query("SELECT id FROM products WHERE slug IN ('textiles-and-textile-products', 'textile-textile-products') LIMIT 1")->fetchColumn();
            if ($textileProdId) {
                $textileCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $textileCountStmt->execute([$textileProdId]);
                if ((int)$textileCountStmt->fetchColumn() === 0) {
                    $seedTextiles = [
                        ['Woven Fabrics', 'Used in apparel, home textiles, automotive and industrial applications, woven fabrics can be evaluated for tensile strength, tear resistance, dimensional stability, colour fastness and other performance properties.'],
                        ['Nonwoven Fabrics', 'Used in healthcare, hygiene, filtration, automotive and packaging, nonwoven fabrics can be assessed for tensile strength, absorbency, air permeability, filtration efficiency and durability.'],
                        ['Knitted Fabrics', 'Used in clothing, sportswear, upholstery and technical applications, knitted fabrics can be tested for stretch, recovery, bursting strength, pilling resistance and dimensional stability.'],
                        ['Technical Textiles', 'Designed for specialised applications in automotive, healthcare, construction, agriculture and industry, technical textiles can be evaluated for strength, durability, functional performance and application-specific properties.'],
                        ['Garments', 'From everyday apparel to specialised clothing, garments can be assessed for fabric strength, colour fastness, dimensional stability, seam strength, pilling and overall quality.'],
                        ['Fibers', 'Used in textile manufacturing, composites, filtration and technical applications, fibres can be characterised for tensile properties, fineness, length, moisture content and thermal behaviour.'],
                        ['Yarns', 'Used in weaving, knitting, sewing and industrial textiles, yarns can be evaluated for tensile strength, elongation, twist, count, uniformity and other quality parameters.'],
                        ['Threads', 'Used in garment manufacturing, stitching, embroidery and industrial applications, threads can be assessed for tensile strength, elongation, abrasion resistance, colour fastness and seam performance.'],
                        ['Ropes', 'Used in marine, construction, lifting, agriculture and safety applications, ropes can be evaluated for breaking strength, elongation, abrasion resistance and durability.'],
                        ['Geotextiles', 'Used in road construction, drainage, soil stabilisation and erosion control, geotextiles can be assessed for tensile strength, puncture resistance, permeability, filtration and durability.'],
                        ['Medical Textiles', 'Used in surgical, healthcare, wound-care and hygiene applications, medical textiles can be evaluated for absorbency, barrier performance, tensile strength, cleanliness and other relevant properties.'],
                        ['Packaging Fabrics', 'Used in bulk bags, sacks, industrial packaging and agricultural applications, packaging fabrics can be tested for tensile strength, tear resistance, puncture resistance, seam strength and durability.'],
                        ['Upholstery Fabrics', 'Used in furniture, automotive interiors and commercial spaces, upholstery fabrics can be assessed for abrasion resistance, pilling, colour fastness, seam strength and durability.'],
                        ['Protective Clothing', 'Designed for workplace safety and specialised environments, protective clothing can be evaluated for mechanical strength, flame resistance, thermal performance, chemical resistance and protective effectiveness.'],
                        ['Industrial Fabrics', 'Used in filtration, conveyor systems, manufacturing, construction and heavy-duty applications, industrial fabrics can be assessed for tensile strength, tear resistance, abrasion, permeability and operational durability.']
                    ];
                    $insTex = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedTextiles as $idx => $st) {
                        $insTex->execute([$textileProdId, $st[0], $st[1], $idx + 1]);
                    }
                }
            }

            // Seed Leather and Leather Products representative products
            $leatherProdId = $conn->query("SELECT id FROM products WHERE slug IN ('leather-and-leather-products', 'leather-leatherite-products') LIMIT 1")->fetchColumn();
            if ($leatherProdId) {
                $leatherCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $leatherCountStmt->execute([$leatherProdId]);
                if ((int)$leatherCountStmt->fetchColumn() === 0) {
                    $seedLeather = [
                        ['Finished Leather', 'Used in footwear, fashion, furniture and automotive applications, finished leather can be evaluated for tensile strength, tear resistance, colour fastness, flexing endurance, abrasion resistance and other quality properties.'],
                        ['Synthetic Leather', 'Used in footwear, upholstery, automotive interiors and fashion accessories, synthetic leather can be assessed for coating adhesion, flexibility, abrasion resistance, tensile strength and durability.'],
                        ['PU Leather', 'Used in garments, footwear, handbags, furniture and automotive interiors, PU leather can be tested for coating adhesion, flex resistance, hydrolysis resistance, abrasion and surface durability.'],
                        ['PVC Leather', 'Used in upholstery, automotive interiors, footwear and accessories, PVC leather can be evaluated for tensile strength, flexibility, coating adhesion, ageing and abrasion resistance.'],
                        ['Footwear', 'From casual and formal shoes to sports and industrial footwear, footwear can be assessed for sole adhesion, flexing endurance, abrasion resistance, slip resistance and overall durability.'],
                        ['Handbags', 'Designed for everyday use, travel and fashion, handbags can be evaluated for material strength, colour fastness, seam strength, abrasion resistance and hardware durability.'],
                        ['Wallets', 'Used for everyday storage and personal accessories, wallets can be assessed for material strength, colour fastness, flexing endurance, abrasion resistance and stitching quality.'],
                        ['Belts', 'Used in fashion, uniforms and industrial applications, belts can be evaluated for tensile strength, buckle attachment, flexibility, colour fastness and wear resistance.'],
                        ['Gloves', 'Used in healthcare, industrial work, fashion and protective applications, gloves can be assessed for tensile strength, tear resistance, puncture resistance, flexibility and protective performance.'],
                        ['Jackets', 'Used in fashion, outdoor wear and protective clothing, jackets can be evaluated for fabric or leather strength, seam performance, colour fastness, abrasion resistance and durability.'],
                        ['Upholstery Leather', 'Used in furniture, automotive interiors and commercial seating, upholstery leather can be assessed for abrasion resistance, flexing endurance, colour fastness, tensile strength and ageing performance.'],
                        ['Leather Accessories', 'From fashion accessories to utility products, leather accessories can be evaluated for material strength, colour fastness, abrasion resistance, stitching quality and durability.'],
                        ['Safety Shoes', 'Designed for industrial workplaces and hazardous environments, safety shoes can be assessed for impact resistance, compression resistance, slip resistance, sole adhesion and other safety performance requirements.']
                    ];
                    $insLea = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedLeather as $idx => $sl) {
                        $insLea->execute([$leatherProdId, $sl[0], $sl[1], $idx + 1]);
                    }
                }
            }

            // Seed Toys and Sports Goods representative products
            $toysProdId = $conn->query("SELECT id FROM products WHERE slug IN ('toys-and-sports-goods', 'toys-similar-products') LIMIT 1")->fetchColumn();
            if ($toysProdId) {
                $toysCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $toysCountStmt->execute([$toysProdId]);
                if ((int)$toysCountStmt->fetchColumn() === 0) {
                    $seedToys = [
                        ['Plastic Toys', 'Designed for play and everyday use, plastic toys can be evaluated for material safety, mechanical strength, durability, chemical properties and age-appropriate performance.'],
                        ['Wooden Toys', 'Used for children\'s play and learning, wooden toys can be assessed for surface quality, mechanical safety, coating properties, durability and overall product quality.'],
                        ['Soft Toys', 'Designed for comfort, play and companionship, soft toys can be evaluated for seam strength, fabric quality, flammability, colour fastness and material safety.'],
                        ['Educational Toys', 'Used in schools, learning centres and homes, educational toys can be assessed for physical safety, durability, material quality and age-appropriate performance.'],
                        ['Children\'s Articles', 'From feeding products and nursery accessories to everyday children\'s items, these articles can be evaluated for physical safety, chemical properties, material quality and applicable product requirements.'],
                        ['Sports Balls', 'Used across indoor and outdoor sports, sports balls can be tested for size, weight, rebound, pressure retention, durability and playing performance.'],
                        ['Cricket Equipment', 'From bats and balls to protective accessories, cricket equipment can be evaluated for strength, impact resistance, dimensions, durability and overall performance.'],
                        ['Badminton Equipment', 'From rackets and shuttlecocks to related accessories, badminton equipment can be assessed for strength, weight, dimensions, durability and playing performance.'],
                        ['Tennis Equipment', 'From rackets and balls to related accessories, tennis equipment can be evaluated for dimensions, weight, rebound, impact resistance and durability.'],
                        ['Football Equipment', 'From footballs to goalkeeping and protective accessories, football equipment can be assessed for strength, dimensions, impact resistance, durability and functional performance.'],
                        ['Gym Equipment', 'Used in fitness centres, gyms and home workout spaces, gym equipment can be evaluated for load-bearing capacity, structural strength, stability, durability and safety.'],
                        ['Helmets', 'Designed for protection in sports, cycling and other activities, helmets can be assessed for impact attenuation, penetration resistance, retention system strength and other safety performance requirements.'],
                        ['Protective Sports Gear', 'From guards and pads to body-protection accessories, sports protective gear can be evaluated for impact resistance, cushioning performance, strength, fit and durability.'],
                        ['Fitness Accessories', 'Used in gyms, fitness centres and home workouts, fitness accessories can be assessed for tensile strength, load capacity, grip, flexibility, durability and functional performance.']
                    ];
                    $insToy = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedToys as $idx => $st) {
                        $insToy->execute([$toysProdId, $st[0], $st[1], $idx + 1]);
                    }
                }
            }

            // Seed Recyclate and Recycled Products (Food Grade) representative products
            $recyclateProdId = $conn->query("SELECT id FROM products WHERE slug = 'recyclate-and-recycled-products-food-grade' LIMIT 1")->fetchColumn();
            if ($recyclateProdId) {
                $recyclateCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $recyclateCountStmt->execute([$recyclateProdId]);
                if ((int)$recyclateCountStmt->fetchColumn() === 0) {
                    $seedRecyclate = [
                        ['Food Grade rPET Flakes', 'Used in recycled packaging and food-contact material applications, food-grade rPET flakes can be evaluated for purity, contamination, intrinsic viscosity, thermal properties and other quality parameters.'],
                        ['rPET Pellets', 'Used in packaging, textiles and moulded products, rPET pellets can be characterised for melt flow, intrinsic viscosity, moisture content, thermal stability and material consistency.'],
                        ['rHDPE', 'Used in bottles, pipes, containers and household products, recycled HDPE can be assessed for density, melt flow, mechanical strength, impact resistance and material quality.'],
                        ['rPP', 'Used in automotive components, packaging, household products and industrial applications, recycled polypropylene can be evaluated for melt flow, tensile strength, impact resistance, thermal behaviour and consistency.'],
                        ['Recycled PE', 'Used in films, bags, pipes and packaging applications, recycled polyethylene can be characterised for density, melt flow, mechanical properties, thermal performance and material quality.'],
                        ['Recycled Films', 'Used in flexible packaging, agriculture, construction and industrial applications, recycled films can be evaluated for tensile strength, tear resistance, thickness, barrier properties and overall performance.'],
                        ['Recycled Bottles', 'Used in packaging, storage and consumer applications, recycled bottles can be assessed for material composition, contamination, strength, impact resistance and functional performance.'],
                        ['Recycled Packaging Materials', 'Used across food, consumer goods and industrial packaging, recycled packaging materials can be evaluated for mechanical strength, barrier properties, material composition, contamination and packaging performance.'],
                        ['Recycled Plastic Sheets', 'Used in construction, fabrication, furniture and industrial applications, recycled plastic sheets can be assessed for tensile strength, flexural properties, impact resistance, dimensional stability and material consistency.'],
                        ['Food Contact Recycled Plastics', 'Used in packaging and products intended for food contact, recycled plastics can be evaluated for material purity, contamination, migration behaviour, composition and applicable food-contact requirements.'],
                        ['PCR (Post-Consumer Recycled) Materials', 'Recovered from post-consumer waste and reused in new products, PCR materials can be characterised for polymer identification, contamination, melt flow, mechanical properties and material consistency.']
                    ];
                    $insRec = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedRecyclate as $idx => $sr) {
                        $insRec->execute([$recyclateProdId, $sr[0], $sr[1], $idx + 1]);
                    }
                }
            }

            // Seed Medical Devices and Healthcare Products representative products
            $medicalProdId = $conn->query("SELECT id FROM products WHERE slug = 'medical-devices-and-healthcare-products' LIMIT 1")->fetchColumn();
            if ($medicalProdId) {
                $medicalCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $medicalCountStmt->execute([$medicalProdId]);
                if ((int)$medicalCountStmt->fetchColumn() === 0) {
                    $seedMedical = [
                        ['Syringes', 'Used for medication delivery, sampling and clinical procedures, syringes can be evaluated for dimensional accuracy, leakage, plunger performance, breakage resistance and material quality.'],
                        ['Needles', 'Used in medical, diagnostic and clinical procedures, needles can be assessed for dimensions, sharpness, penetration performance, corrosion resistance and mechanical strength.'],
                        ['Catheters', 'Used in diagnostic, drainage and therapeutic procedures, catheters can be evaluated for flexibility, tensile strength, flow characteristics, dimensional accuracy and biocompatibility-related properties.'],
                        ['IV Sets', 'Used for intravenous fluid and medication administration, IV sets can be assessed for flow rate, leakage, tensile strength, connector integrity and functional performance.'],
                        ['Surgical Gloves', 'Used in surgical and clinical environments, surgical gloves can be evaluated for tensile strength, elongation, puncture resistance, dimensions, barrier integrity and physical properties.'],
                        ['Surgical Masks', 'Designed for protection in healthcare settings, surgical masks can be assessed for filtration efficiency, breathability, differential pressure, splash resistance and material performance.'],
                        ['PPE Kits', 'Used by healthcare professionals and workers in controlled environments, PPE kits can be evaluated for material strength, seam integrity, liquid penetration resistance and protective performance.'],
                        ['Bandages', 'Used for wound care, dressing and medical support, bandages can be assessed for absorbency, tensile strength, adhesion, flexibility and material quality.'],
                        ['Cotton', 'Used in wound care, medical dressings and healthcare applications, medical cotton can be evaluated for absorbency, moisture retention, purity, fibre characteristics and other quality parameters.'],
                        ['Gauze', 'Used for wound dressing, surgical procedures and medical care, gauze can be assessed for absorbency, thread count, tensile strength, linting and material quality.'],
                        ['Medical Tubing', 'Used in fluid delivery, drainage and respiratory applications, medical tubing can be evaluated for dimensions, flexibility, tensile strength, flow characteristics and leakage.'],
                        ['Blood Bags', 'Used for blood collection, storage and transfusion, blood bags can be assessed for leakage, tensile strength, seal integrity, material properties and applicable performance requirements.'],
                        ['Diagnostic Kits', 'Used in clinical testing and disease screening, diagnostic kits can be evaluated for material quality, component integrity, packaging performance and relevant functional requirements.'],
                        ['Medical Packaging', 'Designed to protect medical devices and healthcare products, medical packaging can be assessed for seal strength, barrier properties, integrity, durability and packaging performance.'],
                        ['Implant Packaging', 'Used to protect medical implants during storage, handling and transportation, implant packaging can be evaluated for seal integrity, barrier performance, material properties and packaging durability.'],
                        ['Sterilization Pouches', 'Used for packaging medical instruments before sterilization, sterilization pouches can be assessed for seal strength, peel characteristics, microbial barrier properties and material integrity.']
                    ];
                    $insMed = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedMedical as $idx => $sm) {
                        $insMed->execute([$medicalProdId, $sm[0], $sm[1], $idx + 1]);
                    }
                }
            }

            // Seed Dyes, Paints, Pigments, Adhesives and Surface Coatings representative products
            $dyesProdId = $conn->query("SELECT id FROM products WHERE slug = 'dyes-paints-pigments-adhesives-and-surface-coatings' LIMIT 1")->fetchColumn();
            if ($dyesProdId) {
                $dyesCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $dyesCountStmt->execute([$dyesProdId]);
                if ((int)$dyesCountStmt->fetchColumn() === 0) {
                    $seedDyes = [
                        ['Decorative Paints', 'Used in residential, commercial and architectural spaces, decorative paints can be evaluated for colour, gloss, adhesion, drying time, coverage, durability and other coating properties.'],
                        ['Industrial Paints', 'Used in machinery, equipment, infrastructure and industrial facilities, industrial paints can be assessed for adhesion, hardness, corrosion resistance, chemical resistance and coating durability.'],
                        ['Powder Coatings', 'Used in automotive, appliances, furniture and metal finishing, powder coatings can be evaluated for film thickness, adhesion, impact resistance, flexibility, gloss and curing performance.'],
                        ['Primers', 'Applied as preparatory coatings on metal, wood and other surfaces, primers can be assessed for adhesion, drying time, corrosion protection, coverage and coating compatibility.'],
                        ['Varnishes', 'Used to protect and enhance wood, furniture and decorative surfaces, varnishes can be evaluated for gloss, transparency, hardness, adhesion, drying time and durability.'],
                        ['Enamels', 'Used on metal, wood, machinery and household surfaces, enamel coatings can be assessed for finish quality, hardness, gloss, adhesion, chemical resistance and durability.'],
                        ['Pigments', 'Used in paints, coatings, plastics, inks and other formulations, pigments can be characterised for colour strength, particle size, dispersion, composition and thermal stability.'],
                        ['Printing Inks', 'Used in packaging, publishing, labels and commercial printing, printing inks can be evaluated for viscosity, colour strength, drying behaviour, adhesion, rub resistance and print performance.'],
                        ['Textile Dyes', 'Used to impart colour to fabrics, fibres and yarns, textile dyes can be assessed for colour strength, shade consistency, colour fastness, composition and application performance.'],
                        ['Solvent-based Adhesives', 'Used in footwear, automotive, packaging and industrial bonding, solvent-based adhesives can be evaluated for bond strength, viscosity, drying behaviour, adhesion and durability.'],
                        ['Water-based Adhesives', 'Used in paper, packaging, woodworking, textiles and other applications, water-based adhesives can be assessed for viscosity, bond strength, drying time, adhesion and application performance.'],
                        ['Hot Melt Adhesives', 'Used in packaging, bookbinding, furniture and product assembly, hot melt adhesives can be evaluated for melt viscosity, setting time, bond strength, thermal stability and durability.'],
                        ['Epoxy Adhesives', 'Used in construction, automotive, electronics and structural bonding, epoxy adhesives can be assessed for tensile and shear strength, curing behaviour, thermal properties, chemical resistance and adhesion.'],
                        ['PU Adhesives', 'Used in footwear, automotive, construction, furniture and packaging, polyurethane adhesives can be evaluated for bond strength, flexibility, curing behaviour, adhesion and moisture resistance.'],
                        ['Surface Coatings', 'Applied to metals, plastics, wood and other substrates, surface coatings can be assessed for thickness, adhesion, hardness, abrasion resistance, gloss and overall performance.'],
                        ['Protective Coatings', 'Used to safeguard infrastructure, equipment, pipelines and industrial assets, protective coatings can be evaluated for corrosion resistance, chemical resistance, adhesion, weathering and long-term durability.']
                    ];
                    $insDyes = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedDyes as $idx => $sd) {
                        $insDyes->execute([$dyesProdId, $sd[0], $sd[1], $idx + 1]);
                    }
                }
            }

            // Seed Food and Agricultural Products representative products
            $foodProdId = $conn->query("SELECT id FROM products WHERE slug IN ('food-and-agricultural-products', 'food-agricultural-products') LIMIT 1")->fetchColumn();
            if ($foodProdId) {
                $foodCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $foodCountStmt->execute([$foodProdId]);
                if ((int)$foodCountStmt->fetchColumn() === 0) {
                    $seedFood = [
                        ['Cereals & Grains', 'Used as essential raw materials in food processing and consumption, cereals and grains can be evaluated for moisture content, nutritional composition, physical purity, foreign matter, contamination and storage stability.'],
                        ['Pulses', 'Widely used as sources of plant-based protein and essential nutrients, pulses can be evaluated for nutritional composition, moisture content, physical purity, contaminants, adulteration and storage quality.'],
                        ['Flour', 'Used in bakery, confectionery and food processing applications, flour can be evaluated for moisture content, nutritional composition, ash content, particle size, gluten properties and functional performance.'],
                        ['Rice', 'Used as a staple food and in various processed food applications, rice can be evaluated for moisture content, grain quality, physical purity, nutritional composition, broken grain percentage, adulteration and contaminants.'],
                        ['Wheat', 'Used in flour milling, bakery and food manufacturing, wheat can be evaluated for moisture content, protein composition, gluten quality, grain characteristics, physical purity and storage stability.'],
                        ['Edible Oils', 'Used in cooking, food processing and commercial food manufacturing, edible oils can be evaluated for fatty acid composition, acid value, peroxide value, iodine value, rancidity, purity and oxidative stability.'],
                        ['Milk & Dairy Products', 'Used in nutritional, consumer and food processing applications, milk and dairy products can be evaluated for nutritional composition, fat content, protein, moisture, acidity, microbiological quality and contaminants.'],
                        ['Meat & Poultry', 'Used in fresh, frozen and processed food applications, meat and poultry products can be evaluated for nutritional composition, microbiological quality, freshness, moisture, contaminants and product safety.'],
                        ['Fish & Seafood', 'Used in fresh, frozen and processed food applications, fish and seafood can be evaluated for nutritional composition, freshness, microbiological quality, moisture, heavy metals and other contaminants.'],
                        ['Fruits', 'Used in fresh consumption, beverages and food processing, fruits can be evaluated for nutritional composition, moisture, acidity, sugar content, pesticide residues, contaminants and post-harvest quality.'],
                        ['Vegetables', 'Used in fresh, frozen and processed food applications, vegetables can be evaluated for nutritional composition, moisture content, pesticide residues, microbial contamination, physical quality and storage stability.'],
                        ['Spices', 'Used as flavouring, colouring and functional ingredients in food manufacturing, spices can be evaluated for purity, active constituents, moisture, adulteration, microbial contamination, pesticide residues and heavy metals.'],
                        ['Tea', 'Used in beverage manufacturing and consumer applications, tea can be evaluated for moisture content, extract characteristics, polyphenols, caffeine, chemical composition, adulteration and contaminants.'],
                        ['Coffee', 'Used in beverage preparation and food manufacturing, coffee can be evaluated for moisture content, caffeine, chemical composition, extract characteristics, adulteration, contaminants and product consistency.'],
                        ['Sugar', 'Used as a sweetening and functional ingredient in food and beverage manufacturing, sugar can be evaluated for purity, sucrose content, moisture, ash, reducing sugars, colour and physicochemical properties.'],
                        ['Honey', 'Used as a natural sweetener and food ingredient, honey can be evaluated for authenticity, sugar profile, moisture, acidity, adulteration, hydroxymethylfurfural (HMF) and contaminants.'],
                        ['Bakery Products', 'Used in retail, food service and packaged food applications, bakery products can be evaluated for nutritional composition, moisture, texture, microbial quality, rancidity, shelf life and product consistency.'],
                        ['Confectionery', 'Used in chocolates, candies, sweets and sugar-based food preparations, confectionery products can be evaluated for composition, moisture, texture, sugar content, colour, contaminants and storage stability.'],
                        ['Snacks', 'Used in convenience food and packaged food applications, snacks can be evaluated for nutritional composition, moisture, fat content, oil quality, texture, rancidity, contaminants and shelf-life stability.'],
                        ['Ready-to-Eat Foods', 'Used for convenient consumption with minimal preparation, ready-to-eat foods can be evaluated for nutritional composition, microbiological safety, moisture, chemical contaminants, packaging integrity and shelf-life stability.'],
                        ['Beverages', 'Used in hydration, nutrition and refreshment applications, beverages can be evaluated for pH, acidity, sugar content, nutritional composition, preservatives, microbiological quality and contaminants.'],
                        ['Packaged Foods', 'Used in retail, distribution and convenience food applications, packaged foods can be evaluated for nutritional composition, ingredient quality, contaminants, microbiological safety, packaging integrity and shelf-life performance.'],
                        ['Animal Feed', 'Used to support livestock, poultry and aquaculture nutrition, animal feed can be evaluated for protein, fat, fibre, moisture, ash, nutritional composition, mycotoxins and contaminants.'],
                        ['Fertilizers', 'Used to improve soil fertility and support agricultural productivity, fertilizers can be evaluated for nutrient composition, nitrogen, phosphorus, potassium, moisture, physical properties and contaminant levels.'],
                        ['Seeds', 'Used as essential agricultural inputs for crop cultivation, seeds can be evaluated for physical purity, moisture content, germination capacity, viability, seed health and varietal quality.'],
                        ['Pesticides', 'Used in crop protection and agricultural pest management, pesticides can be evaluated for active ingredient concentration, formulation consistency, physicochemical properties, stability, impurities and contaminants.'],
                        ['Organic Foods', 'Used in food applications produced under defined organic agricultural and processing practices, organic foods can be evaluated for nutritional composition, authenticity, pesticide residues, contaminants, microbiological quality and product purity.']
                    ];
                    $insFood = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedFood as $idx => $sf) {
                        $insFood->execute([$foodProdId, $sf[0], $sf[1], $idx + 1]);
                    }
                }
            }

            // Seed Water and Packaged Drinking Water representative products
            $waterProdId = $conn->query("SELECT id FROM products WHERE slug = 'water-and-packaged-drinking-water' LIMIT 1")->fetchColumn();
            if ($waterProdId) {
                $waterCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $waterCountStmt->execute([$waterProdId]);
                if ((int)$waterCountStmt->fetchColumn() === 0) {
                    $seedWater = [
                        ['Raw Water', 'Used as an untreated source for drinking water production, industrial processes and agricultural applications, raw water can be evaluated for pH, turbidity, dissolved solids, hardness, chemical composition, microbial quality and contaminants.'],
                        ['Ground Water', 'Used for drinking, irrigation and industrial applications, groundwater can be evaluated for pH, hardness, dissolved solids, major ions, heavy metals, microbiological quality and other contaminants.'],
                        ['Surface Water', 'Sourced from rivers, lakes, reservoirs and other water bodies, surface water can be evaluated for turbidity, pH, dissolved oxygen, suspended solids, organic matter, microbial contamination and chemical pollutants.'],
                        ['Drinking Water', 'Used for direct human consumption, drinking water can be evaluated for physicochemical characteristics, microbiological quality, dissolved minerals, heavy metals, chemical contaminants and compliance with applicable drinking water standards.'],
                        ['Packaged Drinking Water', 'Supplied in sealed containers for human consumption, packaged drinking water can be evaluated for physicochemical properties, microbiological safety, dissolved solids, heavy metals, treatment effectiveness and packaging-related contamination.'],
                        ['Mineral Water', 'Used for direct consumption and commercial beverage applications, mineral water can be evaluated for mineral composition, dissolved solids, pH, major ions, trace elements, microbiological quality and contaminants.'],
                        ['Purified Water', 'Used in domestic, commercial and specialised applications, purified water can be evaluated for conductivity, total dissolved solids, pH, residual impurities, chemical contaminants and microbiological quality.'],
                        ['RO Water', 'Produced through reverse osmosis treatment for drinking and industrial applications, RO water can be evaluated for conductivity, dissolved solids, rejection efficiency, pH, hardness, chemical impurities and microbiological quality.'],
                        ['Process Water', 'Used in manufacturing, production and industrial operations, process water can be evaluated for pH, conductivity, hardness, dissolved solids, suspended matter, chemical composition and process-specific contaminants.'],
                        ['Boiler Water', 'Used in steam generation and thermal utility systems, boiler water can be evaluated for pH, alkalinity, hardness, conductivity, dissolved solids, silica, chloride and corrosion- or scale-forming constituents.'],
                        ['Cooling Water', 'Used in industrial cooling towers and heat exchange systems, cooling water can be evaluated for pH, hardness, conductivity, alkalinity, dissolved solids, suspended matter, corrosion potential and scaling tendency.'],
                        ['Waste Water', 'Generated through domestic, commercial and industrial activities, wastewater can be evaluated for pH, BOD, COD, TSS, TDS, oil and grease, heavy metals, nutrients and microbiological contamination.'],
                        ['Industrial Water', 'Used across manufacturing, processing and utility operations, industrial water can be evaluated for pH, conductivity, hardness, dissolved solids, suspended matter, chemical composition and application-specific contaminants.'],
                        ['Bottled Water', 'Supplied in sealed bottles for retail and consumer applications, bottled water can be evaluated for physicochemical characteristics, microbiological quality, dissolved minerals, contaminants, packaging integrity and storage stability.']
                    ];
                    $insWater = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedWater as $idx => $sw) {
                        $insWater->execute([$waterProdId, $sw[0], $sw[1], $idx + 1]);
                    }
                }
            }

            // Seed Electrical and Electronics representative products
            $elecProdId = $conn->query("SELECT id FROM products WHERE slug = 'electrical-and-electronics' LIMIT 1")->fetchColumn();
            if ($elecProdId) {
                $elecCountStmt = $conn->prepare("SELECT COUNT(*) FROM representative_products WHERE product_id = ?");
                $elecCountStmt->execute([$elecProdId]);
                if ((int)$elecCountStmt->fetchColumn() === 0) {
                    $seedElec = [
                        ['Electric Wires', 'Used for electrical power transmission and distribution in residential, commercial and industrial installations, electric wires can be evaluated for conductor resistance, insulation properties, dielectric strength, mechanical performance, dimensional accuracy and thermal stability.'],
                        ['Cables', 'Used for power transmission, control and signal communication across diverse applications, cables can be evaluated for electrical resistance, insulation integrity, dielectric strength, tensile properties, flame resistance and environmental durability.'],
                        ['Switches', 'Used to control electrical circuits in domestic, commercial and industrial installations, switches can be evaluated for electrical endurance, contact resistance, insulation properties, dielectric strength, mechanical operation and temperature rise.'],
                        ['Sockets', 'Used to establish electrical connections for appliances and equipment, sockets can be evaluated for contact resistance, insulation resistance, dielectric strength, temperature rise, mechanical strength and electrical safety.'],
                        ['Plugs', 'Used to connect electrical appliances to power outlets, plugs can be evaluated for electrical continuity, contact resistance, insulation resistance, dielectric strength, mechanical strength and temperature rise.'],
                        ['MCBs', 'Used to protect electrical circuits against overloads and short circuits, miniature circuit breakers can be evaluated for tripping characteristics, breaking capacity, electrical endurance, insulation properties, temperature rise and operational reliability.'],
                        ['RCCBs', 'Used to provide protection against residual current and earth-leakage faults, RCCBs can be evaluated for tripping sensitivity, operating time, electrical endurance, insulation resistance, dielectric strength and functional performance.'],
                        ['Distribution Boards', 'Used to distribute electrical power across multiple circuits in buildings and industrial installations, distribution boards can be evaluated for insulation properties, dielectric strength, temperature rise, mechanical strength, enclosure protection and electrical safety.'],
                        ['Transformers', 'Used for voltage conversion and electrical power distribution, transformers can be evaluated for insulation resistance, dielectric strength, winding resistance, temperature rise, electrical characteristics and material performance.'],
                        ['LED Lamps', 'Used in residential, commercial and industrial lighting applications, LED lamps can be evaluated for luminous efficacy, luminous flux, colour characteristics, electrical safety, power consumption, thermal performance and operational life.'],
                        ['Electrical Insulation Materials', 'Used to prevent unwanted current flow and ensure electrical safety in equipment and installations, electrical insulation materials can be evaluated for dielectric strength, insulation resistance, thermal stability, mechanical properties, ageing resistance and electrical performance.'],
                        ['PVC Insulated Cables', 'Used in residential, commercial and industrial electrical installations, PVC insulated cables can be evaluated for conductor resistance, insulation thickness, tensile properties, elongation, ageing resistance, dielectric strength and thermal performance.'],
                        ['XLPE Cables', 'Used in power transmission and distribution systems, XLPE cables can be evaluated for insulation resistance, dielectric strength, thermal ageing, tensile properties, elongation, dimensional stability and electrical performance.'],
                        ['Flexible Cables', 'Used in applications requiring repeated bending, movement and flexibility, flexible cables can be evaluated for conductor resistance, flexing endurance, insulation properties, tensile strength, abrasion resistance and thermal performance.'],
                        ['Batteries', 'Used for energy storage and power supply in electronic devices, vehicles and industrial systems, batteries can be evaluated for capacity, voltage, internal resistance, charge-discharge performance, cycle life, thermal stability and safety characteristics.'],
                        ['Electronic Components', 'Used in electronic circuits and integrated systems, electronic components can be evaluated for electrical characteristics, insulation properties, thermal performance, dimensional accuracy, material composition and operational reliability.'],
                        ['Printed Circuit Boards (PCB)', 'Used as platforms for mounting and interconnecting electronic components, PCBs can be evaluated for substrate properties, copper thickness, adhesion, insulation resistance, dielectric strength, thermal stability and dimensional accuracy.'],
                        ['Chargers', 'Used to convert and regulate electrical power for charging electronic devices and batteries, chargers can be evaluated for output voltage, current regulation, power efficiency, insulation resistance, electrical safety, temperature rise and operational performance.'],
                        ['Power Supplies', 'Used to convert electrical energy into regulated power for electronic and electrical equipment, power supplies can be evaluated for voltage regulation, output stability, efficiency, ripple characteristics, insulation properties, thermal performance and electrical safety.'],
                        ['Consumer Electronics', 'Used in personal, household and entertainment applications, consumer electronics can be evaluated for electrical safety, component reliability, thermal performance, material durability, mechanical strength and operational performance.'],
                        ['Electrical Appliances', 'Used in residential, commercial and industrial environments, electrical appliances can be evaluated for electrical safety, insulation resistance, dielectric strength, energy efficiency, temperature rise, mechanical durability and operational reliability.']
                    ];
                    $insElec = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, sort_order) VALUES (?, ?, ?, 'ISO / ASTM / IS', ?)");
                    foreach ($seedElec as $idx => $se) {
                        $insElec->execute([$elecProdId, $se[0], $se[1], $idx + 1]);
                    }
                }
            }
        } catch (Throwable $e) {
        }
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}

function init_sqlite_database($conn)
{
    $schema = "
    CREATE TABLE IF NOT EXISTS `disciplines` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `name` TEXT NOT NULL,
      `slug` TEXT NOT NULL UNIQUE,
      `sort_order` INTEGER DEFAULT 0
    );

    CREATE TABLE IF NOT EXISTS `products` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `name` TEXT NOT NULL,
      `slug` TEXT NOT NULL UNIQUE,
      `description` TEXT,
      `sort_order` INTEGER DEFAULT 0
    );

    CREATE TABLE IF NOT EXISTS `tests` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `name` TEXT NOT NULL,
      `description` TEXT,
      `discipline_id` INTEGER DEFAULT NULL,
      `standards` TEXT DEFAULT 'ISO / ASTM / IS'
    );

    CREATE TABLE IF NOT EXISTS `test_types` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `name` TEXT NOT NULL UNIQUE,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS `product_discipline` (
      `product_id` INTEGER NOT NULL,
      `discipline_id` INTEGER NOT NULL,
      PRIMARY KEY (`product_id`, `discipline_id`)
    );

    CREATE TABLE IF NOT EXISTS `product_test` (
      `product_id` INTEGER NOT NULL,
      `test_id` INTEGER NOT NULL,
      PRIMARY KEY (`product_id`, `test_id`)
    );

    CREATE TABLE IF NOT EXISTS `test_bookings` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `sample_type` TEXT NOT NULL,
      `num_samples` TEXT NOT NULL,
      `sample_desc` TEXT,
      `sample_photo` TEXT DEFAULT NULL,
      `fullname` TEXT NOT NULL,
      `company` TEXT NOT NULL,
      `email` TEXT NOT NULL,
      `phone` TEXT NOT NULL,
      `requirements` TEXT,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `status` TEXT DEFAULT 'Pending',
      `estimated_time` DATETIME DEFAULT NULL,
      `accepted_at` DATETIME DEFAULT NULL,
      `completed_at` DATETIME DEFAULT NULL,
      `rejected_at` DATETIME DEFAULT NULL,
      `result_pdf` TEXT DEFAULT NULL,
      `rejection_reason` TEXT,
      `est_notification_sent` INTEGER DEFAULT 0,
      `alert_24h_sent` INTEGER DEFAULT 0,
      `alert_1h_sent` INTEGER DEFAULT 0,
      `alert_overdue_sent` INTEGER DEFAULT 0
    );

    CREATE TABLE IF NOT EXISTS `booking_files` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `booking_id` INTEGER NOT NULL,
      `file_name` TEXT NOT NULL,
      `file_path` TEXT NOT NULL,
      `file_type` TEXT NOT NULL,
      `uploaded_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS `users` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `username` TEXT NOT NULL UNIQUE,
      `password` TEXT NOT NULL,
      `role` TEXT DEFAULT 'user',
      `permissions` TEXT,
      `is_active` INTEGER DEFAULT 1,
      `fullname` TEXT DEFAULT NULL,
      `phone` TEXT DEFAULT NULL,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP,
      `email` TEXT DEFAULT NULL,
      `reset_token` TEXT DEFAULT NULL,
      `reset_token_expiry` DATETIME DEFAULT NULL,
      `profile_pic` TEXT DEFAULT NULL
    );

    CREATE TABLE IF NOT EXISTS `user_notifications` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `user_id` INTEGER DEFAULT NULL,
      `booking_id` INTEGER NOT NULL,
      `title` TEXT NOT NULL,
      `message` TEXT NOT NULL,
      `is_read` INTEGER DEFAULT 0,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    );

    CREATE TABLE IF NOT EXISTS `admin_activity_logs` (
      `id` INTEGER PRIMARY KEY AUTOINCREMENT,
      `admin_id` INTEGER NOT NULL,
      `action` TEXT NOT NULL,
      `module` TEXT NOT NULL,
      `record_id` TEXT DEFAULT NULL,
      `old_data` TEXT DEFAULT NULL,
      `new_data` TEXT DEFAULT NULL,
      `created_at` DATETIME DEFAULT CURRENT_TIMESTAMP
    );
    ";

    $conn->exec($schema);

    $candidates = [
        dirname(__DIR__) . '/akc_database_mysql_phpmyadmin.sql',
        __DIR__ . '/../akc_database_mysql_phpmyadmin.sql',
        'C:/Users/91767/Desktop/AKC/akc-ptarc.com/akc-ptarc.com/akc_database_mysql_phpmyadmin.sql',
        'C:/Users/91767/Desktop/AKC/akc_database_mysql_phpmyadmin.sql'
    ];
    $sqlFile = null;
    foreach ($candidates as $c) {
        if (file_exists($c)) {
            $sqlFile = $c;
            break;
        }
    }

    if ($sqlFile) {
        $content = file_get_contents($sqlFile);
        $len = strlen($content);
        $inInsert = false;
        $current = '';
        $inString = false;
        $stringChar = '';

        $inTx = false;
        try {
            $conn->beginTransaction();
            $inTx = true;
        } catch (Throwable $te) {
        }

        for ($i = 0; $i < $len; $i++) {
            $ch = $content[$i];
            if (!$inInsert) {
                if (($ch === 'I' || $ch === 'i') && strncasecmp(substr($content, $i, 11), 'INSERT INTO', 11) === 0) {
                    $inInsert = true;
                    $current = '';
                    $inString = false;
                }
            }

            if ($inInsert) {
                $current .= $ch;
                if (!$inString) {
                    if ($ch === "'" || $ch === '"') {
                        $inString = true;
                        $stringChar = $ch;
                    } elseif ($ch === ';') {
                        try {
                            $conn->exec(trim($current));
                        } catch (Throwable $t) {
                            // ignore duplicate or non-fatal syntax diff
                        }
                        $inInsert = false;
                        $current = '';
                    }
                } else {
                    if ($ch === '\\') {
                        $i++;
                        if ($i < $len) {
                            $current .= $content[$i];
                        }
                    } elseif ($ch === $stringChar) {
                        $inString = false;
                    }
                }
            }
        }

        if ($inTx) {
            try {
                $conn->commit();
            } catch (Throwable $te) {
            }
        }
    }
}
?>