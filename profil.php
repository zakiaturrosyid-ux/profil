<?php
$segments = array_values(array_filter(explode('/', trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/')), 'strlen'));
$projectPath = trim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/.');
if ($projectPath !== '' && ($segments[0] ?? '') === $projectPath) {
    array_shift($segments);
}
if (($segments[0] ?? '') === 'profil') {
    array_shift($segments);
}

$profil = array_map(static function ($value) {
    return htmlspecialchars(urldecode($value), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}, array_slice($segments, 0, 3));
$profil = array_pad($profil, 3, '');
[$nama, $kelas, $citaCita] = $profil;
if ($nama === '' && $kelas === '' && $citaCita === '') {
    [$nama, $kelas, $citaCita] = ['Andi', 'XI-RPL', 'Programmer'];
}
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Profil Singkat</title>
  <style>
    * { box-sizing: border-box; }
    body { margin: 0; min-height: 100vh; display: grid; place-items: center; padding: 24px; background: #f5f3ff; color: #1e1b4b; font-family: Arial, sans-serif; }
    main { width: min(100%, 620px); padding: 36px; border: 1px solid #e5e1f5; border-radius: 20px; background: #fff; box-shadow: 0 12px 36px #312e8115; }
    h1 { margin: 0 0 12px; font-size: 26px; }
    p { color: #4b5563; line-height: 1.7; }
    .result { margin: 24px 0; padding: 20px; border-left: 4px solid #9228ff; border-radius: 8px; background: #f6efff; color: #312e81; font-size: 18px; }
    code { overflow-wrap: anywhere; color: #7c3aed; }
  </style>
</head>
<body>
  <main>
    <h1>Profil Singkat</h1>
    <p class="result">Halo, nama saya <strong><?= $nama ?></strong>, saya dari kelas <strong><?= $kelas ?></strong>, dan cita-cita saya menjadi <strong><?= $citaCita ?></strong>.</p>
    <p>Gunakan tiga segmen URL untuk mengganti nama, kelas, dan cita-cita:</p>
    <code>profil/Nama/Kelas/Cita-cita</code>
  </main>
</body>
</html>
