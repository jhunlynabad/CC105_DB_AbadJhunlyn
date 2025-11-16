<?php 
include 'database/connection.php';

// insert users
if (isset($_POST['submit'])){
    $birthdate = $_POST['birthdate'];
    $age = $_POST['age'];
    $contact_number =$_POST['contact_number'];
    
    $insert_user = $conn->prepare("INSERT INTO `tbl_identity`(birthdate, age, contact_number) VALUES(?,?,?)");
    $insert_user->execute([$birthdate, $age, $contact_number]);
    echo "<script>window.alert ('User identity successfully')</script>";
};

// display 
$get_users = "SELECT * FROM `tbl_identity`";
$get_stmt = $conn->query($get_users);
$users = $get_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Identity</title>
</head>
<body>
    <h1>Identity</h1>
    <br><a href="about.php">Aboutpage</a><br>
    <br><a href="index.php">Index</a><br>
    <form action="" method="POST">
    <label for="">Birthdate</label><br>
    <input type="text" name="birthdate"><br>
    <label for="">Age</label><br>
        <input type="text" name="age"><br>
        <label for="">Contact Number</label><br>
        <input type="text" name="contact_number"><br>
        <input type="submit" name="submit" value="Register"><br>
    </form>

    <h1>Users</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Birthdate</th>
                <th>Age</th>
                <th>Contact Number</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($users as $user) : ?>
            <tr>
            <td><?php echo $user['id'] ?></td>
            <td><?php echo $user['birthdate'] ?></td>
            <td><?php echo $user['age'] ?></td>
            <td><?php echo $user['contact_number'] ?></td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>  
</body>
</html>