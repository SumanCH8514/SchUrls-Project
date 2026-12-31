<?php
// --- FORCE CORS PREFLIGHT APPROVAL ---
header("Access-Control-Allow-Origin: https://photo-indexer.blogspot.com");
header("Access-Control-Allow-Methods: POST, GET, OPTIONS, PUT, DELETE");
header("Access-Control-Allow-Headers: Content-Type, Authorization, Accept, X-Requested-With");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}
