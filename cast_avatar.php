<?php
declare(strict_types=1);

require_once __DIR__ . '/includes/auth.php';
rw_require_login_web();

$user = rw_current_user();
if ($user === null) {
    http_response_code(401);
    exit;
}

$rawId = isset($_GET['id']) ? (string) $_GET['id'] : '';
$charId = preg_replace('/[^a-f0-9]/', '', $rawId);
if ($charId === '') {
    http_response_code(404);
    exit;
}

$castFile = rw_cast_path_for_user($user['id']);
if (!is_readable($castFile)) {
    http_response_code(404);
    exit;
}

$decoded = json_decode((string) file_get_contents($castFile), true);
if (!is_array($decoded) || empty($decoded['characters']) || !is_array($decoded['characters'])) {
    http_response_code(404);
    exit;
}

$avatarExt = '';
foreach ($decoded['characters'] as $row) {
    if (!is_array($row)) {
        continue;
    }
    $cid = isset($row['id']) ? preg_replace('/[^a-f0-9]/', '', (string) $row['id']) : '';
    if ($cid !== $charId) {
        continue;
    }
    if (isset($row['avatar']) && is_string($row['avatar'])) {
        $a = strtolower(trim($row['avatar']));
        if ($a === 'jpeg') {
            $a = 'jpg';
        }
        if (in_array($a, ['jpg', 'png', 'gif', 'webp'], true)) {
            $avatarExt = $a;
        }
    }
    break;
}

if ($avatarExt === '') {
    http_response_code(404);
    exit;
}

$path = rw_cast_avatar_file_path($user['id'], $charId, $avatarExt);
if ($path === '' || !is_readable($path)) {
    http_response_code(404);
    exit;
}

$types = [
    'jpg' => 'image/jpeg',
    'png' => 'image/png',
    'gif' => 'image/gif',
    'webp' => 'image/webp',
];
header('Content-Type: ' . ($types[$avatarExt] ?? 'application/octet-stream'));
header('Cache-Control: private, max-age=86400');
readfile($path);
