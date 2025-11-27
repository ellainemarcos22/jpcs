<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Process</title>
    <style>
        table {
            border-collapse: collapse;
            margin: 20px auto;
            width: 50%;
        }
        th, td {
            border: 1px solid #333;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
    </style>
</head>
<body>
<?php
        $num1 = $_GET['n1'];
        $num2 = $_GET['n2'];
        $sum = $num1 + $num2;
        $dif = $num1 - $num2;
        $quo = $num1 / $num2;
        $pro = $num1 * $num2;
        $modul = $num1 % $num2;
        $expo = $num1 ** $num2;
    ?>

    <table border="1">
            <tr>
                <th>Operation</th>
                <th>Result</th>
            </tr>
        <tbody>
            <tr>
                <td>The sum of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $sum; ?></td>
            </tr>
            <tr>
                <td>The difference of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $dif; ?></td>
            </tr>
            <tr>
                <td>The quotient of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $quo; ?></td>
            </tr>
            <tr>
                <td>The product of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $pro; ?></td>
            </tr>
            <tr>
                <td>The Modulus of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $modul; ?></td>
            </tr>
            <tr>
                <td>The Exponent of <?php echo $num1; ?> and <?php echo $num2; ?></td>
                <td><?php echo $expo; ?></td>
            </tr>
        </tbody>
    </table>

    <p style="text-align: center;">
        <a href="index.php">Calculate Again</a>
    </p>
</body>
</html>