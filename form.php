<form method="POST" action="tambah.php">

<input type="text" name="nama" placeholder="Nama Barang" required><br>

<select name="kategori">
    <option>Keramik</option>
    <option>Logam</option>
    <option>Kaca</option>
</select><br>

<input type="number" name="harga" placeholder="Harga"><br>
<input type="text" name="tahun" placeholder="Tahun"><br>
<input type="text" name="asal" placeholder="Asal"><br>

<select name="kondisi">
    <option>Sangat Baik</option>
    <option>Baik</option>
</select><br>

<select name="unggulan">
    <option>Tidak</option>
    <option>Ya</option>
</select><br>

<input type="text" name="gambar" placeholder="URL Gambar"><br>

<textarea name="deskripsi"></textarea><br>

<button type="submit" name="submit">Simpan</button>

</form>