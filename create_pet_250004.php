<?php
    //echo $_POST['pet_name_250004'] . "<br>";
    //echo $_POST['pet_type_250004'] . "<br>";
    //echo $_POST['pet_gender_250004'] . "<br>";
    //echo $_POST['pet_age_250004'] . "<br>";
    //echo $_POST['pet_owner_250004'] . "<br>";
    //echo $_POST['pet_address_250004'] . "<br>";
    //echo $_POST['pet_phone_250004'] . "<br>";

    if (isset($_POST)) {
        include 'connection_250004.php';

        $query = "INSERT INTO pets_250004 (pet_name_250004, pet_type_250004, pet_gender_250004, pet_age_250004, pet_owner_250004, pet_address_250004, pet_phone_250004) VALUES 
        ('$_POST[pet_name_250004]', '$_POST[pet_type_250004]', '$_POST[pet_gender_250004]', '$_POST[pet_age_250004]', '$_POST[pet_owner_250004]', '$_POST[pet_address_250004]', '$_POST[pet_phone_250004]')";

        $create = mysqli_query($db_connection, $query);

        if ($create) {
            echo "<script>alert('Pet added successfully.');</script>";
        } else {
            echo "<script>alert('Pet Add failed!');</script>";
        }
    }
?>

<!-- <p><a href="read_pet_250004.html">Back to Pet List</a></p> -->
<script>window.location.replace("read_pet_250004.php");</script>