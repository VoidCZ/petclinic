<!DOCTYPE html>
<html lang="en">
<head>
    <title>Pet Clinic Raffa</title>
</head>
<body>
    <h1>Pet Clinic Raffa</h1>
    <h3>Pet List</h3>
    <p><a href="add_pet_250004.php">Add New Pet</a></p>
    <table border="1">
        <tr>
            <th>No</th>
            <th>Name</th>
            <th>Type</th>
            <th>Gender</th>
            <th>Age (month)</th>
            <th>Owner</th>
            <th>Address</th>
            <th>Phone</th>
            <th colspan="2">Action</th>
        </tr>
        <?php
            include "connection_250004.php";
            $query = "SELECT * FROM pets_250004"; 
            $pets = mysqli_query($db_connection, $query);

            $i=1;
            foreach ($pets as $data) :
        ?>
        <tr>
            <td><?php echo $i++ ?></td>
            <td><?php echo $data['pet_name_250004']; ?></td>
            <td><?php echo $data['pet_type_250004']; ?></td>
            <td><?php echo $data['pet_gender_250004']; ?></td>
            <td><?php echo $data['pet_age_250004']; ?></td>
            <td><?=$data['pet_owner_250004']; ?></td>
            <td><?=$data['pet_address_250004']; ?></td>
            <td><?=$data['pet_phone_250004']; ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
    <p><a href="index.php">back to HOME</a></p>
</body>
</html>