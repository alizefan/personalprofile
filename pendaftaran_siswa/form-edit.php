<?php
include("config.php");


// kalau tidak ada id di query string
if (!isset($_GET['id'])) {
    header('Location: list-siswa.php');
}

// ambil id dari query string
$id = $_GET['id'];

// buat query untuk ambil data dari database
$sql = "SELECT * FROM calon_siswa WHERE id=$id";
$query = mysqli_query($db, $sql);
$siswa = mysqli_fetch_assoc($query);

// jika data yang di-edit tidak ditemukan
if (mysqli_num_rows($query) < 1) {
    die("Data tidak ditemukan...");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Formulir Edit Siswa | SMK Coding</title>
    <style>
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #f4f4f4;
            padding: 20px;
        }

        header h2{
            text-align: center;
            color: #333;
        }

        form {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0px 2px 10px rgba(0, 0, 0, 0.1);
        }

        fieldset {
            border: none;
        }

        p {
            margin-bottom: 15px;
        }

        label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }

        input[type="text"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        input[type="radio"] {
            margin-right: 8px;
        }

        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 5px;
            cursor: pointer;
        }

        input[type="submit"]:hover {
            background-color: #45a049;
        }

        .radio-group {
            display: flex;
            gap: 20px;
        }
    </style>
</head>
<body>

<header>
    <h2>Formulir Edit Siswa</h2>
</header>

<form action="proses-edit.php" method="POST">
    <fieldset>

        <input type="hidden" name="id" value="<?php echo $siswa['id'] ?>" />

        <p>
            <label for="nama">Nama:</label>
            <input type="text" name="nama" placeholder="Nama lengkap" value="<?php echo $siswa['nama'] ?>" />
        </p>

        <p>
            <label for="alamat">Alamat:</label>
            <textarea name="alamat"><?php echo $siswa['alamat'] ?></textarea>
        </p>

        <p>
            <label for="jenis_kelamin">Jenis Kelamin:</label>
            <?php $jk = $siswa['jenis_kelamin']; ?>
            <div class="radio-group">
                <label><input type="radio" name="jenis_kelamin" value="laki-laki" <?php echo ($jk == 'laki-laki') ? "checked" : "" ?>>Laki-laki</label>
                <label><input type="radio" name="jenis_kelamin" value="perempuan" <?php echo ($jk == 'perempuan') ? "checked" : "" ?>>Perempuan</label>
            </div>
        </p>

        <p>
            <label for="agama">Agama:</label>
            <?php $agama = $siswa['agama']; ?>
            <select name="agama">
                <option <?php echo ($agama == 'Islam') ? "selected" : "" ?>>Islam</option>
                <option <?php echo ($agama == 'Kristen') ? "selected" : "" ?>>Kristen</option>
                <option <?php echo ($agama == 'Hindu') ? "selected" : "" ?>>Hindu</option>
                <option <?php echo ($agama == 'Budha') ? "selected" : "" ?>>Budha</option>
                <option <?php echo ($agama == 'Atheis') ? "selected" : "" ?>>Atheis</option>
            </select>
        </p>

        <p>
            <label for="sekolah_asal">Sekolah Asal:</label>
            <input type="text" name="sekolah_asal" placeholder="Nama sekolah" value="<?php echo $siswa['sekolah_asal'] ?>" />
        </p>

        <p>
            <input type="submit" value="Simpan" name="simpan" />
               <a class="nav-link active" aria-current="page" href="index.php">Home</a>
        </p>

    </fieldset>
</form>

</body>
</html>
