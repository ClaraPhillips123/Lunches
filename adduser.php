<?php
include_once(" connection.php ");
print_r($_POST);
$stmt = $conn->prepare("
INSERT INTO tblusers
(UserID,Forename,Surname, Password,Year,House,Balance,Role,Username)
VALUES 
(NULL,:forename,:surname,:password,:year,:house,:balance,:role,:username); 
");
$stmt-bindParam(":forename",$_post["forename"]);
$stmt-bindParam(":surname",$_post["surname"]);
$stmt-bindParam(":password",$_post["password"]);
$stmt-bindParam(":year",$_post["year"]);
$stmt-bindParam(":house",$_post["house"]);
$stmt-bindParam(":balance",$_post["balance"]);
$stmt-bindParam(":role",$role);
$stmt-bindParam(":username",$username);
$stmt->execute();
?>