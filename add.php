<?php 
include 'database.php';
$db = new Database();
if($_SERVER['REQUEST_METHOD']=='POST'){
    $idnv = $_POST['idnv'];
    $loaibenh = $_POST['loaibenh'];
    $hotenbenhnhan = $_POST['hotenbenhnhan'];
    $ngaybd = $_POST['ngaybd'];
    $ngaykt = $_POST['ngaykt'];
    $anh = $_FILES['anh']['name'];

    $sql ="insert into dieutri(idnv,loaibenh,hotenbenhnhan,ngaybd,ngaykt,anh) values(?,?,?,?,?,?)";
    $db->execute($sql,[$idnv,$loaibenh,$hotenbenhnhan,$ngaybd,$ngaykt,$anh]);

    move_uploaded_file($_FILES['anh']['tmp_name'],"uploads/$anh");

    header("location: index.php");
    exit();
}
?>
<html>
    <head>
        <meta charset ="UTF-8">
        <title>login</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <form method ="POST" enctype="multipart/form-data">
         <h1>Them dieu tri</h1>
    ID NV <input type ="text" name ="idnv" class ="form-control" required>
    Loai benh <input type ="text" name ="loaibenh" class ="form-control" required>
    Ten benh nhan <input type ="text" name ="hotenbenhnhan" class ="form-control" required>
    Ngay bat dau <input type ="date" name ="ngaybd" class ="form-control" required>
    Ngay ket thuc <input type ="date" name ="ngaykt" class ="form-control" required>
    Anh <input type ="file" name ="anh" class ="form-control">
    <button type ="submit" class ="btn btn-success">Them</button>
    </form> 
</body>
</html>
