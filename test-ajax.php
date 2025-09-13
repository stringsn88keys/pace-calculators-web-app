<?php
// Simple test for AJAX functionality
header('Content-Type: application/json');

$testData = [
    'calculator' => 'pacetomph',
    'minutes' => 10,
    'seconds' => 0
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, 'http://localhost/pace-calculators-web-app/calculate.php');
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($testData));
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "<h2>AJAX Test Results</h2>";
echo "<p>HTTP Code: " . $httpCode . "</p>";
echo "<p>Response: " . htmlspecialchars($response) . "</p>";

// Test direct calculation
function calculatePaceToMph($minutes, $seconds) {
    $totalSeconds = $minutes * 60 + $seconds;
    $mph = 3600 / $totalSeconds;
    return round($mph, 2);
}

$directResult = calculatePaceToMph(10, 0);
echo "<p>Direct calculation (10:00 pace): " . $directResult . " MPH</p>";
?>
