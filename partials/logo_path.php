<?php
// Convert the logo to base64 format
$logo_file = realpath(__DIR__ . '/../images/company_logo.jpeg');
$logo_data = base64_encode(file_get_contents($logo_file));
$logo_src = 'data:image/jpeg;base64,' . $logo_data;
?>
