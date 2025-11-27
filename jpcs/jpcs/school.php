<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>School</title>
    <style>

body {
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 20px;
    background: #f3f9f4;
    color: #333;
}


h1, h2, p {
    text-align: center;
    color: #2e4a3b;
}


table {
    width: 90%;
    margin: 20px auto;
    border-collapse: collapse;
    background: #ffffff;
    border-radius: 6px;
    overflow: hidden;
    box-shadow: 0 2px 6px rgba(0,0,0,0.05);
}

th, td {
    padding: 12px 15px;
    text-align: left;
}

th {
    background: #4caf50;
    color: #fff;
    font-weight: bold;
}

tr:nth-child(even) {
    background: #f5f5f5;
}

tr:hover {
    background: #e3f4e8;
}

.message {
    width: 60%;
    margin: 15px auto;
    padding: 10px;
    border-radius: 5px;
    font-weight: 500;
}

.success {
    background: #e7f7ea;
    border-left: 4px solid #4caf50;
    color: #256b37;
}

.error {
    background: #fde6e6;
    border-left: 4px solid #e74c3c;
    color: #a63a3a;
}


.btn {
    padding: 7px 12px;
    border: none;
    cursor: pointer;
    border-radius: 4px;
    font-size: 14px;
    margin: 2px;
    transition: 0.2s;
}

.btn-delete {
    background: #e74c3c;
    color: white;
}

.btn-delete:hover {
    background: #c0392b;
}

.btn-edit {
    background: #f1a02f;
    color: white;
}

.btn-edit:hover {
    background: #d98a1f;
}


.search-box {
    text-align: center;
    margin: 20px;
}

input[type="text"],
input[type="email"],
input[type="date"] {
    width: 260px;
    padding: 8px;
    border-radius: 4px;
    border: 1px solid #bbbbbb;
}

input[type="submit"] {
    padding: 8px 14px;
    background: #4caf50;
    color: white;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

input[type="submit"]:hover {
    background: #3d8b41;
}
</style>

</head>
<body>
    <h1>School</h1>
    
    <?php
    if (isset($_SESSION['message'])) {
        echo "<div class='message success'>" . $_SESSION['message'] . "</div>";
        unset($_SESSION['message']);
    }
    if (isset($_SESSION['error'])) {
        echo "<div class='message error'>" . $_SESSION['error'] . "</div>";
        unset($_SESSION['error']);
    }
    ?>

    <h2 style="text-align: center;">Add New School</h2>
    <form action="process.php" method="post">
        <table border="1">
            <tr>
                <td><strong>Code:</strong></td>
                <td><input type="text" name="code" placeholder="Enter school code" required></td>
            </tr>
            <tr>
                <td><strong>Description:</strong></td>
                <td><input type="text" name="description" placeholder="Enter school name" required></td>
            </tr>
            <tr>
                <td><strong>Address:</strong></td>
                <td><input type="text" name="address" placeholder="Enter address" required></td>
            </tr>
            <tr>
                <td></td>
                <td>
                    <input class="btn" onclick="return confirm('Are you sure you want to add this school?')" 
                           type="submit" name="submit" value="Add School" />
                </td>
            </tr>
        </table>
    </form>

    <div class="search-box">
        <h2>Search Schools</h2>
        <form method="post" action="">
            <input type="text" name="search" placeholder="Search by code, name, or address" 
                   value="<?php echo isset($_POST['search']) ? htmlspecialchars($_POST['search']) : ''; ?>">
            <input type="submit" name="submit_search" value="Search">
            <input type="submit" name="clear_search" value="Clear">
        </form>
    </div>

    <h2 style="text-align: center;">List of Schools</h2>
    <?php
    include_once 'connect.php';

    if (isset($_POST['submit_search']) && !empty($_POST['search'])) {
        $search = $conn->real_escape_string($_POST['search']);
        $sql = "SELECT * FROM school
                WHERE code LIKE '%$search%'
                OR description LIKE '%$search%'
                OR address LIKE '%$search%'
                ORDER BY code ASC";
    } else {
        $sql = "SELECT * FROM school ORDER BY code ASC";
    }

    $res = $conn->query($sql);
    if ($res->num_rows > 0) {
        echo "<table border='1'>
        <tr>
            <th>ID</th>
            <th>Code</th>
            <th>Description</th>
            <th>Address</th>
            <th>Actions</th>
        </tr>";
        
        while ($row = $res->fetch_object()) {
            echo "<tr>
            <td>" . $row->id . "</td>
            <td>" . htmlspecialchars($row->code) . "</td>
            <td>" . htmlspecialchars($row->description) . "</td>
            <td>" . htmlspecialchars($row->address) . "</td>
            <td>
                <form method='post' action='update_school.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row->id . "' />
                    <input type='submit' class='btn btn-edit' value='Edit' />
                </form>
                
                <form method='post' action='process.php' style='display:inline;'>
                    <input type='hidden' name='id' value='" . $row->id . "' />
                    <input type='submit' style='background: #f44336' class='btn btn-delete' name='submit_delete_school' value='Delete' 
                        onclick='return confirm(\"Are you sure you want to delete " . htmlspecialchars($row->description) . "?\")' />
                </form>
            </td>
            </tr>";
        }
        echo "</table>";
    } else {
        echo "<p>No schools found.</p>";
    }  
    $conn->close();
    ?>
</body>
</html>