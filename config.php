<?php
// ============================================================
//  Bangalore Smiles Dental Care – Backend Configuration
// ============================================================

// Admin credentials — change before going live
// To regenerate: php -r "echo password_hash('YOUR_PASSWORD', PASSWORD_DEFAULT);"
define('ADMIN_PASSWORD_HASH', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
// ^ Default: admin123 — CHANGE THIS before deployment!
define('ADMIN_SESSION_KEY', 'bsdc_admin_auth');

// Clinic details
define('CLINIC_NAME',    'Bangalore Smiles Dental Care');
define('CLINIC_PHONE',   '9731212098');
define('CLINIC_WHATSAPP','919731212098');
define('CLINIC_EMAIL',   'bangaloresmiles@email.com');
define('CLINIC_ADDRESS', 'No.59, 1st Floor, 4th Cross, 80ft Road, MCECHS Layout, RK Hegde Nagar, Bengaluru – 560077');

// Google Maps embed URL for the clinic location
define('CLINIC_MAPS_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3886.4!2d77.635!3d13.062!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTPCsDAzJzQzLjIiTiA3N8KwMzgnMDYuMCJF!5e0!3m2!1sen!2sin!4v1');
define('CLINIC_MAPS_LINK',  'https://maps.app.goo.gl/YourActualGoogleMapsLink');

// Allowed booking time slots (24h format for comparison, display in 12h)
define('BOOKING_SLOTS', serialize([
    '09:00' => '9:00 AM',
    '09:30' => '9:30 AM',
    '10:00' => '10:00 AM',
    '10:30' => '10:30 AM',
    '11:00' => '11:00 AM',
    '11:30' => '11:30 AM',
    '12:00' => '12:00 PM',
    '12:30' => '12:30 PM',
    '14:00' => '2:00 PM',
    '14:30' => '2:30 PM',
    '15:00' => '3:00 PM',
    '15:30' => '3:30 PM',
    '16:00' => '4:00 PM',
    '16:30' => '4:30 PM',
    '17:00' => '5:00 PM',
    '17:30' => '5:30 PM',
    '18:00' => '6:00 PM',
    '18:30' => '6:30 PM',
    '19:00' => '7:00 PM',
]));

// Max appointments per slot per day
define('MAX_PER_SLOT', 2);

// Database path
define('DB_PATH', __DIR__ . '/data/appointments.db');

// Time zone
date_default_timezone_set('Asia/Kolkata');

// Security headers
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: SAMEORIGIN');
header('X-XSS-Protection: 1; mode=block');
header('Referrer-Policy: strict-origin-when-cross-origin');
