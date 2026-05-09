<?php 
ob_start();

session_start();


// defined("DS") ? null : define("DS", DIRECTORY_SEPARATOR); 



// defined("TEMPLATE_FRONT") ? null : define("TEMPLATE_FRONT", __DIR__ . DS . "templates/front"); 

// defined("TEMPLATE_BACK") ? null : define("TEMPLATE_BACK", __DIR__ . DS . "templates/back");

// defined("UPLOAD_DIRECTORY") ? null : define("UPLOAD_DIRECTORY", __DIR__ . DS . "upload");

//DB params
// define("DB_HOST", "localhost");
// define("DB_USER", "root");
// define("DB_PASS", "");
// define("DB_NAME", "office_attendance");

require_once("pdo_db.php");
require_once("Function.php");

