const $ = (sel) => document.querySelector(sel);
const cityForm = $('#cityForm');
const cityInput = $('#cityInput');
const statusBox = $('#status');

const currentCard = $('#current');
const forecastCard = $('#forecast');

const cityName = $('#cityName');
const temp = $('#temp');
const feels = $('#feels');
const humidity = $('#humidity');
const wind = $('#wind');
const cond = $('#cond');

let chart;

cityForm.addEventListener('submit', async (e) => {
  e.preventDefault();
  const city = cityInput.value.trim();
  if (!city) return;

  statusBox.textContent = 'Loading...';
  currentCard.classList.add('hidden');
  forecastCard.classList.add('hidden');

  try {
    const res = await fetch(`api.php?city=${encodeURIComponent(city)}`);
    const data = await res.json();
    if (data.error) throw new Error(data.error);

    renderCurrent(data);
    renderForecast(data);
    statusBox.textContent = `Fetched: ${new Date(data.fetchedAt).toLocaleString()}`;
  } catch (err) {
    statusBox.textContent = 'Error: ' + err.message;
  }
});

function renderCurrent(data) {
  const c = data.current;
  const name = (c && c.name) ? c.name : data.cityRequested;

  cityName.textContent = name;
  temp.textContent = c?.main?.temp != null ? `${Math.round(c.main.temp)} °C` : '—';
  feels.textContent = c?.main?.feels_like != null ? `${Math.round(c.main.feels_like)} °C` : '—';
  humidity.textContent = c?.main?.humidity != null ? `${c.main.humidity} %` : '—';
  wind.textContent = c?.wind?.speed != null ? `${c.wind.speed} m/s` : '—';
  cond.textContent = c?.weather?.[0]?.description ? capitalize(c.weather[0].description) : '—';

  currentCard.classList.remove('hidden');
}

function renderForecast(data) {
  const f = data.forecast?.list || [];
  if (!f.length) {
    forecastCard.classList.add('hidden');
    return;
  }

  // Build arrays of dt_txt and temperature (use next ~40 items)
  const labels = f.map(item => item.dt_txt.replace(' ', '\n'));
  const temps = f.map(item => Math.round(item.main.temp));

  const ctx = document.getElementById('tempChart').getContext('2d');
  if (chart) chart.destroy();

  chart = new Chart(ctx, {
    type: 'line',
    data: {
      labels,
      datasets: [{
        label: 'Temperature (°C)',
        data: temps,
        tension: 0.3,
        pointRadius: 2
      }]
    },
    options: {
      responsive: true,
      maintainAspectRatio: false
    }
  });

  forecastCard.classList.remove('hidden');
}

function capitalize(s) {
  return s ? s.charAt(0).toUpperCase() + s.slice(1) : s;
}
