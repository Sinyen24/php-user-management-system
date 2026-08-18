<!DOCTYPE html>
<html>
<head>
    <title>Add User</title>
    <link rel="stylesheet" href="form.css">
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>Add User</h1>

<form method="post" action="add_user.php">

    <label for="username">Username:</label>
    <input type="text" name="username" id="username" required><br>

    <label for="email">Email Address:</label>
    <input type="email" name="email" id="email" required><br>

    <label for="gender">Gender:</label>
    <select name="gender" id="gender" required>
        <option value="Male">Male</option>
        <option value="Female">Female</option>
		<option value="Other">Other</option>
    </select><br>

    <input type="submit" name="submit" value="Add User">

</form>

<p><a href="index.php">Back to home</a></p>

<?php

// Check if the form has been submitted
if (isset($_POST['submit'])) {

    // Get the input from the form
    $username = $_POST['username'];
    $email = $_POST['email'];
    $gender = $_POST['gender'];

    // Open the CSV file for writing in append mode
    if (($handle = fopen("users.csv", "a")) !== false) {

        // Write the data to the file
        $data = [$username, $email, $gender];

        fputcsv($handle, $data);

        fclose($handle);

        // Redirect to the user list page
        header("Location: index.php");
        exit;
    }
}

?>

</body>
</html>