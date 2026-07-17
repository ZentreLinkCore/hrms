<?php
return [
    'key' => env('DEPLOY_KEY', 'default_key'),
    'github_token' => env('DEPLOY_GITHUB_TOKEN', 'default_key'),
    'composer_path' => env('COMPOSER_PATH', '/home/subhwgax/composer.phar'),

    // CLI PHP binary used to run composer/artisan during deploy. The deploy
    // webhook runs under the web SAPI (LiteSpeed lsphp), and Composer refuses
    // to run on a non-CLI SAPI — so this MUST point at a real CLI binary, e.g.
    // /usr/local/bin/php or /opt/cpanel/ea-php83/root/usr/bin/php. When unset,
    // DeployController resolves one automatically (see resolveCliPhpBinary()).
    'php_path' => env('DEPLOY_PHP_PATH'),
];