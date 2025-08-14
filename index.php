<?php
// Simple UI for entering a city and displaying weather/forecast
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Weather Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link href="assets/style.css" rel="stylesheet">
  <!-- Chart.js via CDN -->
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js" defer></script>
  <script src="assets/script.js" defer></script>
</head>
<body>
  <div class="container">
    <h1>Weather Dashboard</h1>
    <form id="cityForm">
      <input type="text" id="cityInput" placeholder="Enter a city (e.g., Belgrade)" required>
      <button type="submit">Get Weather</button>
    </form>

    <div id="status"></div>

    <div id="current" class="card hidden">
      <h2 id="cityName"></h2>
      <div class="grid">
        <div>
          <div class="label">Temperature</div>
          <div id="temp" class="value">—</div>
        </div>
        <div>
          <div class="label">Feels Like</div>
          <div id="feels" class="value">—</div>
        </div>
        <div>
          <div class="label">Humidity</div>
          <div id="humidity" class="value">—</div>
        </div>
        <div>
          <div class="label">Wind</div>
          <div id="wind" class="value">—</div>
        </div>
        <div>
          <div class="label">Condition</div>
          <div id="cond" class="value">—</div>
        </div>
      </div>
    </div>

    <div id="forecast" class="card hidden">
      <h2>Forecast (next 5 days)</h2>
      <canvas id="tempChart" width="600" height="280"></canvas>
    </div>
  </div>
</body>
</html>
