<?php 

$host="localhost";
$username="root";
$password="1234";
$database="discuss";

$conn=new mysqli($host,$username,$password,$database);


if ($conn->connect_error){
    die("not connected with DB" . $conn->connect_error);
}


?>