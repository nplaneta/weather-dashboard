# Weather Dashboard

A minimal PHP + JS dashboard that fetches current weather and 5-day/3-hour forecast from OpenWeather, with MySQL caching to reduce API calls.

## Features
- City search (e.g., "Belgrade")
- Current weather (temp, feels like, humidity, wind, condition)
- 5-day/3-hour forecast line chart (Chart.js)
- MySQL-backed cache (default TTL: 10 minutes)

## Requirements
- PHP 8+ with cURL enabled
- MySQL 5.7+ (or MariaDB 10+)
- OpenWeather API key

## Installation
1. Create a database and run the following SQL if you want to pre-create the table (it’s auto-created on first request too):
   ```sql
   CREATE TABLE IF NOT EXISTS weather_cache (
     id INT AUTO_INCREMENT PRIMARY KEY,
     city VARCHAR(120) NOT NULL,
     payload LONGTEXT NOT NULL,
     fetched_at DATETIME NOT NULL,
     INDEX idx_city (city),
     INDEX idx_time (fetched_at)
   ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
