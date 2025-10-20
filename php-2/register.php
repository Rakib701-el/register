<?php
include 'connect.php';
session_start();

// SIGN UP
if(isset($_POST['signup'])){
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    // Check existing email
    $check = "SELECT * FROM user WHERE email='$email'";
    $result = $conn->query($check);

    if($result->num_rows > 0){
        $_SESSION['msg'] = "Email Already Exists!";
        header("Location: index.php");
        exit();
    }

    // Handle image upload
    $imageName = null;
    if(!empty($_FILES['image']['name'])){
        $imageName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$imageName");
    }

    // Insert user
    $sql = "INSERT INTO user (firstname, lastname, email, password, image)
            VALUES ('$fname', '$lname', '$email', '$password', '$imageName')";

    if($conn->query($sql) === TRUE){
        $_SESSION['msg'] = "Registration Successful! Please Sign In.";
        header("Location: index.php");
        exit();
    } else {
        $_SESSION['msg'] = "Error: ".$conn->error;
        header("Location: index.php");
        exit();
    }
}

// SIGN IN
if(isset($_POST['signin'])){
    $email = $_POST['email'];
    $password = md5($_POST['password']);

    $sql = "SELECT * FROM user WHERE email='$email' AND password='$password'";
    $result = $conn->query($sql);

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
        $_SESSION['email'] = $row['email'];
        header("Location: homepage.php");
        exit();
    } else {
        $_SESSION['msg'] = "Incorrect Email or Password!";
        header("Location: index.php");
        exit();
    }
}
?>
