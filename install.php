<?php
$servername = "localhost";
$username = "root";
$password = "root";

$conn=new PDO("mysql:host=$servername",$username,$password);
$conn->setattribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunches";
$conn->exec($sql);
echo"Database created <br>" ;

$sql = "USE lunches";
$conn-> exec($sql); 
echo "using lunches";
$stmt = $conn->prepare("DROP TABLE IF EXISTS tblusers;  
CREATE TABLE tblusers
(UserID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Forename VARCHAR(20) NOT NULL,
Surname VARCHAR(20) NOT NULL, 
Password VARCHAR(200) NOT NULL,
Year INT(2) NOT NULL,
House VARCHAR(20) NOT NULL,
Balance DECIMAL(5,2) NOT NULL,
Role TINYINT(1) NOT NULL,
Username VARCHAR(20) NOT NULL);
"); 
$stmt->execute();
echo("tblusers made");



$stmt = $conn->prepare("DROP TABLE IF EXISTS tblitem;  
CREATE TABLE tblitem
(ItemID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Itemname VARCHAR(20) NOT NULL, 
Category VARCHAR(200) NOT NULL,
Price DECIMAL(15,2) NOT NULL,
Quantity INT(2) NOT NULL);
"); 
$stmt->execute();
echo("tblusers made");
?>