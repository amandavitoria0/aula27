<?php
require_once "db.php";
$connect = connerctDB('senai');
function selectTable($table){
    global $db;
    $query = "SELECT * FROM $table";

    try{
        $result = $db -> query($query);
        return $result;
    }catch(Exception $err){
        return $err;
    }
}