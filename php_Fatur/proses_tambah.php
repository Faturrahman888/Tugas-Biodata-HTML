<?php
    include 'koneksi.php';

    if (isset($_POST['simpan'])) {

        $user = $_POST['input_username'];
        $pass = $_POST['input_password'];
        $role = $_POST['input_role'];

        $query = "INSERT INTO users (username, password, role) VALUES (?, ?, ?)";

        $stmt = mysqli_prepare($koneksi, $query);

        mysqli_stmt_bind_param($stmt, "sss", $user, $pass, $role);

        if (mysqli_stmt_execute($stmt)) {
            header("Location: data_users.php");
            exit;
        } else {
            echo "Gagal menambahkan data!";
        }

    } else {
        header("Location: tambah.php");
        exit;
    }
?>