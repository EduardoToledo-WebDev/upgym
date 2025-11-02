<?php 
 $sName = "localhost";
 $uName = "root";
 $pass = "123456";
 $dbName = "UPGYM";


try{
	$conn = new PDO("mysql:host=$sName;dbname=$dbName", 
		             $uName, $pass);
	$conn->setAttribute(PDO::ATTR_ERRMODE, 
		                PDO::ERRMODE_EXCEPTION);
}catch(PDOException $e){
    echo "Connection Failed: ". $e->getMessage();
}