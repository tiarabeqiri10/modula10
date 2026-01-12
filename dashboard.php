<?php
include_once('config.php');
$sql="SELECT * FROM user";
$getUSer=$conn->prepare($sql);
$getUser->execute();
$users=$getUser->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <style>
        table,td,th{
            border:1px solid black;
        }
    </style>
</head>
<body>
    <a href="addUser.php">Add</a>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Username</th>
                <th>Email</th>
                <th>Password</th>
            </tr>
        </thead>
        <tbody>
            <?php
                foreach($users as $users){
            ?>
            <tr>
                <td><?=$user['id'];?></td>
                <td><?=$user['name'];?></td>
                <td><?=$user['username'];?></td>
                <td><?=$user['email'];?></td>
                <td><?=$user['password'];?></td>
            </tr>
            <?php
                }
            ?>
        </tbody>
    </table>
</body>
</html>