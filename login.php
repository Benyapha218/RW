<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (rw_user_count() === 0) {
    header('Location: register.php', true, 302);
    exit;
}

if (rw_current_user() !== null) {
    header('Location: index.php', true, 302);
    exit;
}

$err = isset($_GET['err']) ? (int) $_GET['err'] : 0;

?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>เข้าสู่ระบบ — นิยายจุดประกาย</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        ink: '#050505',
                        surface: '#0c0f0d',
                        line: '#1a2220',
                        moss: '#10b981',
                        'moss-glow': '#34d399',
                    },
                    fontFamily: { sans: ['"IBM Plex Sans Thai"', 'system-ui', 'sans-serif'] },
                },
            },
        };
    </script>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@400;500;600&display=swap" rel="stylesheet">
</head>
<body class="min-h-screen bg-ink font-sans text-zinc-200 antialiased">
    <div class="flex min-h-screen flex-col items-center justify-center px-4 py-12">
        <div class="w-full max-w-sm rounded-2xl border border-line bg-surface p-8 shadow-xl shadow-moss/5">
            <div class="mb-8 text-center">
                <p class="text-xs font-medium uppercase tracking-wider text-moss-glow">นิยายจุดประกาย</p>
                <h1 class="mt-2 text-xl font-semibold text-white">เข้าสู่ระบบ</h1>
            </div>
            <?php if ($err) : ?>
                <p class="mb-4 rounded-xl border border-red-500/30 bg-red-950/40 px-3 py-2 text-center text-sm text-red-300">ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง</p>
            <?php endif; ?>
            <form method="post" action="actions/login.php" class="space-y-4">
                <div>
                    <label for="username" class="mb-1 block text-xs font-medium text-zinc-400">ชื่อผู้ใช้</label>
                    <input type="text" id="username" name="username" required autocomplete="username" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                </div>
                <div>
                    <label for="password" class="mb-1 block text-xs font-medium text-zinc-400">รหัสผ่าน</label>
                    <input type="password" id="password" name="password" required autocomplete="current-password" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                </div>
                <button type="submit" class="w-full rounded-xl bg-moss py-3 text-sm font-semibold text-ink transition hover:bg-moss-glow">เข้าสู่ระบบ</button>
            </form>
            <p class="mt-6 text-center text-sm text-zinc-500">
                ยังไม่มีบัญชี?
                <a href="register.php" class="font-medium text-moss-glow hover:underline">ลงทะเบียน</a>
                <span class="block mt-1 text-xs text-zinc-600">ไม่ต้องใช้ phpMyAdmin — เก็บบัญชีในไฟล์ JSON</span>
            </p>
        </div>
    </div>
</body>
</html>
