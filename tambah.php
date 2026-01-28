<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="navbar">
        <h1>FILM</h1>
        <div class="nav-link">
            <a href="index.php">HOME</a>
            <a href="login.php">LOGIN</a>
            <a href="tambah.php">TAMBAH</a>
        </div>
    </div>
    <div class="main-add">
        <div class="tambah">
            <h1>TAMBAH FILM</h1>
            <form action="">
            <div class="form-group">
                <label for="">Judul</label><br>
                <input type="text" name="judul" id=""><br>
            </div>
            <div class="form-group">
                <label for="">Genre</label><br>
                <select name="" id="" placeholder="genre">
                    <option value="">Pilih genre</option>
                    <option value="romansa">Romansa</option>
                    <option value="romansa">Musikal</option>
                    <option value="romansa">Horor</option>
                    <option value="romansa">Komedi</option>
                    <option value="romansa">Petualangan</option>
                    <option value="romansa">Aksi</option>
                    <option value="romansa">Fiksi Ilmiah</option>
                    <option value="romansa">Fantasi</option>
                </select>
            </div>
            <div class="form-group">
                <label for="">Tahun Produksi</label><br>
                <input type="text" name="judul" id=""><br>
            </div>
            <div class="form-group">
                <label for="">Sinopsis</label><br>
                <textarea name="" cols="190" rows="10" style="border-radius: 10px; padding: 10px;" placeholder="Masukkan Sinopsis" id=""></textarea>
            </div>
            <div class="form-group">
                <label for="">Durasi</label><br>
                <input type="text" name="judul" id=""><br>
            </div>
            <div class="form-group">
                <label for="">Aktor</label><br>
                <input type="text" name="judul" id=""><br>
            </div>
            
            <input type="submit" value="TAMBAH">
        </form>
    </div>
</div>
</body>
</html>