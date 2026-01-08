<?php
$fullName = $_POST['fullName'];
$password = $_POST['password'];

// Database connection
$conn = new mysqli('localhost', 'root', '', 'signUp');
if($conn->connect_error){
    die('Connection Failed : '.$conn->connect_error);
} else {
    // Prepare and execute statement to select user by fullName
    $stmt = $conn->prepare("SELECT password FROM registration WHERE fullName = ?");
$stmt->bind_param("s", $fullName);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows == 1) {
    $stmt->bind_result($hashedPassword);
    $stmt->fetch();
    if (password_verify($password, $hashedPassword)) {
        // Password correct, proceed to login
        header("Location: Project_Beer.php");
        exit();
    } else {
        echo "Invalid password.";
    }
} else {
    echo "User not found.";
}

}

    $stmt->close();
    $conn->close();

?>

