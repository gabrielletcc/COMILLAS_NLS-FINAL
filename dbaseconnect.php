<?php

$nlsservername = "localhost";
$nlsusername = "root";
$nlspassword = "";
$nlsdbase = "db_nls";

$nlsconn = new mysqli($nlsservername, $nlsusername, $nlspassword, $nlsdbase);

if ($nlsconn->connect_error) {
    die("Connection failed: " . $nlsconn->connect_error);
}
?>