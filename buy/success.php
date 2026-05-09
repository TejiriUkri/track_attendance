<?php 
// require_once('config/db.php');
require_once('lib/pdo_db.php');
require_once('models/Customer.php');
include('paystack_config.php');

$customer = new Customer();

if(isset($_SESSION['email'])){    
    $email = $_SESSION['email'];
}    
$count = $customer->customer_count($email);
if($count == 0){
    header("Location: setup.php");
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Sent – Complete Registration</title>
    <style>
        :root {
            --primary: #1a73e8;
            --primary-dark: #0d47a1;
            --success: #34a853;
            --bg: #f8f9fa;
            --text: #202124;
            --text-light: #5f6368;
            --border: #dadce0;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: var(--bg);
            color: var(--text);
            line-height: 1.6;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 1rem;
        }

        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
            overflow: hidden;
            text-align: center;
        }

        .header {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            padding: 2.5rem 1.5rem;
        }

        .icon {
            width: 64px;
            height: 64px;
            margin: 0 auto 1rem;
            background: var(--success);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
        }

        .title {
            font-size: 1.75rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            font-size: 1rem;
            opacity: 0.9;
        }

        .content {
            padding: 2rem 1.5rem;
        }

        .message {
            font-size: 1.1rem;
            margin-bottom: 1.5rem;
            color: var(--text-light);
        }

        .highlight {
            font-weight: 600;
            color: var(--primary);
        }

        .checklist {
            text-align: left;
            margin: 1.5rem 0;
            padding-left: 1.5rem;
            font-size: 0.95rem;
            color: var(--text-light);
        }

        .checklist li {
            margin-bottom: 0.5rem;
            position: relative;
        }

        .checklist li::before {
            content: '✓';
            color: var(--success);
            font-weight: bold;
            position: absolute;
            left: -1.5rem;
        }

        .btn {
            display: inline-block;
            background: var(--primary);
            color: white;
            text-decoration: none;
            font-weight: 600;
            font-size: 1rem;
            padding: 0.875rem 2rem;
            border-radius: 8px;
            transition: all 0.3s ease;
            box-shadow: 0 2px 6px rgba(26, 115, 232, 0.3);
        }

        .btn:hover {
            background: var(--primary-dark);
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.4);
        }

        .footer {
            margin-top: 2rem;
            padding: 1rem;
            font-size: 0.875rem;
            color: var(--text-light);
            border-top: 1px solid var(--border);
        }

        .footer a {
            color: var(--primary);
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        @media (max-width: 480px) {
            .header {
                padding: 2rem 1rem;
            }
            .title {
                font-size: 1.5rem;
            }
        }
    </style>

</head>
<body>
    <div class="card">
        <div class="header">
            <div class="icon">✓</div>
            <h1 class="title">Check Your Email</h1>
            <p class="subtitle">Almost there — just one more step!</p>
        </div>
        
        <div class="content">
            <p class="message">
                We’ve sent a confirmation email to <span class="highlight"><?php echo $email;?></span>. 
                Please click the link inside to complete your registration and activate your account.
            </p>

            <ul class="checklist">
                <li>Open your inbox (and check spam/junk if needed)</li>
                <li>Click the <strong>“Complete Registration”</strong> button in the email</li>
                <li>You’ll be logged in automatically</li>
            </ul>

            <a href="mailto:" class="btn">Open Email App</a>
        </div>
        
        <div class="footer">
            <p>Didn’t receive the email? 
                <a href="#">Resend confirmation</a> or 
                <a href="mailto:support@yourcompany.com">contact support</a>
            </p>
        </div>
    </div>
</body>
</html>