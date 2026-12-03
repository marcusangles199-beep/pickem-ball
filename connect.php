<?php
$serverName="LAPTOP-AC9S0G4I\SQLEXPRESS";
$connectionOptions=[
    "Database"=>"DLSU",
    "Uid"=>"",
    "PWD"=>""
];

$connect=sqlsrv_connect($serverName,$connectionOptions);
if($connect==false)
    die(print_r(sqlsrv_errors(),true));