<?php

require_once("../resources/Config.php");
require_once('../models/Customer.php');
require_once('../models/User.php');

$user = new User;
$customer = new Customer;

$db = new Database();
$pdo = $db->getConnection();

function attendanceid_exist($pdo, $id, $current_date) {
    $stmt = $pdo->prepare("SELECT userid FROM attendance WHERE status_date = :current_date AND userid = :id");
    $stmt->execute([
        ':current_date' => $current_date,
        ':id' => $id
    ]);
    return $stmt; 
}

date_default_timezone_set('Africa/Lagos');
$current_timezone = date_default_timezone_get();
$current_date = date("F j, Y");
$current_time = date("g:i a");
$current_day = date("l");
$current_month = date("F");

// get the q parameter from URL
$q = isset($_REQUEST["q"]) ? trim($_REQUEST["q"]) : "";

// Admin Session Info
if (isset($_SESSION['email']) && isset($_SESSION['companyName'])) {
    $Adminemail = $_SESSION['email'];
    $company = $_SESSION['companyName'];
} else {
    $Adminemail = '';
    $company = '';
}

if ($q != "") {

    // -------------------------------------------------------------------------
    // 1. CHECK FOR STATELESS VISITOR (JSON FORMAT)
    // -------------------------------------------------------------------------
    $decodedData = json_decode($q, true);

    if (is_array($decodedData) && isset($decodedData['n']) && isset($decodedData['c'])) {
        
        $visitorName = $decodedData['n'];
        $companyVisited = $decodedData['c'];

        // Ensure the visitor is actually visiting the company operating the scanner
        if ($companyVisited === $company || empty($company)) {
            try {
                $stmt = $pdo->prepare("INSERT INTO scan_logs (visitor_name, company_visited, status) VALUES (:name, :company, 'Allowed')");
                $stmt->execute([
                    ':name' => $visitorName,
                    ':company' => $companyVisited
                ]);
                echo "<div class='bg bg-success' style='color:white; width:50%; font-size:18px;'><small>✅ Visitor Access Granted: " . htmlspecialchars($visitorName) . "</small></div>";
            } catch (PDOException $e) {
                echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Database error logging visitor. </small></div>";
            }
        } else {
            echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Invalid: This pass is for " . htmlspecialchars($companyVisited) . "</small></div>";
        }

    } else {
        // -------------------------------------------------------------------------
        // 2. CHECK FOR REGISTERED EMPLOYEE / DATABASE USER (OLD LOGIC)
        // -------------------------------------------------------------------------
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->execute([':email' => $q]);
        $rowresult = $stmt->fetch(PDO::FETCH_ASSOC);

        // We wrap everything in this IF block to prevent the "Array offset on bool" error!
        if ($rowresult) {
            
            // User found, update their status
            $updateStmt = $pdo->prepare("UPDATE users SET status = 'present' WHERE email = :email");
            $updateStmt->execute([':email' => $q]);
            
            // Now it is safe to assign variables
            $userid = $rowresult['ID'];
            $fullname = $rowresult['firstname'] . ' ' . $rowresult['lastname'];
            $gender = $rowresult['gender'];
            $department = $rowresult['department'];
            $role = $rowresult['role'];
            $companyName = $rowresult['companyName'];
            $Log_date = date('Y-m-d');

            // Fetch work hour settings for the company
            $workHour = $pdo->prepare("SELECT * FROM customer WHERE subcriber_email = :email AND subcriber = :company");
            $workHour->execute([':email' => $Adminemail, ':company' => $company]);
            
            if ($workHour->rowCount() === 0) {
                echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small>Timed Out! Refresh your page.</small></div>";
                exit;
            }

            // Fetch the matching row
            $fetch = $workHour->fetch(PDO::FETCH_ASSOC);
            $start = $fetch['start'];
            $close = $fetch['close'];
            $startingHours = date('g:i a', strtotime($start));
            $closingHours = new DateTime($close);
            $time = new DateTime();

            $query = attendanceid_exist($pdo, $userid, $current_date);

            // check if person scanning is using his company scanner 
            if ($companyName == $company) {
                
                // Check if record already exists (CLOCK IN)
                if ($query->rowCount() === 0) {
                    $insertStmt = $pdo->prepare("INSERT INTO attendance(userid, time_clock_in, time_clock_out, status_date, log_date) VALUES(:userid, :time_in, '', :status_date, :log_date)");
                    $insertStmt->execute([
                        ':userid'       => $userid,
                        ':time_in'      => $current_time,
                        ':status_date'  => $current_date,
                        ':log_date'     => $Log_date
                    ]);
                    echo "<div class='bg bg-success' style='color:white; width:50%; font-size:18px;'><small>✅ Clocked In Successfully</small></div>";
                
                } elseif ($query->rowCount() == 1 && $time > $closingHours) {
                    // CLOCK OUT LOGIC
                    $time_clock_out = $current_time;

                    $updatedStmt = $pdo->prepare("SELECT updated FROM attendance WHERE fullname = :fullname AND status_date = :status_date");
                    $updatedStmt->execute([
                        ':fullname'    => $fullname,
                        ':status_date' => $current_date
                    ]);
                    $row = $updatedStmt->fetch(PDO::FETCH_ASSOC);
                    $updated = $row ? $row['updated'] : null;  

                    if (!$updated) {
                        // 1️⃣ — Update time_clock_out
                        $updateClockOut = $pdo->prepare("UPDATE attendance SET time_clock_out = :time_clock_out WHERE fullname = :fullname AND status_date = :status_date");
                        $updateClockOut->execute([
                            ':time_clock_out' => $time_clock_out,
                            ':fullname'       => $fullname,
                            ':status_date'    => $current_date
                        ]);
                        echo "<div class='bg bg-success' style='color:white; width:50%; font-size:18px;'><small>✅ Clocked Out Successfully</small></div>";

                        // 2️⃣ — Mark as updated
                        $markUpdated = $pdo->prepare("UPDATE attendance SET updated = 1 WHERE fullname = :fullname AND status_date = :status_date");
                        $markUpdated->execute([
                            ':fullname'    => $fullname,
                            ':status_date' => $current_date
                        ]);
                    } else {
                        echo "<div class='bg bg-warning' style='color:white; width:50%; font-size:18px;'><small> You've Already Clocked Out </small></div>";
                    }

                } else {
                    echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Already Updated </small></div>";
                }

            } else {
                echo "<div class='bg bg-danger' style='color:white; width:50%; font-size:18px;'><small> Unidentified Qrcode. Please Contact System Administrator</small></div>";
            }

        } else {
            // This properly handles when a QR code isn't JSON and doesn't match a user email.
            echo "<div class='bg bg-danger' style='color:white; font-size:18px;'><small> Unidentified User.</small></div>";
        }
    }
}
?>