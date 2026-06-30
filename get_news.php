<?php
header("Content-Type: application/json");
$apiKey = "api_live_tGqOcx8MRscBb8deS5MWeoHuUYW1HtvEZ4gJ4PJJEpZHS7rgHDTXY";
$url = "https://api.apitube.io/v1/news/everything?query=ancient%20history&language.code=en&per_page=4";
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "X-API-Key: $apiKey"
]);
$response = curl_exec($ch);
curl_close($ch);
echo $response;