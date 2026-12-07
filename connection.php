
<?php
$servername = "localhost";
$username = "root";
$password = "root";
$dbname = "lunches";

try{

$conn=new PDO("mysql:host=$servername; dbname=$dbname",$username,$password);
$conn->setattribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
echo(" Connected ok");
}
catch (PDOException $e)
{
echo(" connection failed " . $e->getMessage()." <br>");

}
?>