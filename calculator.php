<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CALCULATOR MAKING</title>
</head>
<body>
    <center>
    <h2>Simple Calculator</h2>
    
    <form method="post">
        <input type="number" name="num1" placeholder="Enter First Numbber" required>
        <br><br>

        <input type="number" name="num2" placeholder="Enter Second Number" required>
        <br><br>

        <select name="operator" >
            <option value="add">Add</option>
            <option value="sub">Subtract</option>
            <option value="mul">Multiply</option>
            <option value="div">Divide</option>
            
        </select>
        <br><br>
        <button type="submit" name="calculate">Calculate</button>


    </form>
    
    
    <?php

    if(isset($_POST['calculate']))  {
        $num1 = $_POST['num1'];
        $num2 = $_POST['num2'];
        $operator = $_POST['operator'];

        if($operator == "add")  {
            $result = $num1 + $num2;
        } elseif($operator == "sub") {
            $result = $num1 - $num2;
        } elseif($operator == "mul") {
            $result = $num1 * $num2;
        } elseif($operator == "div") {
            if($num2 == 0) {
                $result = "Cannot divide by zero";
            } else {
                $result = $num1 / $num2;
            }
        }

        echo "<h3> Result : $result </h3>";

        }
        ?>

    </center>
</body>
</html>