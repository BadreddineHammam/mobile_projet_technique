<?php
require_once __DIR__ . "/../controller/controller.php";

$scriptPath = $_SERVER["SCRIPT_NAME"] ?? "";
$requestPath = parse_url($_SERVER["REQUEST_URI"] ?? "/", PHP_URL_PATH);
$path = substr($requestPath, strlen($scriptPath));

(new controller())->handel_request($path, $_SERVER["REQUEST_METHOD"] ?? "GET");
