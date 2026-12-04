<?php
// admin_catalog.php - Redesigned Clean & Structured Catalog Manager
include 'includes/db_connect.php';
include 'includes/auth_check.php';

// Check if user has permission to manage catalog (Super Admin or active Testings admin)
$canManageCatalog = (($_SESSION['role'] ?? '') === 'super_admin') || in_array('testings', $_SESSION['permissions'] ?? []);

// If regular admin without testings permission tries to access, redirect to profile settings
if (($_SESSION['role'] ?? '') === 'admin' && !$canManageCatalog) {
    header("Location: profile_settings.php?notice=" . urlencode("Catalog & Testing Mappings management is reserved for the active Testings Administrator."));
    exit();
}

// Handle Form Submissions
$message = '';
$messageType = 'success';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Strict Guard: Prevent any write action if user is not authorized
    if (!$canManageCatalog) {
        $message = "Unauthorized: You do not have permission to modify the Testing Catalog.";
        $messageType = 'error';
    }
    // 1. Delete Product
    elseif (isset($_POST['delete_product'])) {
        $product_id = (int)$_POST['product_id'];
        try {
            $conn->prepare("DELETE FROM product_test WHERE product_id = ?")->execute([$product_id]);
            $conn->prepare("DELETE FROM product_discipline WHERE product_id = ?")->execute([$product_id]);
            $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
            if ($stmt->execute([$product_id])) {
                $message = "Product sector deleted successfully!";
            }
        } catch (PDOException $e) {
            $message = "Error deleting product: " . $e->getMessage();
            $messageType = 'error';
        }
    }
    // 2. Delete Category / Discipline
    elseif (isset($_POST['delete_discipline'])) {
        $discipline_id = (int)$_POST['discipline_id'];
        try {
            $conn->prepare("DELETE FROM product_test WHERE test_id IN (SELECT id FROM tests WHERE discipline_id = ?)")->execute([$discipline_id]);
            $conn->prepare("DELETE FROM tests WHERE discipline_id = ?")->execute([$discipline_id]);
            $conn->prepare("DELETE FROM product_discipline WHERE discipline_id = ?")->execute([$discipline_id]);
            $stmt = $conn->prepare("DELETE FROM disciplines WHERE id = ?");
            if ($stmt->execute([$discipline_id])) {
                $message = "Testing Category deleted successfully!";
            }
        } catch (PDOException $e) {
            $message = "Error deleting category: " . $e->getMessage();
            $messageType = 'error';
        }
    }
    // 2b. Delete Individual Test
    elseif (isset($_POST['delete_test'])) {
        $test_id = (int)$_POST['test_id'];
        try {
            $conn->prepare("DELETE FROM product_test WHERE test_id = ?")->execute([$test_id]);
            $stmt = $conn->prepare("DELETE FROM tests WHERE id = ?");
            if ($stmt->execute([$test_id])) {
                $message = "Test deleted successfully!";
            }
        } catch (PDOException $e) {
            $message = "Error deleting test: " . $e->getMessage();
            $messageType = 'error';
        }
    }
    // 3. Add Test
    elseif (isset($_POST['add_test'])) {
        $discipline_id = $_POST['discipline_id'];
        $name = trim($_POST['name']);
        $description = trim($_POST['description'] ?? '');
        $standards = trim($_POST['standards'] ?? '');
        
        if (!empty($name) && !empty($discipline_id)) {
            $stmt = $conn->prepare("INSERT INTO tests (discipline_id, name, description, standards) VALUES (?, ?, ?, ?)");
            if ($stmt->execute([$discipline_id, $name, $description, $standards])) {
                $message = "New test added successfully!";
            }
        } else {
            $message = "Category and Test Name are required.";
            $messageType = 'error';
        }
    } 
    // 4. Map Test
    elseif (isset($_POST['map_test'])) {
        $product_id = $_POST['product_id'];
        $test_id = $_POST['test_id'];
        
        $check = $conn->prepare("SELECT * FROM product_test WHERE product_id = ? AND test_id = ?");
        $check->execute([$product_id, $test_id]);
        if ($check->rowCount() > 0) {
            $message = "This test is already mapped to the selected product sector.";
            $messageType = 'error';
        } else {
            $stmt = $conn->prepare("INSERT INTO product_test (product_id, test_id) VALUES (?, ?)");
            if ($stmt->execute([$product_id, $test_id])) {
                $message = "Test mapped to product sector successfully!";
            }
        }
    } 
    // 5. Unmap Test
    elseif (isset($_POST['unmap_test'])) {
        $product_id = $_POST['product_id'];
        $test_id = $_POST['test_id'];
        $stmt = $conn->prepare("DELETE FROM product_test WHERE product_id = ? AND test_id = ?");
        if ($stmt->execute([$product_id, $test_id])) {
            $message = "Test unmapped from product sector successfully!";
        }
    }
    // 6. Add Product
    elseif (isset($_POST['add_product'])) {
        $product_name = trim($_POST['product_name']);
        if (!empty($product_name)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $product_name)));
            $stmt = $conn->prepare("INSERT INTO products (name, slug) VALUES (?, ?)");
            if ($stmt->execute([$product_name, $slug])) {
                $message = "New product sector added successfully!";
            }
        }
    }
    // 7. Add Discipline / Category
    elseif (isset($_POST['add_discipline'])) {
        $discipline_name = trim($_POST['discipline_name']);
        if (!empty($discipline_name)) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $discipline_name)));
            $stmt = $conn->prepare("INSERT INTO disciplines (name, slug) VALUES (?, ?)");
            if ($stmt->execute([$discipline_name, $slug])) {
                $message = "New testing category added successfully!";
            }
        }
    }
    // 8. Add Representative Product
    elseif (isset($_POST['add_rep_product'])) {
        $product_id = (int)($_POST['product_id'] ?? 0);
        $rep_name = trim($_POST['rep_name'] ?? '');
        $rep_desc = trim($_POST['rep_description'] ?? '');
        $rep_std = trim($_POST['rep_standards'] ?? '');
        if ($rep_std === '') $rep_std = 'ISO / ASTM / IS';

        $uploadedPdfPath = null;
        if (isset($_FILES['standard_pdf']) && $_FILES['standard_pdf']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['standard_pdf']['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $uploadDir = __DIR__ . '/assets/standards/uploads/';
                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
                $fileName = uniqid('std_') . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['standard_pdf']['name']);
                $destPath = $uploadDir . $fileName;
                if (@move_uploaded_file($_FILES['standard_pdf']['tmp_name'], $destPath)) {
                    $uploadedPdfPath = 'assets/standards/uploads/' . $fileName;
                } else {
                    $raw = @file_get_contents($_FILES['standard_pdf']['tmp_name']);
                    if ($raw !== false) {
                        $uploadedPdfPath = 'data:application/pdf;base64,' . base64_encode($raw);
                    }
                }
            } else {
                $message = "Only PDF files are allowed for Standards PDF.";
                $messageType = 'error';
            }
        }

        if ($messageType !== 'error' && $product_id > 0 && $rep_name !== '') {
            $maxOrderStmt = $conn->prepare("SELECT COALESCE(MAX(sort_order), 0) + 1 FROM representative_products WHERE product_id = ?");
            $maxOrderStmt->execute([$product_id]);
            $nextOrder = (int)$maxOrderStmt->fetchColumn();

            $stmt = $conn->prepare("INSERT INTO representative_products (product_id, name, description, standards, standard_pdf, sort_order) VALUES (?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$product_id, $rep_name, $rep_desc, $rep_std, $uploadedPdfPath, $nextOrder])) {
                $message = "Representative product added successfully!";
            }
        } elseif ($messageType !== 'error') {
            $message = "Product Sector and Representative Product Name are required.";
            $messageType = 'error';
        }
    }
    // 9. Update Representative Product
    elseif (isset($_POST['update_rep_product'])) {
        $rep_id = (int)($_POST['rep_id'] ?? 0);
        $product_id = (int)($_POST['product_id'] ?? 0);
        $rep_name = trim($_POST['rep_name'] ?? '');
        $rep_desc = trim($_POST['rep_description'] ?? '');
        $rep_std = trim($_POST['rep_standards'] ?? '');
        if ($rep_std === '') $rep_std = 'ISO / ASTM / IS';

        $uploadedPdfPath = null;
        $hasNewPdf = false;
        if (isset($_FILES['standard_pdf']) && $_FILES['standard_pdf']['error'] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['standard_pdf']['name'], PATHINFO_EXTENSION));
            if ($ext === 'pdf') {
                $uploadDir = __DIR__ . '/assets/standards/uploads/';
                if (!file_exists($uploadDir)) @mkdir($uploadDir, 0777, true);
                $fileName = uniqid('std_') . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $_FILES['standard_pdf']['name']);
                $destPath = $uploadDir . $fileName;
                if (@move_uploaded_file($_FILES['standard_pdf']['tmp_name'], $destPath)) {
                    $uploadedPdfPath = 'assets/standards/uploads/' . $fileName;
                    $hasNewPdf = true;
                } else {
                    $raw = @file_get_contents($_FILES['standard_pdf']['tmp_name']);
                    if ($raw !== false) {
                        $uploadedPdfPath = 'data:application/pdf;base64,' . base64_encode($raw);
                        $hasNewPdf = true;
                    }
                }
            } else {
                $message = "Only PDF files are allowed for Standards PDF.";
                $messageType = 'error';
            }
        }

        if ($messageType !== 'error' && $rep_id > 0 && $product_id > 0 && $rep_name !== '') {
            if ($hasNewPdf) {
                $stmt = $conn->prepare("UPDATE representative_products SET product_id = ?, name = ?, description = ?, standards = ?, standard_pdf = ? WHERE id = ?");
                $ok = $stmt->execute([$product_id, $rep_name, $rep_desc, $rep_std, $uploadedPdfPath, $rep_id]);
            } else {
                $stmt = $conn->prepare("UPDATE representative_products SET product_id = ?, name = ?, description = ?, standards = ? WHERE id = ?");
                $ok = $stmt->execute([$product_id, $rep_name, $rep_desc, $rep_std, $rep_id]);
            }
            if ($ok) {
                $message = "Representative product updated successfully!";
            }
        } elseif ($messageType !== 'error') {
            $message = "Invalid representative product details.";
            $messageType = 'error';
        }
    }
    // 10. Delete Representative Product
    elseif (isset($_POST['delete_rep_product'])) {
        $rep_id = (int)($_POST['rep_id'] ?? 0);
        if ($rep_id > 0) {
            $stmt = $conn->prepare("DELETE FROM representative_products WHERE id = ?");
            if ($stmt->execute([$rep_id])) {
                $message = "Representative product deleted successfully!";
            }
        }
    }
}

// Fetch Catalog Data
$disciplines = $conn->query("
    SELECT d.*, COUNT(t.id) as test_count 
    FROM disciplines d 
    LEFT JOIN tests t ON d.id = t.discipline_id 
    GROUP BY d.id 
    ORDER BY d.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$products = $conn->query("
    SELECT p.*, COUNT(pt.test_id) as test_count 
    FROM products p 
    LEFT JOIN product_test pt ON p.id = pt.product_id 
    GROUP BY p.id 
    ORDER BY p.id ASC
")->fetchAll(PDO::FETCH_ASSOC);

$allTests = $conn->query("
    SELECT t.*, d.name as discipline_name 
    FROM tests t 
    LEFT JOIN disciplines d ON t.discipline_id = d.id 
    ORDER BY d.name, t.name
")->fetchAll(PDO::FETCH_ASSOC);

$mappingsStmt = $conn->query("
    SELECT p.id as product_id, p.name as product_name, t.id as test_id, t.name as test_name, d.name as disc_name
    FROM product_test pt
    JOIN products p ON pt.product_id = p.id
    JOIN tests t ON pt.test_id = t.id
    LEFT JOIN disciplines d ON t.discipline_id = d.id
    ORDER BY p.name, d.name, t.name
");
$mappings = $mappingsStmt->fetchAll(PDO::FETCH_ASSOC);

$totalCategories = count($disciplines);
$totalProducts = count($products);
$totalTestsCount = count($allTests);
$totalMappingsCount = count($mappings);

$allRepProducts = [];
try {
    $allRepProducts = $conn->query("
        SELECT rp.*, p.name as product_name, p.slug as product_slug
        FROM representative_products rp
        JOIN products p ON rp.product_id = p.id
        ORDER BY p.sort_order ASC, p.name ASC, rp.sort_order ASC, rp.id ASC
    ")->fetchAll(PDO::FETCH_ASSOC);
} catch (Throwable $e) {
    $allRepProducts = [];
}

$adminRepSlugToCat = [
    'plastics-and-plastic-products' => 'Polymer & Polymeric Products',
    'polymer-and-polymeric-products' => 'Polymer & Polymeric Products',
    'rubber-and-rubber-products' => 'Rubber and Rubber products',
    'leather-and-leather-products' => 'Leather and Leather products',
    'medical-devices-and-healthcare-products' => 'Medical devices',
    'dyes-paints-pigments-adhesives-and-surface-coatings' => 'Dyes and Pigments',
    'toys-and-sports-goods' => 'Toys and Sports',
    'textiles-and-textile-products' => 'Textile and Textile Products',
    'recyclate-and-recycled-products-food-grade' => 'Recycle and Recyclate products'
];
$adminRepAliases = [
    'Injection Molded Components' => 'Injection Moulded Products',
    'Blow Molded Products' => 'Blow Moulded Products',
    'Geomembranes' => 'Geosynthetics',
    'Plastic Granules/Pellets' => 'Plastic Raw Material',
    'Rubber Hoses' => 'Hoses',
    'Rubber Tubes' => 'Tubes',
    'Rubber Gaskets' => 'Gaskets',
    'O-rings' => 'Seals & O-Rings',
    'Rubber Seals' => 'Seals & O-Rings',
    'Rubber Belts' => 'Belts',
    'Rubber Footwear Components' => 'Footwear Rubber',
    'Automotive Rubber Parts' => 'Automotive Rubber',
    'Rubber Compounds' => 'Compounded Rubber',
    'Woven Fabrics' => 'Woven Fabric',
    'Nonwoven Fabrics' => 'Nonwoven',
    'Knitted Fabrics' => 'Knitted Fabric',
    'Fibers' => 'Fibres',
    'Yarns' => 'Yarn',
    'Packaging Fabrics' => 'Packaging Textiles',
    'Upholstery Fabrics' => 'Home Textiles',
    'PU Leather' => 'Synthetic Leather',
    'PVC Leather' => 'Synthetic Leather',
    'Footwear' => 'Footwear Leather',
    'Handbags' => 'Leather Goods',
    'Wallets' => 'Leather Goods',
    'Belts' => 'Leather Goods',
    'Gloves' => 'Leather Goods',
    'Jackets' => 'Leather Garments',
    'Leather Accessories' => 'Leather Goods',
    "Children's Articles" => 'Children_s Articles',
    'Food Grade rPET Flakes' => 'rPET Flakes',
    'rPET Pellets' => 'Recycled Plastic Granules',
    'rHDPE' => 'Recycled Plastic Products',
    'rPP' => 'Recycled Plastic Products',
    'Recycled PE' => 'Recycled Plastic Products',
    'Recycled Films' => 'Recycled Plastic Packaging',
    'Recycled Packaging Materials' => 'Recycled Plastic Packaging',
    'Food Contact Recycled Plastics' => 'Food Contact Recycled PET',
    'PCR (Post-Consumer Recycled) Materials' => 'PCR Plastics',
    'Solvent-based Adhesives' => 'Solvent-Based Adhesives',
    'Water-based Adhesives' => 'Water-Based Adhesives'
];

foreach ($allRepProducts as &$rpItem) {
    $resolvedPdf = null;
    $resolvedLabel = '';
    if (!empty($rpItem['standard_pdf'])) {
        $resolvedPdf = $rpItem['standard_pdf'];
        $resolvedLabel = (strpos($resolvedPdf, 'data:') === 0) ? ($rpItem['name'] . '.pdf') : basename($resolvedPdf);
    } else {
        $catFolder = $adminRepSlugToCat[$rpItem['product_slug']] ?? '';
        if ($catFolder !== '') {
            $cands = [$rpItem['name']];
            if (isset($adminRepAliases[$rpItem['name']])) {
                $cands[] = $adminRepAliases[$rpItem['name']];
            }
            foreach ($cands as $cand) {
                $base = $catFolder . ' - ' . $cand;
                if (file_exists(__DIR__ . '/assets/standards/' . $catFolder . '/' . $base . '.pdf')) {
                    $resolvedPdf = 'assets/standards/' . rawurlencode($catFolder) . '/' . rawurlencode($base . '.pdf');
                    $resolvedLabel = $base . '.pdf';
                    break;
                } elseif (file_exists(__DIR__ . '/assets/standards/' . $catFolder . '/' . $base . '.docx')) {
                    $resolvedPdf = 'assets/standards/' . rawurlencode($catFolder) . '/' . rawurlencode($base . '.docx');
                    $resolvedLabel = $base . '.docx';
                    break;
                }
            }
        }
    }
    $rpItem['resolved_pdf'] = $resolvedPdf;
    $rpItem['resolved_pdf_label'] = $resolvedLabel;
}
unset($rpItem);
$totalRepProductsCount = count($allRepProducts);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Catalog &amp; Mappings - AKC Admin</title>
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom Styles -->
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="assets/css/admin.css">
    <style>
        body, .admin-wrapper {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif !important;
        }

        .catalog-container {
            max-width: 1440px;
            margin: 0 auto;
        }

        /* Hero Banner Section */
        .catalog-hero-bar {
            background: linear-gradient(135deg, #1e3a8a 0%, #0d47a1 50%, #0284c7 100%);
            border-radius: 18px;
            padding: 26px 30px;
            color: #ffffff;
            margin-bottom: 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            box-shadow: 0 10px 30px rgba(13, 71, 161, 0.18);
            position: relative;
            overflow: hidden;
        }
        .catalog-hero-bar::before {
            content: '';
            position: absolute;
            top: -40px;
            right: -40px;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(255,255,255,0.18) 0%, rgba(255,255,255,0) 70%);
            border-radius: 50%;
        }
        .hero-title-group h2 {
            margin: 0 0 6px 0;
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.4px;
            color: #ffffff;
            display: flex;
            align-items: center;
            gap: 12px;
        }
        .hero-title-group p {
            margin: 0;
            font-size: 13.5px;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
        }
        .hero-stat-pills {
            display: flex;
            gap: 12px;
            align-items: center;
            flex-wrap: wrap;
        }
        .hero-stat-pill {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 14px;
            padding: 10px 18px;
            text-align: right;
            cursor: pointer;
            transition: all 0.25s ease;
        }
        .hero-stat-pill:hover {
            background: rgba(255, 255, 255, 0.25);
            transform: translateY(-2px);
        }
        .hero-stat-num {
            font-size: 22px;
            font-weight: 800;
            line-height: 1.1;
            color: #ffffff;
        }
        .hero-stat-lbl {
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: rgba(255, 255, 255, 0.85);
            font-weight: 600;
        }

        /* Pill Segmented Tab Navigation */
        .catalog-tabs-bar {
            display: inline-flex;
            background: #e2e8f0;
            padding: 5px;
            border-radius: 14px;
            margin-bottom: 24px;
            gap: 6px;
        }
        .catalog-tab-btn {
            padding: 10px 22px;
            border: none;
            background: transparent;
            color: #64748b;
            font-size: 13.5px;
            font-weight: 700;
            border-radius: 10px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 10px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            white-space: nowrap;
        }
        .catalog-tab-btn i {
            font-size: 14px;
        }
        .catalog-tab-btn .tab-count {
            padding: 2px 8px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 700;
            background: rgba(100, 116, 139, 0.15);
            color: #475569;
        }
        .catalog-tab-btn.active {
            background: #ffffff;
            color: #0f172a;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.08);
        }
        .catalog-tab-btn.active .tab-count {
            background: #eff6ff;
            color: #2563eb;
        }

        /* Tab Panels */
        .tab-panel {
            display: none;
            animation: modernFadeIn 0.25s cubic-bezier(0.16, 1, 0.3, 1);
        }
        .tab-panel.active {
            display: block;
        }
        @keyframes modernFadeIn {
            from { opacity: 0; transform: translateY(6px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .section-split {
            display: flex;
            flex-direction: column;
            gap: 22px;
        }

        /* Modern Form Card */
        .admin-form-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 24px 26px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            border: 1px solid #e2e8f0;
            position: relative;
        }
        .form-card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 14px;
            border-bottom: 1px solid #f1f5f9;
        }
        .form-card-header h3 {
            margin: 0;
            font-size: 15.5px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .form-card-badge {
            font-size: 12px;
            font-weight: 600;
            color: #64748b;
            background: #f8fafc;
            padding: 4px 10px;
            border-radius: 20px;
            border: 1px solid #e2e8f0;
        }

        .admin-form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            align-items: flex-end;
        }
        .admin-form-group label {
            display: block;
            margin-bottom: 7px;
            font-size: 12.5px;
            font-weight: 700;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 0.4px;
        }
        .admin-form-control {
            width: 100%;
            padding: 10px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13.5px;
            color: #0f172a;
            background: #f8fafc;
            box-sizing: border-box;
            transition: all 0.2s ease;
        }
        .admin-form-control:focus {
            outline: none;
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
        }
        .btn-submit {
            background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            color: white;
            border: none;
            padding: 11px 20px;
            border-radius: 10px;
            font-weight: 700;
            font-size: 13.5px;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            width: 100%;
            height: 42px;
            transition: all 0.2s cubic-bezier(0.16, 1, 0.3, 1);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.25);
        }
        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 6px 16px rgba(16, 185, 129, 0.35);
        }

        /* Modern Data Table Card */
        .card.table-card {
            background: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.03);
            overflow: hidden;
        }
        .card-header-modern {
            padding: 18px 24px;
            background: #ffffff;
            border-bottom: 1px solid #f1f5f9;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 14px;
        }
        .header-title-sub h3 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: #0f172a;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .search-pill-input {
            position: relative;
            min-width: 240px;
        }
        .search-pill-input i {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
            font-size: 13px;
        }
        .search-pill-input input {
            width: 100%;
            padding: 9px 14px 9px 38px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            background: #f8fafc;
            outline: none;
            font-family: inherit;
            transition: all 0.2s ease;
            box-sizing: border-box;
        }
        .search-pill-input input:focus {
            background: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }
        .filter-select {
            padding: 9px 14px;
            border: 1.5px solid #cbd5e1;
            border-radius: 10px;
            font-size: 13px;
            background: #f8fafc;
            outline: none;
            font-family: inherit;
            cursor: pointer;
            transition: all 0.2s ease;
        }
        .filter-select:focus {
            border-color: #2563eb;
            background: #fff;
        }
        .btn-reset-filter {
            padding: 9px 14px;
            border: 1px solid #e2e8f0;
            background: #f8fafc;
            border-radius: 10px;
            font-size: 12.5px;
            font-weight: 600;
            color: #64748b;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-reset-filter:hover {
            background: #e2e8f0;
            color: #0f172a;
        }

        /* Modern Table Styles */
        .admin-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .admin-table th {
            background: #f8fafc;
            color: #475569;
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.6px;
            padding: 14px 18px;
            border-bottom: 1.5px solid #e2e8f0;
            text-align: left;
        }
        .admin-table td {
            padding: 14px 18px;
            border-bottom: 1px solid #f1f5f9;
            font-size: 13.5px;
            color: #334155;
            vertical-align: middle;
            transition: background 0.15s ease;
        }
        .admin-table tbody tr:hover td {
            background: #f8fafc;
        }
        .code-pill {
            font-family: 'JetBrains Mono', monospace;
            font-size: 12px;
            background: #f1f5f9;
            color: #0f172a;
            padding: 3px 8px;
            border-radius: 6px;
            border: 1px solid #e2e8f0;
            display: inline-block;
        }
        .badge-discipline {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 3px 9px;
            border-radius: 6px;
            font-size: 11.5px;
            font-weight: 700;
            background: #eff6ff;
            color: #1d4ed8;
            border: 1px solid #dbeafe;
        }
        .badge-sector {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            font-weight: 700;
            color: #0f172a;
        }
        .badge-sector i {
            color: #0284c7;
            font-size: 12px;
        }
        .btn-action-del {
            background: #fef2f2;
            color: #dc2626;
            border: 1px solid #fee2e2;
            padding: 6px 12px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 600;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: all 0.2s ease;
        }
        .btn-action-del:hover {
            background: #dc2626;
            color: #ffffff;
            border-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 10px rgba(220, 38, 38, 0.25);
        }
        .table-scroll-container {
            overflow-x: auto;
        }

        /* Modern Pagination Controls */
        .table-pagination-bar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 16px 24px;
            background: #ffffff;
            border-top: 1px solid #f1f5f9;
            flex-wrap: wrap;
            gap: 14px;
        }
        .pagination-info {
            font-size: 13px;
            color: #64748b;
            font-weight: 500;
        }
        .pagination-info strong {
            color: #0f172a;
        }
        .pagination-controls {
            display: flex;
            align-items: center;
            gap: 6px;
        }
        .pagination-btn {
            min-width: 36px;
            height: 36px;
            padding: 0 10px;
            border: 1px solid #e2e8f0;
            background: #ffffff;
            color: #475569;
            border-radius: 9px;
            font-size: 13px;
            font-weight: 700;
            font-family: inherit;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            transition: all 0.2s ease;
        }
        .pagination-btn:hover:not(:disabled) {
            background: #f1f5f9;
            color: #0f172a;
            border-color: #cbd5e1;
        }
        .pagination-btn.active {
            background: #2563eb;
            color: #ffffff;
            border-color: #2563eb;
            box-shadow: 0 2px 8px rgba(37, 99, 235, 0.28);
        }
        .pagination-btn:disabled {
            opacity: 0.45;
            cursor: not-allowed;
            background: #f8fafc;
        }
        .page-size-selector {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: #64748b;
        }
        .page-size-select {
            padding: 6px 10px;
            border: 1.5px solid #cbd5e1;
            border-radius: 8px;
            background: #f8fafc;
            font-size: 12.5px;
            font-weight: 600;
            color: #0f172a;
            cursor: pointer;
            outline: none;
        }
    </style>
</head>
<body class="admin-body-bg">

<div class="admin-wrapper">
    <?php 
    $current_page = 'catalog';
    $page_title = 'Catalog & Mappings';
    include 'includes/admin_sidebar.php'; 
    ?>

    <!-- Right Content Area -->
    <main class="admin-main">
        <?php include 'includes/admin_topbar.php'; ?>

        <div class="admin-content">
            <div class="catalog-container">

                <!-- Alert Message -->
                <?php if (!empty($message)): ?>
                    <div class="alert <?php echo $messageType; ?>" style="padding: 14px 18px; border-radius: 12px; margin-bottom: 20px; display: flex; align-items: center; gap: 10px; <?php echo $messageType === 'success' ? 'background: #dcfce7; color: #166534; border: 1px solid #bbf7d0;' : 'background: #fee2e2; color: #991b1b; border: 1px solid #fecaca;'; ?>">
                        <i class="fa-solid <?php echo $messageType === 'success' ? 'fa-circle-check' : 'fa-circle-xmark'; ?>"></i>
                        <span style="font-weight: 600; font-size: 14px;"><?php echo htmlspecialchars($message); ?></span>
                    </div>
                <?php endif; ?>

                <!-- Premium Hero Section -->
                <div class="catalog-hero-bar">
                    <div class="hero-title-group">
                        <h2><i class="fa-solid fa-layer-group"></i> Representative Products &amp; Catalog</h2>
                        <p>Manage product sectors and representative product cards displayed on your website</p>
                    </div>
                    <div class="hero-stat-pills">
                        <div class="hero-stat-pill">
                            <div class="hero-stat-num"><?php echo $totalProducts; ?></div>
                            <div class="hero-stat-lbl">Product Sectors</div>
                        </div>
                        <div class="hero-stat-pill" onclick="switchCatalogTab('tab-rep-products')">
                            <div class="hero-stat-num"><?php echo $totalRepProductsCount; ?></div>
                            <div class="hero-stat-lbl">Representative Products</div>
                        </div>
                    </div>
                </div>

                <!-- Modern Segmented Tab Navigation -->
                <div class="catalog-tabs-bar">
                    <button class="catalog-tab-btn active" id="btn-tab-rep-products" onclick="switchCatalogTab('tab-rep-products')">
                        <i class="fa-solid fa-boxes-stacked" style="color: #2563eb;"></i>
                        Representative Products
                        <span class="tab-count"><?php echo $totalRepProductsCount; ?></span>
                    </button>
                </div>

                <!-- ========================================== -->
                <!-- REPRESENTATIVE PRODUCTS                    -->
                <!-- ========================================== -->
                <div class="tab-panel active" id="tab-rep-products" style="display: block;">
                    <div class="section-split">
                        <!-- Add Representative Product Form -->
                        <div class="admin-form-card">
                            <div class="form-card-header">
                                <h3><i class="fa-solid fa-circle-plus" style="color: #2563eb; font-size: 18px;"></i> Add Representative Product</h3>
                                <span class="form-card-badge"><i class="fa-solid fa-boxes-stacked" style="color: #2563eb;"></i> Product Page Cards</span>
                            </div>
                            <form method="POST" enctype="multipart/form-data">
                                <input type="hidden" name="add_rep_product" value="1">
                                <div style="display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 16px;">
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label>Product Sector <span style="color:#ef4444;">*</span></label>
                                        <select name="product_id" class="admin-form-control" required>
                                            <option value="">-- Select Product Sector --</option>
                                            <?php foreach ($products as $p): ?>
                                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label>Product Name <span style="color:#ef4444;">*</span></label>
                                        <input type="text" name="rep_name" class="admin-form-control" required placeholder="e.g. Plastic Bottles">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label>Standards PDF (Optional)</label>
                                        <input type="file" name="standard_pdf" accept=".pdf" class="admin-form-control" style="padding: 8px 10px;">
                                    </div>
                                </div>
                                <div style="display: grid; grid-template-columns: 1fr auto; gap: 16px; align-items: end; margin-top: 16px;">
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <label>Description <span style="color:#ef4444;">*</span></label>
                                        <input type="text" name="rep_description" class="admin-form-control" required placeholder="Brief testing & evaluation description...">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <button type="submit" class="btn-submit" style="white-space: nowrap; height: 42px;">
                                            <i class="fa-solid fa-plus"></i> Save Product
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Representative Products Table -->
                        <div class="card table-card" style="margin-top: 0;">
                            <div class="card-header-modern">
                                <div class="header-title-sub">
                                    <h3><i class="fa-solid fa-boxes-stacked" style="color: #2563eb; font-size: 18px;"></i> All Representative Products</h3>
                                    <span id="rep-count-badge" class="badge-discipline" style="margin-top: 5px;"><?php echo count($allRepProducts); ?> Total</span>
                                </div>

                                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                    <div class="search-pill-input">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <input type="text" id="repSearchInput" placeholder="Search representative product..." onkeyup="filterRepProductsTable()">
                                    </div>

                                    <select id="repSectorFilter" onchange="filterRepProductsTable()" class="filter-select">
                                        <option value="">All Product Sectors</option>
                                        <?php foreach ($products as $p): ?>
                                            <option value="<?php echo htmlspecialchars(strtolower($p['name'])); ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="table-scroll-container">
                                <table class="admin-table" id="repProductsTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 45px;">#</th>
                                            <th>Product Sector</th>
                                            <th>Representative Product</th>
                                            <th>Description</th>
                                            <th style="white-space: nowrap;">Standards PDF</th>
                                            <th style="text-align: right; width: 120px;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($allRepProducts)): ?>
                                            <?php foreach ($allRepProducts as $idx => $rp): ?>
                                                <tr class="rep-table-row"
                                                    data-sector="<?php echo htmlspecialchars(strtolower($rp['product_name'])); ?>"
                                                    data-name="<?php echo htmlspecialchars(strtolower($rp['name'] . ' ' . $rp['description'])); ?>">
                                                    <td class="rep-sno" style="font-weight: 700; color: #64748b;"><?php echo $idx + 1; ?></td>
                                                    <td><span class="badge-discipline"><?php echo htmlspecialchars($rp['product_name']); ?></span></td>
                                                    <td style="font-weight: 700; color: #0f172a;"><?php echo htmlspecialchars($rp['name']); ?></td>
                                                    <td style="color: #475569; font-size: 13px; max-width: 280px;"><?php echo htmlspecialchars($rp['description']); ?></td>
                                                    <td style="color: #64748b; font-size: 12px; font-weight: 600; white-space: nowrap;">
                                                        <?php if (!empty($rp['resolved_pdf'])): ?>
                                                            <a href="<?php echo htmlspecialchars($rp['resolved_pdf']); ?>" target="_blank" style="color: #2563eb; text-decoration: none; display: inline-flex; align-items: center; gap: 5px;">
                                                                <i class="fa-solid fa-file-pdf" style="color: #ef4444;"></i> View PDF
                                                            </a>
                                                        <?php else: ?>
                                                            <span style="color: #94a3b8;">No PDF</span>
                                                        <?php endif; ?>
                                                    </td>
                                                    <td style="text-align: right; white-space: nowrap;">
                                                        <button type="button" class="btn-submit" style="padding: 6px 10px; font-size: 12px; margin-right: 4px;"
                                                            onclick='openEditRepModal(<?php echo json_encode([
                                                                "id" => $rp["id"],
                                                                "product_id" => $rp["product_id"],
                                                                "name" => $rp["name"],
                                                                "description" => $rp["description"],
                                                                "pdf_url" => $rp["resolved_pdf"] ?? "",
                                                                "pdf_label" => $rp["resolved_pdf_label"] ?? ""
                                                            ], JSON_HEX_APOS | JSON_HEX_QUOT); ?>)'>
                                                            <i class="fa-solid fa-pen"></i> Edit
                                                        </button>
                                                        <form method="POST" style="display:inline;" onsubmit="return confirm('Delete this representative product?');">
                                                            <input type="hidden" name="delete_rep_product" value="1">
                                                            <input type="hidden" name="rep_id" value="<?php echo $rp['id']; ?>">
                                                            <button type="submit" class="btn-action-del" style="padding: 6px 10px;" title="Delete">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="6" class="empty-state">No representative products configured yet.</td></tr>
                                        <?php endif; ?>
                                        <tr id="noRepResultsRow" style="display: none;"><td colspan="6" class="empty-state">No representative products match your filter.</td></tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- ========================================== -->
                <!-- TAB 1: TESTS DIRECTORY (HIDDEN)            -->
                <!-- ========================================== -->
                <div class="tab-panel" id="tab-tests">
                    <div class="section-split">
                        <!-- Top: Add Test Form (Horizontal Form Bar) -->
                        <div class="admin-form-card">
                            <div class="form-card-header">
                                <h3><i class="fa-solid fa-circle-plus" style="color: #10b981; font-size: 18px;"></i> Add New Test to Library</h3>
                                <span class="form-card-badge"><i class="fa-solid fa-database" style="color: #10b981;"></i> Master Database</span>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="add_test" value="1">
                                <div class="admin-form-row">
                                    <div class="admin-form-group">
                                        <label>Testing Category <span style="color:#ef4444;">*</span></label>
                                        <select name="discipline_id" class="admin-form-control" required>
                                            <option value="">-- Select Category --</option>
                                            <?php foreach($disciplines as $d): ?>
                                                <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Test Name <span style="color:#ef4444;">*</span></label>
                                        <input type="text" name="name" class="admin-form-control" required placeholder="e.g. Viscosity Measurement">
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Standard / Protocol</label>
                                        <input type="text" name="standards" class="admin-form-control" placeholder="e.g. ISO 1628 / ASTM D445">
                                    </div>
                                    <div class="admin-form-group">
                                        <label>Description (Optional)</label>
                                        <input type="text" name="description" class="admin-form-control" placeholder="Brief scope or method summary...">
                                    </div>
                                    <div class="admin-form-group" style="margin-bottom: 0;">
                                        <button type="submit" class="btn-submit">
                                            <i class="fa-solid fa-plus"></i> Save Test
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Right: Tests Table with Search & Filter -->
                        <div class="card table-card" style="margin-top: 0;">
                            <div class="card-header-modern">
                                <div class="header-title-sub">
                                    <h3><i class="fa-solid fa-flask" style="color: #10b981; font-size: 18px;"></i> All Configured Tests</h3>
                                    <span id="tests-count-badge" class="badge-discipline" style="margin-top: 5px;"><?php echo count($allTests); ?> Total Tests</span>
                                </div>

                                <!-- Search & Filters -->
                                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                    <div class="search-pill-input">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <input type="text" id="testSearchInput" placeholder="Search test or standard..." onkeyup="filterTestsTable()">
                                    </div>

                                    <select id="testCategoryFilter" onchange="filterTestsTable()" class="filter-select">
                                        <option value="">All Categories</option>
                                        <?php foreach ($disciplines as $d): ?>
                                            <option value="<?php echo htmlspecialchars(strtolower($d['name'])); ?>"><?php echo htmlspecialchars($d['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <button type="button" onclick="resetTestsFilter()" title="Reset Filters" class="btn-reset-filter">
                                        <i class="fa-solid fa-rotate-left"></i> Reset
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive table-scroll-container">
                                <table class="admin-table" id="testsDirectoryTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px; text-align: center;">S.No</th>
                                            <th style="width: 60px;">ID</th>
                                            <th>Category</th>
                                            <th>Test Name</th>
                                            <th>Standard / Protocol</th>
                                            <th>Description</th>
                                            <th style="text-align: center; width: 85px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($allTests)): ?>
                                            <?php $sno = 1; foreach($allTests as $t): ?>
                                            <tr class="test-table-row" data-category="<?php echo htmlspecialchars(strtolower($t['discipline_name'] ?? 'general')); ?>" data-name="<?php echo htmlspecialchars(strtolower($t['name'])); ?>" data-standard="<?php echo htmlspecialchars(strtolower($t['standards'] ?? '')); ?>">
                                                <td style="text-align: center; font-weight: 700; color: #94a3b8;" class="test-sno"><?php echo $sno++; ?></td>
                                                <td><span class="code-pill">#<?php echo $t['id']; ?></span></td>
                                                <td><span class="badge-discipline"><?php echo htmlspecialchars($t['discipline_name'] ?? 'General'); ?></span></td>
                                                <td><strong style="color: #0f172a; font-weight: 700;"><?php echo htmlspecialchars($t['name']); ?></strong></td>
                                                <td><span class="code-pill"><?php echo htmlspecialchars($t['standards'] ?: 'N/A'); ?></span></td>
                                                <td style="max-width: 280px; font-size: 13px; color: #64748b; line-height: 1.5;"><?php echo htmlspecialchars($t['description'] ?: 'No description'); ?></td>
                                                <td style="text-align: center;">
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Permanently delete test: <?php echo addslashes(htmlspecialchars($t['name'])); ?>?');">
                                                        <input type="hidden" name="delete_test" value="1">
                                                        <input type="hidden" name="test_id" value="<?php echo $t['id']; ?>">
                                                        <button type="submit" class="btn-action-del" title="Delete Test">
                                                            <i class="fa-solid fa-trash-can"></i> Delete
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr id="noTestsRow"><td colspan="7" class="empty-state">No tests found in the database.</td></tr>
                                        <?php endif; ?>
                                        <tr id="noResultsRow" style="display: none;"><td colspan="7" class="empty-state">No tests match your search criteria.</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Bar for Tests -->
                            <div class="table-pagination-bar" id="testsPaginationBar">
                                <div class="page-size-selector">
                                    <span>Show</span>
                                    <select id="testsPageSize" class="page-size-select" onchange="changeTestsPageSize(this.value)">
                                        <option value="10">10</option>
                                        <option value="20" selected>20</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span>per page</span>
                                </div>

                                <div class="pagination-info" id="testsPaginationInfo">
                                    Showing <strong>1</strong> to <strong>20</strong> of <strong><?php echo count($allTests); ?></strong> tests
                                </div>

                                <div class="pagination-controls" id="testsPaginationControls">
                                    <!-- Rendered dynamically via JS -->
                                </div>
                            </div>
                        </div>
                <div class="tab-panel" id="tab-mappings">
                    <div class="section-split">
                        <!-- Top: Map Test Form -->
                        <div class="admin-form-card">
                            <div class="form-card-header">
                                <h3><i class="fa-solid fa-link" style="color: #f59e0b; font-size: 18px;"></i> Link Test to Product Sector</h3>
                                <span class="form-card-badge"><i class="fa-solid fa-diagram-project" style="color: #f59e0b;"></i> Front-End Mapping</span>
                            </div>
                            <form method="POST">
                                <input type="hidden" name="map_test" value="1">
                                <div class="admin-form-row">
                                    <div class="admin-form-group" style="flex: 1.2;">
                                        <label>Select Product Sector <span style="color:#ef4444;">*</span></label>
                                        <select name="product_id" class="admin-form-control" required>
                                            <option value="">-- Select Product --</option>
                                            <?php foreach($products as $p): ?>
                                                <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="admin-form-group" style="flex: 1.5;">
                                        <label>Select Test <span style="color:#ef4444;">*</span></label>
                                        <select name="test_id" class="admin-form-control" required>
                                            <option value="">-- Select Test --</option>
                                            <?php foreach($allTests as $t): ?>
                                                <option value="<?php echo $t['id']; ?>">[<?php echo htmlspecialchars($t['discipline_name'] ?? 'General'); ?>] <?php echo htmlspecialchars($t['name']); ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </div>
                                    <div class="admin-form-group" style="flex: 0.8; margin-bottom: 0;">
                                        <button type="submit" class="btn-submit" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25);">
                                            <i class="fa-solid fa-link"></i> Link Test
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>

                        <!-- Right: Active Mappings Table with Search & Filter -->
                        <div class="card table-card" style="margin-top: 0;">
                            <div class="card-header-modern">
                                <div class="header-title-sub">
                                    <h3><i class="fa-solid fa-list-check" style="color: #f59e0b; font-size: 18px;"></i> Active Front-End Mappings</h3>
                                    <span id="mappings-count-badge" class="badge-discipline" style="background: #fffbeb; color: #b45309; border-color: #fef3c7; margin-top: 5px;"><?php echo count($mappings); ?> Active Links</span>
                                </div>

                                <!-- Filter by product -->
                                <div style="display: flex; gap: 10px; align-items: center; flex-wrap: wrap;">
                                    <select id="mappingProductFilter" onchange="filterMappingsTable()" class="filter-select" style="max-width: 250px;">
                                        <option value="">All Product Sectors</option>
                                        <?php foreach ($products as $p): ?>
                                            <option value="<?php echo htmlspecialchars(strtolower($p['name'])); ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                                        <?php endforeach; ?>
                                    </select>

                                    <div class="search-pill-input">
                                        <i class="fa-solid fa-magnifying-glass"></i>
                                        <input type="text" id="mappingSearchInput" placeholder="Search test name..." onkeyup="filterMappingsTable()">
                                    </div>
                                </div>
                            </div>

                            <div class="table-responsive table-scroll-container">
                                <table class="admin-table" id="mappingsDirectoryTable">
                                    <thead>
                                        <tr>
                                            <th style="width: 50px; text-align: center;">S.No</th>
                                            <th>Product Sector</th>
                                            <th>Category</th>
                                            <th>Test Name</th>
                                            <th style="text-align: center; width: 90px;">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (!empty($mappings)): ?>
                                            <?php $msno = 1; foreach($mappings as $m): ?>
                                            <tr class="mapping-table-row" data-product="<?php echo htmlspecialchars(strtolower($m['product_name'])); ?>" data-test="<?php echo htmlspecialchars(strtolower($m['test_name'])); ?>">
                                                <td style="text-align: center; font-weight: 700; color: #94a3b8;" class="mapping-sno"><?php echo $msno++; ?></td>
                                                <td><span class="badge-sector"><i class="fa-solid fa-layer-group"></i> <?php echo htmlspecialchars($m['product_name']); ?></span></td>
                                                <td><span class="badge-discipline"><?php echo htmlspecialchars($m['disc_name'] ?? 'General'); ?></span></td>
                                                <td><strong style="color: #0f172a; font-weight: 600;"><?php echo htmlspecialchars($m['test_name']); ?></strong></td>
                                                <td style="text-align: center;">
                                                    <form method="POST" style="display:inline;" onsubmit="return confirm('Unmap this test from <?php echo addslashes(htmlspecialchars($m['product_name'])); ?>?');">
                                                        <input type="hidden" name="unmap_test" value="1">
                                                        <input type="hidden" name="product_id" value="<?php echo $m['product_id']; ?>">
                                                        <input type="hidden" name="test_id" value="<?php echo $m['test_id']; ?>">
                                                        <button type="submit" class="btn-action-del" title="Unmap Test">
                                                            <i class="fa-solid fa-link-slash"></i> Unmap
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <tr><td colspan="5" class="empty-state">No product-test mappings found.</td></tr>
                                        <?php endif; ?>
                                        <tr id="noMappingResultsRow" style="display: none;"><td colspan="5" class="empty-state">No mappings match your filter criteria.</td></tr>
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination Bar for Mappings -->
                            <div class="table-pagination-bar" id="mappingsPaginationBar">
                                <div class="page-size-selector">
                                    <span>Show</span>
                                    <select id="mappingsPageSize" class="page-size-select" onchange="changeMappingsPageSize(this.value)">
                                        <option value="15">15</option>
                                        <option value="25" selected>25</option>
                                        <option value="50">50</option>
                                        <option value="100">100</option>
                                    </select>
                                    <span>per page</span>
                                </div>

                                <div class="pagination-info" id="mappingsPaginationInfo">
                                    Showing <strong>1</strong> to <strong>25</strong> of <strong><?php echo count($mappings); ?></strong> mappings
                                </div>

                                <div class="pagination-controls" id="mappingsPaginationControls">
                                    <!-- Rendered dynamically via JS -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>
</div>

<!-- Edit Representative Product Modal -->
<div id="editRepModal" style="display:none; position:fixed; inset:0; background:rgba(15,23,42,0.6); z-index:9999; align-items:center; justify-content:center; padding:20px;">
    <div style="background:#fff; border-radius:16px; max-width:560px; width:100%; padding:28px; box-shadow:0 20px 50px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:18px; border-bottom:1px solid #e2e8f0; padding-bottom:12px;">
            <h3 style="margin:0; font-size:18px; color:#0f172a;"><i class="fa-solid fa-pen-to-square" style="color:#2563eb; margin-right:8px;"></i>Edit Representative Product</h3>
            <button type="button" onclick="closeEditRepModal()" style="background:none; border:none; font-size:22px; cursor:pointer; color:#64748b;">&times;</button>
        </div>
        <form method="POST" enctype="multipart/form-data">
            <input type="hidden" name="update_rep_product" value="1">
            <input type="hidden" name="rep_id" id="edit_rep_id">
            <div class="admin-form-group" style="margin-bottom:14px;">
                <label>Product Sector <span style="color:#ef4444;">*</span></label>
                <select name="product_id" id="edit_rep_product_id" class="admin-form-control" required>
                    <?php foreach ($products as $p): ?>
                        <option value="<?php echo $p['id']; ?>"><?php echo htmlspecialchars($p['name']); ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="admin-form-group" style="margin-bottom:14px;">
                <label>Representative Product Name <span style="color:#ef4444;">*</span></label>
                <input type="text" name="rep_name" id="edit_rep_name" class="admin-form-control" required>
            </div>
            <div class="admin-form-group" style="margin-bottom:14px;">
                <label>Upload / Replace Standards PDF (Optional)</label>
                <div id="edit_rep_current_pdf" style="margin-bottom: 8px; font-size: 12.5px;"></div>
                <input type="file" name="standard_pdf" accept=".pdf" class="admin-form-control" style="padding: 8px 10px;">
            </div>
            <div class="admin-form-group" style="margin-bottom:20px;">
                <label>Description <span style="color:#ef4444;">*</span></label>
                <textarea name="rep_description" id="edit_rep_description" class="admin-form-control" rows="4" required></textarea>
            </div>
            <div style="display:flex; justify-content:flex-end; gap:10px;">
                <button type="button" onclick="closeEditRepModal()" style="padding:10px 18px; border:1px solid #cbd5e1; background:#fff; border-radius:8px; cursor:pointer; font-weight:600;">Cancel</button>
                <button type="submit" class="btn-submit"><i class="fa-solid fa-check"></i> Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
function filterRepProductsTable() {
    const q = (document.getElementById('repSearchInput').value || '').toLowerCase().trim();
    const sector = (document.getElementById('repSectorFilter').value || '').toLowerCase().trim();
    const rows = document.querySelectorAll('.rep-table-row');
    let visible = 0;
    rows.forEach(row => {
        const rowSector = row.getAttribute('data-sector') || '';
        const rowName = row.getAttribute('data-name') || '';
        const matchSector = !sector || rowSector === sector;
        const matchQ = !q || rowName.includes(q) || rowSector.includes(q);
        if (matchSector && matchQ) {
            row.style.display = '';
            visible++;
            const sno = row.querySelector('.rep-sno');
            if (sno) sno.textContent = visible;
        } else {
            row.style.display = 'none';
        }
    });
    const noRow = document.getElementById('noRepResultsRow');
    if (noRow) noRow.style.display = (visible === 0 && rows.length > 0) ? '' : 'none';
    const badge = document.getElementById('rep-count-badge');
    if (badge) badge.textContent = visible + ' Total';
}

function openEditRepModal(data) {
    document.getElementById('edit_rep_id').value = data.id;
    document.getElementById('edit_rep_product_id').value = data.product_id;
    document.getElementById('edit_rep_name').value = data.name;
    document.getElementById('edit_rep_description').value = data.description;
    const pdfBox = document.getElementById('edit_rep_current_pdf');
    if (data.pdf_url) {
        pdfBox.innerHTML = '<span style="color:#475569; font-weight:600;">Current file: </span><a href="' + data.pdf_url + '" target="_blank" style="color:#2563eb; font-weight:600; text-decoration:none;"><i class="fa-solid fa-file-pdf" style="color:#ef4444; margin-right:4px;"></i>' + (data.pdf_label || 'View PDF') + '</a>';
    } else {
        pdfBox.innerHTML = '<span style="color:#94a3b8;">No PDF attached yet</span>';
    }
    document.getElementById('editRepModal').style.display = 'flex';
}

function closeEditRepModal() {
    document.getElementById('editRepModal').style.display = 'none';
}

// Tab Switching
function switchCatalogTab(tabId) {
    document.querySelectorAll('.tab-panel').forEach(panel => panel.classList.remove('active'));
    document.querySelectorAll('.catalog-tab-btn').forEach(btn => btn.classList.remove('active'));
    
    const targetPanel = document.getElementById(tabId);
    if (targetPanel) targetPanel.classList.add('active');

    const targetBtn = document.getElementById('btn-' + tabId);
    if (targetBtn) targetBtn.classList.add('active');

    // Save in sessionStorage so page reload stays on the same tab
    sessionStorage.setItem('active_catalog_tab', tabId);
}

// Always show Representative Products by default
document.addEventListener('DOMContentLoaded', function() {
    switchCatalogTab('tab-rep-products');
});

// ==========================================
// PAGINATION & FILTER LOGIC: TESTS DIRECTORY
// ==========================================
let currentTestsPage = 1;
let testsPageSize = 20;
let matchingTestRows = [];

function initTestsPagination() {
    filterTestsTable();
}

function changeTestsPageSize(size) {
    testsPageSize = parseInt(size);
    currentTestsPage = 1;
    renderTestsPage();
}

function goToTestsPage(page) {
    const totalPages = Math.ceil(matchingTestRows.length / testsPageSize) || 1;
    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;
    currentTestsPage = page;
    renderTestsPage();
}

function renderTestsPage() {
    const allRows = document.querySelectorAll('.test-table-row');
    allRows.forEach(row => row.style.display = 'none');

    const total = matchingTestRows.length;
    const totalPages = Math.ceil(total / testsPageSize) || 1;
    if (currentTestsPage > totalPages) currentTestsPage = totalPages;

    const startIndex = (currentTestsPage - 1) * testsPageSize;
    const endIndex = Math.min(startIndex + testsPageSize, total);

    for (let i = startIndex; i < endIndex; i++) {
        matchingTestRows[i].style.display = '';
        const snoEl = matchingTestRows[i].querySelector('.test-sno');
        if (snoEl) snoEl.textContent = i + 1;
    }

    const noResultsRow = document.getElementById('noResultsRow');
    if (noResultsRow) {
        noResultsRow.style.display = (total === 0 && allRows.length > 0) ? '' : 'none';
    }

    // Info Text
    const infoEl = document.getElementById('testsPaginationInfo');
    if (infoEl) {
        if (total === 0) {
            infoEl.innerHTML = 'Showing <strong>0</strong> tests';
        } else {
            infoEl.innerHTML = `Showing <strong>${startIndex + 1}</strong> to <strong>${endIndex}</strong> of <strong>${total}</strong> tests`;
        }
    }

    // Controls
    const controlsEl = document.getElementById('testsPaginationControls');
    if (controlsEl) {
        let html = '';
        html += `<button type="button" class="pagination-btn" onclick="goToTestsPage(${currentTestsPage - 1})" ${currentTestsPage <= 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left"></i></button>`;

        let startP = Math.max(1, currentTestsPage - 2);
        let endP = Math.min(totalPages, currentTestsPage + 2);

        if (startP > 1) {
            html += `<button type="button" class="pagination-btn" onclick="goToTestsPage(1)">1</button>`;
            if (startP > 2) html += `<span style="padding: 0 4px; color: #94a3b8;">...</span>`;
        }

        for (let p = startP; p <= endP; p++) {
            html += `<button type="button" class="pagination-btn ${p === currentTestsPage ? 'active' : ''}" onclick="goToTestsPage(${p})">${p}</button>`;
        }

        if (endP < totalPages) {
            if (endP < totalPages - 1) html += `<span style="padding: 0 4px; color: #94a3b8;">...</span>`;
            html += `<button type="button" class="pagination-btn" onclick="goToTestsPage(${totalPages})">${totalPages}</button>`;
        }

        html += `<button type="button" class="pagination-btn" onclick="goToTestsPage(${currentTestsPage + 1})" ${currentTestsPage >= totalPages ? 'disabled' : ''}><i class="fa-solid fa-chevron-right"></i></button>`;
        controlsEl.innerHTML = html;
    }
}

// Filter Tests Table
function filterTestsTable() {
    const searchInput = document.getElementById('testSearchInput').value.toLowerCase().trim();
    const categoryFilter = document.getElementById('testCategoryFilter').value.toLowerCase().trim();
    const rows = document.querySelectorAll('.test-table-row');
    const countBadge = document.getElementById('tests-count-badge');
    
    matchingTestRows = [];

    rows.forEach(row => {
        const cat = row.getAttribute('data-category') || '';
        const name = row.getAttribute('data-name') || '';
        const std = row.getAttribute('data-standard') || '';

        const matchesCat = !categoryFilter || cat.includes(categoryFilter);
        const matchesSearch = !searchInput || name.includes(searchInput) || std.includes(searchInput);

        if (matchesCat && matchesSearch) {
            matchingTestRows.push(row);
        }
    });

    if (countBadge) {
        if (searchInput || categoryFilter) {
            countBadge.textContent = `${matchingTestRows.length} of ${rows.length} Tests`;
        } else {
            countBadge.textContent = `${rows.length} Total Tests`;
        }
    }

    currentTestsPage = 1;
    renderTestsPage();
}

function resetTestsFilter() {
    document.getElementById('testSearchInput').value = '';
    document.getElementById('testCategoryFilter').value = '';
    filterTestsTable();
}

// ==========================================
// PAGINATION & FILTER LOGIC: TEST MAPPINGS
// ==========================================
let currentMappingsPage = 1;
let mappingsPageSize = 25;
let matchingMappingRows = [];

function initMappingsPagination() {
    filterMappingsTable();
}

function changeMappingsPageSize(size) {
    mappingsPageSize = parseInt(size);
    currentMappingsPage = 1;
    renderMappingsPage();
}

function goToMappingsPage(page) {
    const totalPages = Math.ceil(matchingMappingRows.length / mappingsPageSize) || 1;
    if (page < 1) page = 1;
    if (page > totalPages) page = totalPages;
    currentMappingsPage = page;
    renderMappingsPage();
}

function renderMappingsPage() {
    const allRows = document.querySelectorAll('.mapping-table-row');
    allRows.forEach(row => row.style.display = 'none');

    const total = matchingMappingRows.length;
    const totalPages = Math.ceil(total / mappingsPageSize) || 1;
    if (currentMappingsPage > totalPages) currentMappingsPage = totalPages;

    const startIndex = (currentMappingsPage - 1) * mappingsPageSize;
    const endIndex = Math.min(startIndex + mappingsPageSize, total);

    for (let i = startIndex; i < endIndex; i++) {
        matchingMappingRows[i].style.display = '';
        const snoEl = matchingMappingRows[i].querySelector('.mapping-sno');
        if (snoEl) snoEl.textContent = i + 1;
    }

    const noResultsRow = document.getElementById('noMappingResultsRow');
    if (noResultsRow) {
        noResultsRow.style.display = (total === 0 && allRows.length > 0) ? '' : 'none';
    }

    // Info Text
    const infoEl = document.getElementById('mappingsPaginationInfo');
    if (infoEl) {
        if (total === 0) {
            infoEl.innerHTML = 'Showing <strong>0</strong> mappings';
        } else {
            infoEl.innerHTML = `Showing <strong>${startIndex + 1}</strong> to <strong>${endIndex}</strong> of <strong>${total}</strong> mappings`;
        }
    }

    // Controls
    const controlsEl = document.getElementById('mappingsPaginationControls');
    if (controlsEl) {
        let html = '';
        html += `<button type="button" class="pagination-btn" onclick="goToMappingsPage(${currentMappingsPage - 1})" ${currentMappingsPage <= 1 ? 'disabled' : ''}><i class="fa-solid fa-chevron-left"></i></button>`;

        let startP = Math.max(1, currentMappingsPage - 2);
        let endP = Math.min(totalPages, currentMappingsPage + 2);

        if (startP > 1) {
            html += `<button type="button" class="pagination-btn" onclick="goToMappingsPage(1)">1</button>`;
            if (startP > 2) html += `<span style="padding: 0 4px; color: #94a3b8;">...</span>`;
        }

        for (let p = startP; p <= endP; p++) {
            html += `<button type="button" class="pagination-btn ${p === currentMappingsPage ? 'active' : ''}" onclick="goToMappingsPage(${p})">${p}</button>`;
        }

        if (endP < totalPages) {
            if (endP < totalPages - 1) html += `<span style="padding: 0 4px; color: #94a3b8;">...</span>`;
            html += `<button type="button" class="pagination-btn" onclick="goToMappingsPage(${totalPages})">${totalPages}</button>`;
        }

        html += `<button type="button" class="pagination-btn" onclick="goToMappingsPage(${currentMappingsPage + 1})" ${currentMappingsPage >= totalPages ? 'disabled' : ''}><i class="fa-solid fa-chevron-right"></i></button>`;
        controlsEl.innerHTML = html;
    }
}

// Filter Mappings Table
function filterMappingsTable() {
    const productFilter = document.getElementById('mappingProductFilter').value.toLowerCase().trim();
    const searchInput = document.getElementById('mappingSearchInput').value.toLowerCase().trim();
    const rows = document.querySelectorAll('.mapping-table-row');
    const countBadge = document.getElementById('mappings-count-badge');

    matchingMappingRows = [];

    rows.forEach(row => {
        const prod = row.getAttribute('data-product') || '';
        const test = row.getAttribute('data-test') || '';

        const matchesProd = !productFilter || prod.includes(productFilter);
        const matchesSearch = !searchInput || test.includes(searchInput);

        if (matchesProd && matchesSearch) {
            matchingMappingRows.push(row);
        }
    });

    if (countBadge) {
        if (productFilter || searchInput) {
            countBadge.textContent = `${matchingMappingRows.length} of ${rows.length} Mappings`;
        } else {
            countBadge.textContent = `${rows.length} Total Mappings`;
        }
    }

    currentMappingsPage = 1;
    renderMappingsPage();
}

// Init on Load
document.addEventListener('DOMContentLoaded', function() {
    initTestsPagination();
    initMappingsPagination();
});
</script>

</body>
</html>
