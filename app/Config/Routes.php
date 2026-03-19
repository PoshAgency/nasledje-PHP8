<?php

namespace Config;

// Create a new instance of our RouteCollection class.
$routes = Services::routes();

// Load the system's routing file first, so that the app and ENVIRONMENT
// can override as needed.
if (file_exists(SYSTEMPATH . 'Config/Routes.php'))
{
	require SYSTEMPATH . 'Config/Routes.php';
}

/**
 * --------------------------------------------------------------------
 * Router Setup
 * --------------------------------------------------------------------
 */
$routes->setDefaultNamespace('App\Controllers');
$routes->setDefaultController('Pages');
$routes->setDefaultMethod('index');
$routes->setTranslateURIDashes(true);
// $routes->set404Override();
$routes->set404Override(function(){
    echo view('front/pages/page404_view');
});
// $routes->setAutoRoute(true);

/*
 * --------------------------------------------------------------------
 * Route Definitions
 * --------------------------------------------------------------------
 */

// We get a performance increase by specifying the default
// route since we don't have to scan directories.
$routes->add('/', 'Pages::index');

$routes->add('admin', 'Admin\Login::index');

$routes->group('admin/login', function ($routes) {
	$routes->add('', 'Admin\Login::index');
	$routes->add('(:any)', 'Admin\Login::$1');
});

$routes->group('admin', ['filter' => 'adminAuthFilter:dual,noreturn,blocked'], function($routes){
    $routes->group('dashboard', function ($routes) {
        $routes->add('', 'Admin\Dashboard::index');
        $routes->add('(:any)', 'Admin\Dashboard::$1');
    });
    $routes->group('menu', function ($routes) {
        $routes->add('', 'Admin\Menu::index');
        $routes->add('(:any)', 'Admin\Menu::$1');
        $routes->add('(:any)/(:any)', 'Admin\Menu::$1/$2');
    });
    $routes->group('blog', function ($routes) {
        $routes->add('', 'Admin\Blog::index');
        $routes->add('(:any)', 'Admin\Blog::$1');
        $routes->add('(:any)/(:any)', 'Admin\Blog::$1/$2');
    });
    $routes->group('digitalizovano_nasledje', function ($routes) {
        $routes->add('', 'Admin\DigitalizovanoNasledje::index');
        $routes->add('(:any)', 'Admin\DigitalizovanoNasledje::$1');
        $routes->add('(:any)/(:any)', 'Admin\DigitalizovanoNasledje::$1/$2');
    });
    $routes->group('digitalizovano_nasledje_postovi', function ($routes) {
        $routes->add('', 'Admin\DigitalizovanoNasledjePostovi::index');
        $routes->add('(:any)', 'Admin\DigitalizovanoNasledjePostovi::$1');
        $routes->add('(:any)/(:any)', 'Admin\DigitalizovanoNasledjePostovi::$1/$2');
    });
    $routes->group('team', function ($routes) {
        $routes->add('', 'Admin\Team::index');
        $routes->add('(:any)', 'Admin\Team::$1');
    });
    $routes->group('newsletter', function ($routes) {
        $routes->add('', 'Admin\Newsletter::index');
        $routes->add('(:any)', 'Admin\Newsletter::$1');
    });
    $routes->group('notifications', function ($routes) {
        $routes->add('', 'Admin\Notifications::index');
        $routes->add('(:any)', 'Admin\Notifications::$1');
    });
    $routes->group('subscribers', function ($routes) {
        $routes->add('', 'Admin\Subscribers::index');
        $routes->add('(:any)', 'Admin\Subscribers::$1');
    });
    $routes->group('teachers', function ($routes) {
        $routes->add('', 'Admin\Teachers::index');
        $routes->add('(:any)', 'Admin\Teachers::$1');
    });
    $routes->group('settings', function ($routes) {
        $routes->add('', 'Admin\Settings::index');
        $routes->add('(:any)', 'Admin\Settings::$1');
        $routes->add('(:any)/(:any)', 'Admin\Settings::$1/$2');
    });
    $routes->group('users', function ($routes) {
        $routes->add('', 'Admin\Users::index');
        $routes->add('(:any)', 'Admin\Users::$1');
    });
    $routes->group('usertypes', function ($routes) {
        $routes->add('', 'Admin\Usertypes::index');
        $routes->add('(:any)', 'Admin\Usertypes::$1');
    });
    $routes->group('pages', function ($routes) {
        $routes->add('', 'Admin\Pages::index');
        $routes->add('(:any)', 'Admin\Pages::$1');
        $routes->add('(:any)/(:any)', 'Admin\Pages::$1/$2');
    });
    $routes->group('konkursi', function ($routes) {
        $routes->add('', 'Admin\Konkursi::index');
        $routes->add('(:any)', 'Admin\Konkursi::$1');
        $routes->add('(:any)/(:any)', 'Admin\Konkursi::$1/$2');
    });
    $routes->group('resources', function ($routes) {
        $routes->add('', 'Admin\Resources::index');
        $routes->add('(:any)', 'Admin\Resources::$1');
        $routes->add('(:any)/(:any)', 'Admin\Resources::$1/$2');
    });
    $routes->group('slider', function ($routes) {
        $routes->add('', 'Admin\Slider::index');
        $routes->add('(:any)', 'Admin\Slider::$1');
    });
});
$routes->group('account', ['filter' => 'frontAuthFilter:dual,noreturn,blocked'], function ($routes) {
	$routes->add('', 'Account::index');
	$routes->add('(:any)', 'Account::$1');
	$routes->add('(:any)/(:any)', 'Account::$1/$2');
	$routes->add('(:any)/(:any)/(:any)', 'Account::$1/$2/$3');
	$routes->add('(:any)/(:any)/(:any)/(:any)', 'Account::$1/$2/$3/$4');
});

$routes->group('vesti', function ($routes) {
    // $routes->add('', 'Blog::index');
    $routes->add('tag/(:any)', 'Blog::category/$1');
    $routes->add('(:any)', 'Blog::slug/$1');
    $routes->add('(:any)/(:any)', 'Blog::$1/$2');
});

$routes->group('digitalizovano_nasledje', function ($routes) {
    $routes->add('', 'DigitalizovanoNasledje::index');
    $routes->post('filter_by_tag', 'DigitalizovanoNasledje::filter_by_tag');
    $routes->add('kategorija/(:any)', 'DigitalizovanoNasledje::kategorija/$1');
    $routes->add('kategorija/(:any)/(:any)', 'DigitalizovanoNasledje::kategorija/$1/$2');
    $routes->add('(:any)/(:any)', 'DigitalizovanoNasledje::$1/$2');
    $routes->add('(:any)/(:any)/(:any)', 'DigitalizovanoNasledje::$1/$2/$3');
});

$routes->add('check_code', 'Pages::check_code');
$routes->add('cron', 'Cron::index');
$routes->add('cron/(:any)', 'Cron::$1');
$routes->add('emails', 'Emails::index');
$routes->add('login/(:any)', 'Login::$1');
$routes->add('thank-you', 'Register::thankyou');
$routes->add('register/(:any)', 'Register::$1');
$routes->add('register/(:any)/(:any)', 'Register::$1/$2');

$routes->add('(:any)', 'Pages::slug/$1');
/*
 * --------------------------------------------------------------------
 * Additional Routing
 * --------------------------------------------------------------------
 *
 * There will often be times that you need additional routing and you
 * need it to be able to override any defaults in this file. Environment
 * based routes is one such time. require() additional route files here
 * to make that happen.
 *
 * You will have access to the $routes object within that file without
 * needing to reload it.
 */

if (file_exists(APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php'))
{
	require APPPATH . 'Config/' . ENVIRONMENT . '/Routes.php';
}
