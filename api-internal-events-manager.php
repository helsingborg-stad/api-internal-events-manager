<?php

/**
 * Plugin Name:       Internal Events Manager
 * Plugin URI:        https://github.com/helsingborg-stad/api-internal-events-manager
 * Description:       Creates an api for internal offerings such as courses, workshops and bookable activities for schools
 * Version:           0.1.0
 * Author:            Helsingborg Stad
 * Author URI:        https://github.com/helsingborg-stad
 * License:           MIT
 * License URI:       https://opensource.org/licenses/MIT
 * Text Domain:       api-internal-events-manager
 * Domain Path:       /languages
 */

use InternalEventsManager\App;
use InternalEventsManager\AppConfig;
use InternalEventsManager\HooksRegistrar\HooksRegistrar;
use WpService\Implementations\NativeWpService;

// Protect against direct file access
if (!defined('WPINC')) {
    die;
}

define('INTERNAL_EVENTS_MANAGER_PATH', plugin_dir_path(__FILE__));
define('INTERNAL_EVENTS_MANAGER_URL', plugins_url('', __FILE__));

if (file_exists(INTERNAL_EVENTS_MANAGER_PATH . 'vendor/autoload.php')) {
    require INTERNAL_EVENTS_MANAGER_PATH . 'vendor/autoload.php';
}

$hooksRegistrar = new HooksRegistrar();
$wpService      = new NativeWpService();

$app = new App(
    new AppConfig(),
    $wpService,
    $hooksRegistrar
);

$app->loadPluginTextDomain();
$app->setupAcfExportManager();
$app->disableGutenbergEditor();
$app->setupPostTypes();
$app->setupTaxonomies();
