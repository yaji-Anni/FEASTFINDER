<?php
$host= 'localhost';
$user= 'root';
$pass= '00112';
$db = 'restaurant';

  $con = mysqli_connect($host,$user,$pass,$db);

if (!$con) {
    echo(" error ");
}
    
?>