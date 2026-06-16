<?php 

require_once(__DIR__.'/../vendor/autoload.php');

use App\Core\Route;

$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

Route::rotaUrl($uri);




?>