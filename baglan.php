<?php
$serverName = ".\SQLEXPRESS";

$connectionInfo = array(
    "Database" => "hastaneDB",
    "UID" => "sa",
    "PWD" => "1234",
    "CharacterSet" => "UTF-8"
);

$conn = sqlsrv_connect($serverName, $connectionInfo);

if (!$conn) {
    die(print_r(sqlsrv_errors(), true));
}
?>
