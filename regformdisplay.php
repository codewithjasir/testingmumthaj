<?php

$conn = mysqli_connect("localhost", "root", "", "studentdb");

if(!$conn){
    die("Connection Failed");
}

if(isset($_POST['submit'])){

    $name = $_POST['name'];
    $email = $_POST['email'];
    $course = $_POST['course'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    $sql = "INSERT INTO students(name,email,course,phone,address)
        values ('$name','$email','$course','$phone','$address')";

    if(mysqli_query($conn, $sql)) {

        echo "Students Registered Successfully";

    } else{

        echo"Data not Inserted";
    }
}
?>