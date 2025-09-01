<?php



/*
	ini_set('display_errors', 1);
	ini_set('display_startup_errors', 1);
	error_reporting(E_ALL);
*/




use Luracast\Restler;

require_once 'restler/restler.php';
require_once 'Naghi.php';


$r = new Restler(true, true);
$r->addAPIClass('Luracast\\Restler\\Resources');
$r->addAPIClass('Naghi');
//$r->setSupportedFormats('JsonFormat', 'UploadFormat');
$r->handle();
?>