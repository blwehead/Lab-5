
<?php 
    require_once "./db/conn.php";     	
?>


<?php 
require_once "./db/conn.php";     	
?>

<?php
require_once "./db/conn.php";

$email = $_POST['email'];
$password = $_POST['password'];

echo $password;

$email = mysqli_real_escape_string($conn, $email);

// SQL query to get stored (hashed) password
$sql = "SELECT password FROM client_info WHERE email = '$email'";

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $dbpassword = $row['password'];
    // Verify password
    echo "check point...";
    echo $dbpassword;
    if ($password == $dbpassword) {
        echo "good password";
        header("Location: labsolutions.php");
    } else {
        echo "bad password";
    }
} else {
    echo "User not found";
}
/*
if ($result && mysqli_num_rows($result) > 0) {
    $row = mysqli_fetch_assoc($result);
    $dbpassword = $row['password'];
    // Verify password
    if (password_verify($password, $dbpassword)) {
        echo "good password";
    } else {
        echo "bad password";
    }
} else {
    echo "User not found";
}
    */
?>