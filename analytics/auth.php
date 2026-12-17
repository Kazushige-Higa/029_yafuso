<?php
declare(strict_types=1);

$authConfig = require __DIR__ . '/config.php';
$expectedHash = (string)$authConfig['analytics_password_hash'];
session_name('yafuso_analytics');
session_start([
    'use_strict_mode' => true,
    'use_only_cookies' => true,
    'cookie_httponly' => true,
    'cookie_secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
    'cookie_samesite' => 'Lax',
    'cookie_path' => '/analytics/',
    'gc_maxlifetime' => 1800,
]);
header('Cache-Control: private, no-store');
header('X-Robots-Tag: noindex, nofollow');
header('X-Frame-Options: DENY');

if ($expectedHash === '') {
    http_response_code(503);
    exit('ログイン設定を確認してください。');
}

// パスワードが変更された場合は以前のログインも無効にする。
$version = hash('sha256', $expectedHash);
$authorized = ($_SESSION['expires'] ?? 0) > time()
    && ($_SESSION['version'] ?? '') === $version;

if (!defined('YAFUSO_ANALYTICS_PAGE')) {
    session_write_close();
    if (!$authorized) {
        http_response_code(401);
        header('Content-Type: application/json; charset=utf-8');
        exit('{"error":"ログインが必要です。"}');
    }
    return;
}

// セッションを変えても同一IPからの失敗を5分間に10回までに制限する。
function analyticsCheckPassword(string $storage, string $password, string $hash): string
{
    $unavailable = 'ログインできません。しばらくしてからお試しください。';
    $dir = $storage . '/auth-rate';
    if ($storage === '' || (!is_dir($dir) && !mkdir($dir, 0750, true) && !is_dir($dir))) {
        return $unavailable;
    }
    $path = $dir . '/' . hash('sha256', $_SERVER['REMOTE_ADDR'] ?? 'unknown') . '.json';
    $lock = fopen($path . '.lock', 'c');
    if (!$lock || !flock($lock, LOCK_EX)) {
        return $unavailable;
    }
    try {
        $now = time();
        $attempts = is_file($path) ? json_decode((string)file_get_contents($path), true) : [];
        if (!is_array($attempts)) return $unavailable;
        $attempts = array_values(array_filter($attempts, static fn($t) => is_int($t) && $t > $now - 300));
        if (count($attempts) >= 10) {
            header('Retry-After: 300');
            http_response_code(429);
            return '試行回数の上限に達しました。5分後にお試しください。';
        }
        $valid = $password !== '' && strpos($password, "\0") === false && password_verify($password, $hash);
        $attempts[] = $now;
        $tmp = tempnam($dir, 'auth-');
        if (!$tmp || file_put_contents($tmp, json_encode($valid ? [] : $attempts)) === false || !rename($tmp, $path)) {
            if ($tmp && file_exists($tmp)) unlink($tmp);
            return $unavailable;
        }
        return $valid ? '' : 'パスワードが違います。';
    } finally {
        fclose($lock);
    }
}

$csrf = $_SESSION['csrf'] ??= bin2hex(random_bytes(32));
$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!is_string($_POST['csrf'] ?? null) || !hash_equals($csrf, $_POST['csrf'])) {
        $error = '画面の有効期限が切れました。もう一度お試しください。';
    } elseif (isset($_POST['logout'])) {
        $_SESSION = [];
        session_destroy();
        header('Location: ./', true, 303);
        exit;
    } elseif (!$authorized) {
        $error = analyticsCheckPassword($authConfig['analytics_storage_dir'],
            is_string($_POST['password'] ?? null) ? $_POST['password'] : '', $expectedHash);
        if ($error === '' && session_regenerate_id(true)) {
            $_SESSION = ['expires' => time() + 1800, 'version' => $version];
            session_write_close();
            header('Location: ./', true, 303);
            exit;
        }
    }
}
session_write_close();
if ($authorized) return;
?>
<!doctype html>
<html lang="ja">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>アクセス解析にログイン | やふそ屋台村 ちょうちん横丁</title>
<style>
* { box-sizing:border-box }
body { margin:0; min-height:100vh; min-height:100dvh; display:grid; place-items:center; color:#202d40; background:#f1f5f9; font:14px/1.6 "Hiragino Sans",sans-serif }
main { width:min(390px,92%); background:white; border:1px solid #dbe3ef; border-radius:16px; padding:32px; box-shadow:0 12px 36px #152a5010 }
img { display:block; width:165px; max-width:100% }
h1 { font-size:20px; margin:22px 0 }
input,button { display:block; width:100%; font:inherit; font-size:16px; padding:11px; border:1px solid #a4b2c6; border-radius:8px; margin-top:6px }
button { margin-top:18px; background:#155e88; color:white; border:none; font-weight:bold; cursor:pointer }
button:hover { background:#103f60 }
p { color:#b42318 }
</style>
</head>
<body>
<main>
  <img src="../images/logo.webp" alt="やふそ屋台村 ちょうちん横丁">
  <h1>アクセス解析にログイン</h1>
  <form method="post">
    <input type="hidden" name="csrf" value="<?= $csrf ?>">
    <label>パスワード<input type="password" name="password" autocomplete="current-password" required autofocus></label>
    <?php if ($error !== ''): ?><p role="alert"><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></p><?php endif; ?>
    <button type="submit">ログイン</button>
  </form>
</main>
</body>
</html>
<?php exit;
