<?php 
include 'database/connection.php';

// insert users
if (isset($_POST['submit'])){
    $lastname = $_POST['lastname'];
    $firstname = $_POST['firstname'];
    $middlename = $_POST['middlename'];
    $email = $_POST['email'];
    
    $insert_user = $conn->prepare("INSERT INTO `tbl_users`(lastname, firstname, middlename, email) VALUES(?,?,?,?)");
    $insert_user->execute([$lastname, $firstname, $middlename, $email]);
    echo "<script>window.alert ('User registered successfully')</script>";
}

// display 
$get_users = "SELECT * FROM `tbl_users`";
$get_stmt = $conn->query($get_users);
$users = $get_stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Form</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            animation: fadeIn 2s ease-in;
        }

        .container {
            width: 90%;
            max-width: 500px; 
            background-color: #fff;
            padding: 10px; 
            border-radius: 8px;
            box-shadow: 0 0 8px rgba(0,0,0,0.1);
            animation: slideIn 0.5s ease-out;
        }

        h1 {
            color: #333;
            text-align: center;
            font-size: 1.3em; 
        }

        form {
            margin-bottom: 10px; 
        }

        label {
            display: block;
            margin: 4px 0 2px; 
            font-size: 0.85em; 
        }

        input[type="text"] {
            width: calc(100% - 14px); 
            padding: 4px; 
            margin: 2px 0 10px; 
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 0.85em; 
        }

        input[type="submit"] {
            background: #5cb85c;
            color: #fff;
            border: none;
            padding: 6px 14px; 
            border-radius: 4px;
            cursor: pointer;
            font-size: 0.85em; 
            transition: background 0.3s ease;
        }

        input[type="submit"]:hover {
            background: #4cae4c;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px; 
        }

        table, th, td {
            border: 1px solid #ddd;
            transition: background 0.3s ease;
        }

        th, td {
            padding: 6px; 
            text-align: left;
            font-size: 0.85em;
        }

        th {
            background: #f2f2f2;
        }

        tbody tr:hover {
            background: #f9f9f9;
        }

        .nav-links {
            text-align: center;
            margin-bottom: 10px;
        }

        .nav-links a {
            margin: 0 8px;
            text-decoration: none;
            color: #007bff;
            font-size: 0.85em;
            transition: color 0.3s ease;
        }

        .nav-links a:hover {
            text-decoration: underline;
            color: #0056b3;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        @keyframes slideIn {
            from { transform: translateY(-20px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav-links">
        </div>
        <h1>Registration Page</h1>
        <form action="" method="POST">
            <label for="lastname">Lastname</label>
            <input type="text" name="lastname" id="lastname" required>
            <label for="firstname">Firstname</label>
            <input type="text" name="firstname" id="firstname" required>
            <label for="middlename">Middlename</label>
            <input type="text" name="middlename" id="middlename" required>
            <label for="email">Email</label>
            <input type="text" name="email" id="email" required>
            <input type="submit" name="submit" value="Register">
        </form>

        <h1>Users</h1>
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Lastname</th>
                    <th>Firstname</th>
                    <th>Middlename</th>
                    <th>Email</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user) : ?>
                <tr>
                    <td><?php echo htmlspecialchars($user['id']) ?></td>
                    <td><?php echo htmlspecialchars($user['lastname']) ?></td>
                    <td><?php echo htmlspecialchars($user['firstname']) ?></td>
                    <td><?php echo htmlspecialchars($user['middlename']) ?></td>
                    <td><?php echo htmlspecialchars($user['email']) ?></td>
                </tr>
                <?php endforeach ?>
            </tbody>
        </table>
    </div>
</body>
</html>
