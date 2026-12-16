<?php

/**
 * @file
 * Example of web/sites/default/settings.local.php for a server.
 *
 * Copy it there, fill in the values and make it readable only by the web
 * server user. Never commit the real file. DDEV does not need it.
 *
 * Create the hash salt once per environment and keep it:
 * php -r 'echo bin2hex(random_bytes(32)), PHP_EOL;'
 */

$databases['default']['default'] = [
  'driver' => 'mysql',
  'host' => 'CHANGE_ME',
  'port' => '3306',
  'database' => 'CHANGE_ME',
  'username' => 'CHANGE_ME',
  'password' => 'CHANGE_ME',
  'prefix' => '',
];

$settings['hash_salt'] = 'CHANGE_ME';

// One pattern per host name that serves the site.
$settings['trusted_host_patterns'] = [
  '^www\.example\.com$',
];
