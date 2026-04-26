<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login — Portfolio CMS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script>
        tailwind.config = {
            theme: { extend: {
                fontFamily: { display: ['Syne', 'sans-serif'], body: ['DM Sans', 'sans-serif'] },
            }}
        }
    </script>
</head>
<body class="bg-[#0a0c0f] text-white font-body min-h-screen flex items-center justify-center">

    <div class="fixed inset-0 pointer-events-none overflow-hidden">
        <div class="absolute top-[-20%] left-[-10%] w-[600px] h-[600px] rounded-full opacity-[0.06]"
             style="background: radial-gradient(circle, #0ea5e9, transparent 70%)"></div>
        <div class="absolute bottom-[-20%] right-[-10%] w-[400px] h-[400px] rounded-full opacity-[0.05]"
             style="background: radial-gradient(circle, #10b981, transparent 70%)"></div>
    </div>

    <div class="relative z-10 w-full max-w-md px-6">
        <div class="text-center mb-10">
            <div class="font-display font-extrabold text-4xl mb-2">
                Ahmad<span class="text-[#0ea5e9]">.</span>
            </div>
            <p class="text-[#64748b] text-sm">Portfolio CMS — Admin Access</p>
        </div>

        <div class="glass-card rounded-3xl p-10">
            @if($errors->any())
            <div class="mb-6 px-4 py-3 rounded-xl bg-red-500/10 border border-red-500/20 text-red-400 text-sm">
                {{ $errors->first() }}
            </div>
            @endif

            <form method="POST" action="{{ route('admin.login.post') }}" class="space-y-5">
                @csrf

                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" autofocus
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 focus:ring-1 focus:ring-[#0ea5e9]/20 transition-all duration-200 text-sm"
                           placeholder="admin@example.com">
                </div>

                <div>
                    <label class="block text-xs font-medium text-[#94a3b8] uppercase tracking-wider mb-2">Password</label>
                    <input type="password" name="password"
                           class="w-full bg-[#0f1117] border border-white/[0.08] rounded-xl px-4 py-3 text-white placeholder-[#64748b] focus:outline-none focus:border-[#0ea5e9]/50 focus:ring-1 focus:ring-[#0ea5e9]/20 transition-all duration-200 text-sm"
                           placeholder="••••••••">
                </div>

                <button type="submit"
                        class="w-full py-3.5 rounded-xl bg-[#0ea5e9] hover:bg-[#38bdf8] text-white font-semibold transition-all duration-300 hover:shadow-[0_8px_25px_rgba(14,165,233,0.3)] mt-2">
                    Sign In
                </button>
            </form>
        </div>

        <div class="text-center mt-8">
            <a href="{{ route('home') }}" class="text-sm text-[#64748b] hover:text-white transition-colors">
                ← Back to Portfolio
            </a>
        </div>
    </div>
</body>
</html>