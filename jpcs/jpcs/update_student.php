<?php
session_start();
include_once 'connect.php';

if (isset($_POST['id'])) {
    $id = (int)$_POST['id'];
    $sql = "SELECT * FROM studinfo WHERE id = $id";
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $student = $result->fetch_object();
    } else {
        $_SESSION['error'] = "Student not found!";
        header("Location: studinfo.php");
        exit();
    }
} else {
    header("Location: studinfo.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Student</title>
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
        h1 {3

            text-align: center;
        }
        input[type="text"], input[type="date"], input[type="email"] {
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
    <h1>Update Student Info</h1>
    
    <form action="process.php" method="post">
        <input type="hidden" name="id" value="<?php echo $student->id; ?>">
        
        <table border="1">
            <tr>
                <th colspan="2">Edit Student Details</th>
            </tr>
            <tr>
                <td><strong>Name</strong></td>
                <td>
                    <input type="text" name="name" 
                           value="<?php echo htmlspecialchars($student->name); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Birthdate</strong></td>
                <td>
                    <input type="date" name="bday" 
                           value="<?php echo htmlspecialchars($student->birthdate); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>Email</strong></td>
                <td>
                    <input type="email" name="email" 
                           value="<?php echo htmlspecialchars($student->email); ?>" 
                           required>
                </td>
            </tr>
            <tr>
                <td><strong>CP Number</strong></td>
                <td>
                    <input type="text" name="cpnum" 
                           value="<?php echo htmlspecialchars($student->cpnumber); ?>" 
                           required>
                </td>
            </tr>
        </table>
        
        <div class="button-container">
            <input class="btn btn-update" type="submit" name="submit_update_student" value="Update Student" 
                   onclick="return confirm('Are you sure you want to update this student?')">
            <button class="btn btn-cancel" type="button" 
                    onclick="window.location.href='studinfo.php'">Cancel</button>
        </div>
    </form>

</body>
</html>
<?php
$conn->close();
?>