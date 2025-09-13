$(document).ready(function () {
    // Initialize all calculations on page load
    calculatePaceToMph();
    calculateMphToPace();
    calculateIntervalToMph();
    calculateRaceTime();
    calculateInclineEquivalent();

    // Set up event listeners for all calculator inputs
    setupEventListeners();
});

function setupEventListeners() {
    // Pace to MPH calculator
    $('[data-calc="pacetomph"]').on('change', calculatePaceToMph);

    // MPH to Pace calculator
    $('[data-calc="mphtopace"]').on('change', calculateMphToPace);

    // Interval to MPH calculator
    $('[data-calc="intervalpace"]').on('change', calculateIntervalToMph);

    // Race time calculator
    $('[data-calc="racetime"]').on('change', calculateRaceTime);

    // Incline equivalent calculator
    $('[data-calc="inclineequiv"]').on('change', calculateInclineEquivalent);
}

// Pace to MPH Calculator
function calculatePaceToMph() {
    const minutes = parseInt($('#pace-minutes').val());
    const seconds = parseInt($('#pace-seconds').val());

    if (isNaN(minutes) || isNaN(seconds)) return;

    const totalSeconds = minutes * 60 + seconds;
    const mph = 3600 / totalSeconds;

    $('#pace-result').text(mph.toFixed(2) + ' MPH');
}

// MPH to Pace Calculator
function calculateMphToPace() {
    const mph = parseFloat($('#mph-input').val());

    if (isNaN(mph) || mph <= 0) return;

    const totalSeconds = 3600 / mph;
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = Math.round((totalSeconds % 60) * 10) / 10;

    const secondsFormatted = seconds < 10 ? '0' + seconds.toFixed(1) : seconds.toFixed(1);
    const pace = minutes + "'" + secondsFormatted + '"';

    $('#mph-result').text(pace);
}

// Interval Time to MPH Calculator
function calculateIntervalToMph() {
    const minutes = parseInt($('#interval-minutes').val());
    const seconds = parseInt($('#interval-seconds').val());
    const meters = parseInt($('#interval-distance').val());

    if (isNaN(minutes) || isNaN(seconds) || isNaN(meters)) return;

    const totalSeconds = minutes * 60 + seconds;
    const mph = (3600 / totalSeconds) * (meters / 1609.344);

    $('#interval-result').text(mph.toFixed(2) + ' MPH');
}

// Race Time Calculator
function calculateRaceTime() {
    const distance = $('#race-distance').val();
    const hours = parseInt($('#race-hours').val());
    const minutes = parseInt($('#race-minutes').val());
    const seconds = parseInt($('#race-seconds').val());

    if (isNaN(hours) || isNaN(minutes) || isNaN(seconds)) return;

    const totalSeconds = hours * 3600 + minutes * 60 + seconds;
    const distanceInMiles = getDistanceInMiles(distance);

    if (distanceInMiles === 0) {
        $('#race-pace-result').text('Invalid distance');
        $('#race-speed-result').text('Invalid distance');
        return;
    }

    const mph = distanceInMiles / (totalSeconds / 3600);
    const pacePerMile = totalSeconds / distanceInMiles;

    const paceMinutes = Math.floor(pacePerMile / 60);
    const paceSeconds = Math.round((pacePerMile % 60) * 10) / 10;
    const paceSecondsFormatted = paceSeconds < 10 ? '0' + paceSeconds.toFixed(1) : paceSeconds.toFixed(1);
    const pace = paceMinutes + "'" + paceSecondsFormatted + '"';

    $('#race-pace-result').text(pace);
    $('#race-speed-result').text(mph.toFixed(2) + ' MPH');
}

// Incline Equivalent Calculator
function calculateInclineEquivalent() {
    const mph = parseFloat($('#incline-mph').val());
    const incline = parseFloat($('#incline-percent').val());

    if (isNaN(mph) || isNaN(incline) || mph <= 0) return;

    // Formula based on the treadmill.science calculation
    const equivalentMph = mph * (1 + ((incline / 100.0) - (mph / 1000.0)) * 4.5);

    const totalSeconds = 3600 / equivalentMph;
    const minutes = Math.floor(totalSeconds / 60);
    const seconds = Math.round((totalSeconds % 60) * 10) / 10;

    const secondsFormatted = seconds < 10 ? '0' + seconds.toFixed(1) : seconds.toFixed(1);
    const pace = minutes + "'" + secondsFormatted + '"';

    $('#incline-result').text(pace);
}

// Helper function to convert race distances to miles
function getDistanceInMiles(distance) {
    const distanceMap = {
        '5k': 3.10686,
        '8k': 4.97097,
        '5 Mile': 5.0,
        '10k': 6.21371,
        '15k': 9.32057,
        '10 Mile': 10.0,
        'Half-Marathon': 13.1094,
        '30k': 18.6411,
        'Marathon': 26.2188,
        '50k': 31.0686,
        '50 Mile': 50.0,
        '100 Mile': 100.0
    };

    return distanceMap[distance] || 0;
}

// Utility function to format time
function formatTime(totalSeconds) {
    const hours = Math.floor(totalSeconds / 3600);
    const minutes = Math.floor((totalSeconds % 3600) / 60);
    const seconds = Math.round((totalSeconds % 60) * 10) / 10;

    let timeString = '';
    if (hours > 0) {
        timeString += hours + ':';
    }

    const minutesFormatted = minutes < 10 && hours > 0 ? '0' + minutes : minutes;
    const secondsFormatted = seconds < 10 ? '0' + seconds.toFixed(1) : seconds.toFixed(1);

    timeString += minutesFormatted + ':' + secondsFormatted;

    return timeString;
}

// Add smooth animations and visual feedback
function addVisualFeedback(element) {
    element.addClass('loading');
    setTimeout(() => {
        element.removeClass('loading');
    }, 300);
}

// Enhanced event listeners with visual feedback
$(document).ready(function () {
    $('select').on('change', function () {
        addVisualFeedback($(this).closest('.calculator-card'));
    });

    // Add haptic feedback for mobile devices
    $('select').on('change', function () {
        if (navigator.vibrate) {
            navigator.vibrate(10);
        }
    });
});

// Add keyboard navigation support
$(document).ready(function () {
    $('select').on('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ' ') {
            e.preventDefault();
            $(this).trigger('click');
        }
    });
});

// Add accessibility features
$(document).ready(function () {
    // Add ARIA labels for screen readers
    $('.result-display').attr('role', 'status');
    $('.result-display').attr('aria-live', 'polite');

    // Add focus management
    $('select').on('focus', function () {
        $(this).closest('.calculator-card').addClass('focused');
    }).on('blur', function () {
        $(this).closest('.calculator-card').removeClass('focused');
    });
});

// Add error handling
function handleCalculationError(calculator, error) {
    console.error(`Error in ${calculator}:`, error);
    // You could add user-friendly error messages here
}

// Add input validation
function validateInput(value, min, max, type = 'number') {
    if (type === 'number') {
        const num = parseFloat(value);
        return !isNaN(num) && num >= min && num <= max;
    }
    return true;
}

// Add calculation history (optional feature)
let calculationHistory = [];

function addToHistory(calculator, input, result) {
    calculationHistory.push({
        calculator: calculator,
        input: input,
        result: result,
        timestamp: new Date()
    });

    // Keep only last 50 calculations
    if (calculationHistory.length > 50) {
        calculationHistory = calculationHistory.slice(-50);
    }
}

// Export functions for potential use in other scripts
window.PaceCalculators = {
    calculatePaceToMph,
    calculateMphToPace,
    calculateIntervalToMph,
    calculateRaceTime,
    calculateInclineEquivalent,
    getDistanceInMiles,
    formatTime
};

