<?php
include ("classes/User.php");

$user = new User("localhost", "root", "", "autoop58");
var_dump($user->getAll());

echo("wedeh termodifikasi");
?>