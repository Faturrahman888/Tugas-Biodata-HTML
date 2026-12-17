<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah User Baru</title>
</head>
<body style="font-family: Arial; margin:40px;">
    <h2>Form Pendaftaran User Baru</h2>

    <form action="proses_tambah.php" method="POST">
        <label for="">Username:</label><br>
        <input type="text" name="input_username" required><br><br>

        <label for="">Password:</label><br>
        <input type="password" name="input_password" required><br><br>

        <label for="">Role / Peran:</label><br>
        <select name="input_role">
            <option value="siswa">Siswa</option>
            <option value="guru">Guru</option>
        </select><br><br>

        <button type="submit" name="simpan">Simpan Data</button>
        <a href="data_users.php">Batal</a>
    </form>

</body>
</html>