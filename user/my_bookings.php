<?php
if (session_status() === PHP_SESSION_NONE) { session_start(); }
include("../config/db.php");

// Security Check
if(!isset($_SESSION['user_id']) || $_SESSION['user_role'] != 'user'){
    header("Location: ../login.php");
    exit();
}

// ==========================================
// UPDATED PAYMENT PROCESSING LOGIC
// ==========================================
if (isset($_POST['confirm_payment'])) {
    $b_id = intval($_POST['booking_id']);
    $current_billing = $_POST['current_billing_status'];

    if ($current_billing == 'Awaiting Parts Payment') {
        // Step A: Customer pays for parts only
        $new_billing = 'Parts Paid';
        $new_status = 'In Progress'; // Mechanic continues working
    } else {
        // Step B: Final payment for Labor + Parts
        $new_billing = 'Settled';
        $new_status = 'Payment Completed'; // ✅ Requirement met
    }

    // Update both columns in the database
    $stmt = $conn->prepare("UPDATE bookings SET billing_status = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $new_billing, $new_status, $b_id);
    
    if ($stmt->execute()) {
        header("Location: my_bookings.php?paid=success");
        exit();
    }
}

$uid = $_SESSION['user_id'];
// Fetch bookings and calculate the sum of parts used from the job_items table
$stmt = $conn->prepare("SELECT b.*, 
    (SELECT SUM(price_at_time) FROM job_items WHERE booking_id = b.id) as parts_total
    FROM bookings b WHERE b.user_id = ? ORDER BY b.created_at DESC");
$stmt->bind_param("i", $uid);
$stmt->execute();
$bookings = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Invoices & Payments | NCYMOTORS</title>
    <link rel="stylesheet" href="../assets/css/global.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --momo-yellow: #ffcb05; --orange-main: #ff6600; }
        
        /* Modal Styles */
        #paymentModal {
            display: none; position: fixed; z-index: 3000; left: 0; top: 0;
            width: 100%; height: 100%; background: rgba(0,0,0,0.8);
        }
        .modal-content {
            background: white; margin: 10% auto; padding: 30px;
            width: 90%; max-width: 400px; border-radius: 15px; text-align: center;
            box-shadow: 0 10px 30px rgba(0,0,0,0.5);
        }
        .pay-option {
            display: flex; align-items: center; justify-content: center; gap: 15px;
            padding: 15px; margin: 10px 0; border-radius: 10px; cursor: pointer;
            font-weight: 700; border: 2px solid #eee; transition: 0.3s;
        }
        .momo:hover { border-color: var(--momo-yellow); background: #fffdf0; }
        .orange:hover { border-color: var(--orange-main); background: #fffaf7; }
        
        .price-tag { font-size: 18px; font-weight: 800; color: var(--primary-blue); }
        
        /* Status Badges */
        .status-pill.payment-completed { background: #d4edda; color: #155724; border: 1px solid #c3e6cb; }
        .status-pill.settled { background: #27ae60; color: white; }

        /* Responsive Table */
        .table-card { background: white; border-radius: 12px; box-shadow: var(--shadow); overflow: hidden; margin-top: 30px; }
        table { width: 100%; border-collapse: collapse; min-width: 900px; }
        th { text-align: left; padding: 18px; background: #f8f9fa; font-size: 13px; color: #777; text-transform: uppercase; }
        td { padding: 18px; border-bottom: 1px solid #eee; vertical-align: middle; }

        .btn-pay {
            background: var(--primary-red); color: white; padding: 10px 20px;
            border-radius: 6px; font-size: 13px; font-weight: 600; cursor: pointer; border:none; transition: 0.3s;
        }
        .btn-pay:hover { background: var(--primary-blue); transform: scale(1.05); }
    </style>
</head>
<body>
    <?php include("includes/user_nav.php"); ?>

    <div class="container" style="margin-top: 40px;">
        <header>
            <h1>Invoices & Payments</h1>
            <p style="color: #777;">Securely settle your bills for spare parts and mechanical labor.</p>
        </header>

        <div class="table-card">
            <div class="table-responsive">
                <table>
                    <thead>
                        <tr>
                            <th>Vehicle Detail</th>
                            <th>Job Status</th>
                            <th>Amount Due</th>
                            <th>Payment Status</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($row = $bookings->fetch_assoc()): 
                            $parts_cost = $row['parts_total'] ?? 0;
                            $labor_cost = $row['labor_cost'] ?? 0;
                            $total = $parts_cost + $labor_cost;

                            // Dynamic class for status styling
                            $status_slug = str_replace(' ', '-', strtolower($row['status']));
                        ?>
                        <tr>
                            <td>
                                <strong><?php echo htmlspecialchars($row['car_model']); ?></strong><br>
                                <small style="color:#999;"><?php echo htmlspecialchars($row['car_plate']); ?></small>
                            </td>
                            
                            <td>
                                <span class="status-pill <?php echo $status_slug; ?>">
                                    <?php echo ($row['status'] == 'Payment Completed') ? '✅ ' . $row['status'] : $row['status']; ?>
                                </span>
                            </td>

                            <td class="price-tag">
                                <?php echo number_format($total); ?> <small style="font-size: 10px;">CFA</small>
                            </td>

                            <td>
                                <?php if($row['billing_status'] == 'Settled'): ?>
                                    <span class="status-pill settled">Full Payment Verified</span>
                                <?php elseif($row['billing_status'] == 'Parts Paid'): ?>
                                    <span class="status-pill" style="background:#eef5ff; color:#004aad;">Parts Paid (Work in Progress)</span>
                                <?php else: ?>
                                    <span class="status-pill pending"><?php echo $row['billing_status']; ?></span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if($row['billing_status'] != 'Settled' && $row['billing_status'] != 'Pending'): ?>
                                    <button class="btn-pay" onclick="openPayment('<?php echo $row['id']; ?>', '<?php echo $total; ?>', '<?php echo $row['billing_status']; ?>')">Pay Balance</button>
                                <?php else: ?>
                                    <span style="color:#ccc; font-size: 12px;">No action needed</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- PAYMENT MODAL (Simulated Gateway) -->
    <div id="paymentModal">
        <div class="modal-content">
            <h3 style="margin-bottom: 5px;">NCYMOTORS Secure Pay</h3>
            <p style="font-size: 13px; color: #777; margin-bottom: 25px;">Amount to authorize: <b id="displayPrice" style="color:var(--primary-red)">0</b> CFA</p>
            
            <form method="POST">
                <input type="hidden" name="booking_id" id="modalBookingId">
                <input type="hidden" name="current_billing_status" id="modalBillingStatus">
                <input type="hidden" name="method" id="paymentMethod">

                <div class="pay-option momo" onclick="submitPay('MTN Mobile Money')">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/9/93/MTN_Logo.svg" width="30"> Pay with MTN MoMo
                </div>

                <div class="pay-option orange" onclick="submitPay('Orange Money')">
                    <img src="https://upload.wikimedia.org/wikipedia/commons/c/c8/Orange_logo.svg" width="30"> Pay with Orange Money
                </div>

                <button type="button" style="margin-top: 20px; background:none; border:none; color:#999; cursor:pointer; font-weight:600;" onclick="closeModal()">Cancel Transaction</button>
                <input type="hidden" name="confirm_payment" value="1">
            </form>
        </div>
    </div>

    <script>
        function openPayment(id, price, status) {
            document.getElementById('modalBookingId').value = id;
            document.getElementById('modalBillingStatus').value = status;
            document.getElementById('displayPrice').innerText = parseInt(price).toLocaleString();
            document.getElementById('paymentModal').style.display = 'block';
        }

        function closeModal() {
            document.getElementById('paymentModal').style.display = 'none';
        }

        function submitPay(method) {
            const phone = prompt("Enter your " + method + " Phone Number (e.g. 6xxxxxxxx):");
            if (phone && phone.length >= 9) {
                alert("Authorization request sent to " + phone + ". \n\nPlease check your phone screen and enter your PIN to confirm the payment of " + document.getElementById('displayPrice').innerText + " CFA.");
                document.getElementById('paymentMethod').value = method;
                document.querySelector('#paymentModal form').submit();
            } else {
                alert("Please enter a valid 9-digit phone number.");
            }
        }
    </script>
</body>
</html>