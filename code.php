<?php

include "connection.php"; 

// if($con){
//     echo "db connected";
// }

if(isset($_POST['register'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $city = $_POST['city'];
    $age = $_POST['age'];
    $gender = $_POST['gender'];

    // echo $gender;

  $insert = mysqli_query($con, "INSERT INTO register(Name,Email, Password, City, Age, Gender)VALUES
    ('$name', '$email', '$pass', '$city', $age, '$gender')");

    if($insert){
        
        echo "<script>
        alert('data inserted successfully');
        location.assign('register.php')
        </script>";
    }

}

// update data 

if(isset($_POST['update'])){

    $id = $_POST['id'];
    $name = $_POST['name'];
    $email = $_POST['email'];
    $pass = $_POST['pass'];
    $city = $_POST['city'];
    $age = $_POST['age'];

    $update =  mysqli_query($con, " UPDATE register SET Name = '$name', Email = '$email', Password = '$pass', City = '$city', Age = '$age' WHERE id = '$id' "); 

    if($update){

        echo "<script>
        alert('data updated successfully');
        location.assign('fetch.php')
        </script>";
    }
}


// delete data 

    if(isset($_POST['delete'])){

        $id = $_POST['id'];

        $delete = mysqli_query($con, "DELETE FROM register WHERE id = '$id' ");

        if($delete){
             echo "<script>
        alert('data deleted successfully');
        location.assign('fetch.php')
        </script>";
        }
    }


?>