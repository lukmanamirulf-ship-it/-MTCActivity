<html lang="en">

<head>
    <title>Form PHP</title>
</head>

<body>
    <form method="post" action="hasil.php?data=ini%20data%20get">
        <label>Nama</label>
        <input type="text" name="nama"></input>
        <br>
        <label>Tanggal Lahir</label>
        <input type="date" name="tgl"></input>
        <br>
        <label>Alamat</label>
        <textarea name="alamat"></textarea>
        <br>
        <label>Jenis Kelamin</label>
        <select name="jk">
            <option value="cowo"> Laki-Laki </option>
            <option value="cewe"> Perempuan </option>
        </select>
        <br>

        <input type="submit" value="simpan"></input>

    </form>
</body>

</html>