<?php
require_once("../resources/Config.php");


// 1. Ensure user is securely logged in
if (!isset($_SESSION['email'])) {
    // If your login session uses 'user_id', replace this with your matching validation
    header("Location: ../login.php");
    exit();
}

$user_email = $_SESSION['email'];

// --- PAYSTACK BACKEND VERIFICATION ENDPOINT ---
// This processes the AJAX request sent after the pop-up finishes successfully
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'verify_payment') {
    header('Content-Type: application/json');
    
    $reference = $_POST['reference'] ?? '';
    if (empty($reference)) {
        echo json_encode(['status' => false, 'message' => 'No transaction reference provided.']);
        exit;
    }

    // 🔴 REPLACE THIS WITH YOUR ACTUAL PAYSTACK SECRET KEY (FROM PAYSTACK DASHBOARD)
    $paystack_secret_key = "sk_test_2a40659bb0836b3790fa17b516b979326c62d7b2";

    // Call Paystack API to verify the transaction status
    $url = 'https://api.paystack.co/transaction/verify/' . rawurlencode($reference);
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        "Authorization: Bearer " . $paystack_secret_key,
        "Cache-Control: no-cache"
    ]);
    
    $response = curl_exec($ch);
    $err = curl_error($ch);
    curl_close($ch);

    if ($err) {
        echo json_encode(['status' => false, 'message' => 'cURL Error: ' . $err]);
        exit;
    }

    $result = json_decode($response, true);

    if ($result && isset($result['data']) && $result['data']['status'] === 'success') {
        // Double-check the paid amount matches what you expect (e.g., 5000 NGN = 500000 kobo)
        $amount_paid = $result['data']['amount'];
        
        if ($amount_paid >= 500000) { // 5000 Naira in Kobo
            try {
                $db = new Database();
                $pdo = $db->getConnection();

                // Upgrade plan to premium
                $stmt = $pdo->prepare("UPDATE customer SET sub_plan = 'premium' WHERE subcriber_email = ?");
                $stmt->execute([$user_email]);

                echo json_encode(['status' => true, 'message' => 'Plan upgraded to Premium successfully!']);
                exit;
            } catch (Exception $e) {
                echo json_encode(['status' => false, 'message' => 'Database error: ' . $e->getMessage()]);
                exit;
            }
        } else {
            echo json_encode(['status' => false, 'message' => 'Incorrect payment amount received.']);
            exit;
        }
    } else {
        echo json_encode(['status' => false, 'message' => 'Payment verification failed at Paystack.']);
        exit;
    }
}

// Fetch the current plan to display inside the UI state dynamically
$db = new Database();
$pdo = $db->getConnection();
$stmt = $pdo->prepare("SELECT sub_plan FROM customer WHERE subcriber_email = ?");
$stmt->execute([$user_email]);
$customer = $stmt->fetch();
$current_plan = $customer ? strtolower($customer['sub_plan']) : 'basic';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upgrade Membership Plan</title>
    <script src="https://js.paystack.co/v2/inline.js"></script>
    <style>
        body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f8f8f8; color: #1e293b; margin: 0; padding: 40px 20px; display: flex; flex-direction: column; align-items: center; }
        h1 { margin-bottom: 10px; color: #0f172a; }
        p.subtitle { color: #64748b; margin-bottom: 40px; font-size: 1.1rem; }
        .pricing-container { display: flex; gap: 30px; justify-content: center; flex-wrap: wrap; max-width: 900px; width: 100%; }
        .card { background: white; border-radius: 16px; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05), 0 2px 4px -1px rgba(0,0,0,0.03); padding: 30px; width: 300px; display: flex; flex-direction: column; border: 2px solid transparent; position: relative; transition: transform 0.2s; }
        .card:hover { transform: translateY(-5px); }
        .card.active { border-color: #3b82f6; background-color: #f8fafc; }
        .badge { position: absolute; top: 15px; right: 15px; background: #e2e8f0; color: #475569; padding: 4px 10px; border-radius: 20px; font-size: 0.75rem; font-weight: bold; }
        .card.active .badge { background: #dbeafe; color: #1e40af; }
        h3 { margin: 0 0 10px 0; font-size: 1.5rem; color: #334155; }
        .price { font-size: 2rem; font-weight: 800; color: #0f172a; margin-bottom: 20px; }
        .price span { font-size: 1rem; font-weight: normal; color: #64748b; }
        .features { list-style: none; padding: 0; margin: 0 0 30px 0; flex-grow: 1; }
        .features li { margin-bottom: 12px; font-size: 0.95rem; color: #475569; display: flex; align-items: center; }
        .features li::before { content: "✓"; color: #22c55e; font-weight: bold; margin-right: 10px; font-size: 1.1rem; }
        .btn { background-color: #5a37f5; color: white; border: none; padding: 14px; border-radius: 8px; font-size: 1rem; font-weight: bold; cursor: pointer; transition: background 0.2s; text-align: center; text-decoration: none; }
        .btn:hover { background-color: #8b93db; }
        .btn:disabled { background-color: #cbd5e1; color: #94a3b8; cursor: not-allowed; }
        .current-plan-text { text-align: center; font-weight: bold; color: #22c55e; padding: 12px; background: #dcfce7; border-radius: 8px; }
   
   .btn-active-subscription {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    background: linear-gradient(135deg, #2ecc71, #27ae60);
    color: #ffffff;
    padding: 14px 28px;
    font-size: 15px;
    font-weight: 700;
    text-transform: uppercase;
    text-decoration: none;
    border-radius: 50px; /* Gives it a nice pill shape */
    box-shadow: 0 4px 15px rgba(46, 204, 113, 0.4);
    transition: all 0.3s ease;
    border: none;
    cursor: pointer;
}

/* Hover Effect: Lifts the button slightly and increases the shadow */
.btn-active-subscription:hover {
    transform: translateY(-3px);
    box-shadow: 0 8px 25px rgba(46, 204, 113, 0.6);
    color: #ffffff;
    text-decoration: none;
}

.btn-active-subscription i {
    font-size: 18px;
}

.btn-active-subscription a {
    color: #fff;
}
   </style>
</head>
<body>

    <h1>Upgrade Workspace Plan</h1>
    <p class="subtitle">Logged in as: <strong><?php echo htmlspecialchars($user_email); ?></strong></p>

    <div class="pricing-container">
        <div class="card <?php echo ($current_plan === 'basic') ? 'active' : ''; ?>">
            <?php if($current_plan === 'basic') echo '<span class="badge">Current</span>'; ?>
            <h3>Basic Plan</h3>
            <div class="price">$3 <span>/ forever</span></div>
            <ul class="features">
                <li>QR Code Service Scanner</li>
                <li>Standard System Log View</li>
                <li>Single Device Access</li>
            </ul>
            <button class="btn" disabled>Active Plan</button>
        </div>

        <div class="card <?php echo ($current_plan === 'premium') ? 'active' : ''; ?>">
            <?php if($current_plan === 'premium') echo '<span class="badge">Active</span>'; ?>
            <h3>Premium Plan</h3>
            <div class="price">$5 <span>/ single access</span></div>
            <ul class="features">
                <li><strong>AI Facial Recognition </strong> Access</li>
                <li>QR Code Service Scanner</li>
                <li>Advanced Timing Threshold System</li>
                <li>Priority Local Tech Support</li>
            </ul>

            <?php if ($current_plan === 'premium'): ?>
                <div class="current-plan-text">✓ Fully Unlocked</div>
            <?php else: ?>
                <button class="btn" id="pay-button" onclick="payWithPaystack()">Upgrade to Premium</button>
            <?php endif; ?>
        </div>
    </div>

    <p style="margin-top: 30px;"><a href="index.php" class="btn-active-subscription" style="color: #fff; text-decoration: none;">← Return to Admin Dashboard</a></p>

<script>
function payWithPaystack() {
    const payButton = document.getElementById('pay-button');
    payButton.disabled = true;
    payButton.innerText = "Loading Payment Gateway...";

    const popup = new PaystackPop();
    popup.newTransaction({
        // 🔴 REPLACE THIS WITH YOUR ACTUAL PAYSTACK PUBLIC KEY (FROM PAYSTACK DASHBOARD)
        key: 'pk_test_85da1417daf0e308e1c97c190439b3bacb66653d', 
        email: '<?php echo $user_email; ?>',
        amount: 500000, // Amount in kobo (5000 Naira = 500000 kobo)
        currency: 'NGN',
        
        onSuccess: function(transaction) {
            // Payment processed by client successfully. Now execute secure verification handshake
            payButton.innerText = "Verifying Payment Safely...";
            
            // Send reference to the backend for authorization verification via AJAX
            const formData = new FormData();
            formData.append('action', 'verify_payment');
            formData.append('reference', transaction.reference);

            fetch('upgrade.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.status) {
                    alert("🎉 Payment Verified! " + data.message);
                    window.location.reload(); // Refresh to update layout tiers
                } else {
                    alert("❌ Security Block: " + data.message);
                    payButton.disabled = false;
                    payButton.innerText = "Upgrade to Premium";
                }
            })
            .catch(error => {
                console.error('Error:', error);
                alert("Network error processing your upgrade activation.");
                payButton.disabled = false;
                payButton.innerText = "Upgrade to Premium";
            });
        },
        onCancel: function() {
            alert("Transaction window closed by user.");
            payButton.disabled = false;
            payButton.innerText = "Upgrade to Premium";
        },
        onError: function(error) {
            alert("Paystack error: " + error.message);
            payButton.disabled = false;
            payButton.innerText = "Upgrade to Premium";
        }
    });
}
</script>
</body>
</html>
