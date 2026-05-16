<?php

     if(isset($_POST['submit'])){

     $name = $_POST['name'];
     $gender = $_POST['gender'];
     $email = $_POST['email'];
     $course = $_POST['course'];
     $phone = $_POST['phone'];
     $address = $_POST['address'];

    /*if(empty($name)){
    echo "Name is required <br>";
    }

     if(empty($gender)){
    echo "Gender is required <br>";
    }

     if(empty($email)){
    echo "Email is required <br>";
    }

     if(empty($course)){
    echo "Course is required <br>";
    }

     if(empty($phone)){
    echo "Phone is required <br>";
    }

     if(empty($address)){
    echo "Address is required <br>";
    }*/
    
    if(empty($name) || empty($gender) || empty($email) || empty($course) || empty($phone) || empty($address)) {
        echo "All Fields Are Required";
    }

    else{
     echo "<h3>Student Details</h3>";

     echo "Name : " . $name;
     echo "<br><br>";

     echo "Gender : " . $gender;
     echo "<br><br>";

     echo "Email : " . $email;
     echo "<br><br>";

     echo "Course : " . $course;
     echo "<br><br>";

     echo "Phone : " . $phone;
     echo "<br><br>";

     echo "Address : " . $address;
     
    }
    }
     ?>