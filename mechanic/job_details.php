<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'mechanic'){
    header("Location: ../login.php");
    exit();
}

$booking_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
$mech_id = $_SESSION['user_id'];
$msg = "";

// --- LOGIC 1: ADDING A PART ---
if(isset($_POST['add_part'])){
    $part_id = intval($_POST['selected_part']);
    $part_res = $conn->query("SELECT * FROM inventory WHERE id = $part_id");
    $part = $part_res->fetch_assoc();

    if($part['stock_qty'] > 0){
        $price = $part['sell_price'];
        // Insert item into job_items
        $conn->query("INSERT INTO job_items (booking_id, part_id, price_at_time) VALUES ($booking_id, $part_id, $price)");
        // Deduct from stock
        $conn->query("UPDATE inventory SET stock_qty = stock_qty - 1 WHERE id = $part_id");
        header("Location: job_details.php?id=$booking_id&msg=Part+Added");
        exit();
    } else {
        $msg = "Error: Part is out of stock!";
    }
}

// --- LOGIC 2: REMOVING A PART (Stock Restoration) ---
if(isset($_GET['remove_item'])){
    $item_id = intval($_GET['remove_item']);
    $part_id = intval($_GET['pid']);
    
    // 1. Delete from job items
    $conn->query("DELETE FROM job_items WHERE id = $item_id");
    // 2. Restore stock to inventory
    $conn->query("UPDATE inventory SET stock_qty = stock_qty + 1 WHERE id = $part_id");
    
    header("Location: job_details.php?id=$booking_id&msg=Part+Removed+and+Stock+Restored");
    exit();
}

// --- LOGIC 3: FINALIZE DIAGNOSIS (Status -> Awaiting Payment) ---
if(isset($_POST['send_quote'])){
    $labor = mysqli_real_escape_string($conn, $_POST['labor_cost']);
    $notes = mysqli_real_escape_string($conn, $_POST['mech_notes']);
    
    // Update status to 'Awaiting Payment' as requested
    $conn->query("UPDATE bookings SET 
        labor_cost = '$labor', 
        status = 'Awaiting Payment', 
        billing_status = 'Awaiting Payment' 
        WHERE id = $booking_id");
    
    header("Location: dashboard.php?msg=Quote+Sent+to+Customer");
    exit();
}

// --- ✅ NEW LOGIC 4: FINAL WORK COMPLETION (Display after Payment) ---
if(isset($_POST['mark_finished'])){
    // 1. Set Job Status to 'Completed'
    // 2. Set Mechanic status back to 'Available' in users table
    $conn->query("UPDATE bookings SET status = 'Completed' WHERE id = $booking_id");
    $conn->query("UPDATE users SET status='Available' WHERE id='$mech_id'");
    
    header("Location: dashboard.php?msg=Vehicle+Ready+for+Pickup");
    exit();
}

// --- DATA FETCHING ---
$job = $conn->query("SELECT b.*, u.full_name FROM bookings b JOIN users u ON b.user_id = u.id WHERE b.id = $booking_id")->fetch_assoc();
$items_used = $conn->query("SELECT ji.*, i.part_name FROM job_items ji JOIN inventory i ON ji.part_id = i.id WHERE ji.booking_id = $booking_id");
$inventory = $conn->query("SELECT * FROM inventory WHERE stock_qty > 0 ORDER BY part_name ASC");

// Calculate total of parts for JS use
$parts_total = 0;
$items_list = [];
while($item = $items_used->fetch_assoc()){
    $parts_total += $item['price_at_time'];
    $items_list[] = $item;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Diagnosis Report | #<?php echo $booking_id; ?></title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <style>
        .container { max-width: 1200px; margin: 40px auto; padding: 0 20px; }
        .job-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; flex-wrap: wrap; gap: 15px; }
        
        /* Grid for Desktop */
        .layout-grid { display: grid; grid-template-columns: 1.2fr 1fr; gap: 30px; align-items: start; }

        .part-item { 
            display: flex; justify-content: space-between; align-items: center; 
            padding: 15px; border-bottom: 1px solid #eee; background: #fff;
        }
        .btn-delete-small { color: var(--primary-red); font-size: 12px; font-weight: 700; cursor: pointer; border: none; background: none; }

        .total-display-card { 
            background: #2c3e50; color: white; padding: 25px; border-radius: 12px; margin-top: 20px;
        }
        .total-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 14px; opacity: 0.8; }
        .grand-total-row { display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; border-top: 1px solid #444; font-size: 22px; font-weight: 700; color: #2ecc71; }

        /* ✅ STYLE FOR PAYMENT CONFIRMATION BOX */
        .payment-verified-box {
            background: #d4edda; border: 2px dashed #28a745; padding: 25px; border-radius: 15px; 
            text-align: center; margin-bottom: 30px;
        }

        @media (max-width: 992px) { .layout-grid { grid-template-columns: 1fr; } }
    </style>
</head>
<body>
    <?php include("includes/mech_nav.php"); ?>

    <div class="container">

        <!-- ✅ DISPLAY THIS SECTION ONLY AFTER CUSTOMER PAYS -->
        <?php if($job['status'] == 'Payment Completed'): ?>
            <div class="payment-verified-box">
                <h2 style="color: #155724; margin: 0 0 10px 0;">💰 Payment Verified!</h2>
                <p style="color: #155724; margin-bottom: 20px;">The customer has successfully settled the bill. You may now complete the repair and release the vehicle.</p>
                <form method="POST">
                    <button type="submit" name="mark_finished" class="btn" style="background:#28a745; color:white; padding: 15px 40px; font-size: 18px; font-weight:700; border-radius:50px; cursor:pointer; border:none;">
                        ✔ Repair Complete - Release Vehicle
                    </button>
                </form>
            </div>
        <?php endif; ?>

        <div class="job-header">
            <div>
                <a href="dashboard.php" style="color:var(--primary-blue); font-size:14px; font-weight:600;">← Back to Workshop</a>
                <h1 style="margin: 5px 0;">Diagnosis for <?php echo htmlspecialchars($job['car_model']); ?></h1>
            </div>
            <div class="status-pill pending">Status: <?php echo $job['status']; ?></div>
        </div>

        <?php if(isset($_GET['msg'])) echo "<div class='card' style='background:#d4edda; color:#155724; margin-bottom:20px;'>".htmlspecialchars($_GET['msg'])."</div>"; ?>

        <div class="layout-grid">
            
            <!-- LEFT: PARTS MANAGEMENT -->
            <div class="card">
                <h3 style="margin-bottom: 20px;">1. Itemize Spare Parts</h3>
                
                <!-- Maintain the original add parts form -->
                <form method="POST">
                    <div style="display:flex; gap:10px;">
                        <select name="selected_part" required style="flex:1; padding:12px; border-radius:8px; border:1px solid #ddd;">
                            <option value="">-- Search & Select Part --</option>
                            <?php while($inv = $inventory->fetch_assoc()): ?>
                                <option value="<?php echo $inv['id']; ?>">
                                    <?php echo $inv['part_name']; ?> (<?php echo number_format($inv['sell_price']); ?> CFA)
                                </option>
                            <?php endwhile; ?>
                        </select>
                        <button type="submit" name="add_part" class="btn btn-primary">Add</button>
                    </div>
                </form>

                <div style="margin-top: 30px;">
                    <h4>Selected Parts for this Repair:</h4>
                    <div style="margin-top: 15px; border: 1px solid #eee; border-radius: 8px; overflow: hidden;">
                        <?php if(count($items_list) > 0): ?>
                            <?php foreach($items_list as $item): ?>
                                <div class="part-item">
                                    <div>
                                        <strong><?php echo $item['part_name']; ?></strong><br>
                                        <small style="color:#777;"><?php echo number_format($item['price_at_time']); ?> CFA</small>
                                    </div>
                                    <a href="?id=<?php echo $booking_id; ?>&remove_item=<?php echo $item['id']; ?>&pid=<?php echo $item['part_id']; ?>" 
                                       class="btn-delete-small" onclick="return confirm('Restore this part to inventory?')">Remove</a>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <p style="padding: 20px; color: #999; text-align: center;">No parts added yet.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <!-- RIGHT: LABOR & REAL-TIME TOTAL -->
            <div class="card" style="border-top: 5px solid var(--primary-red);">
                <h3>2. Labor Cost & Finalize</h3>
                <form method="POST" action="">
                    <div style="margin: 20px 0;">
                        <label><strong>Labour / Service Fee (CFA)</strong></label>
                        <!-- ID 'laborInput' used for JavaScript calculation -->
                        <input type="number" id="laborInput" name="labor_cost" 
                               value="<?php echo $job['labor_cost']; ?>" 
                               placeholder="Enter your service fee..." required 
                               style="width:100%; padding:15px; font-size:20px; border-radius:8px; border:2px solid #ddd; margin-top:10px;">
                    </div>

                    <div style="margin: 20px 0;">
                        <label><strong>Internal Diagnosis Notes</strong></label>
                        <textarea name="mech_notes" rows="3" style="width:100%; padding:12px; border-radius:8px; border:1px solid #ddd; margin-top:10px;" placeholder="Briefly explain what was fixed..."></textarea>
                    </div>

                    <!-- REAL TIME CALCULATION CARD -->
                    <div class="total-display-card">
                        <div class="total-row">
                            <span>Total Parts Cost:</span>
                            <span><?php echo number_format($parts_total); ?> CFA</span>
                        </div>
                        <div class="total-row">
                            <span>Labor Fee:</span>
                            <span id="laborDisplay">0 CFA</span>
                        </div>
                        <div class="grand-total-row">
                            <span>GRAND TOTAL:</span>
                            <span id="grandTotalDisplay"><?php echo number_format($parts_total); ?> CFA</span>
                        </div>
                    </div>

                    <!-- Button only active if not already paid -->
                    <?php if($job['status'] != 'Payment Completed' && $job['status'] != 'Completed'): ?>
                        <button type="submit" name="send_quote" class="btn btn-red" 
                                style="width:100%; margin-top:25px; padding:18px; font-size:16px;"
                                onclick="return confirm('Finish diagnosis? Status will change to Awaiting Payment.')">
                            Finalize & Request Payment
                        </button>
                    <?php endif; ?>
                </form>
            </div>

        </div>
    </div>

    <!-- JAVASCRIPT FOR REAL-TIME CALCULATION -->
    <script>
        const partsTotal = <?php echo $parts_total; ?>;
        const laborInput = document.getElementById('laborInput');
        const laborDisplay = document.getElementById('laborDisplay');
        const grandTotalDisplay = document.getElementById('grandTotalDisplay');

        function calculateRealTime() {
            const laborValue = parseInt(laborInput.value) || 0;
            const grandTotal = partsTotal + laborValue;

            // Format numbers for the UI
            laborDisplay.innerText = laborValue.toLocaleString() + " CFA";
            grandTotalDisplay.innerText = grandTotal.toLocaleString() + " CFA";
        }

        // Listen for typing in the labor field
        laborInput.addEventListener('input', calculateRealTime);
        
        // Run once on load to show initial total
        calculateRealTime();
    </script>
</body>
</html>