<?php

require_once(__DIR__ . '/../vendor/autoload.php');

use herbie\Application;
use herbie\ApplicationPaths;
use Laminas\Diactoros\ServerRequestFactory;

herbie\handle_internal_webserver_assets(__FILE__);

$app = new Application(
    new ApplicationPaths(
        dirname(__DIR__)
    ),
    serverRequest: ServerRequestFactory::fromGlobals(),
);

$app->run();
