<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Link Expired - Attendance Track</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #0f172a; /* Clean dark background matching your setup styling */
        }
    </style>
</head>
<body class="flex items-center justify-center min-h-screen text-slate-200 antialiased p-4">

    <div class="max-w-md w-full bg-slate-800/50 border border-slate-700/60 rounded-2xl p-8 text-center shadow-2xl backdrop-blur-sm">
        
        <div class="mx-auto flex items-center justify-center h-20 w-20 rounded-full bg-amber-500/10 text-amber-500 mb-6 border border-amber-500/20">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-10 h-10 animate-pulse">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
            </svg>
        </div>

        <h1 class="text-2xl font-bold text-white tracking-tight mb-3">
            This link has expired
        </h1>
        
        <p class="text-slate-400 text-sm leading-relaxed mb-8">
            For security reasons, setup and registration tokens are only valid for <span class="text-amber-400 font-semibold">1 hour</span> and can only be used once. It looks like this link has already been clicked or time ran out.
        </p>

        <div class="space-y-3">
            <a href="login.php" class="block w-full bg-amber-500 hover:bg-amber-600 text-slate-900 font-semibold py-3 px-4 rounded-xl transition duration-200 ease-in-out shadow-lg shadow-amber-500/20">
                Go to Login Screen
            </a>
            
            <a href="mailto:support@attendanthr.net.ng" class="block w-full bg-slate-700/40 hover:bg-slate-700/80 text-slate-300 font-medium py-3 px-4 rounded-xl border border-slate-600/50 transition duration-200 ease-in-out">
                Contact Administration
            </a>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-700/50 text-xs text-slate-500">
            &copy; 2026 Attendance Track. Powered by Thinkpatch.
        </div>
        
    </div>

</body>
</html>