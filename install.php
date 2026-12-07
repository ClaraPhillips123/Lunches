<?php
$servername = "localhost";
$username = "root";
$password = "root";

$conn=new PDO("mysql:host=$servername",$username,$password);
$conn->setattribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
$sql = "CREATE DATABASE IF NOT EXISTS lunches";
$conn->exec($sql);
echo"Database created " ;

$sql = "USE lunches";
$conn-> exec($sql); 
echo "using lunches<br>";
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
echo(" Table of users made<br>");

//add default data 
$stmt = $conn->prepare("INSERT INTO tblusers
(UserID, Forename, Surname, Password, Year, House, Balance, Role, Username)
VALUES
(NULL,'Lauren','Jelf','123',12,'Sr',12.50,0,'Jelf.L'),
(NULL,'Phillips','Clara','123',12,'w',12.51,0,'Phillips.C'),
(NULL,'Bell','Wilson','123',12,'S',12.50,0,'Bell.W');
");
$stmt->execute();



$stmt = $conn->prepare("DROP TABLE IF EXISTS tblfood;  
CREATE TABLE tblfood
(ItemID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
Itemname VARCHAR(200) NOT NULL, 
Category VARCHAR(200) NOT NULL,
Price DECIMAL(15,2) NOT NULL);
"); 
$stmt->execute();
echo(" Table of food made<br>");

//add default data 
$stmt = $conn->prepare("INSERT INTO tblfood
(ItemID, Itemname, Category, Price)
VALUES
(NULL,'Salmon and cream cheese bagel','bagels',4.50),
(NULL,'mango','fruits',3.50),
(NULL,'water','drink',1.50);
");
$stmt->execute();


$stmt = $conn->prepare("DROP TABLE IF EXISTS tblorder;  
CREATE TABLE tblorder
(orderID INT(4) UNSIGNED AUTO_INCREMENT PRIMARY KEY,
UserID INT(4) NOT NULL, 
Dateplaced DATETIME NOT NULL,
Status VARCHAR(20) NOT NULL);
"); 
$stmt->execute();
echo(" Table of orders made<br>");

$stmt = $conn->prepare("DROP TABLE IF EXISTS tblbasket;  
CREATE TABLE tblbasket
(OrderID INT(4) NOT NULL,
FoodID INT(4) NOT NULL, 
Quantity INT(4) DEFAULT 1,
PRIMARY KEY(OrderID, FoodID));
"); 
$stmt->execute();
echo(" Table of the basket made<br>");



?>