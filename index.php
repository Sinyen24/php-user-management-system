<!DOCTYPE html>
<html>
<head>
    <title>User List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<h1>User List</h1>

<table>

    <tr>
        <th>Username</th>
        <th>Email Address</th>
        <th>Gender</th>
    </tr>

    <?php

    // Open the CSV file for reading
    $file = fopen("users.csv", "r");

    // Loop through the CSV file
    while (($data = fgetcsv($file)) !== false) {

        $username = $data[0];
        $email = $data[1];
        $gender = $data[2];

        // Output the data in an HTML table row
        echo "<tr>
                <td>$username</td>
                <td>$email</td>
                <td>$gender</td>
              </tr>";
    }

    // Close the file
    fclose($file);

    ?>

</table>

<div class="button-container">

    <a href="add_user.php">
        <button>Add new user</button>
    </a>

    <a href="delete_user.php">
        <button>Delete a user</button>
    </a>

</div>

</body>
</html>