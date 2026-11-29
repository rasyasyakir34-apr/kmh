<?php
putenv('CI_ENVIRONMENT=development');
$_SERVER['CI_ENVIRONMENT'] = 'development';
$_ENV['CI_ENVIRONMENT'] = 'development';

// Serverless entrypoint for Vercel (vercel-php)
// Normalize SCRIPT_NAME so CodeIgniter 4 does not treat /api/index.php as a subfolder prefix
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['PHP_SELF']    = '/index.php';

require __DIR__ . '/../public/index.php';
