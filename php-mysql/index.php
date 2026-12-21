<?php
declare(strict_types=1);

$rawUrl = getenv('MYSQL_URL') ?: getenv('DATABASE_URL') ?: '';
$dbStatus = 'Not attached';
$dbDetail = 'Provision a free MySQL or PostgreSQL database on CheapCheapHosting and set MYSQL_URL or DATABASE_URL to connect.';
$dbConnected = false;

if ($rawUrl !== '') {
    $parts = parse_url($rawUrl);
    if (is_array($parts) && isset($parts['host'])) {
        $scheme = strtolower($parts['scheme'] ?? 'mysql');
        $driver = ($scheme === 'postgres' || $scheme === 'postgresql') ? 'pgsql' : 'mysql';
        $host = $parts['host'];
        $port = $parts['port'] ?? ($driver === 'pgsql' ? 5432 : 3306);
        $dbName = ltrim($parts['path'] ?? '', '/');
        $user = isset($parts['user']) ? urldecode($parts['user']) : '';
        $pass = isset($parts['pass']) ? urldecode($parts['pass']) : '';

        $dsn = $driver === 'pgsql'
            ? sprintf('pgsql:host=%s;port=%d;dbname=%s', $host, $port, $dbName)
            : sprintf('mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4', $host, $port, $dbName);

        try {
            $pdo = new PDO($dsn, $user, $pass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5,
            ]);
            $version = (string) $pdo->query('SELECT VERSION()')->fetchColumn();
            $dbConnected = true;
            $dbStatus = 'Connected (' . strtoupper($driver) . ')';
            $dbDetail = 'Database version: ' . $version;
        } catch (Throwable $e) {
            $dbStatus = 'Connection failed';
            $dbDetail = 'Could not reach the configured database. Check MYSQL_URL / DATABASE_URL.';
        }
    } else {
        $dbStatus = 'Invalid URL';
        $dbDetail = 'MYSQL_URL / DATABASE_URL could not be parsed.';
    }
}

$phpVersion = PHP_VERSION;
$esc = static fn(string $v): string => htmlspecialchars($v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>PHP + MySQL Starter — CheapCheapHosting</title>
  <style>
    body { margin: 0; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; background: #0f172a; color: #f8fafc; display: grid; place-items: center; min-height: 100vh; padding: 1.5rem; }
    main { max-width: 600px; width: 100%; background: #1e293b; border: 1px solid #334155; border-radius: 14px; padding: 2rem; }
    h1 { margin: 0 0 0.75rem; font-size: 1.85rem; }
    p { color: #cbd5e1; line-height: 1.6; }
    a { color: #38bdf8; }
    .status { margin: 1.25rem 0; padding: 1rem; border-radius: 10px; background: #0f172a; border: 1px solid <?= $dbConnected ? '#22c55e' : '#475569' ?>; }
    .label { font-size: 0.8rem; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; }
    .value { font-size: 1.05rem; font-weight: 600; margin-top: 0.25rem; color: <?= $dbConnected ? '#4ade80' : '#f8fafc' ?>; }
    .detail { font-size: 0.9rem; color: #94a3b8; margin-top: 0.35rem; }
    code { background: #0f172a; padding: 0.15rem 0.4rem; border-radius: 4px; }
  </style>
</head>
<body>
  <main>
    <h1>PHP <?= $esc($phpVersion) ?> is live</h1>
    <p>This starter checks <code>MYSQL_URL</code> and <code>DATABASE_URL</code> automatically via PDO, with a safe fallback when no database is attached yet.</p>
    <div class="status">
      <div class="label">Database status</div>
      <div class="value"><?= $esc($dbStatus) ?></div>
      <div class="detail"><?= $esc($dbDetail) ?></div>
    </div>
    <p>Hosted on <a href="https://cheapcheaphosting.com">CheapCheapHosting</a>.</p>
  </main>
</body>
</html>
