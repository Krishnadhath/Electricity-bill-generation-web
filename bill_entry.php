    <?php
    include("connection.php");
    if($_SERVER["REQUEST_METHOD"] == "GET"){
    $number = $_GET["consumer_no"] ?? ""; // Null caolescing opertaor
    $units = intval($_GET["units"] ?? 0);
    $bill = $units * 1000;

    $query = "insert into bill_entry(consumer_no, units, bill)
                VALUES('$number', '$units', '$bill')";

    if(mysqli_query($conn, $query)){
        echo "<p style='color:green;'>Record inserted successfully!</p>";
    }
    else{
        echo "<p style = 'color : red'>ERROR : </p>". mysqli_error($conn);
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
        <form>
            <table>
                <tr>
                    <td>Consumer number : </td>
                    <td><input type = "number" name = "consumer_no"></td>
                </tr>

                <tr>
                    <td>Units : </td>
                    <td><input type = "number" name = "units"></td>
                </tr>

                <tr>
                    <td colspan = "2" align = "center"><input type = "submit"></td>
                </tr>
            </table>
        </form>
    </body>
    </html>