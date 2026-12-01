<?php

// Loads the plugin file outside WordPress to check that it starts with the
// given Composer autoloader, or fails clearly without one.

define('WPINC', 'wp-includes');

function plugin_dir_path($file) { return dirname($file) . '/'; }
function plugins_url($path, $file) { return 'https://example.test/plugin'; }
function add_action(...$args) { $GLOBALS['hooks'][] = $args[0]; return true; }
function add_filter(...$args) { $GLOBALS['hooks'][] = $args[0]; return true; }
function __return_false() { return false; }

if (isset($argv[2])) {
    require $argv[2];
}
require $argv[1];

if (!in_array('init', $GLOBALS['hooks'] ?? [], true) ||
    !in_array('use_block_editor_for_post_type', $GLOBALS['hooks'] ?? [], true)) {
    throw new RuntimeException('Plugin did not register its initialization hooks.');
}
