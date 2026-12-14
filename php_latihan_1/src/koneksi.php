<?php
    date_default_timezone_set('Asia/Jakarta');

    $servername = "db";
    $username = "root";
    $password = getenv('MYSQL_ROOT_PASSWORD') ?: '';
    $db = "webdailyjurnal";

    $conn = new mysqli($servername, $username, $password, $db);
    if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
    }   

?>