<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Incline Calculator">
    <title>Treadmill Incline Equivalent - Pace Calculators</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <a href="index.php" class="back-button">← Back</a>
            <h1>Incline Calculator</h1>
            <p class="subtitle">Treadmill incline equivalent pace</p>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <section class="calculator-card">
                <div class="card-header">
                    <h2>Enter Treadmill Settings</h2>
                </div>
                <div class="card-content">
                    <div class="input-group">
                        <label for="incline-mph">Speed (MPH)</label>
                        <select id="incline-mph" name="inclinemph" data-calc="inclineequiv">
                            <?php
                            for($i = 5; $i <= 165; $i++) {
                                $value = $i / 10.0;
                                $selected = ($value == 6.0) ? 'selected' : '';
                                echo "<option value=\"$value\" $selected>" . number_format($value, 1) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="input-group">
                        <label for="incline-percent">Incline %</label>
                        <select id="incline-percent" name="inclinepercent" data-calc="inclineequiv">
                            <?php
                            for($i = 0; $i < 150; $i += 5) {
                                $value = $i / 10.0;
                                $selected = ($value == 1.0) ? 'selected' : '';
                                echo "<option value=\"$value\" $selected>" . number_format($value, 1) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="result-display">
                        <span class="result-label">Equivalent Pace:</span>
                        <span class="result-value" id="incline-result">??</span>
                    </div>
                </div>
            </section>

            <div class="info-section">
                <h3>How to Use</h3>
                <p>Select your treadmill speed and incline percentage. The calculator will show you the equivalent outdoor pace.</p>
                
                <h3>Example</h3>
                <p>Running 6.0 MPH at 1.0% incline equals approximately a 9:45 outdoor pace.</p>
                
                <h3>About the Calculation</h3>
                <p>This calculation approximates the equivalent outdoor pace when running on a treadmill with incline. The formula accounts for the additional effort required to maintain the same perceived exertion level.</p>
                
                <h3>Incline Guidelines</h3>
                <ul>
                    <li><strong>0-1%:</strong> Flat outdoor running</li>
                    <li><strong>2-3%:</strong> Slight hills</li>
                    <li><strong>4-6%:</strong> Moderate hills</li>
                    <li><strong>7%+:</strong> Steep hills</li>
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
