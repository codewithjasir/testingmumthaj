<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>STUDENT REGISTERATION FORM</title>
</head>
<body>

    <h2>Student Registeration Form</h2>

    <form action="display.php" method="post">

    <label>Student Name : </label>
    <input type="text" name="name">
        <br><br>

    <label>Gender : </label>
    <input type="radio" name="gender" value="Male">Male
     <input type="radio" name="gender" value="Female">Female
        <br><br>
        
    <label>Email : </label>
    <input type="email" name="email">
        <br><br>

    <label>Course :</label>
    <input type="text" name="course">
        <br><br>

    <label>Phone :</label>
    <input type="number" name="phone">
        <br><br>

    <label>Address :</label>
    <textarea name="address"></textarea>
    <br><br>
    <button type="submit" name="submit">Register</button>
    </form>