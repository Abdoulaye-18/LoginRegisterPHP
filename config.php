<?php
$host = 'localhost';
$user = 'root';
$password = "";
$database = 'login_db';


$conn =new  mysqli($host,$user,$password,$database);
if($conn->connect_error){
    die("Echec de la connexion:" .$conn->connect_error);
}


?>