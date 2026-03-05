<?php 
session_start();

if(isset($_SESSION['success'])){
    echo "<script>alert('{$_SESSION['success']}');</script>";
    unset($_SESSION['success']);
}

include 'database.php';
$db = new Database();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $username = $_POST['username'];
    $matkhau = md5($_POST['matkhau']);

    $sql ="select * from user where username =? and matkhau=?";
    $result = $db->query($sql,[$username,$matkhau])->fetch_assoc();

    if($result){
        $_SESSION['success'] ="DN TC";
        $_SESSION['user'] =$result['tendaydu'];
        $_SESSION['role'] =$result['quyen'];

        header("location: index.php");
        exit();
    }
}
?>
<html>
    <head>
        <meta charset ="UTF-8">
        <title>login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">


</head>
    <form method ="POST">
         <h1>Dang nhap</h1>
    Username <input type ="text" name ="username" class ="form-control" required>
    Mat khau <input type ="password" name ="matkhau" class ="form-control" required>
    <button type ="submit" class ="btn btn-success">Dang nhap</button>
    <a href ="get.php">Quen mat khau </a>
    <form>
</html>