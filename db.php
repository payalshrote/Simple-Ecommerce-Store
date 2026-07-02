<?php

$conn = mysqli_connect(
"localhost",
"root",
"Pranay@2004",
"ecommerce"
);

if(!$conn){
die("Connection Failed: " . mysqli_connect_error());
}

echo "Database Connected Successfully";

?>