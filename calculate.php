<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight requests
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests for calculations
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit();
}

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);

if (!$input || !isset($input['calculator'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid input']);
    exit();
}

$calculator = $input['calculator'];
$result = null;

try {
    switch ($calculator) {
        case 'pacetomph':
            $result = calculatePaceToMph($input['minutes'], $input['seconds']);
            break;
            
        case 'mphtopace':
            $result = calculateMphToPace($input['mph']);
            break;
            
        case 'intervalpace':
            $result = calculateIntervalToMph($input['minutes'], $input['seconds'], $input['meters']);
            break;
            
        case 'racetime':
            $result = calculateRaceTime($input['distance'], $input['hours'], $input['minutes'], $input['seconds']);
            break;
            
        case 'inclineequiv':
            $result = calculateInclineEquivalent($input['mph'], $input['incline']);
            break;
            
        default:
            throw new Exception('Unknown calculator');
    }
    
    echo json_encode(['success' => true, 'result' => $result]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}

// Calculation functions
function calculatePaceToMph($minutes, $seconds) {
    $totalSeconds = $minutes * 60 + $seconds;
    $mph = 3600 / $totalSeconds;
    return round($mph, 2);
}

function calculateMphToPace($mph) {
    $totalSeconds = 3600 / $mph;
    $minutes = floor($totalSeconds / 60);
    $seconds = round(($totalSeconds % 60) * 10) / 10;
    
    $secondsFormatted = $seconds < 10 ? '0' . number_format($seconds, 1) : number_format($seconds, 1);
    return $minutes . "'" . $secondsFormatted . '"';
}

function calculateIntervalToMph($minutes, $seconds, $meters) {
    $totalSeconds = $minutes * 60 + $seconds;
    $mph = (3600 / $totalSeconds) * ($meters / 1609.344);
    return round($mph, 2);
}

function calculateRaceTime($distance, $hours, $minutes, $seconds) {
    $distanceInMiles = getDistanceInMiles($distance);
    
    if ($distanceInMiles == 0) {
        return ['error' => 'Invalid distance'];
    }
    
    $totalSeconds = $hours * 3600 + $minutes * 60 + $seconds;
    $mph = $distanceInMiles / ($totalSeconds / 3600);
    $pacePerMile = $totalSeconds / $distanceInMiles;
    
    $paceMinutes = floor($pacePerMile / 60);
    $paceSeconds = round(($pacePerMile % 60) * 10) / 10;
    $paceSecondsFormatted = $paceSeconds < 10 ? '0' . number_format($paceSeconds, 1) : number_format($paceSeconds, 1);
    $pace = $paceMinutes . "'" . $paceSecondsFormatted . '"';
    
    return [
        'pace' => $pace,
        'mph' => round($mph, 2)
    ];
}

function calculateInclineEquivalent($mph, $incline) {
    $equivalentMph = $mph * (1 + (($incline / 100.0) - ($mph / 1000.0)) * 4.5);
    
    $totalSeconds = 3600 / $equivalentMph;
    $minutes = floor($totalSeconds / 60);
    $seconds = round(($totalSeconds % 60) * 10) / 10;
    
    $secondsFormatted = $seconds < 10 ? '0' . number_format($seconds, 1) : number_format($seconds, 1);
    return $minutes . "'" . $secondsFormatted . '"';
}

function getDistanceInMiles($distance) {
    $distanceMap = [
        '5k' => 3.10686,
        '8k' => 4.97097,
        '5 Mile' => 5.0,
        '10k' => 6.21371,
        '15k' => 9.32057,
        '10 Mile' => 10.0,
        'Half-Marathon' => 13.1094,
        '30k' => 18.6411,
        'Marathon' => 26.2188,
        '50k' => 31.0686,
        '50 Mile' => 50.0,
        '100 Mile' => 100.0
    ];
    
    return $distanceMap[$distance] ?? 0;
}
?>

