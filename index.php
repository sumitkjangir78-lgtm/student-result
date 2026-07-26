<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Result App</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">

<h1>Student Result Calculator</h1>

<form method="post">

<label>Student Name</label>
<input type="text" name="name" required>

<label>Roll Number</label>
<input type="text" name="roll" required>

<label>Maths</label>
<input type="number" name="maths" min="0" max="100" required>

<label>Science</label>
<input type="number" name="science" min="0" max="100" required>

<label>English</label>
<input type="number" name="english" min="0" max="100" required>

<input type="submit" value="Calculate Result">

</form>

<?php

if(isset($_POST['name']))
{
    $name=$_POST['name'];
    $roll=$_POST['roll'];
    $maths=$_POST['maths'];
    $science=$_POST['science'];
    $english=$_POST['english'];

    $total=$maths+$science+$english;
    $percentage=$total/3;

    if($percentage>=90)
        $grade="A+";
    elseif($percentage>=75)
        $grade="A";
    elseif($percentage>=60)
        $grade="B";
    elseif($percentage>=40)
        $grade="C";
    else
        $grade="Fail";

    echo "<h2>Result</h2>";

    echo "<table>";

    echo "<tr><th>Name</th><td>$name</td></tr>";

    echo "<tr><th>Roll Number</th><td>$roll</td></tr>";

    echo "<tr><th>Total</th><td>$total / 300</td></tr>";

    echo "<tr><th>Percentage</th><td>".number_format($percentage,2)."%</td></tr>";

    echo "<tr><th>Grade</th><td>$grade</td></tr>";

    echo "</table>";
}

?>

</div>

</body>
</html>
