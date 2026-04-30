<?php
require 'vendor/autoload.php';
$apiKey = 'AIzaSyDUcpxAnps6Vb6bh2u3CnCMM1AgArZ7QAY';
$url = "https://generativelanguage.googleapis.com/v1beta/models?key=$apiKey";
$ch = curl_init($url);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
$res = curl_exec($ch);
$data = json_decode($res, true);
foreach($data['models'] as $m) {
    if ($m['supportedGenerationMethods'] && in_array('generateContent', $m['supportedGenerationMethods'])) {
        echo $m['name'] . "\n";
    }
}
