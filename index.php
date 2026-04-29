<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/includes/lexicon_normalize.php';
rw_require_login_web();

$me = rw_current_user();
$uid = $me['id'];
rw_ensure_account_dir($uid);

$novelsFile = rw_novels_path_for_user($uid);
$novels = [];
if (is_readable($novelsFile)) {
    $decoded = json_decode(file_get_contents($novelsFile), true);
    $novels = is_array($decoded) ? $decoded : [];
}

$castFile = rw_cast_path_for_user($uid);
$cast = ['characters' => [], 'links' => []];
if (is_readable($castFile)) {
    $cdec = json_decode(file_get_contents($castFile), true);
    if (is_array($cdec)) {
        $cast['characters'] = isset($cdec['characters']) && is_array($cdec['characters']) ? $cdec['characters'] : [];
        $cast['links'] = isset($cdec['links']) && is_array($cdec['links']) ? $cdec['links'] : [];
    }
}

$castSnapshotsFile = rw_cast_snapshots_path_for_user($uid);
$castSnapshots = [];
if (is_readable($castSnapshotsFile)) {
    $snapDec = json_decode(file_get_contents($castSnapshotsFile), true);
    if (is_array($snapDec)) {
        $castSnapshots = $snapDec;
    }
}

$lexiconFile = rw_lexicon_path_for_user($uid);
$lexicon = ['entries' => []];
if (is_readable($lexiconFile)) {
    $lx = json_decode(file_get_contents($lexiconFile), true);
    if (is_array($lx) && isset($lx['entries']) && is_array($lx['entries'])) {
        $lexicon['entries'] = rw_normalize_lexicon_entries($lx['entries']);
    }
}

$rwUsernameDisplay = htmlspecialchars($me['username'], ENT_QUOTES, 'UTF-8');

?>
<!DOCTYPE html>
<html lang="th" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>นิยายจุดประกาย — ไอเดีย & เก็บเรื่อง</title>
    <meta name="description" content="ช่วยคิดไอเดียนิยาย วงล้อแนวเรื่อง บันทึกฉบับร่าง — มินิมอล ดำเขียว">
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
                        'moss-dim': '#059669',
                        'moss-glow': '#34d399',
                    },
                    fontFamily: {
                        sans: ['"IBM Plex Sans Thai"', 'system-ui', 'sans-serif'],
                    },
                },
            },
        };
    </script>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Sans+Thai:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html { -webkit-tap-highlight-color: transparent; }
        .wheel-wrap { filter: drop-shadow(0 0 24px rgba(16,185,129,0.15)); }
        @keyframes pulse-ring {
            0%, 100% { box-shadow: 0 0 0 0 rgba(16,185,129,0.35); }
            50% { box-shadow: 0 0 0 8px rgba(16,185,129,0); }
        }
        .spin-hint { animation: pulse-ring 2.5s ease-in-out infinite; }
    </style>
</head>
<body class="min-h-screen bg-ink text-zinc-200 font-sans antialiased selection:bg-moss/30 selection:text-white">

    <a href="#main" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded-lg focus:bg-moss focus:px-3 focus:py-2 focus:text-ink">ข้ามไปเนื้อหา</a>

    <header class="sticky top-0 z-40 border-b border-line/80 bg-ink/90 backdrop-blur-md">
        <div class="mx-auto flex max-w-5xl items-center justify-between gap-3 px-4 py-3 sm:px-6">
            <a href="index.php" class="group flex items-center gap-2 text-zinc-100">
                <span class="flex h-9 w-9 items-center justify-center rounded-lg border border-moss/40 bg-surface text-moss-glow transition group-hover:border-moss/70">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" />
                    </svg>
                </span>
                <span class="text-sm font-semibold tracking-wide sm:text-base">นิยายจุดประกาย</span>
            </a>
            <div class="flex items-center gap-2 sm:gap-3">
            <nav class="flex flex-wrap items-center justify-end gap-1 sm:gap-2" aria-label="เมนูหลัก">
                <a href="#wheel" class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs text-zinc-400 hover:bg-surface hover:text-moss-glow sm:gap-1.5 sm:px-3 sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                    วงล้อ
                </a>
                <a href="#mood" class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs text-zinc-400 hover:bg-surface hover:text-moss-glow sm:gap-1.5 sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.847a4.5 4.5 0 003.09 3.09L15.75 12l-2.847.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                    Mood
                </a>
                <a href="#relations" class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs text-zinc-400 hover:bg-surface hover:text-moss-glow sm:gap-1.5 sm:px-3 sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                    เส้นใย
                </a>
                <a href="#lexicon" class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs text-zinc-400 hover:bg-surface hover:text-moss-glow sm:gap-1.5 sm:px-3 sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25" /></svg>
                    คัมภีร์
                </a>
                <a href="#write" class="flex items-center gap-1 rounded-lg px-2 py-1.5 text-xs font-medium text-moss-glow hover:bg-surface sm:gap-1.5 sm:px-3 sm:text-sm">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                    เขียน
                </a>
                <a href="logout.php" class="inline-flex items-center gap-1 rounded-lg border border-line px-2 py-1.5 text-xs text-zinc-400 hover:border-red-500/30 hover:text-red-300 sm:gap-1.5 sm:px-3 sm:text-sm" title="ออกจากระบบ">
                    <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 9V5.25A2.25 2.25 0 0 0 13.5 3h-6a2.25 2.25 0 0 0-2.25 2.25v13.5A2.25 2.25 0 0 0 7.5 21h6a2.25 2.25 0 0 0 2.25-2.25V15M12 9l3 3m0 0-3 3m3-3H2.25" /></svg>
                    <span class="max-w-[5.5rem] truncate sm:max-w-[10rem]"><?= $rwUsernameDisplay ?></span>
                </a>
            </nav>
            </div>
        </div>
    </header>

    <main id="main" class="mx-auto max-w-5xl px-4 py-10 sm:px-6 sm:py-14">
        <section class="mb-14 text-center sm:mb-20">
            <p class="mb-3 inline-flex items-center gap-2 rounded-full border border-line bg-surface px-3 py-1 text-xs text-zinc-400">
                <svg class="h-3.5 w-3.5 text-moss" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                เครื่องมือ one-page สำหรับนักเขียน
            </p>
            <h1 class="mx-auto max-w-2xl text-3xl font-semibold leading-tight tracking-tight text-white sm:text-4xl md:text-5xl">
                สุ่มไอเดีย จับโทนเรื่อง<br class="hidden sm:inline" />
                <span class="text-moss-glow">แล้วเก็บฉบับร่าง</span> ไว้ที่เดียว
            </h1>
            <p class="mx-auto mt-4 max-w-xl text-sm leading-relaxed text-zinc-400 sm:text-base">
                หมุนวงล้อแนวนิยาย สุ่มอารมณ์กับน้ำเสียง คลายล็อกตัวละคร — เขียนและบันทึกลงรายการด้านล่าง ไม่ต้องติดตั้งฐานข้อมูล
            </p>
        </section>

        <section id="wheel" class="mb-16 scroll-mt-24 sm:mb-20">
            <div class="flex flex-col items-stretch gap-2 sm:flex-row sm:items-end sm:justify-between">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-semibold text-white">วงล้อแนวนิยาย</h2>
                        <p class="text-sm text-zinc-500">ชี้ที่ลูกศรด้านบน — กดหมุนแล้วนำผลไปผสมกับ Mood / ตัวละคร</p>
                    </div>
                </div>
            </div>

            <div class="mt-8 grid gap-8 lg:grid-cols-[1fr,280px] lg:items-center">
                <div class="flex flex-col items-center">
                    <div class="relative wheel-wrap">
                        <div class="absolute left-1/2 top-0 z-10 -translate-x-1/2 -translate-y-1">
                            <svg class="h-7 w-7 text-moss-glow drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <!-- ปลายชี้ลงเข้าหาขอบวงล้อ (เดิมชี้ขึ้น) -->
                                <path d="M12 22L22 4H2L12 22z" />
                            </svg>
                        </div>
                        <canvas id="genreWheel" width="340" height="340" class="mx-auto max-w-full touch-manipulation rounded-full border border-line bg-surface" role="img" aria-label="วงล้อสุ่มแนวนิยาย"></canvas>
                        <div class="absolute inset-0 m-auto flex h-16 w-16 items-center justify-center rounded-full border border-moss/40 bg-ink/90 shadow-inner pointer-events-none">
                            <svg class="h-8 w-8 text-moss/80" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1"><path stroke-linecap="round" stroke-linejoin="round" d="M15.182 15.182a4.5 4.5 0 01-6.364 0M21 12a9 9 0 11-18 0 9 9 0 0118 0zM9.75 9.75c0 .414-.168.75-.375.75S9 10.164 9 9.75 9.168 9 9.375 9s.375.336.375.75zm-.375 0h.008v.008H9.75v-.008zm4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h.008v.008h-.008v-.008z" /></svg>
                        </div>
                    </div>
                    <button type="button" id="spinBtn" class="spin-hint mt-8 inline-flex items-center justify-center gap-2 rounded-xl bg-moss px-6 py-3.5 text-sm font-semibold text-ink shadow-lg shadow-moss/20 transition hover:bg-moss-glow active:scale-[0.98] sm:text-base">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                        หมุนวงล้อ
                    </button>
                    <p id="wheelResult" class="mt-6 min-h-[3rem] text-center text-lg font-medium text-moss-glow sm:text-xl" aria-live="polite">แตะปุ่มเพื่อสุ่มแนวเรื่อง</p>
                </div>

                <aside class="rounded-2xl border border-line bg-surface/80 p-5">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-zinc-300">
                        <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 18v-5.25m0 0a6.01 6.01 0 001.5-.189m-1.5.189a6.01 6.01 0 01-1.5-.189m3.75 7.478a12.06 12.06 0 01-4.5 0m3.75.002v-.19a6.01 6.01 0 00-1.5-.189H9.75a6.01 6.01 0 00-1.5.189v.19" /></svg>
                        เคล็ดเล็กในการใช้
                    </h3>
                    <ul class="mt-4 space-y-3 text-sm text-zinc-400">
                        <li class="flex gap-2"><span class="text-moss">①</span> หมุนจนได้แนวที่ “พอใกล้เคียง” ไม่ต้องตรง 100%</li>
                        <li class="flex gap-2"><span class="text-moss">②</span> ไปสุ่ม Mood + Tone แล้วเขียนประโยคเปิด 3 บรรทัด</li>
                        <li class="flex gap-2"><span class="text-moss">③</span> ใช้การ์ดตัวละครเป็น “โจทย์” ไม่ใช่คำตอบสำเร็จรูป</li>
                    </ul>
                </aside>
            </div>
        </section>

        <section id="mood" class="mb-16 scroll-mt-24 sm:mb-20">
            <div class="mb-6 flex items-start gap-3">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.847a4.5 4.5 0 003.09 3.09L15.75 12l-2.847.813a4.5 4.5 0 00-3.09 3.09z" /></svg>
                </span>
                <div>
                    <h2 class="text-lg font-semibold text-white">Mood &amp; Tone</h2>
                    <p class="text-sm text-zinc-500">อารมณ์ภาพรวมกับน้ำเสียงการเล่า — สุ่มแยกหรือพร้อมกัน</p>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="flex items-center gap-2 text-sm font-medium text-zinc-300">
                            <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" /></svg>
                            Mood (อารมณ์)
                        </h3>
                        <button type="button" id="pickMood" class="inline-flex items-center gap-1 rounded-lg border border-line bg-ink px-2.5 py-1 text-xs text-moss-glow hover:border-moss/50" title="สุ่ม Mood">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                            สุ่ม
                        </button>
                    </div>
                    <p id="moodOut" class="mt-4 min-h-[4.5rem] rounded-xl border border-dashed border-line bg-ink/50 px-4 py-3 text-sm leading-relaxed text-zinc-200" aria-live="polite">—</p>
                </div>
                <div class="rounded-2xl border border-line bg-surface p-5">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="flex items-center gap-2 text-sm font-medium text-zinc-300">
                            <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.114 5.636a9 9 0 010 12.728M16.463 8.288a5.25 5.25 0 010 7.424M6.75 8.25l4.72-4.72a.75.75 0 011.28.53v15.88a.75.75 0 01-1.28.53l-4.72-4.72H4.51c-.88 0-1.704-.507-1.938-1.354A9.01 9.01 0 012.25 12c0-.83.112-1.633.322-2.396C2.806 8.756 3.63 8.25 4.51 8.25H6.75z" /></svg>
                            Tone (น้ำเสียง)
                        </h3>
                        <button type="button" id="pickTone" class="inline-flex items-center gap-1 rounded-lg border border-line bg-ink px-2.5 py-1 text-xs text-moss-glow hover:border-moss/50">
                            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                            สุ่ม
                        </button>
                    </div>
                    <p id="toneOut" class="mt-4 min-h-[4.5rem] rounded-xl border border-dashed border-line bg-ink/50 px-4 py-3 text-sm leading-relaxed text-zinc-200" aria-live="polite">—</p>
                </div>
            </div>
            <div class="mt-4 flex justify-center">
                <button type="button" id="pickBoth" class="inline-flex items-center gap-2 rounded-xl border border-moss/40 px-4 py-2.5 text-sm text-moss-glow hover:bg-moss/10">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                    สุ่ม Mood + Tone พร้อมกัน
                </button>
            </div>
        </section>

        <section id="character" class="mb-16 scroll-mt-24 sm:mb-20">
            <div class="mb-6 flex items-start gap-3">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                </span>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-white">การ์ดตัวละคร</h2>
                    <p class="text-sm text-zinc-500">สุ่มชุดสมมติฐาน: บทบาท × จุดตาย × แรงจูงใจ</p>
                </div>
                <button type="button" id="pickChar" class="shrink-0 inline-flex items-center gap-2 rounded-xl bg-moss/15 px-4 py-2 text-sm font-medium text-moss-glow ring-1 ring-moss/30 hover:bg-moss/25">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                    สุ่มใหม่
                </button>
            </div>
            <div id="charCard" class="rounded-2xl border border-line bg-gradient-to-br from-surface to-ink p-6 sm:p-8" aria-live="polite">
                <div class="grid gap-4 sm:grid-cols-3">
                    <div class="rounded-xl border border-line/80 bg-ink/40 p-4">
                        <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-moss">บทบาท</p>
                        <p id="charRole" class="mt-2 text-base font-medium text-white">—</p>
                    </div>
                    <div class="rounded-xl border border-line/80 bg-ink/40 p-4">
                        <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-moss">จุดตาย</p>
                        <p id="charFlaw" class="mt-2 text-base font-medium text-white">—</p>
                    </div>
                    <div class="rounded-xl border border-line/80 bg-ink/40 p-4 sm:col-span-1">
                        <p class="flex items-center gap-1.5 text-xs font-medium uppercase tracking-wider text-moss">แรงจูงใจ</p>
                        <p id="charWant" class="mt-2 text-base font-medium text-white">—</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="relations" class="mb-16 scroll-mt-24 sm:mb-20">
            <div class="mb-6 flex items-start gap-3">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M18 18.72a9.09 9.09 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.645-5.996-1.754M18 18.72V17.5a2.25 2.25 0 00-2.25-2.25h-1.5m-7.5 0H6A2.25 2.25 0 003.75 17.5v1.22m15 0a9.09 9.09 0 01-3.741.479m0 0A9.077 9.077 0 0112 19.5c-1.17 0-2.296-.226-3.354-.64M15 10.5a3 3 0 11-6 0 3 3 0 016 0zm6 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zM4.5 10.5a2.25 2.25 0 114.5 0 2.25 2.25 0 01-4.5 0z" /></svg>
                </span>
                <div>
                    <h2 class="text-lg font-semibold text-white">แผนผังตัวละคร &amp; ความสัมพันธ์</h2>
                    <p class="text-sm text-zinc-500">เพิ่มชื่อ นิสัย ลักษณะ — โยงความสัมพันธ์ · บันทึก <strong class="text-zinc-400">ประวัติแผนไอเดีย</strong> ได้ที่ด้านล่าง · ไฟล์ปัจจุบัน <code class="rounded bg-line px-1 text-zinc-400">cast.json</code></p>
                </div>
            </div>

            <datalist id="relLabelPresets">
                <option value="เพื่อนสนิท"></option>
                <option value="เพื่อนร่วมงาน"></option>
                <option value="พี่น้อง"></option>
                <option value="ครอบครัว"></option>
                <option value="คู่รัก / แฟน"></option>
                <option value="คู่แค้น"></option>
                <option value="เจ้านาย–ลูกน้อง"></option>
                <option value="ครู–ศิษย์"></option>
                <option value="ไม่ไว้ใจ / ระแวง"></option>
                <option value="มีความลับร่วมกัน"></option>
                <option value="เคยรู้จักในอดีต"></option>
                <option value="คู่กรณี"></option>
            </datalist>

            <div class="mb-6 rounded-2xl border border-line bg-surface p-4 sm:p-5">
                <div class="mb-3 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                            <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 21 3 16.5m0 0L7.5 12M3 16.5h13.5m0-13.5L21 7.5m0 0L16.5 12M21 7.5H7.5" /></svg>
                            แผนภาพเส้นใย (ลากเป็นเส้น)
                        </h3>
                        <p class="mt-1 text-xs text-zinc-500"><strong class="text-zinc-400">ลากสายโยง</strong> — กดที่หมุดคนต้นทาง ลากไปปล่อยที่คนปลายทาง · <strong class="text-zinc-400">ลากจุดจัดวาง</strong> — ลากหมุดไปจัดตำแหน่ง</p>
                    </div>
                    <div class="flex flex-wrap gap-2" role="group" aria-label="โหมดแผนภาพ">
                        <button type="button" id="castGraphModeMove" class="cast-graph-mode rounded-xl border border-moss/50 bg-moss/15 px-3 py-2 text-xs font-medium text-moss-glow ring-2 ring-moss/40 sm:text-sm">ลากจุดจัดวาง</button>
                        <button type="button" id="castGraphModeLink" class="cast-graph-mode rounded-xl border border-line bg-ink px-3 py-2 text-xs font-medium text-zinc-400 hover:border-moss/30 hover:text-zinc-200 sm:text-sm">ลากสายโยง</button>
                    </div>
                </div>
                <div id="castGraphWrap" class="relative overflow-hidden rounded-xl border border-line bg-ink touch-none" style="touch-action: none">
                    <svg id="castGraphSvg" class="block h-[min(52vh,400px)] w-full select-none" viewBox="0 0 1000 560" preserveAspectRatio="xMidYMid meet" aria-label="แผนภาพความสัมพันธ์"></svg>
                    <p id="castGraphEmpty" class="pointer-events-none absolute inset-0 flex items-center justify-center px-4 text-center text-sm text-zinc-600">เพิ่มตัวละครอย่างน้อย 1 คน — แล้วจะเห็นหมุดกับเส้นโยงได้ที่นี่</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-zinc-300">
                        <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg>
                        เพิ่มตัวละคร
                    </h3>
                    <div>
                        <label for="castName" class="mb-1 block text-xs font-medium text-zinc-500">ชื่อ</label>
                        <input type="text" id="castName" maxlength="120" placeholder="เช่น มิน" autocomplete="off" class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <div>
                        <label for="castAvatarInput" class="mb-1 block text-xs font-medium text-zinc-500">รูปตัวละคร <span class="font-normal text-zinc-600">(ไม่บังคับ)</span></label>
                        <input type="file" id="castAvatarInput" accept="image/jpeg,image/png,image/webp,image/gif" class="w-full cursor-pointer rounded-xl border border-line bg-ink px-3 py-2 text-xs text-zinc-300 file:mr-3 file:cursor-pointer file:rounded-lg file:border-0 file:bg-moss/20 file:px-3 file:py-1.5 file:text-xs file:font-medium file:text-moss-glow">
                        <p class="mt-1 text-[10px] text-zinc-600">JPG · PNG · WebP · GIF ขนาดไม่เกิน 2MB</p>
                        <div id="castAvatarPreviewWrap" class="mt-2 hidden">
                            <img id="castAvatarPreview" src="" alt="" width="64" height="64" class="h-16 w-16 rounded-full border border-line object-cover">
                        </div>
                    </div>
                    <div>
                        <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                            <label for="castTraits" class="block text-xs font-medium text-zinc-500">นิสัย</label>
                            <span class="text-[10px] text-zinc-600">คิดไม่ออก — หมุนวงล้อช่วยคิด (กดแล้วต่อท้ายในช่อง)</span>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                            <textarea id="castTraits" rows="3" maxlength="600" placeholder="เช่น พูดน้อย ชอบจินตนาการ โกรธยาก" class="min-h-[4.5rem] w-full min-w-0 flex-1 resize-y rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20 sm:min-h-[5.5rem]"></textarea>
                            <div class="flex shrink-0 flex-col items-center sm:w-[192px]">
                                <div class="relative wheel-wrap">
                                    <div class="absolute left-1/2 top-0 z-10 -translate-x-1/2 -translate-y-1">
                                        <svg class="h-5 w-5 text-moss-glow drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 22L22 4H2L12 22z" />
                                        </svg>
                                    </div>
                                    <canvas id="traitSparkWheel" width="192" height="192" class="mx-auto max-w-full touch-manipulation rounded-full border border-line bg-surface" role="img" aria-label="วงล้อช่วยคิดนิสัย"></canvas>
                                </div>
                                <button type="button" id="traitSparkSpin" class="mt-2 inline-flex w-full max-w-[11rem] items-center justify-center gap-1 rounded-lg border border-moss/35 bg-moss/10 px-2 py-1.5 text-[11px] font-medium text-moss-glow hover:bg-moss/20 sm:text-xs">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                                    หมุนช่วยคิด
                                </button>
                                <p id="traitSparkHint" class="mt-1.5 min-h-[2.25rem] w-full max-w-[11rem] text-center text-[11px] leading-snug text-zinc-500" aria-live="polite">แตะหมุนสุ่มแรงกระตุ้นนิสัย</p>
                            </div>
                        </div>
                    </div>
                    <div>
                        <div class="mb-1 flex flex-wrap items-center justify-between gap-2">
                            <label for="castLooks" class="block text-xs font-medium text-zinc-500">ลักษณะ / บุคลิกที่เห็นนอก</label>
                            <span class="text-[10px] text-zinc-600">คิดไม่ออก — หมุนวงล้อช่วยคิด</span>
                        </div>
                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start">
                            <textarea id="castLooks" rows="3" maxlength="600" placeholder="เช่น สูง ผมสั้น ติดแว่น ยิ้มบ่อย" class="min-h-[4.5rem] w-full min-w-0 flex-1 resize-y rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20 sm:min-h-[5.5rem]"></textarea>
                            <div class="flex shrink-0 flex-col items-center sm:w-[192px]">
                                <div class="relative wheel-wrap">
                                    <div class="absolute left-1/2 top-0 z-10 -translate-x-1/2 -translate-y-1">
                                        <svg class="h-5 w-5 text-moss-glow drop-shadow-lg" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                            <path d="M12 22L22 4H2L12 22z" />
                                        </svg>
                                    </div>
                                    <canvas id="lookSparkWheel" width="192" height="192" class="mx-auto max-w-full touch-manipulation rounded-full border border-line bg-surface" role="img" aria-label="วงล้อช่วยคิดลักษณะภายนอก"></canvas>
                                </div>
                                <button type="button" id="lookSparkSpin" class="mt-2 inline-flex w-full max-w-[11rem] items-center justify-center gap-1 rounded-lg border border-moss/35 bg-moss/10 px-2 py-1.5 text-[11px] font-medium text-moss-glow hover:bg-moss/20 sm:text-xs">
                                    <svg class="h-3.5 w-3.5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-2.598M2.985 19.644l3.181-3.183a8.25 8.25 0 00-2.598-13.803" /></svg>
                                    หมุนช่วยคิด
                                </button>
                                <p id="lookSparkHint" class="mt-1.5 min-h-[2.25rem] w-full max-w-[11rem] text-center text-[11px] leading-snug text-zinc-500" aria-live="polite">แตะหมุนสุ่มภาพลักษณ์ที่เห็นนอก</p>
                            </div>
                        </div>
                    </div>
                    <button type="button" id="castAddBtn" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-moss px-4 py-3 text-sm font-semibold text-ink transition hover:bg-moss-glow sm:w-auto">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        เพิ่มตัวละคร
                    </button>
                    <p id="castFormHint" class="hidden text-xs text-zinc-500" role="status"></p>
                    <input type="file" id="castAvatarRowFile" accept="image/jpeg,image/png,image/webp,image/gif" tabindex="-1" class="hidden" aria-hidden="true">

                    <div class="border-t border-line pt-4">
                        <h4 class="mb-3 text-xs font-medium uppercase tracking-wider text-zinc-500">รายชื่อ (<span id="castCount">0</span>)</h4>
                        <ul id="castCharList" class="max-h-64 space-y-2 overflow-y-auto pr-1 sm:max-h-80"></ul>
                        <p id="castCharEmpty" class="py-6 text-center text-sm text-zinc-600">ยังไม่มีตัวละคร — กรอกแล้วกดเพิ่ม</p>
                    </div>
                </div>

                <div class="space-y-4 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                    <h3 class="flex items-center gap-2 text-sm font-semibold text-zinc-300">
                        <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.19 8.688a4.5 4.5 0 011.242 7.244l-4.5 4.5a4.5 4.5 0 01-6.364-6.364l1.757-1.757m13.35-5.607l-1.757-1.757a4.5 4.5 0 00-6.364 0l-4.5 4.5a4.5 4.5 0 001.06 7.07" /></svg>
                        โยงความสัมพันธ์
                    </h3>
                    <p class="text-xs text-zinc-500">เลือกว่า <strong class="text-zinc-400">ตัว A</strong> มีความเกี่ยวข้องแบบไหนกับ <strong class="text-zinc-400">ตัว B</strong> (ทิศทางมีความหมาย) · หรือใช้แผนภาพด้านบนโหมด <strong class="text-zinc-400">ลากสายโยง</strong> แทนได้</p>
                    <div class="grid gap-3 sm:grid-cols-2">
                        <div>
                            <label for="castFrom" class="mb-1 block text-xs font-medium text-zinc-500">จาก (A)</label>
                            <select id="castFrom" class="w-full rounded-xl border border-line bg-ink px-3 py-2.5 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20"></select>
                        </div>
                        <div>
                            <label for="castTo" class="mb-1 block text-xs font-medium text-zinc-500">ไปยัง (B)</label>
                            <select id="castTo" class="w-full rounded-xl border border-line bg-ink px-3 py-2.5 text-sm text-white outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20"></select>
                        </div>
                    </div>
                    <div>
                        <label for="castLinkLabel" class="mb-1 block text-xs font-medium text-zinc-500">ประเภทความสัมพันธ์</label>
                        <input type="text" id="castLinkLabel" list="relLabelPresets" maxlength="80" placeholder="เลือกจากรายการหรือพิมพ์เอง" class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <div>
                        <label for="castLinkNote" class="mb-1 block text-xs font-medium text-zinc-500">โน้ตเสริม (ไม่บังคับ)</label>
                        <input type="text" id="castLinkNote" maxlength="400" placeholder="รายละเอียดเพิ่ม เช่น เคยทะเลาะเรื่อง..." class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <button type="button" id="castLinkAddBtn" class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-moss/40 bg-moss/10 px-4 py-3 text-sm font-semibold text-moss-glow transition hover:bg-moss/20 sm:w-auto">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12l-7.5 7.5M3 12h15" /></svg>
                        เพิ่มเส้นความสัมพันธ์
                    </button>

                    <div class="border-t border-line pt-4">
                        <h4 class="mb-3 text-xs font-medium uppercase tracking-wider text-zinc-500">เส้นใย (<span id="castLinkCount">0</span>)</h4>
                        <ul id="castLinkList" class="max-h-56 space-y-2 overflow-y-auto pr-1 sm:max-h-72"></ul>
                        <p id="castLinkEmpty" class="py-6 text-center text-sm text-zinc-600">ยังไม่มีความสัมพันธ์ — ต้องมีอย่างน้อย 2 ตัวละคร</p>
                    </div>
                </div>
            </div>

            <div class="mt-6 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                <h3 class="flex items-center gap-2 text-sm font-semibold text-white">
                    <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    ประวัติการออกแบบไอเดีย
                </h3>
                <p class="mt-1 text-xs text-zinc-500">บันทึก &quot;ภาพรวมแผน&quot;ตามช่วงเวลา — หลังบันทึกสำเร็จ แผนบนหน้าจอจะ<strong class="text-zinc-400">ล้างเป็นหน้าเปล่า</strong>ให้คุณออกแบบชุดใหม่ (โหลดจากประวัติได้ทุกเมื่อ · <strong class="font-normal text-zinc-400">เปลี่ยนชื่อรายการในรายการได้</strong> · เก็บสูงสุด 60 รายการต่อบัญชี)</p>
                <div class="mt-4 flex flex-col gap-3 sm:flex-row sm:items-end">
                    <div class="min-w-0 flex-1">
                        <label for="castSnapshotLabel" class="mb-1 block text-xs font-medium text-zinc-500">ชื่อ / โน้ตรอบนี้ (ไม่บังคับ)</label>
                        <input type="text" id="castSnapshotLabel" maxlength="120" placeholder="เช่น ก่อนเพิ่มตัวร้าย / ดราฟโรแมนติก" autocomplete="off" class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <button type="button" id="castSnapshotSaveBtn" class="inline-flex w-full shrink-0 items-center justify-center gap-2 rounded-xl border border-moss/40 bg-moss/15 px-4 py-2.5 text-sm font-semibold text-moss-glow transition hover:bg-moss/25 sm:w-auto">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10.5v6m3-3H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        บันทึกแผนปัจจุบัน
                    </button>
                </div>
                <h4 class="mt-6 text-xs font-medium uppercase tracking-wider text-zinc-500">รายการ (<span id="castSnapshotCount">0</span>)</h4>
                <ul id="castSnapshotList" class="mt-3 max-h-72 space-y-2 overflow-y-auto pr-1" aria-live="polite"></ul>
                <p id="castSnapshotEmpty" class="mt-4 rounded-xl border border-dashed border-line py-8 text-center text-sm text-zinc-600">ยังไม่มีประวัติ — จัดตัวละครกับเส้นใยแล้วกดบันทึกแผนปัจจุบัน</p>
            </div>

            <p id="castSaveMsg" class="mt-4 hidden text-center text-xs text-zinc-500" role="status"></p>
        </section>

        <section id="lexicon" class="mb-16 scroll-mt-24 sm:mb-20">
            <div class="mb-6 flex items-start gap-3">
                <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 4.5h15A2.25 2.25 0 0121.75 7v10A2.25 2.25 0 0119.5 19.5h-15A2.25 2.25 0 012.25 17V7A2.25 2.25 0 014.5 4.5z" /><path stroke-linecap="round" stroke-linejoin="round" d="M6.75 8.25h10.5M6.75 12h7.5" /></svg>
                </span>
                <div class="flex-1">
                    <h2 class="text-lg font-semibold text-white">คัมภีร์คำศัพท์</h2>
                    <p class="text-sm text-zinc-500">เก็บคำ วลี และตัวอย่างบรรยายไว้อ้างอิง — ค้นหาเมื่อติดคำ และแทรกลงช่องเขียนได้ทันที</p>
                </div>
            </div>

            <div class="grid gap-6 lg:grid-cols-2">
                <div class="space-y-4 rounded-2xl border border-line bg-surface p-5 sm:p-6">
                    <h3 class="text-sm font-semibold text-zinc-300">เพิ่มรายการ</h3>
                    <div>
                        <label for="lexTerm" class="mb-1 block text-xs font-medium text-zinc-500">คำ / วลี</label>
                        <input type="text" id="lexTerm" maxlength="160" placeholder="เช่น แสงสลัว / กลิ่นฝนติดผ้า" autocomplete="off" class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <div>
                        <label for="lexGloss" class="mb-1 block text-xs font-medium text-zinc-500">คำอธิบาย / ตัวอย่างการบรรยาย</label>
                        <textarea id="lexGloss" rows="4" maxlength="2500" placeholder="ใช้อธิบายความหมายในเรื่อง หรือประโยคตัวอย่างที่อยากจำ…" class="w-full resize-y rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20"></textarea>
                    </div>
                    <div>
                        <label for="lexTag" class="mb-1 block text-xs font-medium text-zinc-500">หมวด (ไม่บังคับ)</label>
                        <input type="text" id="lexTag" list="lexTagPresets" maxlength="50" placeholder="เช่น แสง กลิ่น เสียง ท่าทาง" autocomplete="off" class="w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                        <datalist id="lexTagPresets">
                            <option value="แสง"></option>
                            <option value="สี / โทน"></option>
                            <option value="กลิ่น"></option>
                            <option value="เสียง"></option>
                            <option value="ท่าทาง / อากัปกิริยา"></option>
                            <option value="อารมณ์ / บรรยากาศ"></option>
                            <option value="สถานที่"></option>
                            <option value="เปรียบเทียบ"></option>
                        </datalist>
                    </div>
                    <button type="button" id="lexAddBtn" class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-moss px-4 py-3 text-sm font-semibold text-ink transition hover:bg-moss-glow sm:w-auto">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                        เพิ่มในคัมภีร์
                    </button>
                    <p id="lexFormHint" class="hidden text-xs text-zinc-500" role="status"></p>
                </div>

                <div class="flex flex-col rounded-2xl border border-line bg-surface p-5 sm:p-6">
                    <label for="lexFilter" class="mb-1 block text-xs font-medium text-zinc-500">ค้นหา</label>
                    <input type="search" id="lexFilter" maxlength="120" placeholder="ค้นจากคำหัว คำอธิบาย หรือหมวด…" autocomplete="off" class="mb-4 w-full rounded-xl border border-line bg-ink px-4 py-2.5 text-sm text-white placeholder-zinc-600 outline-none focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    <h4 class="mb-2 text-xs font-medium uppercase tracking-wider text-zinc-500">รายการ (<span id="lexCount">0</span>)</h4>
                    <ul id="lexList" class="min-h-0 flex-1 space-y-2 overflow-y-auto pr-1" style="max-height: min(22rem, 55vh)" aria-live="polite"></ul>
                    <p id="lexEmpty" class="flex flex-1 items-center justify-center py-10 text-center text-sm text-zinc-600">ยังว่าง — เพิ่มคำฝั่งซ้ายมือ</p>
                </div>
            </div>
            <p id="lexSaveMsg" class="mt-4 hidden text-center text-xs text-zinc-500" role="status"></p>
        </section>

        <section id="write" class="scroll-mt-24">
            <div class="mb-6 flex flex-wrap items-end justify-between gap-4">
                <div class="flex items-start gap-3">
                    <span class="mt-0.5 flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-moss/30 bg-surface text-moss-glow">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="m16.862 4.487 1.687-1.688a1.875 1.875 0 1 1 2.652 2.652L10.582 16.07a4.5 4.5 0 0 1-1.897 1.13L6 18l.8-2.685a4.5 4.5 0 0 1 1.13-1.897l8.932-8.931Zm0 0L19.5 7.125" /></svg>
                    </span>
                    <div>
                        <h2 class="text-lg font-semibold text-white">เขียน &amp; เก็บฉบับร่าง</h2>
                        <p class="text-sm text-zinc-500">บันทึกลงไฟล์บนเซิร์ฟเวอร์ (JSON) — เหมาะสำหรับเครื่อง dev ของคุณ</p>
                    </div>
                </div>
            </div>

            <div class="grid gap-8 lg:grid-cols-5">
                <form id="novelForm" class="lg:col-span-2 space-y-4 rounded-2xl border border-line bg-surface p-5 sm:p-6" novalidate>
                    <div>
                        <label for="novelTitle" class="mb-1.5 flex items-center gap-2 text-xs font-medium text-zinc-400">
                            <svg class="h-3.5 w-3.5 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227 1.129.166 2.27.293 3.423.379.35.026.67.21.865.501L12 21l2.755-4.111a1.14 1.14 0 01.865-.501 48.172 48.172 0 003.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48.394 48.394 0 0012 3c-2.392 0-4.744.175-7.043.513C3.373 3.746 2.25 5.14 2.25 6.741v6.018z" /></svg>
                            ชื่อเรื่อง
                        </label>
                        <input type="text" id="novelTitle" name="title" maxlength="200" placeholder="เช่น ฝนตกที่สถานนี้เก่า" autocomplete="off" class="w-full rounded-xl border border-line bg-ink px-4 py-3 text-sm text-white placeholder-zinc-600 outline-none ring-moss/0 transition focus:border-moss/50 focus:ring-2 focus:ring-moss/20">
                    </div>
                    <div>
                        <label for="novelBody" class="mb-1.5 flex items-center gap-2 text-xs font-medium text-zinc-400">
                            <svg class="h-3.5 w-3.5 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0013.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>
                            เนื้อหา / บททดลอง
                        </label>
                        <textarea id="novelBody" name="body" rows="10" placeholder="ผสมไอเดียจากวงล้อกับ Mood ที่สุ่มได้..." class="w-full resize-y rounded-xl border border-line bg-ink px-4 py-3 text-sm leading-relaxed text-white placeholder-zinc-600 outline-none ring-moss/0 transition focus:border-moss/50 focus:ring-2 focus:ring-moss/20 min-h-[200px]"></textarea>
                    </div>
                    <div class="flex flex-wrap items-center gap-3">
                        <button type="submit" id="saveNovelBtn" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-moss px-5 py-3 text-sm font-semibold text-ink transition hover:bg-moss-glow active:scale-[0.99] sm:flex-none">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 16.5V9.75m0 0 3 3m-3-3-3 3M6.75 19.5h10.5a2.25 2.25 0 002.25-2.25V6.75a2.25 2.25 0 00-2.25-2.25H6.75A2.25 2.25 0 004.5 6.75v10.5a2.25 2.25 0 002.25 2.25z" /></svg>
                            บันทึก
                        </button>
                        <button type="button" id="insertCastBtn" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-line px-4 py-3 text-sm text-zinc-300 hover:border-moss/40 hover:text-moss-glow sm:flex-none">
                            <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18 18.72a9.09 9.09 0 003.741-.479 3 3 0 00-4.682-2.72m0 0c-.646.049-1.281.11-1.924.166A9.077 9.077 0 0112 19.5c-1.17 0-2.296-.226-3.354-.64m4.684 2.624a9.09 9.09 0 003.741.479m0 0A9.077 9.077 0 0112 19.5m9 5.25H3" /></svg>
                            แทรกแผนตัวละคร
                        </button>
                        <button type="button" id="insertPromptBtn" class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl border border-line px-4 py-3 text-sm text-zinc-300 hover:border-moss/40 hover:text-moss-glow sm:flex-none">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" /></svg>
                            แทรกไอเดียล่าสุด
                        </button>
                    </div>
                    <p id="formMsg" class="hidden text-sm" role="status"></p>
                </form>

                <div class="lg:col-span-3">
                    <div class="mb-3 flex items-center justify-between gap-2">
                        <h3 class="flex items-center gap-2 text-sm font-semibold text-zinc-300">
                            <svg class="h-4 w-4 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20.25 6.375c0 2.278-3.694 4.125-8.25 4.125S3.75 8.653 3.75 6.375m16.5 0c0-2.278-3.694-4.125-8.25-4.125S3.75 4.097 3.75 6.375m16.5 0v11.25c0 2.278-3.694 4.125-8.25 4.125s-8.25-1.847-8.25-4.125V6.375" /></svg>
                            เรื่องที่เก็บไว้
                            <span id="novelCount" class="rounded-md bg-line px-2 py-0.5 text-xs font-normal text-zinc-400">0</span>
                        </h3>
                    </div>
                    <ul id="novelList" class="space-y-3" aria-live="polite"></ul>
                    <p id="novelEmpty" class="rounded-2xl border border-dashed border-line bg-surface/50 py-12 text-center text-sm text-zinc-500">ยังไม่มีเรื่อง — ลองบันทึกจากซ้ายมือ</p>
                </div>
            </div>
        </section>
    </main>

    <footer class="border-t border-line py-8 text-center text-xs text-zinc-600">
        <p>นิยายจุดประกาย · โฟลเดอร์บัญชี <code class="rounded bg-line px-1 text-zinc-500">data/accounts/…</code> · แผนปัจจุบัน <code class="rounded bg-line px-1 text-zinc-500">cast.json</code> · ประวัติไอเดีย <code class="rounded bg-line px-1 text-zinc-500">cast_snapshots.json</code> · คัมภีร์ <code class="rounded bg-line px-1 text-zinc-500">lexicon.json</code></p>
    </footer>

    <script>
        window.__INITIAL_NOVELS__ = <?= json_encode($novels, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        window.__INITIAL_CAST__ = <?= json_encode($cast, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        window.__CAST_SNAPSHOTS__ = <?= json_encode($castSnapshots, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
        window.__INITIAL_LEXICON__ = <?= json_encode($lexicon, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT); ?>;
    </script>
    <script>
(function () {
    'use strict';

    const GENRES = [
        'โรแมนติก', 'แฟนตาซี', 'ไซไฟ', 'สยองขวัญ', 'สืบสวน',
        'ดราม่า', 'ตลกเบาๆ', 'แอคชั่น', 'ประวัติศาสตร์', 'วัยรุ่น',
        'ชีวิตเบาๆ', 'ผจญภัย'
    ];
    const COLORS = ['#022c22', '#064e3b', '#065f46', '#047857', '#0d9488', '#115e59'];

    const MOODS = [
        'อบอุ่นแต่เหงาแผ่ว',
        'ตึงเครียดเงียบๆ เหมือนก่อนพายุ',
        'คึกคักปนความไม่แน่นอน',
        'เศร้าโศกแต่ยังมีความหวังเล็กๆ',
        'มืดหม่นและกดดัน',
        'ลึกลับชวนตามหา',
        'โรแมนติกแต่มีเงื่อนงำ',
        'สงบผิดปกติ',
        'ขำขันแฝงความเจ็บ',
        'บาดเจ็บลึกแต่ไม่ครวญถึง'
    ];
    const TONES = [
        'เล่าแบบกวี เน้นภาพและจังหวะ',
        'ไดอะล็อกหนัก ฉับไว',
        'บรรยายละเอียดเชิงสังเกต',
        'ตลกร้าย ประชดประชัน',
        'จริงจัง เย็นชา คุมอารมณ์',
        'เล่าแบบสมุดบันทึก',
        'กระชับ ตัดฉากเร็ว',
        'เยาะเย้ยสังคมแบบนุ่ม',
        'จิตวิทยาลึก ค่อยๆ เปิดเผย',
        'เลียนแบบสารคดีร้อนแรง'
    ];
    const ROLES = ['นักสืบสมัครเล่น', 'เภสัชกรคืนบ้านเกิด', 'ไกด์ทัวร์ขี้ลืม', 'วิศวกรยานอวกาศ', 'บาริสต้าที่เคยเป็นนักรบ', 'ครูหนุ่มที่หนีอดีต', 'ยูทูบเบอร์ล่าท้าผี', 'ศิลปินถนนหูหนวก', 'เจ้าหน้าที่สวนสัตว์', 'สาวใช้ในเรือนปริศนา'];
    const FLAWS = ['ไว้ใจคนง่าย', 'หยิ่งในใจเกินเปิดเผย', 'ติดการช่วยคนจนทำตัวเองพัง', 'เป๋อจนพลาดโอกาส', 'โกหกปกปิดความลับเล็กๆ', 'หวาดระแวงเกินเหตุ', 'ชอบซ่อนความรู้สึกจนระเบิด', 'ติดหนี้/ติดพนันจิตใจ', 'ครอบครัวแตกร้าวไม่หาย', 'กลัวความสัมพันธ์ใกล้ชิด'];
    const WANTS = ['อยากพิสูจน์ว่าตัวเองไม่ใช่คน loser', 'อยากได้คำขอโทษที่ไม่มีวันมา', 'อยากหนีเมืองนี้ก่อนวันเกิด', 'อยากไขคดีที่ทุกคนบอกให้ลืม', 'อยากรักษาคนที่เคยผิดกัน', 'อยากหาที่ตายแคบๆ เป็นของตัวเอง', 'อยากรู้ว่าความฝันเป็นของจริงหรือไม่', 'อยากชดใช้ความผิดในอดีต', 'อยากกลับมาเป็นปกติให้ได้', 'อยากได้เสรีภาพโดยไม่ทำร้ายใคร'];
    /** วงล้อข้างช่องนิสัย — ข้อความสั้น ใช้ต่อท้ายในช่อง */
    const TRAIT_SPARKS = [
        'พูดน้อยสังเกตเก่ง',
        'ใจร้อนแต่จริงใจ',
        'เดาใจยากเงียบขรึม',
        'หัวเราะง่ายทำตัวตลก',
        'คิดลึกวางแผนละเอียด',
        'ไว้ใจคนง่ายโลกสวย',
        'ซุ่มซ่ามแต่น่าเอ็นดู',
        'เย็นชาคุมอารมณ์',
        'ฝันหวานหลุดโลก',
        'ดื้อรั้นแต่รักแรง',
        'ขี้สงสัยถามจนได้เรื่อง'
    ];
    /** วงล้อข้างลักษณะภายนอก */
    const LOOK_SPARKS = [
        'ตาคมยิ้มไม่ค่อยถึงตา',
        'รูปร่างสูงโย่งเดินตรง',
        'คนเล็กขยับไวฉับไว',
        'ผมยาวมัดหางบ่อย',
        'ใส่แว่นแต่งตัวเรียบ',
        'รอยแผลเป็นเล็กที่คาง',
        'ชอบโทนสีมืดทั้งตัว',
        'ยิ้มบ่อยตาหยีน่ารัก',
        'เสียงทุ้มพูดช้าๆ',
        'ท่าทางเก้ๆกังๆน่าขัน',
        'หอมน้ำหอมจางติดเสื้อ'
    ];

    const wheelCanvas = document.getElementById('genreWheel');
    const ctx = wheelCanvas.getContext('2d');
    const spinBtn = document.getElementById('spinBtn');
    const wheelResult = document.getElementById('wheelResult');
    const moodOut = document.getElementById('moodOut');
    const toneOut = document.getElementById('toneOut');
    const pickMood = document.getElementById('pickMood');
    const pickTone = document.getElementById('pickTone');
    const pickBoth = document.getElementById('pickBoth');
    const charRole = document.getElementById('charRole');
    const charFlaw = document.getElementById('charFlaw');
    const charWant = document.getElementById('charWant');
    const pickChar = document.getElementById('pickChar');
    const novelForm = document.getElementById('novelForm');
    const novelTitle = document.getElementById('novelTitle');
    const novelBody = document.getElementById('novelBody');
    const saveNovelBtn = document.getElementById('saveNovelBtn');
    const formMsg = document.getElementById('formMsg');
    const novelList = document.getElementById('novelList');
    const novelEmpty = document.getElementById('novelEmpty');
    const novelCount = document.getElementById('novelCount');
    const insertPromptBtn = document.getElementById('insertPromptBtn');
    const insertCastBtn = document.getElementById('insertCastBtn');
    const castName = document.getElementById('castName');
    const castTraits = document.getElementById('castTraits');
    const castLooks = document.getElementById('castLooks');
    const castAddBtn = document.getElementById('castAddBtn');
    const castFormHint = document.getElementById('castFormHint');
    const castAvatarInput = document.getElementById('castAvatarInput');
    const castAvatarPreviewWrap = document.getElementById('castAvatarPreviewWrap');
    const castAvatarPreview = document.getElementById('castAvatarPreview');
    const castAvatarRowFile = document.getElementById('castAvatarRowFile');
    const castCharList = document.getElementById('castCharList');
    const castCharEmpty = document.getElementById('castCharEmpty');
    const castCount = document.getElementById('castCount');
    const castFrom = document.getElementById('castFrom');
    const castTo = document.getElementById('castTo');
    const castLinkLabel = document.getElementById('castLinkLabel');
    const castLinkNote = document.getElementById('castLinkNote');
    const castLinkAddBtn = document.getElementById('castLinkAddBtn');
    const castLinkList = document.getElementById('castLinkList');
    const castLinkEmpty = document.getElementById('castLinkEmpty');
    const castLinkCount = document.getElementById('castLinkCount');
    const castSaveMsg = document.getElementById('castSaveMsg');
    const castGraphSvg = document.getElementById('castGraphSvg');
    const castGraphWrap = document.getElementById('castGraphWrap');
    const castGraphEmpty = document.getElementById('castGraphEmpty');
    const castGraphModeMove = document.getElementById('castGraphModeMove');
    const castGraphModeLink = document.getElementById('castGraphModeLink');
    const castSnapshotLabel = document.getElementById('castSnapshotLabel');
    const castSnapshotSaveBtn = document.getElementById('castSnapshotSaveBtn');
    const castSnapshotList = document.getElementById('castSnapshotList');
    const castSnapshotEmpty = document.getElementById('castSnapshotEmpty');
    const castSnapshotCount = document.getElementById('castSnapshotCount');

    const SVG_NS = 'http://www.w3.org/2000/svg';
    const CAST_GR_W = 1000;
    const CAST_GR_H = 560;
    const CAST_NODE_R = 36;

    const castInit = window.__INITIAL_CAST__;
    let castData = {
        characters: Array.isArray(castInit && castInit.characters) ? castInit.characters.slice() : [],
        links: Array.isArray(castInit && castInit.links) ? castInit.links.slice() : []
    };
    let castSaveTimer = null;
    let castGraphMode = 'move';
    let castGraphPointerState = null;
    let castGraphRaf = null;
    let castSnapshots = Array.isArray(window.__CAST_SNAPSHOTS__) ? window.__CAST_SNAPSHOTS__.slice() : [];
    let castAvatarPreviewUrl = null;
    let castAvatarRowTargetId = null;

    function castAvatarUrl(id) {
        return 'cast_avatar.php?id=' + encodeURIComponent(String(id));
    }

    function clearCastAvatarPick() {
        castAvatarInput.value = '';
        castAvatarPreviewWrap.classList.add('hidden');
        castAvatarPreview.removeAttribute('src');
        if (castAvatarPreviewUrl) {
            URL.revokeObjectURL(castAvatarPreviewUrl);
            castAvatarPreviewUrl = null;
        }
    }

    function newCastId() {
        if (window.crypto && typeof window.crypto.getRandomValues === 'function') {
            const u = new Uint8Array(8);
            window.crypto.getRandomValues(u);
            return Array.from(u, function (x) { return x.toString(16).padStart(2, '0'); }).join('');
        }
        return Date.now().toString(16) + Math.random().toString(16).slice(2, 10);
    }

    function castFindName(id) {
        const c = castData.characters.find(function (x) { return x.id === id; });
        return c ? (c.name || '') : '?';
    }

    function scheduleSaveCast() {
        if (castSaveTimer) {
            clearTimeout(castSaveTimer);
        }
        castSaveTimer = setTimeout(function () {
            castSaveTimer = null;
            flushSaveCast();
        }, 420);
    }

    function applySaveCastResponse(data) {
        if (!data || !data.ok || !data.cast) {
            return false;
        }
        castData = {
            characters: data.cast.characters || [],
            links: data.cast.links || []
        };
        renderCastAll();
        castSaveMsg.textContent = 'บันทึกแผนตัวละครแล้ว';
        castSaveMsg.classList.remove('hidden');
        setTimeout(function () { castSaveMsg.classList.add('hidden'); }, 2000);
        return true;
    }

    function requestSaveCast() {
        return fetch('actions/save_cast.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(castData)
        }).then(function (r) { return r.json(); });
    }

    function flushSaveCast() {
        requestSaveCast().then(function (data) {
            applySaveCastResponse(data);
        }).catch(function () {
            castSaveMsg.textContent = 'บันทึกไม่สำเร็จ — ตรวจสิทธิ์โฟลเดอร์ data';
            castSaveMsg.classList.remove('hidden', 'text-zinc-500');
            castSaveMsg.classList.add('text-amber-400');
            setTimeout(function () {
                castSaveMsg.classList.add('hidden');
                castSaveMsg.classList.remove('text-amber-400');
                castSaveMsg.classList.add('text-zinc-500');
            }, 4000);
        });
    }

    function flushSaveCastPromise() {
        if (castSaveTimer) {
            clearTimeout(castSaveTimer);
            castSaveTimer = null;
        }
        return requestSaveCast().then(function (data) {
            if (!applySaveCastResponse(data)) {
                castSaveMsg.textContent = 'บันทึกไม่สำเร็จ';
                castSaveMsg.classList.remove('hidden', 'text-zinc-500');
                castSaveMsg.classList.add('text-amber-400');
                setTimeout(function () {
                    castSaveMsg.classList.add('hidden');
                    castSaveMsg.classList.remove('text-amber-400');
                    castSaveMsg.classList.add('text-zinc-500');
                }, 4000);
            }
            return data;
        }).catch(function () {
            castSaveMsg.textContent = 'บันทึกไม่สำเร็จ — ตรวจสิทธิ์โฟลเดอร์ data';
            castSaveMsg.classList.remove('hidden', 'text-zinc-500');
            castSaveMsg.classList.add('text-amber-400');
            setTimeout(function () {
                castSaveMsg.classList.add('hidden');
                castSaveMsg.classList.remove('text-amber-400');
                castSaveMsg.classList.add('text-zinc-500');
            }, 4000);
            throw new Error('save_failed');
        });
    }

    function uploadCastAvatar(charId, file) {
        const fd = new FormData();
        fd.append('character_id', charId);
        fd.append('avatar', file);
        return fetch('actions/upload_cast_avatar.php', { method: 'POST', body: fd })
            .then(function (r) { return r.json(); })
            .then(function (data) {
                if (data && data.ok && data.cast) {
                    castData = {
                        characters: data.cast.characters || [],
                        links: data.cast.links || []
                    };
                    renderCastAll();
                    castSaveMsg.textContent = 'บันทึกรูปตัวละครแล้ว';
                    castSaveMsg.classList.remove('hidden');
                    setTimeout(function () { castSaveMsg.classList.add('hidden'); }, 2000);
                }
                return data;
            });
    }

    function ensureCastPositions() {
        const cx = CAST_GR_W / 2;
        const cy = CAST_GR_H / 2;
        const rLay = Math.min(CAST_GR_W, CAST_GR_H) * 0.34;
        const nc = castData.characters.length;
        castData.characters.forEach(function (c, i) {
            if (typeof c.gx !== 'number' || typeof c.gy !== 'number' || isNaN(c.gx) || isNaN(c.gy)) {
                const ang = (i / Math.max(nc, 1)) * Math.PI * 2 - Math.PI / 2;
                c.gx = cx + rLay * Math.cos(ang);
                c.gy = cy + rLay * Math.sin(ang);
            } else {
                c.gx = Math.max(CAST_NODE_R + 8, Math.min(CAST_GR_W - CAST_NODE_R - 8, c.gx));
                c.gy = Math.max(CAST_NODE_R + 8, Math.min(CAST_GR_H - CAST_NODE_R - 8, c.gy));
            }
        });
    }

    function castSvgPoint(svg, clientX, clientY) {
        const pt = svg.createSVGPoint();
        pt.x = clientX;
        pt.y = clientY;
        const m = svg.getScreenCTM();
        if (!m) {
            return { x: CAST_GR_W / 2, y: CAST_GR_H / 2 };
        }
        return pt.matrixTransform(m.inverse());
    }

    function castCharAt(id) {
        return castData.characters.find(function (x) { return x.id === id; });
    }

    function castEdgeGeom(ax, ay, bx, by) {
        const dx = bx - ax;
        const dy = by - ay;
        const len = Math.sqrt(dx * dx + dy * dy) || 1;
        const ux = dx / len;
        const uy = dy / len;
        const ra = CAST_NODE_R;
        const rb = CAST_NODE_R;
        return {
            x1: ax + ux * (ra + 3),
            y1: ay + uy * (ra + 3),
            x2: bx - ux * (rb + 10),
            y2: by - uy * (rb + 10),
            mx: (ax + bx) / 2 + uy * 14,
            my: (ay + by) / 2 - ux * 14
        };
    }

    function findCastNodeAt(svgX, svgY) {
        let best = null;
        let bestD = CAST_NODE_R + 16;
        castData.characters.forEach(function (c) {
            const d = Math.hypot(c.gx - svgX, c.gy - svgY);
            if (d < bestD) {
                bestD = d;
                best = c.id;
            }
        });
        return best;
    }

    function updateCastGraphModeUI() {
        const active = 'cast-graph-mode rounded-xl border border-moss/50 bg-moss/15 px-3 py-2 text-xs font-medium text-moss-glow ring-2 ring-moss/40 sm:text-sm';
        const idle = 'cast-graph-mode rounded-xl border border-line bg-ink px-3 py-2 text-xs font-medium text-zinc-400 hover:border-moss/30 hover:text-zinc-200 sm:text-sm';
        castGraphModeMove.className = castGraphMode === 'move' ? active : idle;
        castGraphModeLink.className = castGraphMode === 'link' ? active : idle;
    }

    function renderCastGraph() {
        const svg = castGraphSvg;
        while (svg.firstChild) {
            svg.removeChild(svg.firstChild);
        }
        if (!castData.characters.length) {
            castGraphEmpty.classList.remove('hidden');
            return;
        }
        castGraphEmpty.classList.add('hidden');
        ensureCastPositions();

        const defs = document.createElementNS(SVG_NS, 'defs');
        const marker = document.createElementNS(SVG_NS, 'marker');
        marker.setAttribute('id', 'castArrow');
        marker.setAttribute('markerWidth', '10');
        marker.setAttribute('markerHeight', '10');
        marker.setAttribute('refX', '9');
        marker.setAttribute('refY', '3');
        marker.setAttribute('orient', 'auto');
        const poly = document.createElementNS(SVG_NS, 'polygon');
        poly.setAttribute('points', '0 0, 10 3, 0 6');
        poly.setAttribute('fill', '#34d399');
        marker.appendChild(poly);
        defs.appendChild(marker);
        castData.characters.forEach(function (c) {
            if (!(c.avatar || '').trim()) {
                return;
            }
            const clipId = 'castAvClip-' + c.id;
            const cp = document.createElementNS(SVG_NS, 'clipPath');
            cp.setAttribute('id', clipId);
            const clipCirc = document.createElementNS(SVG_NS, 'circle');
            clipCirc.setAttribute('cx', String(c.gx));
            clipCirc.setAttribute('cy', String(c.gy));
            clipCirc.setAttribute('r', String(CAST_NODE_R - 2));
            cp.appendChild(clipCirc);
            defs.appendChild(cp);
        });
        svg.appendChild(defs);

        const gEdges = document.createElementNS(SVG_NS, 'g');
        castData.links.forEach(function (l) {
            const ca = castCharAt(l.from);
            const cb = castCharAt(l.to);
            if (!ca || !cb) return;
            const g = castEdgeGeom(ca.gx, ca.gy, cb.gx, cb.gy);
            const line = document.createElementNS(SVG_NS, 'line');
            line.setAttribute('x1', String(g.x1));
            line.setAttribute('y1', String(g.y1));
            line.setAttribute('x2', String(g.x2));
            line.setAttribute('y2', String(g.y2));
            line.setAttribute('stroke', 'rgba(52, 211, 153, 0.55)');
            line.setAttribute('stroke-width', '2');
            line.setAttribute('marker-end', 'url(#castArrow)');
            gEdges.appendChild(line);
            const lab = (l.label || '').trim();
            if (lab) {
                const te = document.createElementNS(SVG_NS, 'text');
                te.setAttribute('x', String(g.mx));
                te.setAttribute('y', String(g.my));
                te.setAttribute('fill', '#94a3b8');
                te.setAttribute('font-size', '11');
                te.setAttribute('text-anchor', 'middle');
                te.setAttribute('font-family', 'IBM Plex Sans Thai, system-ui, sans-serif');
                te.textContent = lab.length > 20 ? lab.slice(0, 19) + '…' : lab;
                gEdges.appendChild(te);
            }
        });
        svg.appendChild(gEdges);

        const rubber = document.createElementNS(SVG_NS, 'line');
        rubber.setAttribute('id', 'castGraphRubber');
        rubber.setAttribute('stroke', '#34d399');
        rubber.setAttribute('stroke-width', '2.5');
        rubber.setAttribute('stroke-dasharray', '7 7');
        rubber.setAttribute('opacity', '0');
        svg.appendChild(rubber);

        const gNodes = document.createElementNS(SVG_NS, 'g');
        const cur = castGraphMode === 'move' ? 'grab' : 'crosshair';
        castData.characters.forEach(function (c) {
            const grp = document.createElementNS(SVG_NS, 'g');
            grp.setAttribute('data-cid', c.id);
            const hasAv = Boolean((c.avatar || '').trim());
            if (hasAv) {
                const clipId = 'castAvClip-' + c.id;
                const im = document.createElementNS(SVG_NS, 'image');
                im.setAttribute('href', castAvatarUrl(c.id));
                im.setAttribute('x', String(c.gx - CAST_NODE_R));
                im.setAttribute('y', String(c.gy - CAST_NODE_R));
                im.setAttribute('width', String(CAST_NODE_R * 2));
                im.setAttribute('height', String(CAST_NODE_R * 2));
                im.setAttribute('preserveAspectRatio', 'xMidYMid slice');
                im.setAttribute('clip-path', 'url(#' + clipId + ')');
                grp.appendChild(im);
                const ring = document.createElementNS(SVG_NS, 'circle');
                ring.setAttribute('cx', String(c.gx));
                ring.setAttribute('cy', String(c.gy));
                ring.setAttribute('r', String(CAST_NODE_R));
                ring.setAttribute('fill', 'none');
                ring.setAttribute('stroke', '#34d399');
                ring.setAttribute('stroke-width', '2');
                grp.appendChild(ring);
            } else {
                const circle = document.createElementNS(SVG_NS, 'circle');
                circle.setAttribute('cx', String(c.gx));
                circle.setAttribute('cy', String(c.gy));
                circle.setAttribute('r', String(CAST_NODE_R));
                circle.setAttribute('fill', '#0c0f0d');
                circle.setAttribute('stroke', '#34d399');
                circle.setAttribute('stroke-width', '2');
                grp.appendChild(circle);
            }
            const text = document.createElementNS(SVG_NS, 'text');
            text.setAttribute('x', String(c.gx));
            text.setAttribute('y', String(c.gy + CAST_NODE_R + 12));
            text.setAttribute('fill', '#e4e4e7');
            text.setAttribute('font-size', '13');
            text.setAttribute('font-weight', '600');
            text.setAttribute('text-anchor', 'middle');
            text.setAttribute('font-family', 'IBM Plex Sans Thai, system-ui, sans-serif');
            text.setAttribute('pointer-events', 'none');
            let nm = c.name || '';
            if (nm.length > 9) {
                nm = nm.slice(0, 8) + '…';
            }
            text.textContent = nm;
            grp.appendChild(text);
            grp.style.cursor = cur;

            grp.addEventListener('pointerdown', function (e) {
                if (e.button !== 0 || !castGraphWrap.contains(e.target)) return;
                e.stopPropagation();
                e.preventDefault();
                const svgEl = castGraphSvg;
                if (castGraphMode === 'move') {
                    castGraphPointerState = { kind: 'move', id: c.id, svg: svgEl };
                    grp.style.cursor = 'grabbing';
                } else {
                    const p = castSvgPoint(svgEl, e.clientX, e.clientY);
                    castGraphPointerState = { kind: 'link', fromId: c.id, svg: svgEl };
                    const rb = svgEl.querySelector('#castGraphRubber');
                    if (rb) {
                        rb.setAttribute('x1', String(c.gx));
                        rb.setAttribute('y1', String(c.gy));
                        rb.setAttribute('x2', String(p.x));
                        rb.setAttribute('y2', String(p.y));
                        rb.setAttribute('opacity', '0.95');
                    }
                }
                try {
                    castGraphWrap.setPointerCapture(e.pointerId);
                } catch (err) {}
            });

            gNodes.appendChild(grp);
        });
        svg.appendChild(gNodes);
    }

    function onCastGraphPointerMove(e) {
        if (!castGraphPointerState) return;
        const st = castGraphPointerState;
        const p = castSvgPoint(st.svg, e.clientX, e.clientY);
        if (st.kind === 'move') {
            const ch = castCharAt(st.id);
            if (ch) {
                ch.gx = Math.max(CAST_NODE_R + 8, Math.min(CAST_GR_W - CAST_NODE_R - 8, p.x));
                ch.gy = Math.max(CAST_NODE_R + 8, Math.min(CAST_GR_H - CAST_NODE_R - 8, p.y));
                if (!castGraphRaf) {
                    castGraphRaf = requestAnimationFrame(function () {
                        castGraphRaf = null;
                        renderCastGraph();
                    });
                }
            }
        } else if (st.kind === 'link') {
            const rubber = castGraphSvg.querySelector('#castGraphRubber');
            if (rubber) {
                rubber.setAttribute('x2', String(p.x));
                rubber.setAttribute('y2', String(p.y));
            }
        }
    }

    function onCastGraphPointerUp(e) {
        if (!castGraphPointerState) return;
        const st = castGraphPointerState;
        try {
            castGraphWrap.releasePointerCapture(e.pointerId);
        } catch (err) {}

        if (st.kind === 'link') {
            const p = castSvgPoint(st.svg, e.clientX, e.clientY);
            const targetId = findCastNodeAt(p.x, p.y);
            const rubber = castGraphSvg.querySelector('#castGraphRubber');
            if (rubber) {
                rubber.setAttribute('opacity', '0');
            }
            castGraphPointerState = null;
            if (targetId && targetId !== st.fromId) {
                let label = castLinkLabel.value.trim();
                if (!label) {
                    label = 'ลากสาย';
                }
                castData.links.push({
                    id: newCastId(),
                    from: st.fromId,
                    to: targetId,
                    label: label,
                    note: ''
                });
                renderCastAll();
                scheduleSaveCast();
            } else {
                renderCastGraph();
            }
            return;
        }
        if (st.kind === 'move') {
            castGraphPointerState = null;
            scheduleSaveCast();
            renderCastGraph();
        }
    }

    castGraphModeMove.addEventListener('click', function () {
        castGraphMode = 'move';
        updateCastGraphModeUI();
        renderCastGraph();
    });
    castGraphModeLink.addEventListener('click', function () {
        castGraphMode = 'link';
        updateCastGraphModeUI();
        renderCastGraph();
    });
    castGraphWrap.addEventListener('pointermove', onCastGraphPointerMove);
    castGraphWrap.addEventListener('pointerup', onCastGraphPointerUp);
    castGraphWrap.addEventListener('pointercancel', onCastGraphPointerUp);

    function renderCastSelects() {
        const opts = castData.characters.map(function (c) {
            return { id: c.id, name: c.name || '' };
        });
        function fill(sel) {
            const cur = sel.value;
            sel.innerHTML = '';
            const ph = document.createElement('option');
            ph.value = '';
            ph.disabled = true;
            ph.selected = !cur;
            ph.textContent = '— เลือก —';
            sel.appendChild(ph);
            opts.forEach(function (o) {
                const op = document.createElement('option');
                op.value = o.id;
                op.textContent = o.name;
                sel.appendChild(op);
            });
            if (cur && opts.some(function (o) { return o.id === cur; })) {
                sel.value = cur;
            }
        }
        fill(castFrom);
        fill(castTo);
    }

    function renderCastChars() {
        castCharList.innerHTML = '';
        castCount.textContent = String(castData.characters.length);
        castCharEmpty.classList.toggle('hidden', castData.characters.length > 0);
        castData.characters.forEach(function (c) {
            const li = document.createElement('li');
            li.className = 'rounded-xl border border-line bg-ink/50 p-3';
            const name = escapeHtml(c.name || '');
            const traits = escapeHtml((c.traits || '').trim());
            const app = escapeHtml((c.appearance || '').trim());
            const traitsPart = traits ? '<p class="mt-1 text-xs text-zinc-500"><span class="text-moss/80">นิสัย</span> ' + traits + '</p>' : '';
            const appPart = app ? '<p class="mt-1 text-xs text-zinc-500"><span class="text-moss/80">ลักษณะ</span> ' + app + '</p>' : '';
            const hasAv = Boolean((c.avatar || '').trim());
            const thumb = hasAv
                ? '<img src="' + escapeHtml(castAvatarUrl(c.id)) + '" alt="" class="h-12 w-12 shrink-0 rounded-full border border-line object-cover" loading="lazy" width="48" height="48">'
                : '<span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-full border border-line bg-ink text-moss/45" aria-hidden="true"><svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /></svg></span>';
            const pickLabel = hasAv ? 'เปลี่ยนรูป' : 'ใส่รูป';
            li.innerHTML =
                '<div class="flex gap-3">' +
                thumb +
                '<div class="min-w-0 flex-1">' +
                '<p class="flex items-center gap-1.5 font-medium text-white">' +
                '<svg class="h-3.5 w-3.5 shrink-0 text-moss sm:hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" /></svg>' +
                name + '</p>' + traitsPart + appPart + '</div>' +
                '<div class="flex shrink-0 flex-col items-end gap-1">' +
                '<button type="button" class="cast-pick-avatar rounded-lg border border-moss/25 bg-moss/5 px-2 py-1 text-[11px] text-moss-glow hover:border-moss/40 hover:bg-moss/10" data-id="' + escapeHtml(String(c.id)) + '">' + pickLabel + '</button>' +
                '<button type="button" class="cast-del-char rounded-lg border border-line p-1.5 text-zinc-500 hover:border-red-500/40 hover:text-red-400" data-id="' + escapeHtml(String(c.id)) + '" title="ลบตัวละคร">' +
                '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L9.74 5.27" /></svg></button></div></div>';
            castCharList.appendChild(li);
        });
        castCharList.querySelectorAll('.cast-pick-avatar').forEach(function (btn) {
            btn.addEventListener('click', function () {
                castAvatarRowTargetId = btn.getAttribute('data-id');
                castAvatarRowFile.click();
            });
        });
        castCharList.querySelectorAll('.cast-del-char').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                if (!confirm('ลบตัวละครและเส้นที่เกี่ยวข้องทั้งหมด?')) return;
                castData.characters = castData.characters.filter(function (x) { return x.id !== id; });
                castData.links = castData.links.filter(function (l) { return l.from !== id && l.to !== id; });
                renderCastAll();
                scheduleSaveCast();
            });
        });
    }

    function renderCastLinks() {
        castLinkList.innerHTML = '';
        castLinkCount.textContent = String(castData.links.length);
        castLinkEmpty.classList.toggle('hidden', castData.links.length > 0);
        castData.links.forEach(function (l) {
            const li = document.createElement('li');
            li.className = 'flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-ink/50 px-3 py-2.5';
            const a = escapeHtml(castFindName(l.from));
            const b = escapeHtml(castFindName(l.to));
            const lb = escapeHtml(l.label || '');
            const note = (l.note || '').trim();
            const notePart = note ? '<p class="w-full text-xs text-zinc-500">' + escapeHtml(note) + '</p>' : '';
            li.innerHTML =
                '<div class="min-w-0 flex-1">' +
                '<p class="text-sm text-zinc-200"><span class="font-medium text-white">' + a + '</span>' +
                ' <span class="text-moss">→</span> <span class="text-zinc-400">' + lb + '</span>' +
                ' <span class="text-moss">→</span> <span class="font-medium text-white">' + b + '</span></p>' +
                notePart + '</div>' +
                '<button type="button" class="cast-del-link shrink-0 rounded-lg border border-line p-1.5 text-zinc-500 hover:border-red-500/40 hover:text-red-400" data-id="' + escapeHtml(String(l.id)) + '" title="ลบความสัมพันธ์">' +
                '<svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M6 18L18 6M6 6l12 12" /></svg></button>';
            castLinkList.appendChild(li);
        });
        castLinkList.querySelectorAll('.cast-del-link').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                castData.links = castData.links.filter(function (x) { return x.id !== id; });
                renderCastAll();
                scheduleSaveCast();
            });
        });
    }

    function renderCastAll() {
        renderCastChars();
        renderCastLinks();
        renderCastSelects();
        renderCastGraph();
        renderCastSnapshots();
    }

    function cloneCastBundle(obj) {
        return JSON.parse(JSON.stringify(obj || { characters: [], links: [] }));
    }

    function fmtSnapshotDate(iso) {
        try {
            return new Date(iso).toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'short' });
        } catch (e) {
            return iso || '';
        }
    }

    function renderCastSnapshots() {
        castSnapshotList.innerHTML = '';
        castSnapshotCount.textContent = String(castSnapshots.length);
        castSnapshotEmpty.classList.toggle('hidden', castSnapshots.length > 0);
        castSnapshots.forEach(function (s) {
            const sid = String(s.id || '');
            const label = escapeHtml(s.label || 'แผนไอเดีย');
            const nc = (s.characters && s.characters.length) || 0;
            const nl = (s.links && s.links.length) || 0;
            const dt = escapeHtml(fmtSnapshotDate(s.created_at || ''));
            const li = document.createElement('li');
            li.className = 'flex flex-wrap items-center justify-between gap-2 rounded-xl border border-line bg-ink/50 px-3 py-3';
            li.innerHTML =
                '<div class="min-w-0 flex-1">' +
                '<p class="font-medium text-white">' + label + '</p>' +
                '<p class="mt-0.5 text-xs text-zinc-500">' + dt + ' · ' + nc + ' ตัวละคร · ' + nl + ' ความสัมพันธ์</p></div>' +
                '<div class="flex shrink-0 flex-wrap justify-end gap-1">' +
                '<button type="button" class="cast-snap-restore rounded-lg border border-line px-2 py-1.5 text-xs text-moss-glow hover:border-moss/40" data-id="' + escapeHtml(sid) + '">โหลด</button>' +
                '<button type="button" class="cast-snap-rename rounded-lg border border-line px-2 py-1.5 text-xs text-zinc-400 hover:border-zinc-500/50 hover:text-zinc-300" data-id="' + escapeHtml(sid) + '" title="เปลี่ยนชื่อไอเดีย">เปลี่ยนชื่อ</button>' +
                '<button type="button" class="cast-snap-del rounded-lg border border-line px-2 py-1.5 text-xs text-zinc-500 hover:border-red-500/40 hover:text-red-400" data-id="' + escapeHtml(sid) + '">ลบ</button></div>';
            castSnapshotList.appendChild(li);
        });
        castSnapshotList.querySelectorAll('.cast-snap-restore').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                const found = castSnapshots.find(function (x) { return String(x.id) === id; });
                if (!found) {
                    return;
                }
                if (!confirm('โหลดแผนนี้แทนแผนปัจจุบัน? (จะบันทึกทับแผนหลักหลังยืนยัน)')) {
                    return;
                }
                const bundle = cloneCastBundle({ characters: found.characters, links: found.links });
                castData = { characters: bundle.characters || [], links: bundle.links || [] };
                renderCastAll();
                scheduleSaveCast();
                castSaveMsg.textContent = 'โหลดจากประวัติแล้ว — กำลังบันทึกแผนหลัก…';
                castSaveMsg.classList.remove('hidden');
            });
        });
        castSnapshotList.querySelectorAll('.cast-snap-rename').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                const found = castSnapshots.find(function (x) { return String(x.id) === id; });
                if (!found) {
                    return;
                }
                const cur = (found.label && String(found.label).trim()) ? String(found.label) : 'แผนไอเดีย';
                const next = window.prompt('ชื่อไอเดียใหม่', cur);
                if (next === null) {
                    return;
                }
                fetch('actions/rename_cast_snapshot.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id, label: next.trim() })
                }).then(function (r) { return r.json(); }).then(function (data) {
                    if (data && data.ok && Array.isArray(data.snapshots)) {
                        castSnapshots = data.snapshots;
                        renderCastSnapshots();
                        castSaveMsg.textContent = 'เปลี่ยนชื่อประวัติแล้ว';
                        castSaveMsg.classList.remove('hidden', 'text-amber-400');
                        castSaveMsg.classList.add('text-zinc-500');
                        setTimeout(function () { castSaveMsg.classList.add('hidden'); }, 2000);
                        return;
                    }
                    castSaveMsg.textContent = 'เปลี่ยนชื่อไม่สำเร็จ';
                    castSaveMsg.classList.remove('hidden', 'text-zinc-500');
                    castSaveMsg.classList.add('text-amber-400');
                    setTimeout(function () {
                        castSaveMsg.classList.add('hidden');
                        castSaveMsg.classList.remove('text-amber-400');
                        castSaveMsg.classList.add('text-zinc-500');
                    }, 3500);
                }).catch(function () {
                    castSaveMsg.textContent = 'เปลี่ยนชื่อไม่สำเร็จ';
                    castSaveMsg.classList.remove('hidden', 'text-zinc-500');
                    castSaveMsg.classList.add('text-amber-400');
                    setTimeout(function () {
                        castSaveMsg.classList.add('hidden');
                        castSaveMsg.classList.remove('text-amber-400');
                        castSaveMsg.classList.add('text-zinc-500');
                    }, 3500);
                });
            });
        });
        castSnapshotList.querySelectorAll('.cast-snap-del').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                if (!confirm('ลบรายการประวัตินี้?')) {
                    return;
                }
                fetch('actions/delete_cast_snapshot.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(function (r) { return r.json(); }).then(function (data) {
                    if (data && data.ok && Array.isArray(data.snapshots)) {
                        castSnapshots = data.snapshots;
                        renderCastSnapshots();
                    }
                }).catch(function () {});
            });
        });
    }

    function formatCastForNovel() {
        if (!castData.characters.length) {
            return '';
        }
        const lines = ['[แผนตัวละคร]', ''];
        lines.push('รายชื่อ:');
        castData.characters.forEach(function (c) {
            let line = '- ' + (c.name || 'ไม่มีชื่อ');
            if ((c.traits || '').trim()) line += ' — นิสัย: ' + String(c.traits).trim();
            if ((c.appearance || '').trim()) line += ' — ลักษณะ: ' + String(c.appearance).trim();
            lines.push(line);
        });
        if (castData.links.length) {
            lines.push('');
            lines.push('ความสัมพันธ์ (ทิศทาง A → ความหมาย → B):');
            castData.links.forEach(function (l) {
                let line = '- ' + castFindName(l.from) + ' → [' + (l.label || '') + '] → ' + castFindName(l.to);
                if ((l.note || '').trim()) line += ' — ' + String(l.note).trim();
                lines.push(line);
            });
        }
        lines.push('');
        return lines.join('\n');
    }

    castAddBtn.addEventListener('click', function () {
        const name = castName.value.trim();
        if (!name) {
            castFormHint.textContent = 'ใส่ชื่อตัวละครก่อน';
            castFormHint.classList.remove('hidden');
            castFormHint.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return;
        }
        const pendingFile = castAvatarInput.files && castAvatarInput.files[0];
        const newChar = {
            id: newCastId(),
            name: name,
            traits: castTraits.value.trim(),
            appearance: castLooks.value.trim()
        };
        castData.characters.push(newChar);
        castName.value = '';
        castTraits.value = '';
        castLooks.value = '';
        clearCastAvatarPick();
        castFormHint.classList.add('hidden');
        renderCastAll();

        if (pendingFile) {
            flushSaveCastPromise().then(function (data) {
                if (!data || !data.ok) {
                    castFormHint.textContent = 'บันทึกตัวละครแล้ว แต่เซิร์ฟเวอร์ไม่ตอบกลับ — ลองกด «ใส่รูป» ที่รายชื่อ';
                    castFormHint.classList.remove('hidden');
                    return null;
                }
                return uploadCastAvatar(newChar.id, pendingFile);
            }).then(function (up) {
                if (up && up.ok === false && up.error) {
                    const map = {
                        file_too_large: 'รูปใหญ่เกิน 2MB',
                        not_image: 'ไฟล์ไม่ใช่รูปภาพ',
                        unsupported_type: 'รองรับเฉพาะ JPG PNG WebP GIF',
                        upload_error: 'อัปโหลดไม่สำเร็จ',
                        save_failed: 'บันทึกไฟล์รูปไม่สำเร็จ'
                    };
                    castFormHint.textContent = map[up.error] || ('อัปโหลดรูปไม่สำเร็จ' + (up.error ? ': ' + up.error : ''));
                    castFormHint.classList.remove('hidden');
                }
            }).catch(function () {});
        } else {
            scheduleSaveCast();
        }
    });

    castAvatarInput.addEventListener('change', function () {
        const f = this.files && this.files[0];
        if (castAvatarPreviewUrl) {
            URL.revokeObjectURL(castAvatarPreviewUrl);
            castAvatarPreviewUrl = null;
        }
        if (!f) {
            castAvatarPreviewWrap.classList.add('hidden');
            castAvatarPreview.removeAttribute('src');
            return;
        }
        castAvatarPreviewUrl = URL.createObjectURL(f);
        castAvatarPreview.src = castAvatarPreviewUrl;
        castAvatarPreviewWrap.classList.remove('hidden');
    });

    castAvatarRowFile.addEventListener('change', function () {
        const f = this.files && this.files[0];
        const tid = castAvatarRowTargetId;
        this.value = '';
        castAvatarRowTargetId = null;
        if (!f || !tid) {
            return;
        }
        uploadCastAvatar(tid, f).then(function (up) {
            if (up && up.ok === false && up.error) {
                const map = {
                    file_too_large: 'รูปใหญ่เกิน 2MB',
                    not_image: 'ไฟล์ไม่ใช่รูปภาพ',
                    unsupported_type: 'รองรับเฉพาะ JPG PNG WebP GIF'
                };
                castFormHint.textContent = map[up.error] || 'อัปโหลดรูปไม่สำเร็จ';
                castFormHint.classList.remove('hidden');
            }
        }).catch(function () {});
    });

    castLinkAddBtn.addEventListener('click', function () {
        const from = castFrom.value;
        const to = castTo.value;
        if (!from || !to || from === to) {
            castFormHint.textContent = 'เลือกคนละคนในช่อง A และ B';
            castFormHint.classList.remove('hidden');
            castFormHint.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            return;
        }
        let label = castLinkLabel.value.trim();
        if (!label) label = 'เกี่ยวข้อง';
        castData.links.push({
            id: newCastId(),
            from: from,
            to: to,
            label: label,
            note: castLinkNote.value.trim()
        });
        castLinkNote.value = '';
        castFormHint.classList.add('hidden');
        renderCastAll();
        scheduleSaveCast();
    });

    insertCastBtn.addEventListener('click', function () {
        const block = formatCastForNovel();
        if (!block) {
            showFormMsg('ยังไม่มีแผนตัวละคร — ไปเพิ่มที่ส่วนเส้นใยก่อน', false);
            setTimeout(function () { formMsg.classList.add('hidden'); }, 3000);
            return;
        }
        novelBody.value = block + novelBody.value;
        document.getElementById('write').scrollIntoView({ behavior: 'smooth', block: 'start' });
        novelBody.focus();
        showFormMsg('แทรกแผนตัวละครแล้ว', true);
        setTimeout(function () { formMsg.classList.add('hidden'); }, 2000);
    });

    castSnapshotSaveBtn.addEventListener('click', function () {
        castSnapshotSaveBtn.disabled = true;
        const label = castSnapshotLabel.value.trim();
        fetch('actions/save_cast_snapshot.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({
                label: label,
                characters: castData.characters,
                links: castData.links
            })
        }).then(function (r) { return r.json(); }).then(function (data) {
            castSnapshotSaveBtn.disabled = false;
            if (data && data.ok && Array.isArray(data.snapshots)) {
                castSnapshots = data.snapshots;
                castSnapshotLabel.value = '';
                castData = { characters: [], links: [] };
                renderCastAll();
                scheduleSaveCast();
                castSaveMsg.textContent = 'บันทึกประวัติแล้ว — เริ่มแผนตัวละครใหม่';
                castSaveMsg.classList.remove('hidden', 'text-amber-400');
                castSaveMsg.classList.add('text-zinc-500');
                setTimeout(function () { castSaveMsg.classList.add('hidden'); }, 2600);
            }
        }).catch(function () {
            castSnapshotSaveBtn.disabled = false;
            castSaveMsg.textContent = 'บันทึกประวัติไม่สำเร็จ';
            castSaveMsg.classList.remove('hidden');
            castSaveMsg.classList.remove('text-zinc-500');
            castSaveMsg.classList.add('text-amber-400');
            setTimeout(function () {
                castSaveMsg.classList.add('hidden');
                castSaveMsg.classList.remove('text-amber-400');
                castSaveMsg.classList.add('text-zinc-500');
            }, 3500);
        });
    });

    let rotation = 0;
    let spinning = false;
    let wheelLogicalSize = 340;
    const n = GENRES.length;
    const twoPi = Math.PI * 2;

    function resizeCanvas() {
        const dpr = Math.min(window.devicePixelRatio || 1, 2);
        wheelLogicalSize = Math.min(340, window.innerWidth - 32);
        wheelCanvas.style.width = wheelLogicalSize + 'px';
        wheelCanvas.style.height = wheelLogicalSize + 'px';
        wheelCanvas.width = Math.floor(wheelLogicalSize * dpr);
        wheelCanvas.height = Math.floor(wheelLogicalSize * dpr);
        ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
        drawWheel();
    }

    function drawWheel() {
        const w = wheelLogicalSize;
        const h = w;
        const cx = w / 2;
        const cy = h / 2;
        const r = w / 2 - 6;
        ctx.clearRect(0, 0, w, h);
        for (let i = 0; i < n; i++) {
            const start = (i / n) * twoPi - Math.PI / 2 + rotation;
            const end = ((i + 1) / n) * twoPi - Math.PI / 2 + rotation;
            ctx.beginPath();
            ctx.moveTo(cx, cy);
            ctx.arc(cx, cy, r, start, end);
            ctx.closePath();
            ctx.fillStyle = COLORS[i % COLORS.length];
            ctx.fill();
            ctx.strokeStyle = 'rgba(16,185,129,0.25)';
            ctx.lineWidth = 1;
            ctx.stroke();

            const mid = (start + end) / 2;
            ctx.save();
            ctx.translate(cx + Math.cos(mid) * (r * 0.62), cy + Math.sin(mid) * (r * 0.62));
            ctx.rotate(mid + Math.PI / 2);
            ctx.fillStyle = 'rgba(236,252,245,0.92)';
            ctx.font = '600 12px "IBM Plex Sans Thai", sans-serif';
            ctx.textAlign = 'center';
            const label = GENRES[i];
            const maxW = r * 0.55;
            if (ctx.measureText(label).width > maxW) {
                ctx.font = '600 10px "IBM Plex Sans Thai", sans-serif';
            }
            ctx.fillText(label, 0, 0);
            ctx.restore();
        }
    }

    /** ลูกศรที่ด้านบน (−π/2) — ดัชนีช่อง = จำนวนรอบที่หมุนสะสม (mod n) จากจุดอ้างอิง */
    function sectorAtTop() {
        const seg = twoPi / n;
        const b = ((-rotation % twoPi) + twoPi) % twoPi;
        let k = Math.floor(b / seg + 1e-9);
        if (k >= n) {
            k = n - 1;
        }
        return k;
    }

    function spin() {
        if (spinning) return;
        spinning = true;
        wheelResult.textContent = 'กำลังหมุน...';
        spinBtn.disabled = true;
        const extra = 4 + Math.random() * 3;
        const targetRot = rotation + extra * twoPi + Math.random() * twoPi;
        const start = rotation;
        const delta = targetRot - start;
        const duration = 3200 + Math.random() * 800;
        const t0 = performance.now();

        function easeOut(t) {
            return 1 - Math.pow(1 - t, 3);
        }

        function frame(now) {
            const t = Math.min(1, (now - t0) / duration);
            rotation = start + delta * easeOut(t);
            drawWheel();
            if (t < 1) {
                requestAnimationFrame(frame);
            } else {
                spinning = false;
                spinBtn.disabled = false;
                const i = sectorAtTop();
                wheelResult.textContent = GENRES[i];
                window.__lastGenre__ = GENRES[i];
            }
        }
        requestAnimationFrame(frame);
    }

    function appendCastTextarea(el, chunk) {
        if (!el || chunk == null) {
            return;
        }
        const mx = parseInt(String(el.getAttribute('maxlength') || '600'), 10);
        const maxLen = isNaN(mx) ? 600 : mx;
        const add = String(chunk).replace(/\s+/g, ' ').trim();
        if (!add) {
            return;
        }
        const cur = String(el.value || '').trim();
        let next = cur ? (cur + ', ' + add) : add;
        if (next.length > maxLen) {
            next = next.slice(0, maxLen);
        }
        el.value = next;
    }

    function setupSparkWheel(options) {
        const canvas = options.canvas;
        if (!canvas) {
            return;
        }
        const ctx2 = canvas.getContext('2d');
        const items = options.items;
        const spinBtnLocal = options.spinBtn;
        const hintEl = options.hintEl;
        const textarea = options.textarea;
        const colorSet = options.colors || COLORS;
        const baseSize = options.baseSize || 176;
        let rot = 0;
        let spinAct = false;
        let wheelSz = baseSize;
        const nSeg = items.length;
        const twoPi2 = Math.PI * 2;

        function resizeMini() {
            const dpr = Math.min(window.devicePixelRatio || 1, 2);
            const cap = Math.min(baseSize, Math.max(132, Math.min(window.innerWidth - 80, 220)));
            wheelSz = cap;
            canvas.style.width = wheelSz + 'px';
            canvas.style.height = wheelSz + 'px';
            canvas.width = Math.floor(wheelSz * dpr);
            canvas.height = Math.floor(wheelSz * dpr);
            ctx2.setTransform(dpr, 0, 0, dpr, 0, 0);
            drawMini();
        }

        function drawMini() {
            const w = wheelSz;
            const cx = w / 2;
            const cy = w / 2;
            const rad = w / 2 - 5;
            ctx2.clearRect(0, 0, w, w);
            for (let i = 0; i < nSeg; i++) {
                const start = (i / nSeg) * twoPi2 - Math.PI / 2 + rot;
                const end = ((i + 1) / nSeg) * twoPi2 - Math.PI / 2 + rot;
                ctx2.beginPath();
                ctx2.moveTo(cx, cy);
                ctx2.arc(cx, cy, rad, start, end);
                ctx2.closePath();
                ctx2.fillStyle = colorSet[i % colorSet.length];
                ctx2.fill();
                ctx2.strokeStyle = 'rgba(16,185,129,0.22)';
                ctx2.lineWidth = 1;
                ctx2.stroke();
                const mid = (start + end) / 2;
                ctx2.save();
                ctx2.translate(cx + Math.cos(mid) * (rad * 0.58), cy + Math.sin(mid) * (rad * 0.58));
                ctx2.rotate(mid + Math.PI / 2);
                ctx2.fillStyle = 'rgba(236,252,245,0.9)';
                let fz = 10;
                ctx2.font = '600 ' + fz + 'px "IBM Plex Sans Thai", sans-serif';
                ctx2.textAlign = 'center';
                const label = items[i];
                const maxW = rad * 0.5;
                if (ctx2.measureText(label).width > maxW) {
                    fz = 8;
                    ctx2.font = '600 ' + fz + 'px "IBM Plex Sans Thai", sans-serif';
                }
                ctx2.fillText(label, 0, 0);
                ctx2.restore();
            }
        }

        function sectorAtTopMini() {
            const seg = twoPi2 / nSeg;
            const b = ((-rot % twoPi2) + twoPi2) % twoPi2;
            let k = Math.floor(b / seg + 1e-9);
            if (k >= nSeg) {
                k = nSeg - 1;
            }
            return k;
        }

        function spinMini() {
            if (spinAct) {
                return;
            }
            spinAct = true;
            if (hintEl) {
                hintEl.textContent = 'กำลังหมุน…';
            }
            if (spinBtnLocal) {
                spinBtnLocal.disabled = true;
            }
            const extra = 3 + Math.random() * 2.5;
            const targetRot = rot + extra * twoPi2 + Math.random() * twoPi2;
            const startR = rot;
            const delta = targetRot - startR;
            const duration = 2600 + Math.random() * 700;
            const t0 = performance.now();

            function easeMini(t) {
                return 1 - Math.pow(1 - t, 3);
            }

            function frameMini(now) {
                const t = Math.min(1, (now - t0) / duration);
                rot = startR + delta * easeMini(t);
                drawMini();
                if (t < 1) {
                    requestAnimationFrame(frameMini);
                } else {
                    spinAct = false;
                    if (spinBtnLocal) {
                        spinBtnLocal.disabled = false;
                    }
                    const idx = sectorAtTopMini();
                    const text = items[idx];
                    if (hintEl) {
                        hintEl.textContent = text;
                    }
                    appendCastTextarea(textarea, text);
                }
            }
            requestAnimationFrame(frameMini);
        }

        if (spinBtnLocal) {
            spinBtnLocal.addEventListener('click', spinMini);
        }
        window.addEventListener('resize', resizeMini);
        resizeMini();
    }

    function pick(arr) {
        return arr[Math.floor(Math.random() * arr.length)];
    }

    function showFormMsg(text, ok) {
        formMsg.textContent = text;
        formMsg.classList.remove('hidden');
        formMsg.classList.toggle('text-moss-glow', ok);
        formMsg.classList.toggle('text-red-400', !ok);
    }

    let novels = Array.isArray(window.__INITIAL_NOVELS__) ? window.__INITIAL_NOVELS__.slice() : [];

    function fmtDate(iso) {
        try {
            const d = new Date(iso);
            return d.toLocaleString('th-TH', { dateStyle: 'medium', timeStyle: 'short' });
        } catch (e) {
            return iso;
        }
    }

    function escapeHtml(s) {
        const div = document.createElement('div');
        div.textContent = s;
        return div.innerHTML;
    }

    function renderNovels() {
        novelList.innerHTML = '';
        novelCount.textContent = String(novels.length);
        novelEmpty.classList.toggle('hidden', novels.length > 0);
        novels.forEach(function (item) {
            const li = document.createElement('li');
            li.className = 'group rounded-2xl border border-line bg-surface p-4 transition hover:border-moss/30';
            const title = escapeHtml(item.title || '');
            const preview = (item.body || '').replace(/\s+/g, ' ').trim().slice(0, 160);
            const id = String(item.id || '');
            li.innerHTML =
                '<div class="flex items-start justify-between gap-3">' +
                '<div class="min-w-0 flex-1">' +
                '<p class="flex items-center gap-2 font-medium text-white">' +
                '<svg class="h-4 w-4 shrink-0 text-moss" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0013.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z" /></svg>' +
                '<span class="truncate">' + title + '</span></p>' +
                '<p class="mt-1 text-xs text-zinc-500">' + escapeHtml(fmtDate(item.created_at || '')) + '</p>' +
                '<p class="mt-2 line-clamp-3 text-sm text-zinc-400">' + escapeHtml(preview + (preview.length < (item.body || '').length ? '…' : '')) + '</p>' +
                '</div>' +
                '<button type="button" class="novel-load shrink-0 rounded-lg border border-line p-2 text-zinc-400 hover:border-moss/40 hover:text-moss-glow" data-id="' + escapeHtml(id) + '" title="โหลดลงตัวแก้ไข">' +
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3" /></svg></button>' +
                '<button type="button" class="novel-del shrink-0 rounded-lg border border-line p-2 text-zinc-400 hover:border-red-500/50 hover:text-red-400" data-id="' + escapeHtml(id) + '" title="ลบ">' +
                '<svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="m14.74 9-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L9.74 5.27a47.56 47.56 0 00-.59 9.59 45.17 45.17 0 00-.65 4.08m2.41 1.71c.59.53 1.32.84 2.13.84h5.62" /></svg></button>' +
                '</div>';
            novelList.appendChild(li);
        });
        novelList.querySelectorAll('.novel-load').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                const found = novels.find(function (x) { return x.id === id; });
                if (found) {
                    novelTitle.value = found.title || '';
                    novelBody.value = found.body || '';
                    document.getElementById('write').scrollIntoView({ behavior: 'smooth', block: 'start' });
                    novelTitle.focus();
                }
            });
        });
        novelList.querySelectorAll('.novel-del').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                if (!confirm('ลบเรื่องนี้?')) return;
                fetch('actions/delete_novel.php', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ id: id })
                }).then(function (r) { return r.json(); }).then(function (data) {
                    if (data && data.ok) {
                        novels = novels.filter(function (x) { return x.id !== id; });
                        renderNovels();
                    }
                }).catch(function () {});
            });
        });
    }

    spinBtn.addEventListener('click', spin);
    setupSparkWheel({
        canvas: document.getElementById('traitSparkWheel'),
        items: TRAIT_SPARKS,
        spinBtn: document.getElementById('traitSparkSpin'),
        hintEl: document.getElementById('traitSparkHint'),
        textarea: castTraits,
        baseSize: 188
    });
    setupSparkWheel({
        canvas: document.getElementById('lookSparkWheel'),
        items: LOOK_SPARKS,
        spinBtn: document.getElementById('lookSparkSpin'),
        hintEl: document.getElementById('lookSparkHint'),
        textarea: castLooks,
        baseSize: 188
    });
    pickMood.addEventListener('click', function () {
        moodOut.textContent = pick(MOODS);
        window.__lastMood__ = moodOut.textContent;
    });
    pickTone.addEventListener('click', function () {
        toneOut.textContent = pick(TONES);
        window.__lastTone__ = toneOut.textContent;
    });
    pickBoth.addEventListener('click', function () {
        moodOut.textContent = pick(MOODS);
        toneOut.textContent = pick(TONES);
        window.__lastMood__ = moodOut.textContent;
        window.__lastTone__ = toneOut.textContent;
    });
    pickChar.addEventListener('click', function () {
        charRole.textContent = pick(ROLES);
        charFlaw.textContent = pick(FLAWS);
        charWant.textContent = pick(WANTS);
    });

    insertPromptBtn.addEventListener('click', function () {
        const lines = [];
        if (window.__lastGenre__) lines.push('แนว: ' + window.__lastGenre__);
        if (window.__lastMood__) lines.push('Mood: ' + window.__lastMood__);
        if (window.__lastTone__) lines.push('Tone: ' + window.__lastTone__);
        if (charRole.textContent && charRole.textContent !== '—') {
            lines.push('ตัวละคร: ' + charRole.textContent + ' | จุดตาย: ' + charFlaw.textContent + ' | ต้องการ: ' + charWant.textContent);
        }
        if (!lines.length) {
            showFormMsg('สุ่มวงล้อหรือ Mood ก่อน แล้วค่อยแทรก', false);
            return;
        }
        const block = '[โจทย์]\n' + lines.join('\n') + '\n\n';
        novelBody.value = block + novelBody.value;
        novelBody.focus();
        showFormMsg('แทรกโจทย์แล้ว', true);
        setTimeout(function () { formMsg.classList.add('hidden'); }, 2500);
    });

    novelForm.addEventListener('submit', function (e) {
        e.preventDefault();
        const title = novelTitle.value.trim();
        const body = novelBody.value.trim();
        if (!title && !body) {
            showFormMsg('กรอกชื่อหรือเนื้อหาก่อนบันทึก', false);
            return;
        }
        saveNovelBtn.disabled = true;
        fetch('actions/save_novel.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ title: title, body: body })
        }).then(function (r) { return r.json(); }).then(function (data) {
            saveNovelBtn.disabled = false;
            if (data && data.ok && data.novel) {
                novels.unshift(data.novel);
                renderNovels();
                showFormMsg('บันทึกแล้ว', true);
                novelTitle.value = '';
                novelBody.value = '';
                setTimeout(function () { formMsg.classList.add('hidden'); }, 2000);
            } else {
                showFormMsg('บันทึกไม่สำเร็จ ลองใหม่', false);
            }
        }).catch(function () {
            saveNovelBtn.disabled = false;
            showFormMsg('เครือข่ายมีปัญหา', false);
        });
    });

    const lexTerm = document.getElementById('lexTerm');
    const lexGloss = document.getElementById('lexGloss');
    const lexTag = document.getElementById('lexTag');
    const lexAddBtn = document.getElementById('lexAddBtn');
    const lexFormHint = document.getElementById('lexFormHint');
    const lexFilter = document.getElementById('lexFilter');
    const lexList = document.getElementById('lexList');
    const lexEmpty = document.getElementById('lexEmpty');
    const lexCount = document.getElementById('lexCount');
    const lexSaveMsg = document.getElementById('lexSaveMsg');

    const lexInit = window.__INITIAL_LEXICON__;
    let lexiconEntries = [];
    if (lexInit && Array.isArray(lexInit.entries)) {
        lexiconEntries = lexInit.entries.slice();
    }
    let lexSaveTimer = null;

    function insertIntoNovelBody(chunk) {
        if (!novelBody || chunk == null || String(chunk) === '') {
            return;
        }
        const text = String(chunk);
        const start = novelBody.selectionStart;
        const end = novelBody.selectionEnd;
        const v = novelBody.value;
        novelBody.value = v.slice(0, start) + text + v.slice(end);
        novelBody.focus();
        const pos = start + text.length;
        try {
            novelBody.setSelectionRange(pos, pos);
        } catch (err) {
            /* ignore */
        }
    }

    function scheduleSaveLexicon() {
        if (lexSaveTimer) {
            clearTimeout(lexSaveTimer);
        }
        lexSaveTimer = setTimeout(function () {
            lexSaveTimer = null;
            flushSaveLexicon();
        }, 480);
    }

    function flushSaveLexicon() {
        fetch('actions/save_lexicon.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ entries: lexiconEntries })
        }).then(function (r) { return r.json(); }).then(function (data) {
            if (data && data.ok && Array.isArray(data.entries)) {
                lexiconEntries = data.entries;
                renderLexicon();
                if (lexSaveMsg) {
                    lexSaveMsg.textContent = 'บันทึกคัมภีร์แล้ว';
                    lexSaveMsg.classList.remove('hidden', 'text-amber-400');
                    lexSaveMsg.classList.add('text-zinc-500');
                    setTimeout(function () { lexSaveMsg.classList.add('hidden'); }, 1800);
                }
            }
        }).catch(function () {
            if (lexSaveMsg) {
                lexSaveMsg.textContent = 'บันทึกคัมภีร์ไม่สำเร็จ — ตรวจโฟลเดอร์ data';
                lexSaveMsg.classList.remove('hidden', 'text-zinc-500');
                lexSaveMsg.classList.add('text-amber-400');
                setTimeout(function () {
                    lexSaveMsg.classList.add('hidden');
                    lexSaveMsg.classList.remove('text-amber-400');
                    lexSaveMsg.classList.add('text-zinc-500');
                }, 4000);
            }
        });
    }

    function lexMatchesFilter(e, q) {
        if (!q) {
            return true;
        }
        const t = ((e.term || '') + ' ' + (e.gloss || '') + ' ' + (e.tag || '')).toLowerCase();
        return t.indexOf(q) !== -1;
    }

    function renderLexicon() {
        if (!lexList) {
            return;
        }
        const q = (lexFilter && lexFilter.value) ? lexFilter.value.trim().toLowerCase() : '';
        lexList.innerHTML = '';
        const rows = lexiconEntries.filter(function (e) { return lexMatchesFilter(e, q); });
        if (lexCount) {
            lexCount.textContent = String(rows.length);
        }
        if (lexEmpty) {
            if (lexiconEntries.length === 0) {
                lexEmpty.classList.remove('hidden');
                lexEmpty.textContent = 'ยังว่าง — เพิ่มคำฝั่งซ้ายมือ';
            } else if (rows.length === 0) {
                lexEmpty.classList.remove('hidden');
                lexEmpty.textContent = 'ไม่พบรายการที่ตรงกับคำค้น';
            } else {
                lexEmpty.classList.add('hidden');
            }
        }
        rows.forEach(function (e) {
            const sid = String(e.id || '');
            const term = escapeHtml(e.term || '');
            const gloss = escapeHtml(e.gloss || '');
            const tag = escapeHtml(e.tag || '');
            const tagPart = tag ? '<span class="shrink-0 rounded bg-line px-1.5 py-0.5 text-[10px] text-zinc-400">' + tag + '</span>' : '';
            const glossPart = gloss ? '<p class="mt-1 text-xs leading-relaxed text-zinc-400">' + gloss + '</p>' : '';
            const li = document.createElement('li');
            li.className = 'rounded-xl border border-line bg-ink/50 px-3 py-3';
            li.innerHTML =
                '<div class="flex flex-wrap items-start justify-between gap-2">' +
                '<div class="min-w-0 flex-1">' +
                '<div class="flex flex-wrap items-center gap-2"><p class="font-medium text-white">' + term + '</p>' + tagPart + '</div>' +
                glossPart + '</div>' +
                '<div class="flex shrink-0 flex-wrap gap-1">' +
                '<button type="button" class="lex-ins rounded-lg border border-moss/35 px-2 py-1 text-[11px] text-moss-glow hover:bg-moss/15" data-id="' + escapeHtml(sid) + '">แทรก</button>' +
                '<button type="button" class="lex-del rounded-lg border border-line px-2 py-1 text-[11px] text-zinc-500 hover:border-red-500/40 hover:text-red-400" data-id="' + escapeHtml(sid) + '">ลบ</button>' +
                '</div></div>';
            lexList.appendChild(li);
        });
        lexList.querySelectorAll('.lex-ins').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                const found = lexiconEntries.find(function (x) { return String(x.id) === id; });
                if (!found) {
                    return;
                }
                let block = (found.term || '').trim();
                if ((found.gloss || '').trim()) {
                    block += '\n' + String(found.gloss).trim();
                }
                block += '\n\n';
                insertIntoNovelBody(block);
                document.getElementById('write').scrollIntoView({ behavior: 'smooth', block: 'start' });
                novelBody.focus();
            });
        });
        lexList.querySelectorAll('.lex-del').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const id = btn.getAttribute('data-id');
                if (!confirm('ลบรายการนี้ออกจากคัมภีร์?')) {
                    return;
                }
                lexiconEntries = lexiconEntries.filter(function (x) { return String(x.id) !== id; });
                renderLexicon();
                scheduleSaveLexicon();
            });
        });
    }

    if (lexAddBtn) {
        lexAddBtn.addEventListener('click', function () {
            const term = lexTerm ? lexTerm.value.trim() : '';
            if (!term) {
                if (lexFormHint) {
                    lexFormHint.textContent = 'ใส่คำหรือวลีก่อน';
                    lexFormHint.classList.remove('hidden');
                }
                return;
            }
            if (lexFormHint) {
                lexFormHint.classList.add('hidden');
            }
            lexiconEntries.unshift({
                id: newCastId(),
                term: term,
                gloss: lexGloss ? lexGloss.value.trim() : '',
                tag: lexTag ? lexTag.value.trim() : ''
            });
            if (lexTerm) {
                lexTerm.value = '';
            }
            if (lexGloss) {
                lexGloss.value = '';
            }
            if (lexTag) {
                lexTag.value = '';
            }
            renderLexicon();
            scheduleSaveLexicon();
        });
    }
    if (lexFilter) {
        lexFilter.addEventListener('input', function () {
            renderLexicon();
        });
    }

    renderCastAll();
    updateCastGraphModeUI();

    window.addEventListener('resize', function () {
        resizeCanvas();
    });
    resizeCanvas();
    drawWheel();
    renderNovels();
    renderLexicon();
})();
    </script>
</body>
</html>
