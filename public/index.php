<?php
require_once '../db.php';

$conn   = getConnection();
$result = $conn->query(
    'SELECT temperature, humidity, rain_analog, is_raining, position
     FROM sensor_logs
     ORDER BY id DESC
     LIMIT 1'
);

$data = $result->num_rows > 0 ? $result->fetch_assoc() : null;

$temperature = $data ? number_format((float) $data['temperature'], 1) : '--';
$humidity    = $data ? number_format((float) $data['humidity'], 1)    : '--';
$rainAnalog  = $data ? (int) $data['rain_analog']                     : '--';
$isRaining   = $data ? (bool) $data['is_raining']                     : false;
$position    = $data ? $data['position']                              : 'inside';

$alertState  = $isRaining ? 'rain'     : 'dry';
$alertIcon   = $isRaining ? '⚠️'       : '✓';
$alertTitle  = $isRaining ? 'Rain Detected' : 'Environment is Dry';
$alertSub    = $isRaining
    ? "Rain level at {$rainAnalog} — Clothesline is retracting automatically."
    : 'Normal operation active. Manual control is available.';

$toggleDisabled = $isRaining ? 'disabled' : '';
$toggleLabel    = $isRaining
    ? 'Locked — Rain Active'
    : ($position === 'outside' ? 'Retract Inside' : 'Extend Outside');
$controlHint    = $isRaining
    ? 'Manual control is locked while rain is detected.'
    : 'Toggle the clothesline position manually.';

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8"/>
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Clothesline Monitor</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"/>
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/>
  <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;700;800&family=DM+Mono:wght@300;400;500&display=swap" rel="stylesheet"/>
  <link rel="stylesheet" href="css/style.css"/>
</head>
<body>
  <div class="noise"></div>

  <main class="container">

    <header class="site-header">
      <div class="header-left">
        <h1>Clothesline Monitor</h1>
        <p class="subtitle">Automated Weather-Based Clothesline System</p>
      </div>
      <div class="header-right">
        <span class="live-badge">
          <span class="live-dot"></span>
          Live
        </span>
        <span class="last-updated" id="last-updated">--</span>
      </div>
    </header>

    <div class="alert-banner" id="alert-banner" data-state="<?= $alertState ?>">
      <span class="alert-icon" id="alert-icon"><?= $alertIcon ?></span>
      <div class="alert-content">
        <span class="alert-title" id="alert-title"><?= $alertTitle ?></span>
        <span class="alert-sub"   id="alert-sub"><?= $alertSub ?></span>
      </div>
    </div>

    <section class="sensor-grid">

      <div class="card" id="card-temperature">
        <span class="card-label">Temperature</span>
        <div class="card-body">
          <span class="card-value" id="temperature"><?= $temperature ?></span>
          <span class="card-unit">&deg;C</span>
        </div>
      </div>

      <div class="card" id="card-humidity">
        <span class="card-label">Humidity</span>
        <div class="card-body">
          <span class="card-value" id="humidity"><?= $humidity ?></span>
          <span class="card-unit">% RH</span>
        </div>
      </div>

      <div class="card" id="card-rain" <?= $isRaining ? 'data-raining="true"' : '' ?>>
        <span class="card-label">Rain Level</span>
        <div class="card-body">
          <span class="card-value" id="rain-analog"><?= $rainAnalog ?></span>
          <span class="card-unit">/ 4095</span>
        </div>
        <div class="rain-bar-track">
          <div class="rain-bar-fill" id="rain-bar"></div>
        </div>
        <span class="card-hint">Threshold: 2000</span>
      </div>

      <div class="card" id="card-position" <?= $isRaining ? 'data-raining="true"' : '' ?>>
        <span class="card-label">Clothes Position</span>
        <div class="card-body">
          <span class="card-value position-value" id="position"><?= ucfirst($position) ?></span>
        </div>
      </div>

    </section>

    <section class="control-panel">
      <div class="control-info">
        <h2>Manual Control</h2>
        <p id="control-hint"><?= $controlHint ?></p>
      </div>
      <button class="toggle-btn" id="toggle-btn" <?= $toggleDisabled ?>>
        <span class="toggle-btn-label" id="toggle-btn-label"><?= $toggleLabel ?></span>
      </button>
    </section>

  </main>

  <script src="js/dashboard.js"></script>
</body>
</html>