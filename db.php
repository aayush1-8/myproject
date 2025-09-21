<?php

$servername = 'localhost';
$username = 'root';
$password = '';
$dbname = 'kaka';

try {
$conn = new mysqli($servername, $username, $password, $dbname);
} catch (Exception $e) {
    echo 'error';
}

?>
