<?php
include "ketnoi.php";
$p = new ketnoi();

if (isset($_POST['them'])) {
    $tenbaiviet = $_POST['tenbaiviet'];
    $tomtat = $_POST['tomtat'];
    $noidung = $_POST['noidung'];
    $idchude = $_POST['idchude'];

    $ngaydang = date("Y-m-d");
    $idtaikhoan = 1;

    $hinh = $_FILES['hinh']['name'];
    $tmp = $_FILES['hinh']['tmp_name'];

    move_uploaded_file($tmp, "images/" . $hinh);

    $sql = "INSERT INTO baiviet
            VALUES
            (NULL, '$tenbaiviet', '$tomtat', '$noidung',
            '$ngaydang', '$hinh', '$idchude', '$idtaikhoan')";

    if ($p->themxoasua($sql)) {
        echo "Thêm thành công";
    } else {
        echo "Thêm thất bại";
    }
}

$dschude = $p->laydulieu("SELECT * FROM chude");

$dsbaiviet = $p->laydulieu("SELECT * FROM baiviet, chude
                            WHERE baiviet.idchude = chude.idchude");
?>

<h2>Them bai viet</h2>

<form method="post" enctype="multipart/form-data">
<table border="1" width="800">
    <tr>
        <td>Chủ đề</td>
        <td>
            <select name="idchude">
                <?php foreach ($dschude as $cd) { ?>
                    <option value="<?php echo $cd['idchude']; ?>">
                        <?php echo $cd['tenchude']; ?>
                    </option>
                <?php } ?>
            </select>
        </td>
    </tr>

    <tr>
        <td>Ten Bai Viet</td>
        <td>
            <input type="text" name="tenbaiviet">
        </td>
    </tr>

    <tr>
        <td>Tom Tat</td>
        <td>
            <textarea name="tomtat" rows="4" cols="60"></textarea>
        </td>
    </tr>

    <tr>
        <td>Noi Dung</td>
        <td>
            <textarea name="noidung" rows="6" cols="60"></textarea>
        </td>
    </tr>

    <tr>
        <td>Hinh anh</td>
        <td>
            <input type="file" name="hinh">
        </td>
    </tr>

    <tr>
        <td colspan="2" align="center">
            <button type="submit" name="them">Them bai viet </button>
        </td>
    </tr>
</table>
</form>

<h2>Danh sach bai viet</h2>

<table border="1" width="800">
<tr>
    <th>STT</th>
    <th>Ten bai viet</th>
    <th>Chu de</th>
</tr>

<?php
$stt = 1;
foreach ($dsbaiviet as $row) {
?>
<tr>
    <td><?php echo $stt++; ?></td>
    <td><?php echo $row['tenbaiviet']; ?></td>
    <td><?php echo $row['tenchude']; ?></td>
</tr>
<?php } ?>
</table>

<br>
<a href="index.php">Về trang chủ</a>