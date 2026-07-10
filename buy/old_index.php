<?php include('paystack_config.php'); ?>
<!DOCTYPE html>

<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Exclusive Office Attendance</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>

</head>
    <style>
.styled-dropdown {
  padding: 14px 30px;
  width: 50%;
  background-color: #00b894;
  color: white;
  border: none;
  border-radius: 8px;
  font-size: 16px;
  cursor: pointer;
  -webkit-appearance: none;
  -moz-appearance: none;
  appearance: none;
  text-align: center;
  margin-bottom: 10px;
}

.styled-dropdown option {
  color: #222;
  background-color: #fff;
}

.styled-dropdown:focus {
  outline: none;
  box-shadow: 0 0 0 3px rgba(0, 184, 148, 0.3);
}
    
    
    </style>
<body>
  <div class="hero">
    <div class="hero-text">
      <h1>Unlock Your Productivity</h1>
      <p>Access the Premium Toolkit for just $3/month. Cancel anytime. Instant access after payment.</p>
      <form action="process_payment.php" method="POST">
        <input type="email" name="email" placeholder="Enter your email" required>
  
 <select name="plan_type" class="styled-dropdown" required>
    <option value="">Select Subscription</option>
    <option value="monthly">Subscribe for $3/month</option>
    <option value="annually">Subscribe for $25/year</option>
  </select>
      <button type="submit">Proceed to Payment</button>      
      </form>
    </div>
    <div class="hero-image">
      <img src="images/window-7542846_1280.jpg" alt="Premium Toolkit">
    </div>
  </div>

  <section class="features">
    <div class="feature">
      <h3>🛠️ Our Service</h3>
      <p>Regardless of your administrative level or background, we offer a reliable solution to meet your needs.</p>
    </div>
    <div class="feature">
      <h3>🔒 Our Mission</h3>
      <p>We are dedicated in serving our clients and constantly looking for ways to improve and implement positive changes.</p>
    </div>
    <div class="feature">
      <h3>📅 Monthly Access</h3>
      <p>Affordable monthly plan with full support and updates.</p>
    </div>
  </section>

  <footer>
    <p>&copy; <?php echo date('Y'); ?> ThinkPatch. All rights reserved.</p>
  </footer>
</body>
</html>
