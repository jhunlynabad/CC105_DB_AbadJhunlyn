<?php 
include 'database/connection.php';

// insert users
if (isset($_POST['submit'])){
    $message = $_POST['message'];

    
    $insert_user = $conn->prepare("INSERT INTO `tbl_message`(message) VALUES(?)");
    $insert_user->execute([$message]);
    echo "<script>window.alert ('Message successfully')</script>";
};

// display 
$get_message = "SELECT * FROM `tbl_message`";
$get_stmt = $conn->query($get_message);
$messages = $get_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>aboutpage</h1>
    <br><a href="index.php">Index</a><br>
    <br><a href="identity.php">Identity</a><br>
    <form action="" method="POST">
        <label for="">message</label><br>
        <input type="text" name="message"><br>
        <input type="submit" name="submit" value="insert">
    </form>
    <h1>Message</h1>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Message</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($messages as $message) : ?>
            <tr>
            <td><?php echo $message['id'] ?></td>
            <td><?php echo $message['message'] ?></td>

            </tr>
            <?php endforeach ?>
        </tbody>
    </table>
</body>
</html>