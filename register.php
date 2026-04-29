<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';

if (rw_current_user() !== null) {
    header('Location: index.php', true, 302);
    exit;
}

$firstAccount = rw_user_count() === 0;

?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>ลงทะเบียน — นิยายจุดประกาย</title>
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
        <div class="w-full max-w-md rounded-2xl border border-line bg-surface p-8 shadow-xl shadow-moss/5">
            <div class="mb-6 text-center">
                <p class="text-xs font-medium uppercase tracking-wider text-moss-glow">นิยายจุดประกาย</p>
                <h1 class="mt-2 text-xl font-semibold text-white"><?= $firstAccount ? 'สร้างบัญชีแรก' : 'ลงทะเบียน' ?></h1>
                <p class="mt-2 text-sm text-zinc-500">
                    <?= $firstAccount
                        ? 'ยังไม่มีผู้ใช้ในระบบ — สร้างบัญชีนี้แล้วเข้าใช้งานได้ทันที ข้อมูลเดิมในโฟลเดอร์รวม (ถ้ามี) จะถูกผูกกับบัญชีนี้'
                        : 'สร้างบัญชีใหม่ — ข้อมูลนิยาย/แคสต์แยกตามบัญชี ไม่ใช้ฐานข้อมูล MySQL' ?>
                </p>
            </div>
            <form id="regForm" class="space-y-4">
                <div>
                    <label for="reg_user" class="mb-1 block text-xs font-medium text-zinc-400">ชื่อผู้ใช้ (อังกฤษ/ตัวเลข 3–32 ตัว)</label>
                    <input type="text" id="reg_user" name="username" required pattern="[a-zA-Z0-9_\-\.]{3,32}" autocomplete="username" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                </div>
                <div>
                    <label for="reg_pass" class="mb-1 block text-xs font-medium text-zinc-400">รหัสผ่าน (อย่างน้อย 8 ตัว)</label>
                    <input type="password" id="reg_pass" name="password" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                </div>
                <div>
                    <label for="reg_pass2" class="mb-1 block text-xs font-medium text-zinc-400">ยืนยันรหัสผ่าน</label>
                    <input type="password" id="reg_pass2" name="password_confirm" required minlength="8" autocomplete="new-password" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                </div>
                <p id="regErr" class="hidden rounded-xl border border-red-500/30 bg-red-950/40 px-3 py-2 text-center text-sm text-red-300"></p>
                <button type="submit" id="regBtn" class="w-full rounded-xl bg-moss py-3 text-sm font-semibold text-ink transition hover:bg-moss-glow">ลงทะเบียนและเข้าสู่ระบบ</button>
            </form>
            <?php if (!$firstAccount) : ?>
                <p class="mt-6 text-center text-sm text-zinc-500">
                    มีบัญชีแล้ว?
                    <a href="login.php" class="font-medium text-moss-glow hover:underline">เข้าสู่ระบบ</a>
                </p>
            <?php else : ?>
                <p class="mt-6 text-center text-sm text-zinc-500">
                    <a href="login.php" class="font-medium text-zinc-400 hover:text-moss-glow">ไปหน้าเข้าสู่ระบบ</a>
                    <span class="text-zinc-600"> (ต้องลงทะเบียนก่อนจึงจะล็อกอินได้)</span>
                </p>
            <?php endif; ?>
        </div>
    </div>
    <script>
    (function () {
        var form = document.getElementById('regForm');
        var err = document.getElementById('regErr');
        var btn = document.getElementById('regBtn');
        form.addEventListener('submit', function (e) {
            e.preventDefault();
            err.classList.add('hidden');
            var u = document.getElementById('reg_user').value.trim();
            var p = document.getElementById('reg_pass').value;
            var p2 = document.getElementById('reg_pass2').value;
            if (p !== p2) {
                err.textContent = 'รหัสผ่านสองช่องไม่ตรงกัน';
                err.classList.remove('hidden');
                return;
            }
            btn.disabled = true;
            fetch('actions/register_user.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ username: u, password: p, password_confirm: p2 })
            }).then(function (r) { return r.json(); }).then(function (data) {
                btn.disabled = false;
                if (data && data.ok) {
                    window.location.href = 'index.php';
                    return;
                }
                var msg = 'ลงทะเบียนไม่สำเร็จ';
                if (data && data.error === 'password_short') msg = 'รหัสผ่านสั้นเกินไป';
                else if (data && data.error === 'invalid_username') msg = 'รูปแบบชื่อผู้ใช้ไม่ถูกต้อง';
                else if (data && data.error === 'username_taken') msg = 'ชื่อผู้ใช้นี้ถูกใช้แล้ว';
                err.textContent = msg;
                err.classList.remove('hidden');
            }).catch(function () {
                btn.disabled = false;
                err.textContent = 'เครือข่ายผิดพลาด';
                err.classList.remove('hidden');
            });
        });
    })();
    </script>
</body>
</html>
