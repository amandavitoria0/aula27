<?php
require_once "action.php";

$table_users = selectTable('usuarios');

foreach($table_users as $key => $value){
    echo $value;['nome'] . "<br>";
}
?>