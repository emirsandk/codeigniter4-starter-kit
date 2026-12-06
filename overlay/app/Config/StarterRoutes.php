<?php
$routes->get('dashboard', 'StarterDashboard::index', ['filter' => 'session']);
$routes->get('admin', 'StarterDashboard::index', ['filter' => ['session', 'group:admin']]);
$routes->get('admin/users', 'StarterUsers::index', ['filter' => ['session', 'group:admin']]);
$routes->get('starter/language/(:segment)', 'StarterDashboard::language/$1', ['filter' => 'session']);
$routes->get('api/health', 'StarterDashboard::health');
