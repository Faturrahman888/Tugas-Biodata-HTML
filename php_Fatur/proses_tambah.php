<?php
    include 'koneksi.php';

        $user = $_POST['input_username'];
        $pass = $_POST['input_password'];
        $role = $_POST['input_role'];

        $query_update = "INSERT INTO users (username, password, role) VALUES ('$user', '$pass', '$role')";

        $eksekusi = mysqli_query($koneksi, $query_update);

        if ($eksekusi) {
            header("Location: data_users.php");
        } else {
            echo "Gagal menyimpan data ke lemari besi MySQL!";
        }
?>