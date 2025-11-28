<?php
include("connection.php");

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $number = $_POST["consumer_no"];
    $name = $_POST["consumer_name"];
    $address = $_POST["consumer_address"];
    $phone = $_POST["phone_no"];
    
    if(empty($number) || empty($name) || empty($address) || empty($phone)){
        echo '<p style = "color : red">All fields are required!<p>';
    }

    else{
        $query = "Insert into consumer_reg(consumer_no, name, address, phone_no)
                    VALUES('$number', '$name', '$address', '$phone')";

        if(mysqli_query($conn, $query)){
            echo "<p style='color:green;'>Record inserted successfully!</p>";
        }
        else{
            echo "<p style = 'color : red'>ERROR : </p>". mysqli_error($conn);
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h3>Consumer registration page</h3>
    <form method = "POST">
        <table border = "1">
            <tr>
                <td>Number : </td>
                <td><input type = "number" name = "consumer_no"></td>
            </tr>
            
            <tr>
                <td>Name : </td>
                <td><input type = "text" name = "consumer_name"></td>
            </tr>

            <tr>
                <td>Address : </td>
                <td><textarea name = "consumer_address"></textarea></td>
            </tr>

            <tr>
                <td>Phone : </td>
                <td><input type = "text" name = "phone_no"></td>
            </tr>

            <tr>
                <td colspan = "2" align = "center"><input type = "submit" value = "Register"></td>
            </tr>

        </table>
    </form>
</body>
</html>