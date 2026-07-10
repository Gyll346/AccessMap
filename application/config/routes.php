<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Public Pages
$route['default_controller'] = 'Landing';
$route['peta'] = 'Public_map/index';
$route['public-map'] = 'Public_map/index';
$route['tentang'] = 'Pages/about';
$route['pages/about'] = 'Pages/about';
$route['kontak'] = 'Pages/contact';
$route['pages/contact'] = 'Pages/contact';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Auth Routes (WEB)
$route['login'] = 'Auth/login';
$route['register'] = 'Auth/register';
$route['logout'] = 'Auth/logout';
$route['auth/login'] = 'Auth/login';
$route['auth/register'] = 'Auth/register';
$route['auth/logout'] = 'Auth/logout';

// Dashboard Routes
$route['dashboard'] = 'Dashboard/index';
$route['dashboard/map'] = 'Dashboard/map';
$route['dashboard/report'] = 'Dashboard/report';
$route['dashboard/history'] = 'Dashboard/history';
$route['dashboard/settings'] = 'Dashboard/settings';
$route['dashboard/report-detail/(:num)'] = 'Dashboard/report_detail/$1';

// Admin Routes
$route['admin'] = 'Dashboard/admin_dashboard';
$route['admin/duplicate-verification'] = 'Dashboard/duplicate_verification';
$route['admin/manage-reports'] = 'Dashboard/manage_reports';
$route['admin/manage-users'] = 'Dashboard/manage_users';
$route['admin/statistics'] = 'Dashboard/statistics';
$route['admin/export'] = 'Dashboard/export_data';
$route['admin/export-csv'] = 'Dashboard/export_csv';

// API Routes
$route['api/auth/register'] = 'api/Auth/register';
$route['api/auth/login'] = 'api/Auth/login';
$route['api/auth/logout'] = 'api/Auth/logout';
$route['api/auth/refresh'] = 'api/Auth/refresh';
$route['api/auth/forgot-password'] = 'api/Auth/forgot_password';
$route['api/auth/reset-password'] = 'api/Auth/reset_password';
$route['api/auth/me'] = 'api/Auth/me';
$route['api/auth/me/update'] = 'api/Auth/update_me';

$route['api/reports'] = 'api/Reports/index';
$route['api/reports/nearby'] = 'api/Reports/nearby';
$route['api/reports/stats'] = 'api/Reports/stats';
$route['api/reports/my'] = 'api/Reports/my';
$route['api/reports/(:num)'] = 'api/Reports/detail/$1';
$route['api/reports/create'] = 'api/Reports/create';

$route['api/ai/check-duplicate'] = 'api/AI/check_duplicate';
$route['api/admin/verify-duplicate'] = 'api/Admin/verify_duplicate';
$route['api/admin/dashboard'] = 'api/Admin/dashboard';
$route['api/admin/reports'] = 'api/Admin/reports';
$route['api/admin/reports/(:num)/status'] = 'api/Admin/update_status/$1';
$route['api/admin/users'] = 'api/Admin/users';
$route['api/admin/users/(:num)'] = 'api/Admin/update_user/$1';
$route['api/admin/export'] = 'api/Admin/export';