<?php 
$data_source_name = 'mysql:host=localhost;dbname=cardatabase';
$database_username = 'user';
$database_password = 'god';
$database = new PDO($data_source_name, $database_username, $database_password);
//establishes connection with database for use in functions
?>