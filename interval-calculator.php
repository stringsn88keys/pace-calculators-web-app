<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Interval Calculator">
    <title>Interval Time to MPH - Pace Calculators</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <a href="index.php" class="back-button">← Back</a>
            <h1>Interval Calculator</h1>
            <p class="subtitle">Calculate speed for intervals</p>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <section class="calculator-card">
                <div class="card-header">
                    <h2>Enter Interval Details</h2>
                </div>
                <div class="card-content">
                    <div class="input-group">
                        <label for="interval-distance">Distance (meters)</label>
                        <select id="interval-distance" name="intervaldistance" data-calc="intervalpace">
                            <?php
                            $distances = array(50, 100, 200, 300, 400, 500, 600, 800, 1000, 1200, 1500, 1600);
                            foreach($distances as $distance) {
                                $selected = ($distance == 800) ? 'selected' : '';
                                echo "<option value=\"$distance\" $selected>$distance</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="interval-minutes">Minutes</label>
                        <select id="interval-minutes" name="intervalminutes" data-calc="intervalpace">
                            <?php
                            for($i = 0; $i < 10; $i++) {
                                $selected = ($i == 5) ? 'selected' : '';
                                echo "<option value=\"$i\" $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="interval-seconds">Seconds</label>
                        <select id="interval-seconds" name="intervalseconds" data-calc="intervalpace">
                            <?php
                            for($i = 0; $i < 60; $i += 5) {
                                $selected = ($i == 0) ? 'selected' : '';
                                $display = sprintf("%02d", $i);
                                echo "<option value=\"$i\" $selected>$display</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="result-display">
                        <span class="result-label">Speed:</span>
                        <span class="result-value" id="interval-result">6.00 MPH</span>
                    </div>
                </div>
            </section>

            <div class="info-section">
                <h3>How to Use</h3>
                <p>Select your interval distance and target time. The calculator will show you the equivalent treadmill speed in MPH.</p>
                
                <h3>Example</h3>
                <p>Running 800 meters in 5:00 equals 6.00 MPH on the treadmill.</p>
                
                <h3>Common Intervals</h3>
                <ul>
                    <li><strong>400m:</strong> Quarter mile intervals</li>
                    <li><strong>800m:</strong> Half mile intervals</li>
                    <li><strong>1200m:</strong> Three-quarter mile intervals</li>
                    <li><strong>1600m:</strong> Mile intervals</li>
                </ul>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <a href="index.php">← Back to Menu</a>
        </footer>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="calculations.js"></script>
</body>
</html>
