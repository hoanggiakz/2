<?php
class ketnoi {

    function connect() {

        $con = mysqli_connect(
            "localhost",
            "root",
            "",
            "databasetest"
        );

        if (!$con) {
            die("Lỗi kết nối: " . mysqli_connect_error());
        }

        mysqli_set_charset($con, "UTF-8");

        return $con;
    }

    function laydulieu($sql) {

        $link = $this->connect();

        $kq = mysqli_query($link, $sql);

        if (!$kq) {
            die("Lỗi SQL: " . mysqli_error($link));
        }

        $data = array();

        while ($row = mysqli_fetch_assoc($kq)) {
            $data[] = $row;
        }

        return $data;
    }

    function themxoasua($sql) {

        $link = $this->connect();

        return mysqli_query($link, $sql);
    }
}
?>