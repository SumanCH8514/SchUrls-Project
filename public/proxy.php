<?php
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization, Accept, X-Requested-With");
header("Access-Control-Max-Age: 86400");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    header("HTTP/1.1 200 OK");
    exit();
}

$input = json_decode(file_get_contents('php://input'), true);
$longUrl = isset($input['url']) ? $input['url'] : '';

if (empty($longUrl)) {
    header("HTTP/1.1 400 Bad Request");
    echo json_encode(['error' => 'No URL provided']);
    exit();
}

$API_TOKEN = trim((string) getenv('SUMANURL_API_TOKEN'));
if ($API_TOKEN === '') {
    header("HTTP/1.1 500 Internal Server Error");
    echo json_encode(['error' => 'Proxy API token is not configured']);
    exit();
}

$API_ENDPOINT = 'https://url.sumanonline.com/api/url/add';

$ch = curl_init($API_ENDPOINT);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode(['url' => $longUrl]));
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $API_TOKEN,
    'Content-Type: application/json',
    'Accept: application/json'
]);

$response = curl_exec($ch);

if (curl_errno($ch)) {
    header("HTTP/1.1 500 Internal Server Error");
    echo json_encode(['error' => curl_error($ch)]);
    curl_close($ch);
    exit();
}

curl_close($ch);

header('Content-Type: application/json');
echo $response;
