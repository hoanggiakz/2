<?php
include "ketnoi.php";

$p = new ketnoi();

if (isset($_GET['idchude'])) {

    $idchude = $_GET['idchude'];

    $sql = "SELECT *
            FROM baiviet, taikhoan
            WHERE baiviet.idtaikhoan = taikhoan.idtaikhoan
            AND baiviet.idchude = $idchude";

} else {

    $sql = "SELECT *
            FROM baiviet, taikhoan
            WHERE baiviet.idtaikhoan = taikhoan.idtaikhoan";
}

$dsbaiviet = $p->laydulieu($sql);

$dschude = $p->laydulieu("SELECT * FROM chude");
?>

<table width="1185" border="1" align="center">

    <tr align="center">
        <td colspan="2">
            <h1>Banner</h1>
        </td>
    </tr>

    <tr>

        <!-- BÊN TRÁI -->
        <td width="1000" valign="top">

            <?php foreach ($dsbaiviet as $row) { ?>

                <table border="1" width="100%">

                    <tr>

                        <td width="150">

                            <img
                            src="images/<?php echo $row['hinh']; ?>"
                            width="120">

                        </td>

                        <td>

                            <h3>

                                <a href="chitiet.php?id=<?php echo $row['idbaiviet']; ?>">

                                    <?php echo $row['tenbaiviet']; ?>

                                </a>

                            </h3>

                            <p>
                                <?php echo $row['tomtat']; ?>
                            </p>

                            <p>
                                Người đăng:
                                <?php echo $row['hodem'] . " " . $row['ten']; ?>

                                -

                                Ngày đăng:
                                <?php echo $row['ngaydang']; ?>
                            </p>

                        </td>

                    </tr>

                </table>

                <br>

            <?php } ?>

        </td>

        <!-- BÊN PHẢI -->
        <td width="160" valign="top">

            <h3>Chủ đề</h3>

            <ul>

                <?php foreach ($dschude as $cd) { ?>

                    <li>

                        <a href="index.php?idchude=<?php echo $cd['idchude']; ?>">

                            <?php echo $cd['tenchude']; ?>

                        </a>

                    </li>

                <?php } ?>
                


            </ul>

        </td>

    </tr>

    <tr align="center">

        <td colspan="2">

            <h1>Footer</h1>

        </td>

    </tr>

</table>