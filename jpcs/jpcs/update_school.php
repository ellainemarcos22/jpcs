<?php
session_start();
include_once 'connect.php';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $sql = "SELECT * FROM school WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $school = $result->fetch_object();
    } else {
        $_SESSION['error'] = "School not found!";
        header("Location: school.php");
        exit();
    }
} else {
    header("Location: school.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update School</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background: #81ffabff;
        }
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
            background-color: #4CAF50;
            color: white;
        }
        h1 {
            text-align: center;
        }
        input[type="text"] {
            width: 95%;
            padding: 8px;
        }
        .btn {
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
        }
        .btn-update {
            background-color: #4CAF50;
            color: white;
            border: none;
        }
        .btn-cancel {
            background-color: #f44336;
            color: white;
            border: none;
        }
        .button-container {
            text-align: center;
        }
    </style>
</head>
<body>
    <h1>Update School Info</h1>
    
    <form action="process.php" method="post">
        <input type="hidden" name="id" value="<?php echo $school->id; ?>">
        
        <table border="1">
            <tr>
                <th colspan="2">Edit School Details</th>
            </tr>
            <tr>
                <td><strong>Code</strong></td>
                <td>
                    <input type="text" name="code" 
                           value="<?php echo htmlspecialchars($school->code); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Description</strong></td>
                <td>
                    <input type="text" name="description" 
                           value="<?php echo htmlspecialchars($school->description); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Address</strong></td>
                <td>
                    <input type="text" name="address" 
                           value="<?php echo htmlspecialchars($school->address); ?>" 
                           required>
                </td>
            </tr>
        </table>
        
        <div class="button-container">
            <input class="btn btn-update" type="submit" name="submit_update_school" value="Update School" 
                   onclick="return confirm('Are you sure you want to update this school?')">
            <button class="btn btn-cancel" type="button" 
                    onclick="window.location.href='school.php'">Cancel</button>
        </div>
    </form>

</body>
</html>
<?php
$conn->close();
?>