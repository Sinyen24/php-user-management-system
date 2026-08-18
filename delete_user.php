<!DOCTYPE html>
<html>
<head>
    <title>Delete User</title>
    <link rel="stylesheet" href="form.css">
</head>

<body>

<h1>Delete User</h1>

<form method="post" action="delete_user.php">

    <label for="username">Username:</label>
    <input type="text" name="username" id="username" required>

    <input type="submit" name="submit" value="Delete User">

</form>

<p><a href="index.php">Back to home</a></p>

<?php

if (isset($_POST['submit'])) {

    $usernameToDelete = $_POST['username'];

    // Open original CSV file
    $file = fopen("users.csv", "r");

    // Create temporary file
    $temp = fopen("temp.csv", "w");

    // Read each user
    while (($data = fgetcsv($file)) !== false) {

        $username = $data[0];

        // Keep user if username does NOT match
        if ($username != $usernameToDelete) {
            fputcsv($temp, $data);
        }
    }

    fclose($file);
    fclose($temp);

    // Delete old users.csv
    unlink("users.csv");

    // Rename temp.csv to users.csv
    rename("temp.csv", "users.csv");

    // Go back to index page
    header("Location: index.php");
    exit;
}

?>

</body>
</html>