<?php
// Included by the application's Routes.php after Shield setup.
$routes->get('dashboard', 'StarterDashboard::index', ['filter' => 'session']);
$routes->get('admin', 'StarterDashboard::index', ['filter' => ['session', 'group:admin']]);
$routes->get('api/health', 'StarterDashboard::health');
