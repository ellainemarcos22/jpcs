<?php
session_start();

if (isset($_POST['submit'])) {
    include_once 'connect.php';

    $code = $conn->real_escape_string($_POST['code']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);

    $sql = "INSERT INTO school (code, description, address)
            VALUES ('$code', '$description', '$address')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School record added successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    
    $conn->close();
    header("Location: school.php");
    exit();
}

if (isset($_POST['submit_delete_school'])) {
    include_once 'connect.php';
    
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM school WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School record deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    $conn->close();
    header("Location: school.php");
    exit();
}

if (isset($_POST['submit_update_school'])) {
    include_once 'connect.php';

    $code = $conn->real_escape_string($_POST['code']);
    $description = $conn->real_escape_string($_POST['description']);
    $address = $conn->real_escape_string($_POST['address']);
    $id = (int)$_POST['id'];

    $sql = "UPDATE school SET
            code='$code',
            description='$description',
            address='$address'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "School record updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating record: " . $conn->error;
    }
    
    $conn->close();
    header("Location: school.php");
    exit();
}

if (isset($_POST['submit_student'])) {
    include_once 'connect.php';

    $name = $conn->real_escape_string($_POST['name']);
    $birthdate = $conn->real_escape_string($_POST['bday']);
    $email = $conn->real_escape_string($_POST['email']);
    $cpnumber = $conn->real_escape_string($_POST['cpnum']);

    $sql = "INSERT INTO studinfo (name, birthdate, email, cpnumber)
            VALUES ('$name', '$birthdate', '$email', '$cpnumber')";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Student record added successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }
    
    $conn->close();
    header("Location: studinfo.php");
    exit();
}

if (isset($_POST['submit_delete_student'])) {
    include_once 'connect.php';
    
    $id = (int)$_POST['id'];

    $sql = "DELETE FROM studinfo WHERE id = $id";
    
    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Student record deleted successfully!";
    } else {
        $_SESSION['error'] = "Error: " . $conn->error;
    }

    $conn->close();
    header("Location: studinfo.php");
    exit();
}

if (isset($_POST['submit_update_student'])) {
    include_once 'connect.php';

    $name = $conn->real_escape_string($_POST['name']);
    $birthdate = $conn->real_escape_string($_POST['bday']);
    $email = $conn->real_escape_string($_POST['email']);
    $cpnumber = $conn->real_escape_string($_POST['cpnum']);
    $id = (int)$_POST['id'];

    $sql = "UPDATE studinfo SET
            name='$name',
            birthdate='$birthdate',
            email='$email',
            cpnumber='$cpnumber'
            WHERE id=$id";

    if ($conn->query($sql) === TRUE) {
        $_SESSION['message'] = "Student record updated successfully!";
    } else {
        $_SESSION['error'] = "Error updating record: " . $conn->error;
    }  
    $conn->close();
    header("Location: studinfo.php");
    exit();
}
?>