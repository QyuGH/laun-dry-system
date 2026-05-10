// --- Config ---

const config = {
  dataEndpoint:   '../data.php',
  toggleEndpoint: '../toggle.php',
  fetchInterval:  5000,
  rainThreshold:  2000,
};

// --- DOM References ---

const dom = {
  temperature:   document.getElementById('temperature'),
  humidity:      document.getElementById('humidity'),
  rainAnalog:    document.getElementById('rain-analog'),
  rainBar:       document.getElementById('rain-bar'),
  position:      document.getElementById('position'),
  lastUpdated:   document.getElementById('last-updated'),
  alertBanner:   document.getElementById('alert-banner'),
  alertIcon:     document.getElementById('alert-icon'),
  alertTitle:    document.getElementById('alert-title'),
  alertSub:      document.getElementById('alert-sub'),
  toggleBtn:     document.getElementById('toggle-btn'),
  toggleBtnLabel:document.getElementById('toggle-btn-label'),
  controlHint:   document.getElementById('control-hint'),
  cardRain:      document.getElementById('card-rain'),
  cardPosition:  document.getElementById('card-position'),
};

// --- UI Update ---

const updateUI = (data) => {
  const { temperature, humidity, rain_analog, is_raining, position, recorded_at } = data;

  dom.temperature.textContent  = temperature.toFixed(1);
  dom.humidity.textContent     = humidity.toFixed(1);
  dom.rainAnalog.textContent   = rain_analog;
  dom.position.textContent     = position;
  dom.lastUpdated.textContent  = `Last updated: ${new Date(recorded_at).toLocaleTimeString()}`;

  const rainPercent = Math.round(((config.rainThreshold - rain_analog) / config.rainThreshold) * 100);
  const clampedPercent = Math.min(Math.max(rainPercent, 0), 100);
  dom.rainBar.style.width      = `${clampedPercent}%`;
  dom.rainBar.style.background = is_raining ? 'var(--warn)' : 'var(--accent)';

  dom.cardRain.dataset.raining     = is_raining;
  dom.cardPosition.dataset.raining = is_raining;

  if (is_raining) {
    dom.alertBanner.dataset.state = 'rain';
    dom.alertIcon.textContent     = '⚠️';
    dom.alertTitle.textContent    = 'Rain Detected';
    dom.alertSub.textContent      = `Rain level at ${rain_analog} — Clothesline is retracting automatically.`;
    dom.toggleBtn.disabled        = true;
    dom.controlHint.textContent   = 'Manual control is locked while rain is detected.';
    dom.toggleBtnLabel.textContent = 'Locked — Rain Active';
  } else {
    dom.alertBanner.dataset.state = 'dry';
    dom.alertIcon.textContent     = '✓';
    dom.alertTitle.textContent    = 'Environment is Dry';
    dom.alertSub.textContent      = 'Normal operation active. Manual control is available.';
    dom.toggleBtn.disabled        = false;
    dom.controlHint.textContent   = 'Toggle the clothesline position manually.';
    dom.toggleBtnLabel.textContent = position === 'outside' ? 'Retract Inside' : 'Extend Outside';
  }
};

// --- Fetch Sensor Data ---

const fetchData = async () => {
  try {
    const response = await fetch(config.dataEndpoint);

    if (!response.ok) throw new Error(`HTTP error: ${response.status}`);

    const data = await response.json();
    updateUI(data);
  } catch (error) {
    console.error('[FETCH] Failed to retrieve sensor data:', error);
    dom.lastUpdated.textContent = 'Connection lost — retrying...';
  }
};

// --- Send Toggle Command ---

const sendToggle = async () => {
  dom.toggleBtn.disabled = true;
  dom.toggleBtn.classList.add('loading');
  dom.toggleBtnLabel.textContent = 'Sending...';

  try {
    const response = await fetch(config.toggleEndpoint, { method: 'POST' });
    const data     = await response.json();

    if (!response.ok) {
      console.warn('[TOGGLE] Command rejected:', data.error);
      dom.toggleBtnLabel.textContent = data.error ?? 'Failed';
      await new Promise(resolve => setTimeout(resolve, 1500));
    }
  } catch (error) {
    console.error('[TOGGLE] Request failed:', error);
    dom.toggleBtnLabel.textContent = 'Connection error';
    await new Promise(resolve => setTimeout(resolve, 1500));
  } finally {
    dom.toggleBtn.classList.remove('loading');
    await fetchData();
  }
};

// --- Init ---

const init = () => {
  dom.toggleBtn.addEventListener('click', sendToggle);
  fetchData();
  setInterval(fetchData, config.fetchInterval);
};

init();