<?php
function getDbConnection(): mysqli
{
    $host = "localhost";
    $user = "ecpi_user";
    $pass = "Password1";
    $db = "sdc310_wk4pa";

    $conn = new mysqli($host, $user, $pass, $db);

    if ($conn->connect_error) {
        die("DB Connection failed: " . $conn->connect_error);
    }

    return $conn;
}
