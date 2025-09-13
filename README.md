# Pace Calculators Web App

A mobile-first web application that provides various running pace calculators with an iPhone-like interface. This app combines functionality from both the Treadmillr-Web-Site and treadmill.science projects.

## Features

### 🏃‍♂️ Pace Calculators
- **Mile Pace to Speed (MPH)**: Convert running pace to treadmill speed
- **Speed (MPH) to Mile Pace**: Convert treadmill speed to running pace
- **Interval Time to MPH**: Calculate speed for interval workouts
- **Race Time to MPH/Pace**: Convert race times to equivalent paces and speeds
- **Treadmill Incline Equivalent**: Calculate equivalent outdoor pace for treadmill running with incline

### 📱 Mobile-First Design
- iPhone-like interface with native app feel
- Responsive design that works on all screen sizes
- Touch-friendly controls and smooth animations
- Dark mode support
- PWA-ready with Apple touch icon

### ⚡ Performance
- Real-time calculations using JavaScript
- Optional AJAX backend for server-side calculations
- Optimized for mobile devices
- Smooth animations and transitions

## Installation

1. Clone or download the project files
2. Place the files on a web server with PHP support
3. Open `index.php` in a web browser

## Usage

1. Open the web app in your mobile browser
2. Select the calculator you need
3. Input your values using the dropdown menus
4. View the calculated results in real-time

## File Structure

```
pace-calculators-web-app/
├── index.php          # Main application file
├── styles.css         # Mobile-first CSS styling
├── calculations.js    # JavaScript calculation functions
├── calculate.php      # AJAX backend handler
├── apple-touch-icon.png # App icon for iOS
└── README.md          # This file
```

## Technical Details

### Technologies Used
- **PHP**: Server-side processing and AJAX handler
- **HTML5**: Semantic markup with accessibility features
- **CSS3**: Mobile-first responsive design with iPhone-like styling
- **JavaScript/jQuery**: Real-time calculations and interactions
- **AJAX**: Optional server-side calculation support

### Browser Support
- iOS Safari (iPhone/iPad)
- Chrome Mobile
- Firefox Mobile
- Samsung Internet
- All modern desktop browsers

### Responsive Breakpoints
- Mobile: 320px - 480px
- Tablet: 481px - 768px
- Desktop: 769px+

## Calculator Formulas

### Pace to MPH
```
MPH = 3600 / (minutes × 60 + seconds)
```

### Interval Time to MPH
```
MPH = (3600 / total_seconds) × (meters / 1609.344)
```

### Incline Equivalent
```
Equivalent MPH = MPH × (1 + ((incline% / 100) - (MPH / 1000)) × 4.5)
```

## Customization

The app can be easily customized by modifying:
- `styles.css` for visual appearance
- `calculations.js` for calculation logic
- `index.php` for HTML structure

## License

This project combines functionality from existing pace calculator projects and is provided as-is for educational and personal use.

## Contributing

Feel free to submit issues or pull requests to improve the application.

