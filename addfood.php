<?php
include_once("connection.php");
print_r($_POST);
$stmt = $conn->prepare("INSERT INTO tblfood
(FoodID, Name, Description, Category, Price)
VALUES
(NULL,:name, :description, :category, :price);
");
$stmt->bindParam(":name",$_POST["name"]);
$stmt->bindParam(":description",$_POST["description"]);
$stmt->bindParam(":category",$_POST["category"]);
$stmt->bindParam(":price",$_POST["price"]);  
$stmt->execute();
echo("R");
?>