<?php
session_start();
include 'connect.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$email = $_SESSION['email'];
$query = mysqli_query($conn, "SELECT * FROM user WHERE email='$email'");
$user = mysqli_fetch_assoc($query);

// Handle profile update
if (isset($_POST['update'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];

    $sql = "UPDATE user SET firstname='$fname', lastname='$lname'";

    // Update password if entered
    if (!empty($_POST['password'])) {
        $pass = md5($_POST['password']);
        $sql .= ", password='$pass'";
    }

    // Update image if uploaded
    if (!empty($_FILES['image']['name'])) {
        $imageName = time() . '_' . $_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'], "uploads/$imageName");
        $sql .= ", image='$imageName'";
    }

    $sql .= " WHERE email='$email'";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['msg'] = "Profile Updated Successfully!";
        header("Location: homepage.php");
        exit();
    } else {
        $_SESSION['msg'] = "Error updating profile: " . $conn->error;
        header("Location: homepage.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Homepage</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            text-align: center;
            padding: 50px;
            background: #f0f2f5;
        }
        .profile-container {
            display: inline-block;
            text-align: center;
        }
        .profile-img {
            width: 120px;
            height: 120px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid #555;
        }
        button#editProfileBtn {
            margin-top: 10px;
            padding: 8px 15px;
            font-size: 16px;
            cursor: pointer;
            background-color: #5c6bc0;
            color: white;
            border: none;
            border-radius: 5px;
        }
        /* Modal Styles */
        .modal {
            display: none;
            position: fixed;
            z-index: 999;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            overflow: auto;
            background-color: rgba(0,0,0,0.5);
        }
        .modal-content {
            background: #fff;
            margin: 10% auto;
            padding: 20px;
            border-radius: 10px;
            width: 400px;
            position: relative;
        }
        .close {
            position: absolute;
            right: 10px;
            top: 10px;
            font-size: 24px;
            font-weight: bold;
            cursor: pointer;
        }
        input[type=text], input[type=password], input[type=file] {
            width: 100%;
            padding: 8px;
            margin: 8px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }
        input[type=submit] {
            width: 100%;
            padding: 10px;
            background: #5c6bc0;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 16px;
        }
        input[type=submit]:hover {
            background: #3f51b5;
        }
    </style>
</head>
<body>

<div class="profile-container">
    <?php
    $imgPath = !empty($user['image']) ? 'uploads/'.$user['image'] : 'https://via.placeholder.com/120';
    ?>
    <img src="<?php echo $imgPath; ?>" class="profile-img" alt="Profile Image">
    <h1>Hello <?php echo $user['firstname'].' '.$user['lastname']; ?> :)</h1>
    <button id="editProfileBtn">Edit Profile</button>
    <br><br>
    <a href="logout.php">Logout</a>
</div>

<!-- Modal -->
<div id="profileModal" class="modal">
    <div class="modal-content">
        <span class="close">&times;</span>
        <h2>Update Profile</h2>
        <form method="POST" enctype="multipart/form-data">
            <input type="text" name="fname" value="<?php echo $user['firstname']; ?>" placeholder="First Name" required>
            <input type="text" name="lname" value="<?php echo $user['lastname']; ?>" placeholder="Last Name" required>
            <input type="password" name="password" placeholder="New Password (optional)">
            <input type="file" name="image">
            <input type="submit" name="update" value="Update Profile">
        </form>
    </div>
</div>

<!-- jQuery + Toastr -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>

<script>
    // Show Toastr message
    <?php
    if(isset($_SESSION['msg'])){
        echo "toastr.success('".$_SESSION['msg']."');";
        unset($_SESSION['msg']);
    }
    ?>

    // Modal JS
    var modal = document.getElementById("profileModal");
    var btn = document.getElementById("editProfileBtn");
    var span = document.getElementsByClassName("close")[0];

    btn.onclick = function() {
        modal.style.display = "block";
    }
    span.onclick = function() {
        modal.style.display = "none";
    }
    window.onclick = function(event) {
        if(event.target == modal) {
            modal.style.display = "none";
        }
    }
</script>

</body>
</html>
