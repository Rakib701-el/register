<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>my sql</title>
</head>
<body>
    
  <form action="upload.php" method="POST" enctype="multipart/form-data">
        <label>Select File:</label>
        <input type="file" name="file" required><br><br>

        <label>Choose Table:</label>
        <select name="table_name">
            <option value="table_1">Table 1</option>
            <option value="table_2">Table 2</option>
        </select><br><br>

        <button type="submit" name="upload">Upload</button>
        <a href="create.php">create.php</a>
    </form>
<?php
    // 1. Database connection
    $host = "localhost";
    $user = "root";
    $pass = "";
    $dbname = "test_db";

    $conn = new mysqli($host, $user, $pass, $dbname);

    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    // 2. Reusable function to upload file and save to chosen table
    function uploadFile($file, $tableName, $conn) {
        // Folder to store files
        $targetDir = "uploads/";

        // Create folder if not exists
        if (!is_dir($targetDir)) {
            mkdir($targetDir);
        }

        $fileName = basename($file["name"]);
        $targetFilePath = $targetDir . $fileName;

        // Move file to server folder
        if (move_uploaded_file($file["tmp_name"], $targetFilePath)) {
            // Insert into DB
            $stmt = $conn->prepare("INSERT INTO $tableName (file_name) VALUES (?)");
            $stmt->bind_param("s", $fileName);

            if ($stmt->execute()) {
                return "File uploaded and saved to $tableName successfully.";
            } else {
                return "Database error: " . $conn->error;
            }
        } else {
            return "Failed to upload file.";
        }
    }

    // 3. Handle upload
    if (isset($_POST['upload'])) {
        $tableName = $_POST['table_name'];
        $file = $_FILES['file'];

        echo uploadFile($file, $tableName, $conn);
    }

    $conn->close();
?>


</body>
</html>