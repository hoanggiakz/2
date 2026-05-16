<?php
include "ketnoi.php";
$p = new ketnoi();

$id = $_GET['id'];

$sql = "SELECT * FROM baiviet, taikhoan, chude
        WHERE baiviet.idtaikhoan = taikhoan.idtaikhoan
        AND baiviet.idchude = chude.idchude
        AND baiviet.idbaiviet = $id";

$data = $p->laydulieu($sql);
$row = $data[0];
?>

<h2>BANNER</h2>
<h3>Chi tiết bài viết</h3>

<table border="1" width="900">
<tr>
    <td>
        <h2><?php echo $row['tenbaiviet']; ?></h2>

        <p>Chủ đề: <?php echo $row['tenchude']; ?></p>

        <p>
            Người đăng:
            <?php echo $row['hodem'] . " " . $row['ten']; ?>
            -
            Ngày đăng:
            <?php echo $row['ngaydang']; ?>
        </p>

        <img src="images/<?php echo $row['hinh']; ?>" width="200">

        <p><?php echo $row['noidung']; ?></p>

        <a href="index.php">Về trang chủ</a>
    </td>
</tr>

<tr>
    <td>
        YOUR FOOTER <br>
        Họ tên: Nguyễn Văn A - MSSV: MSSV_CUA_BAN
    </td>
</tr>
</table>