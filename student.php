<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT REGISTERATION FORM</title>
</head>
<body>

    <h2>Student Registeration Form</h2>

    <form method="post">

    <label>Student Name : </label>
    <input type="text" name="name" placeholder="Enter Student Name" required>
        <br><br>

    <label>Email : </label>
    <input type="email" name="email" placeholder="Enter Email" required>
        <br><br>

    <label>Course :</label>
    <input type="text" name="course" placeholder="Enter Course" required>
        <br><br>

    <label>Phone :</label>
    <input type="number" name="phone" placeholder="Enter Phone Number" required>
        <br><br>
    <button type="submit" name="submit">Register</button>
    </form>

    <?php

     if(isset($_POST['submit'])){

     $name = $_POST['name'];
     $email = $_POST['email'];
     $course = $_POST['course'];
     $phone = $_POST['phone'];

     echo "<h3>Student Details</h3>";

     echo "Name : " . $name;
     echo "<br>";

     echo "Email : " . $email;
     echo "<br>";

     echo "Course : " . $course;
     echo "<br>";

     echo "Phone : " . $phone;
     

     }

     ?>
</body>
</html>