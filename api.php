<?php

$url = "https://randomuser.me/api/";
$response = file_get_contents($url);

if ($response === FALSE) {
    die("API request failed");
}

return json_decode($response, true);

?>