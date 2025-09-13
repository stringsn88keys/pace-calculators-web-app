<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Race Calculator">
    <title>Race Time to MPH/Pace - Pace Calculators</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <a href="index.php" class="back-button">← Back</a>
            <h1>Race Calculator</h1>
            <p class="subtitle">Convert race times to paces</p>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <section class="calculator-card">
                <div class="card-header">
                    <h2>Enter Race Details</h2>
                </div>
                <div class="card-content">
                    <div class="input-group">
                        <label for="race-distance">Race Distance</label>
                        <select id="race-distance" name="racedistance" data-calc="racetime">
                            <?php
                            $distances = array("5k", "8k", "5 Mile", "10k", "15k", "10 Mile", "Half-Marathon", "30k", "Marathon", "50k", "50 Mile", "100 Mile");
                            foreach($distances as $distance) {
                                $selected = ($distance == "10k") ? 'selected' : '';
                                echo "<option value=\"$distance\" $selected>$distance</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="race-hours">Hours</label>
                        <select id="race-hours" name="racehours" data-calc="racetime">
                            <?php
                            for($i = 0; $i < 48; $i++) {
                                $selected = ($i == 0) ? 'selected' : '';
                                echo "<option value=\"$i\" $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="race-minutes">Minutes</label>
                        <select id="race-minutes" name="raceminutes" data-calc="racetime">
                            <?php
                            for($i = 0; $i < 60; $i++) {
                                $selected = ($i == 10) ? 'selected' : '';
                                $display = sprintf("%02d", $i);
                                echo "<option value=\"$i\" $selected>$display</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="race-seconds">Seconds</label>
                        <select id="race-seconds" name="raceseconds" data-calc="racetime">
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
                        <span class="result-label">Race Pace:</span>
                        <span class="result-value" id="race-pace-result">??</span>
                    </div>
                    <div class="result-display">
                        <span class="result-label">Race Speed:</span>
                        <span class="result-value" id="race-speed-result">?? MPH</span>
                    </div>
                </div>
            </section>

            <div class="info-section">
                <h3>How to Use</h3>
                <p>Select your race distance and target finish time. The calculator will show you the equivalent pace per mile and average speed in MPH.</p>
                
                <h3>Example</h3>
                <p>A 10K race in 50:00 equals a 8:03 pace per mile and 7.46 MPH average speed.</p>
                
                <h3>Common Race Distances</h3>
                <ul>
                    <li><strong>5K:</strong> 3.1 miles</li>
                    <li><strong>10K:</strong> 6.2 miles</li>
                    <li><strong>Half-Marathon:</strong> 13.1 miles</li>
                    <li><strong>Marathon:</strong> 26.2 miles</li>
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
