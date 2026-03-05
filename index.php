<?php 
session_start();

if(!isset($_SESSION['user'])){
    header("location: login.php");
    exit();
}

include 'database.php';
$db = new Database();
$search = isset($_GET['search']) ? $_GET['search'] :'';
if($search==""){
    $sql ="select *
    from dieutri 
    ";

    $result =$db->query($sql);
}
else{
    $sql ="select *
    from dieutri 
    
    where hotenbenhnhan like ?";

    $result =$db->query($sql,["%$search%"]);
}
?>
<html>
<head>
        <meta charset ="UTF-8">
        <title>login</title>
        <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">

        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <header>
        <img src ="">
        <h1>Danh sach dieu tri <h1>

</header>
<form method="GET">
    <input type ="text" name ="search" class ="form-control" placeholder ="tim kiem">
    <button type ="submit">Tim kiem</button>
</form>

<table class ="table table-hover table-bordered">
    <thead class ="table-dark">
        <tr>
            <td>STT</td>
            <td>ID nv</td>

            <td>Loai benh</td>
            <td>Ten benh nhan</td>
            <td>ngay bd</td>
            <td>ngay ket thuc</td>
            <td>anh</td>
            <?php 
            if($_SESSION['role']==1){ ?>
<td>Thao tac</td>
       <?php     }
            ?>
</tr>
</thead>
<tbody>
        <?php 
        if($result){
            $i=0;
            while($row = $result->fetch_assoc()){
                $i++;
                ?>
                <tr>
<td><?= $i ?></td>
<td><?= $row['id'] ?></td>

<td><?= $row['loaibenh'] ?></td>
<td><?= $row['hotenbenhnhan'] ?></td>
<td><?= date('Y-m-d',strtotime($row['ngaybd'])) ?></td>
<td><?=  date('Y-m-d',strtotime($row['ngaykt']))?></td>
<td>
<?php if(!empty($row['anh'])){
    echo '<img src ="uploads/'.$row['anh'].'" width="80">';
}else{
    echo "khong co anh";
}

?>
</td>
<?php 
if($_SESSION['role']==1){ ?>
<td>
    <a href ="edit.php?id=<?= $row['id']?>" class ="btn btn-primary">Sua</a>
    <a href ="delete.php?id=<?= $row['id']?>" class ="btn btn-danger">Xoa</a>
</td>
<?php }
?>
</tr>
            <?php }
        }
        ?>
<tbody>

     <a href ="logout.php" class ="btn btn-danger">Dang xuat</a>
      <a href ="add.php" class ="btn btn-primary">Them</a>
</table>
<footer>
    <p>98299_Le Thi Thu Phuong_N04</p>
    <p><?= $_SESSION['user'] ?></p>
</footer>
</body>
</html>