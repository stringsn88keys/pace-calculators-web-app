<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">
    <meta name="apple-mobile-web-app-title" content="Pace Calculators">
    <title>Pace Calculators - Menu</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="apple-touch-icon" href="apple-touch-icon.png">
</head>
<body>
    <div class="app-container">
        <!-- Header -->
        <header class="app-header">
            <h1>Pace Calculators</h1>
            <p class="subtitle">Choose your calculator</p>
        </header>

        <!-- Main Menu -->
        <main class="app-main">
            <div class="menu-grid">
                <a href="pace-to-mph.php" class="menu-card">
                    <div class="menu-icon">🏃‍♂️</div>
                    <h3>Mile Pace to Speed</h3>
                    <p>Convert running pace to treadmill speed (MPH)</p>
                </a>

                <a href="mph-to-pace.php" class="menu-card">
                    <div class="menu-icon">⚡</div>
                    <h3>Speed to Mile Pace</h3>
                    <p>Convert treadmill speed to running pace</p>
                </a>

                <a href="interval-calculator.php" class="menu-card">
                    <div class="menu-icon">⏱️</div>
                    <h3>Interval Calculator</h3>
                    <p>Calculate speed for interval workouts</p>
                </a>

                <a href="race-calculator.php" class="menu-card">
                    <div class="menu-icon">🏆</div>
                    <h3>Race Calculator</h3>
                    <p>Convert race times to paces and speeds</p>
                </a>

                <a href="incline-calculator.php" class="menu-card">
                    <div class="menu-icon">📈</div>
                    <h3>Incline Calculator</h3>
                    <p>Treadmill incline equivalent pace</p>
                </a>
            </div>
        </main>

        <!-- Footer -->
        <footer class="app-footer">
            <p>Mobile-friendly pace calculators for runners</p>
        </footer>
    </div>
</body>
</html>