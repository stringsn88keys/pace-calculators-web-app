<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="MPH to Pace">
    <title>Speed (MPH) to Mile Pace - Pace Calculators</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <a href="index.php" class="back-button">← Back</a>
            <h1>Speed to Mile Pace</h1>
            <p class="subtitle">Convert MPH to running pace</p>
        </header>

        <!-- Main Content -->
        <main class="app-main">
            <section class="calculator-card">
                <div class="card-header">
                    <h2>Enter Your Speed</h2>
                </div>
                <div class="card-content">
                    <div class="input-group">
                        <label for="mph-input">Speed (MPH)</label>
                        <select id="mph-input" name="mph" data-calc="mphtopace">
                            <?php
                            for($i = 5; $i <= 165; $i++) {
                                $value = $i / 10.0;
                                $selected = ($value == 6.0) ? 'selected' : '';
                                echo "<option value=\"$value\" $selected>" . number_format($value, 1) . "</option>";
                            }
                            ?>
                        </select>
                    </div>
                    <div class="result-display">
                        <span class="result-label">Pace:</span>
                        <span class="result-value" id="mph-result">10'00"</span>
                    </div>
                </div>
            </section>

            <div class="info-section">
                <h3>How to Use</h3>
                <p>Select your treadmill speed in MPH using the dropdown above. The calculator will instantly show you the equivalent mile pace.</p>
                
                <h3>Example</h3>
                <p>6.0 MPH on the treadmill equals a 10:00 mile pace.</p>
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
