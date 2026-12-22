<?php

    require __DIR__ . "/configoogle.php";

    if(!isset($_GET["code"]))
        exit("Falha na autênticação");

    $token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);

    $client->setAccessToken($token["access_token"]);
    
    $oauth = new Google\Service\Oauth2($client);

    $userinfo = $oauth->userinfo->get();

    session_start();

    $_SESSION['email'] = $userinfo->email;
    $_SESSION['nome'] = $userinfo->name;

    header("Location: ../index.php");
    exit;
?>