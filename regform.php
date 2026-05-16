<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Form</title>
</head>
<body>
    <h2>Student Registeration Form</h2>

    <form action="regformdisplay.php" method="post">

    <input type="text" name="name" placeholder="Enter Name" required>
    <br><br>

    <input type="email" name="email" placeholder="Enter Email" required>
    <br><br>

    <input type="text" name="course" placeholder="Enter Course" required>
    <br><br>

    <input type="number" name="phone" placeholder="Enter Phone" required>
    <br><br>

    <textarea name="address" placeholder="Enter Address"> </textarea>
    <br><br>

    <button type="submit" name="submit">Register</button>


    </form>
</body>
</html>