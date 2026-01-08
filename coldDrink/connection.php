<?php
$fullName = $_POST['fullName'];
$phoneNo = $_POST['phoneNo'];
$adharNo = $_POST['adharNo'];
$gmail = $_POST['gmail'];
$password = password_hash($_POST['password'],PASSWORD_DEFAULT);

//database connection
$conn = new mysqli('localhost', 'root', '', 'signUp');
if($conn->connect_error){
    
    die('Connection Failed  : '.$conn->connect_error);
}else{
    $stmt = $conn->prepare("INSERT INTO registration (fullName, phoneNo, adharNo, gmail, password) 
    VALUES (?, ?, ?, ?, ?)");
    header("location: login&signup.php"); // for redirect to another page
    $stmt->bind_param("sssss", $fullName, $phoneNo, $adharNo, $gmail, $password);
    $stmt->execute();
    
    $stmt->close();
    $conn->close();
}
?>
