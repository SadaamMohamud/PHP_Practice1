<?php

// Connect to the database
require 'config.php';

// Get all students from the database
$sql = "SELECT ID, FULLNAME, phone FROM Students ORDER BY ID";

// Execute the query
$result = $conn->query($sql);

// Put all students in $result['data']
$result = ["data" => $result->fetch_all(MYSQLI_ASSOC)];

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Students Table</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <p>Total students: <?php echo count($result['data']); ?></p>

    <table>

        <tr>
            <th>
                Student ID
            </th>

            <th>
                Full Name
            </th>

            <th>
                Phone
            </th>
        </tr>

        <?php foreach ($result['data'] as $row) { ?>

            <tr>

                <td>
                    <?php echo $row['ID']; ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['FULLNAME']); ?>
                </td>

                <td>
                    <?php echo htmlspecialchars($row['phone'] ?? ''); ?>
                </td>

            </tr>

        <?php } ?>

    </table>

</body>
</html>