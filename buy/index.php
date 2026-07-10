<?php 
include('paystack_config.php'); 
session_start();

// Try to pre-fill the email field if they are logged in
$user_email = isset($_SESSION['email']) ? $_SESSION['email'] : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Upgrade Plan - Exclusive Office Attendance</title>
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    body {
      font-family: 'Inter', sans-serif;
    }
  </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col justify-between">

  <header class="border-b border-slate-200 bg-white sticky top-0 z-50 px-6 py-4 shadow-sm">
    <div class="max-w-7xl mx-auto flex justify-between items-center">
      <div class="flex items-center gap-2">
        <span class="text-xl font-bold tracking-tight text-slate-900">
          Exclusive Office Attendance
        </span>
      </div>
      <a href="index.php" class="text-sm font-medium text-slate-600 hover:text-slate-900 transition">← Back to Terminal</a>
    </div>
  </header>

  <main class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center flex-grow">
    
    <div class="lg:col-span-7 space-y-6">
      <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-blue-50 border border-blue-200 text-blue-700 text-xs font-semibold">
        Automate Workspace Tracking
      </div>
      <h1 class="text-4xl lg:text-5xl font-extrabold tracking-tight text-slate-900 leading-tight">
        Next-Gen Attendance, <br>
        <span class="text-blue-600">Powered by AI.</span>
      </h1>
      <p class="text-lg text-slate-600 max-w-xl">
        Eliminate traditional signup sheets, visual tracking errors, and buddy punching. Our ecosystem bridges fast local device processing with real-time administration reporting.
      </p>

      <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-4">
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-sm">
          <h3 class="text-slate-900 font-bold flex items-center gap-2 mb-1">
            📱 QR Service Token
          </h3>
          <p class="text-sm text-slate-600">Generate instantly encrypted workspace tokens. Great for static access scanning terminals.</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-sm">
          <h3 class="text-slate-900 font-bold flex items-center gap-2 mb-1">
            🤖 HOG Face Verification
          </h3>
          <p class="text-sm text-slate-600">Advanced local computer vision matrix matching faces in milliseconds with rigid anti-spoof thresholds.</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-sm">
          <h3 class="text-slate-900 font-bold flex items-center gap-2 mb-1">
            ⏱️ Smart Interval Gaps
          </h3>
          <p class="text-sm text-slate-600">Prevent accidental double-logging. Set administrative locks between workspace checking windows.</p>
        </div>
        <div class="p-5 rounded-xl bg-white border border-slate-200 shadow-sm">
          <h3 class="text-slate-900 font-bold flex items-center gap-2 mb-1">
            📊 Centralized Audits
          </h3>
          <p class="text-sm text-slate-600">Complete immutable real-time reporting showing login times, checkout status flags, and user analytics.</p>
        </div>
      </div>
    </div>

    <div class="lg:col-span-5">
      <div class="bg-white border border-slate-200 p-8 rounded-2xl shadow-md space-y-6">
        <div>
          <h2 class="text-2xl font-bold text-slate-900">Select Workspace Tier</h2>
          <p class="text-sm text-slate-500">Choose a package to upgrade your tracking features instantly.</p>
        </div>

        <form action="process_payment.php" method="POST" class="space-y-4">
          <div class="space-y-1.5">
            <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Account Email Address</label>
            <input 
              type="email" 
              name="email" 
              placeholder="name@company.com" 
              value="<?php echo htmlspecialchars($user_email); ?>"
              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-slate-900 placeholder-slate-400 focus:outline-none focus:border-blue-500 focus:bg-white transition"
              required
            >
          </div>

          <div class="space-y-1.5">
            <label class="text-xs font-bold uppercase tracking-wider text-slate-500">Choose Feature Tier</label>
            <select 
              name="plan_type" 
              class="w-full bg-slate-50 border border-slate-300 rounded-xl px-4 py-3 text-slate-900 appearance-none focus:outline-none focus:border-blue-500 focus:bg-white transition cursor-pointer" 
              required
            >
              <option value="">-- Click to view available packages --</option>
              <option value="basic">Basic Plan (QR Code Scanner Only) - $3/mo</option>
              <option value="monthly">Premium Monthly (Full AI Facial Scan) - $5/mo</option>
              <option value="annually">Premium Annual (Best Value Savings) - $25/yr</option>
            </select>
          </div>

          <div class="p-4 bg-slate-50 rounded-xl border border-slate-200 space-y-2 text-xs text-slate-600">
            <div class="flex items-center gap-2">
              <span class="text-blue-600 font-bold">✓</span> Paystack Secure SSL encrypted checkout protection.
            </div>
            <div class="flex items-center gap-2">
              <span class="text-blue-600 font-bold">✓</span> Upgrade features reflect instantly on device endpoints.
            </div>
          </div>

          <button 
            type="submit" 
            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-4 rounded-xl transition duration-150 transform active:scale-95 shadow-md text-center"
          >
            Proceed to Secure Payment
          </button>
        </form>
      </div>
    </div>

  </main>

  <section class="max-w-7xl mx-auto px-6 py-12 border-t border-slate-200 w-full">
    <div class="grid grid-cols-1 md:grid-cols-3 gap-8 text-center md:text-left">
      <div class="space-y-2">
        <div class="text-2xl">🛠️</div>
        <h4 class="text-slate-900 font-bold">Reliable Infrastructure</h4>
        <p class="text-sm text-slate-600">Optimized to handle scanning environments natively on hardware platforms with minimal latency spikes.</p>
      </div>
      <div class="space-y-2">
        <div class="text-2xl">🔒</div>
        <h4 class="text-slate-900 font-bold">Data Integrity</h4>
        <p class="text-sm text-slate-600">Data variables process through isolated sanitization layers protecting system logs against unauthorized access vector injections.</p>
      </div>
      <div class="space-y-2">
        <div class="text-2xl">📅</div>
        <h4 class="text-slate-900 font-bold">Flexible Control</h4>
        <p class="text-sm text-slate-600">Switch tiers or update tracking properties anytime through the unified system settings panel control board.</p>
      </div>
    </div>
  </section>

  <footer class="border-t border-slate-200 py-6 px-6 bg-white text-center text-xs text-slate-500 shadow-inner">
    <p>&copy; <?php echo date('Y'); ?> ThinkPatch. All rights reserved.</p>
  </footer>

</body>
</html>