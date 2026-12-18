<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Auth (no filter)
$routes->get('/login', 'Auth::login');
$routes->get('/login/admin', 'Auth::loginAdmin');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister');
$routes->get('/logout', 'Auth::logout');
$routes->get('/forgot-password', 'Auth::forgotPassword');
$routes->post('/forgot-password', 'Auth::doForgotPassword');
$routes->get('/reset-password', 'Auth::resetPassword');
$routes->post('/reset-password', 'Auth::doResetPassword');

// Public routes
$routes->get('/', 'Home::index');
$routes->get('/about', 'Home::about');
$routes->get('/products', 'Catalog::index');
$routes->get('/products/(:num)', 'Catalog::detail/$1');

// Customer routes (requires login: individual or corporate)
$routes->group('', ['filter' => 'role:individual,corporate'], static function ($routes) {
    $routes->get('orders', 'Orders::index');
    $routes->get('orders/(:num)', 'Orders::detail/$1');
    $routes->get('orders/(:num)/payment', 'Orders::paymentForm/$1');
    $routes->post('orders/(:num)/payment', 'Orders::submitPayment/$1');
    $routes->post('orders/(:num)/cancel', 'Orders::cancel/$1');
    $routes->get('orders/(:num)/invoice', 'Orders::invoice/$1');
    $routes->post('orders/(:num)/repeat', 'Orders::repeat/$1');
    $routes->get('notifications', 'Notifications::index');
    $routes->get('notifications/(:num)/read', 'Notifications::markRead/$1');
    $routes->post('notifications/read-all', 'Notifications::markAllRead');
    $routes->get('notifications/unread-count', 'Notifications::unreadCount');
});

// Dashboard (both individual and corporate)
$routes->group('', ['filter' => 'role:individual,corporate'], static function ($routes) {
    $routes->get('dashboard', 'Dashboard::index');
    $routes->get('profile', 'Profile::index');
    $routes->post('profile/update', 'Profile::update');
    $routes->post('profile/change-password', 'Profile::changePassword');
});

// Individual-only routes (cart)
$routes->group('', ['filter' => 'role:individual'], static function ($routes) {
    $routes->get('cart', 'Cart::index');
    $routes->post('cart/add/(:num)', 'Cart::add/$1');
    $routes->post('cart/update/(:num)', 'Cart::update/$1');
    $routes->get('cart/remove/(:num)', 'Cart::remove/$1');
    $routes->get('cart/checkout', 'Cart::checkout');
    $routes->post('cart/place-order', 'Cart::placeOrder');
});

// Corporate-only routes (purchase orders)
$routes->group('', ['filter' => 'role:corporate'], static function ($routes) {
    $routes->get('po', 'PurchaseOrders::index');
    $routes->get('po/create', 'PurchaseOrders::create');
    $routes->post('po/store', 'PurchaseOrders::store');
    $routes->get('po/edit/(:num)', 'PurchaseOrders::edit/$1');
    $routes->post('po/update/(:num)', 'PurchaseOrders::update/$1');
    $routes->post('po/cancel/(:num)', 'PurchaseOrders::cancel/$1');
    $routes->post('po/repeat/(:num)', 'PurchaseOrders::repeat/$1');
    $routes->get('po/cetak/(:num)', 'PurchaseOrders::printPDF/$1');
    $routes->get('po/(:num)', 'PurchaseOrders::detail/$1');
    $routes->get('po/template-download', 'PurchaseOrders::templateDownload');
    $routes->get('dashboard/credit-detail', 'Dashboard::creditDetail');
});

// Admin routes
$routes->group('admin', ['filter' => 'role:admin'], static function ($routes) {
    $routes->get('', 'Admin\Dashboard::index');
    $routes->get('profile', 'Admin\Dashboard::profile');
    $routes->post('profile/change-password', 'Admin\Dashboard::changePassword');
    $routes->get('settings', 'Admin\Dashboard::settings');
    $routes->get('settings/load', 'Admin\Dashboard::loadSettings');
    $routes->post('settings/save', 'Admin\Dashboard::saveSettings');
    $routes->post('settings/change-password', 'Admin\Dashboard::changePasswordFromSettings');
    $routes->post('settings/close-session', 'Admin\Dashboard::closeSession');
    $routes->get('orders', 'Admin\Orders::index');
    $routes->get('orders/export', 'Admin\Orders::export');
    $routes->get('orders/(:num)', 'Admin\Orders::detail/$1');
    $routes->get('orders/(:num)/print-po', 'Admin\Orders::printPO/$1');
    $routes->post('orders/(:num)/status', 'Admin\Orders::updateStatus/$1');
    $routes->post('orders/(:num)/delete', 'Admin\Orders::delete/$1');
    $routes->post('orders/(:num)/restore', 'Admin\Orders::restore/$1');
    $routes->post('orders/delete-all', 'Admin\Orders::deleteAll');
    $routes->get('payments', 'Admin\Payments::index');
    $routes->post('payments/(:num)/verify', 'Admin\Payments::verify/$1');
    $routes->get('products', 'Admin\Products::index');
    $routes->get('products/create', 'Admin\Products::create');
    $routes->post('products/store', 'Admin\Products::store');
    $routes->get('products/edit/(:num)', 'Admin\Products::edit/$1');
    $routes->post('products/update/(:num)', 'Admin\Products::update/$1');
    $routes->get('products/delete/(:num)', 'Admin\Products::delete/$1');
    $routes->get('customers', 'Admin\Customers::index');
    $routes->get('customers/(:num)/edit', 'Admin\Customers::edit/$1');
    $routes->post('customers/(:num)/update', 'Admin\Customers::update/$1');
    $routes->post('customers/(:num)/reset-password', 'Admin\Customers::resetPassword/$1');
    $routes->post('customers/(:num)/delete', 'Admin\Customers::delete/$1');
    $routes->get('customers/(:num)', 'Admin\Customers::detail/$1');
    $routes->post('customers/(:num)/toggle-status', 'Admin\Customers::toggleStatus/$1');
    $routes->get('trash', 'Admin\Trash::index');
    $routes->get('reports', 'Admin\Reports::index');
    $routes->post('trash/(:num)/restore', 'Admin\Trash::restore/$1');
    $routes->post('trash/restore-all', 'Admin\Trash::restoreAll');
    $routes->post('trash/(:num)/force-delete', 'Admin\Trash::forceDelete/$1');
    $routes->get('notifications', 'Notifications::index');
    $routes->get('notifications/(:num)/read', 'Notifications::markRead/$1');
    $routes->post('notifications/read-all', 'Notifications::markAllRead');
    $routes->get('notifications/unread-count', 'Notifications::unreadCount');
});
