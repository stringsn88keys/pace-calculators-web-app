<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Pace to MPH">
    <title>Mile Pace to Speed (MPH) - Pace Calculators</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <a href="index.php" class="back-button">← Back</a>
            <h1>Mile Pace to Speed</h1>
            <p class="subtitle">Convert running pace to MPH</p>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <section class="calculator-card">
                <div class="card-header">
                    <h2>Enter Your Pace</h2>
                </div>
                <div class="card-content">
                    <div class="input-group">
                        <label for="pace-minutes">Minutes</label>
                        <select id="pace-minutes" name="minutes" data-calc="pacetomph">
                            <?php
                            for($i = 3; $i <= 30; $i++) {
                                $selected = ($i == 10) ? 'selected' : '';
                                echo "<option value=\"$i\" $selected>$i</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="pace-seconds">Seconds</label>
                        <select id="pace-seconds" name="seconds" data-calc="pacetomph">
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
                        <span class="result-value" id="pace-result">6.00 MPH</span>
                    </div>
                </div>
            </section>

            <div class="info-section">
                <h3>How to Use</h3>
                <p>Select your target mile pace using the dropdown menus above. The calculator will instantly show you the equivalent treadmill speed in MPH.</p>
                
                <h3>Example</h3>
                <p>A 10:00 mile pace equals 6.00 MPH on the treadmill.</p>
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
