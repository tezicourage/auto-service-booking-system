<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'admin'){
    header("Location: ../login.php");
    exit();
}

$msg = "";
$edit_mode = false;
$edit_id = "";
$e_name = $e_desc = $e_buy = $e_sell = $e_qty = $e_min = $e_img = "";

// ==========================================
// 1. EDIT MODE: Fetch data for the form
// ==========================================
if(isset($_GET['edit'])){
    $edit_mode = true;
    $edit_id = intval($_GET['edit']);
    $res = $conn->query("SELECT * FROM inventory WHERE id = $edit_id");
    $data = $res->fetch_assoc();
    
    $e_name = $data['part_name'];
    $e_desc = $data['description'];
    $e_buy  = $data['buy_price'];
    $e_sell = $data['sell_price'];
    $e_qty  = $data['stock_qty'];
    $e_min  = $data['min_stock_level'];
    $e_img  = $data['image_path'];
}

// ==========================================
// 2. CREATE or UPDATE Logic
// ==========================================
if(isset($_POST['save_part'])){
    $name = mysqli_real_escape_string($conn, $_POST['part_name']);
    $desc = mysqli_real_escape_string($conn, $_POST['description']);
    $buy  = $_POST['buy_price'];
    $sell = $_POST['sell_price'];
    $qty  = $_POST['stock_qty'];
    $min  = $_POST['min_stock_level'];

    if(!empty($_FILES['part_image']['name'])){
        $image_name = time() . '_' . $_FILES['part_image']['name'];
        move_uploaded_file($_FILES['part_image']['tmp_name'], "../assets/images/" . $image_name);
    } else {
        $image_name = $_POST['existing_image'] ?? 'default_part.jpg';
    }

    if(isset($_POST['part_id']) && !empty($_POST['part_id'])){
        $id = intval($_POST['part_id']);
        $sql = "UPDATE inventory SET part_name='$name', description='$desc', buy_price='$buy', 
                sell_price='$sell', stock_qty='$qty', min_stock_level='$min', image_path='$image_name' WHERE id=$id";
        $msg = "Inventory Updated Successfully!";
    } else {
        $sql = "INSERT INTO inventory (part_name, description, buy_price, sell_price, stock_qty, min_stock_level, image_path) 
                VALUES ('$name', '$desc', '$buy', '$sell', '$qty', '$min', '$image_name')";
        $msg = "New Part Added to Catalog!";
    }
    
    $conn->query($sql);
    header("Location: manage_inventory.php?msg=" . urlencode($msg));
    exit();
}

// ==========================================
// 3. DELETE Logic
// ==========================================
if(isset($_GET['delete'])){
    $id = intval($_GET['delete']);
    $conn->query("DELETE FROM inventory WHERE id = $id");
    header("Location: manage_inventory.php?msg=Item Removed");
    exit();
}

// Fetch all parts for the table
$parts = $conn->query("SELECT * FROM inventory ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Manager | NCYMOTORS</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary-blue: #004aad;
            --primary-red: #c0392b;
            --dark-bg: #1a1a1a;
            --light-bg: #f4f6f9;
            --sidebar-width: 260px;
            --card-shadow: 0 4px 15px rgba(0,0,0,0.05);
            --card-radius: 15px;
            --transition: all 0.3s ease;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; }

        body { 
            font-family: Arial, Helvetica, sans-serif; 
            background-color: var(--light-bg); 
            color: #333; 
        }

        /* --- LAYOUT WRAPPER --- */
        .admin-layout {
            display: flex;
            min-height: 100vh;
        }

        /* --- CONTENT AREA --- */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 40px;
            width: 100%;
            transition: var(--transition);
        }

        .header-top {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            flex-wrap: wrap;
            gap: 15px;
        }

        .welcome-msg h1 { font-size: 28px; color: #222; }
        .welcome-msg p { color: #777; font-size: 14px; }

        /* --- CARDS --- */
        .card {
            background: white;
            padding: 30px;
            border-radius: var(--card-radius);
            box-shadow: var(--card-shadow);
            margin-bottom: 30px;
            border-top: 4px solid var(--primary-red);
        }

        .form-grid { 
            display: grid; 
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); 
            gap: 20px; 
            margin-bottom: 15px; 
        }

        .input-group label { 
            display: block; 
            font-size: 11px; 
            font-weight: bold; 
            margin-bottom: 8px; 
            color: #555; 
            text-transform: uppercase; 
        }

        input, textarea { 
            width: 100%; 
            padding: 12px; 
            border: 1px solid #ccc; 
            border-radius: 6px; 
            font-family: Arial, sans-serif; 
            font-size: 14px;
        }

        /* --- TABLE UPGRADE --- */
        .table-responsive { 
            width: 100%; 
            overflow-x: auto; 
            border-radius: 10px; 
            background: white;
        }

        .inventory-table { 
            width: 100%; 
            border-collapse: collapse; 
            min-width: 850px; 
        }

        .inventory-table th { 
            background: #333; 
            color: white; 
            text-align: left; 
            padding: 15px; 
            font-size: 12px; 
            text-transform: uppercase; 
        }

        .inventory-table td { 
            padding: 15px; 
            border-bottom: 1px solid #eee; 
            vertical-align: middle; 
        }

        .item-info { display: flex; align-items: center; gap: 15px; }
        .part-img-preview { width: 55px; height: 55px; object-fit: cover; border-radius: 6px; border: 1px solid #ddd; }
        
        .price-badge { display: inline-block; padding: 4px 10px; border-radius: 4px; font-size: 11px; font-weight: bold; margin-bottom: 3px; }
        .buy-price { background: #eef2f7; color: #555; }
        .sell-price { background: #fff0f0; color: var(--primary-red); }

        .status-badge { padding: 4px 10px; border-radius: 20px; font-size: 10px; font-weight: bold; text-transform: uppercase; }
        .status-low { background: #ffebee; color: #c0392b; }
        .status-ok { background: #e8f5e9; color: #2e7d32; }

        .btn-action { padding: 8px 12px; border-radius: 6px; font-size: 11px; font-weight: bold; text-decoration: none; display: inline-block; transition: 0.2s; }
        .btn-edit { background: var(--primary-blue); color: white; margin-right: 5px; }
        .btn-delete { background: #f8f9fa; color: #c0392b; border: 1px solid #ddd; }

        .btn-submit {
            background: var(--primary-blue);
            color: white;
            border: none;
            padding: 12px 30px;
            border-radius: 30px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .btn-submit:hover { opacity: 0.9; transform: scale(1.02); }

        /* ==========================================
           RESPONSIVENESS
           ========================================== */
        @media (max-width: 1024px) {
            .main-content { padding: 30px 20px; }
        }

        @media (max-width: 992px) {
            .main-content { 
                margin-left: 0; 
                width: 100%;
            }
            .header-top { margin-bottom: 25px; }
        }

        @media (max-width: 600px) {
            .welcome-msg h1 { font-size: 22px; }
            .card { padding: 20px; }
            .form-grid { grid-template-columns: 1fr; }
            .item-info { flex-direction: column; align-items: flex-start; gap: 10px; }
            .btn-submit { width: 100%; }
        }
    </style>
</head>
<body>

    <div class="admin-layout">
        <!-- SIDEBAR -->
        <?php include("includes/sidebar.php"); ?>

        <div class="main-content">
            
            <div class="header-top">
                <div class="welcome-msg">
                    <h1>Inventory Manager</h1>
                    <p>Track stock levels and financial performance.</p>
                </div>
                <div style="font-weight: 600; color: var(--primary-blue); font-size: 14px;">
                    📅 <?php echo date('F j, Y'); ?>
                </div>
            </div>

            <?php if(isset($_GET['msg'])): ?>
                <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 8px; margin-bottom: 25px; border-left: 5px solid #28a745; font-size: 14px;">
                    <strong>Success:</strong> <?php echo htmlspecialchars($_GET['msg']); ?>
                </div>
            <?php endif; ?>

            <!-- FORM CARD -->
            <div class="card" style="border-top-color: <?php echo $edit_mode ? '#27ae60' : 'var(--primary-red)'; ?>;">
                <h3 style="margin-bottom: 20px; font-size: 18px; color: #333;">
                    <?php echo $edit_mode ? "📝 Edit Item: " . htmlspecialchars($e_name) : "➕ Add New Part"; ?>
                </h3>
                
                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="part_id" value="<?php echo $edit_id; ?>">
                    <input type="hidden" name="existing_image" value="<?php echo $e_img; ?>">

                    <div class="form-grid">
                        <div class="input-group">
                            <label>Part Name</label>
                            <input type="text" name="part_name" value="<?php echo htmlspecialchars($e_name); ?>" placeholder="e.g. Brake Pads" required>
                        </div>
                        <div class="input-group">
                            <label>Buying Cost (CFA)</label>
                            <input type="number" name="buy_price" value="<?php echo $e_buy; ?>" placeholder="Cost price" required>
                        </div>
                        <div class="input-group">
                            <label>Selling Price (CFA)</label>
                            <input type="number" name="sell_price" value="<?php echo $e_sell; ?>" placeholder="Profit margin" required>
                        </div>
                        <div class="input-group">
                            <label>Stock Qty</label>
                            <input type="number" name="stock_qty" value="<?php echo $e_qty; ?>" placeholder="Current stock" required>
                        </div>
                        <div class="input-group">
                            <label>Low Stock Alert Level</label>
                            <input type="number" name="min_stock_level" value="<?php echo $e_min ? $e_min : '5'; ?>" required>
                        </div>
                        <div class="input-group">
                            <label>Part Image</label>
                            <input type="file" name="part_image" accept="image/*" <?php echo $edit_mode ? '' : 'required'; ?>>
                        </div>
                    </div>

                    <div class="input-group" style="margin-top: 10px;">
                        <label>Technical Description</label>
                        <textarea name="description" rows="2" placeholder="Compatibility, brand, or model info..." required><?php echo htmlspecialchars($e_desc); ?></textarea>
                    </div>

                    <div style="margin-top: 25px; display: flex; align-items: center; gap: 15px;">
                        <button type="submit" name="save_part" class="btn-submit" style="background: <?php echo $edit_mode ? '#27ae60' : 'var(--primary-blue)'; ?>;">
                            <?php echo $edit_mode ? "Update Product" : "Add to Database"; ?>
                        </button>
                        <?php if($edit_mode): ?>
                            <a href="manage_inventory.php" style="color: #888; text-decoration: none; font-size: 14px;">Cancel</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- TABLE CARD -->
            <div class="card" style="padding: 0; overflow: hidden; border-top: none;">
                <div class="table-responsive">
                    <table class="inventory-table">
                        <thead>
                            <tr>
                                <th>Item Overview</th>
                                <th>Price Margins</th>
                                <th>Quantity</th>
                                <th>Status</th>
                                <th>Control</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while($row = $parts->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <div class="item-info">
                                        <img src="../assets/images/<?php echo $row['image_path']; ?>" class="part-img-preview">
                                        <div>
                                            <strong style="color:var(--primary-blue); font-size: 15px;"><?php echo htmlspecialchars($row['part_name']); ?></strong>
                                            <small style="display:block; color:#999; margin-top: 3px;"><?php echo htmlspecialchars(substr($row['description'], 0, 40)); ?>...</small>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="price-badge buy-price">B: <?php echo number_format($row['buy_price']); ?></span><br>
                                    <span class="price-badge sell-price">S: <?php echo number_format($row['sell_price']); ?></span>
                                </td>
                                <td>
                                    <span style="font-weight:700; font-size:16px;"><?php echo $row['stock_qty']; ?></span>
                                </td>
                                <td>
                                    <?php if($row['stock_qty'] <= $row['min_stock_level']): ?>
                                        <span class="status-badge status-low">Low Stock</span>
                                    <?php else: ?>
                                        <span class="status-badge status-ok">Stable</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="?edit=<?php echo $row['id']; ?>" class="btn-action btn-edit">Edit</a>
                                    <a href="?delete=<?php echo $row['id']; ?>" class="btn-action btn-delete" onclick="return confirm('Remove this part from catalog?')">Delete</a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>

</body>
</html>