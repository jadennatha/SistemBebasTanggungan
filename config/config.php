<?php
$serverName = "LAPTOP-95A4MO8C"; //Sesuaikan sama Nama Server di Perangkat kamu
$connectionOptions = array(
    "Database" => "bebastang",
    "Uid" => "",
    "PWD" => ""
);

$conn = sqlsrv_connect($serverName, $connectionOptions);

if ($conn === false) {
    die(print_r(sqlsrv_errors(), true));
}
