<?php
    $host= "localhost";
    $user="root";
    $db="demo";
    $pass="moti";
    $charset="utf8mb4";

    $dsn="mysql:host=$host;dbname=$db;charset=$charset";


    try{
        $pdo=new PDO($dsn,$user,$pass);

        $pdo ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
        echo"databse connected";
    }

    catch(Exception $e){
        echo $e->getMessage();
    }

   
?>