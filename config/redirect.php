<?php

    require __DIR__ . "/configoogle.php";

    if(!isset($_GET["code"]))
        exit("Falha na autênticação");

    $token = $client->fetchAccessTokenWithAuthCode($_GET["code"]);

    $client->setAccessToken($token["access_token"]);
    
    $oauth = new Google\Service\Oauth2($client);

    $userinfo = $oauth->userinfo->get();

    var_dump($userinfo);

?>