<?php

    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);

    require __DIR__ . "/../vendor/autoload.php";

    $client = new Google\Client;
    
    $config = parse_ini_file(__DIR__ . "/config.ini", true);

    $client->setClientId($config["google"]["id_client"]);
    $client->setClientSecret($config["google"]["id_secret"]);
    $client->setRedirectUri($config["google"]["url_direcionamento"]);
    
?>