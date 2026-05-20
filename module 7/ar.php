<?php

    $host = "localhost";
    $user = "root";
    $pass = "";

    try{
         $conn = new PDO("mysql:host=$host",$user,$pass);
         $sql = "CREATE DATABASE  testdb3";

         $conn->exec($sql);
        echo "DATABASE IS CREATED";

    }catch(Exception $e){
        echo "SMTH IS WRONG";
    }

?>