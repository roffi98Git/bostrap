<div class="card">
    <div class="card-body row">
        <div class="card-title h3 col-8">Tambah Data SiSWA</div>
        <div class="col-4 mb-2">
            <a href="?m=siswa&s=view" class="btn btn-md btn-primary float-end">Kembali</a>
        </div>
        <form action="?m=siswa&s=simpan" method="post">
            <div class="mb-2">
                <input type="text" class="form-control" name="nis" placeholder="Nomer induk siswa" autofocus required>
            </div>
            <div class="mb-2">
                <input type="text" class="form-control" name="nama" placeholder="Nama">
            </div>
            <div class="mb-2">
                <label for="jenis_kelamin">Jenis Kelamin</label>&nbsp;
                <input type="radio" name="jenis_kelamin" value="laki-laki" checked>laki-laki
                <input type="radio" name="jenis_kelamin"   value="Perempuan">Perempuan
            </div>
             <div class="mb-2">
                <input type="text" class="form-control" name="tempat_lahir" placeholder="Tempat lahir">
            </div>
             <div class="mb-2">
                <input type="date" class="form-control" name="tenggal_lahir" placeholder="Tanggal lahir">
            </div>
             <div class="mb-2">
        <textarea name="alamat" class="from-control" placeholder="Alamat" row="4"></textarea>
            </div>
             <div class="mb-2">
                <input type="number" class="form-control" name="nomer" placeholder="Nomer" autofocus required>
            </div>
             <div class="mb-2">
                <input type="email" class="form-control" name="email" placeholder="Emial" autofocus required>
            </div>
             <div class="mb-2">
                <input type="number" class="form-control" name="nama" placeholder="nama">
            </div>
            <div class="mb-2">
                <input type="reset" class="btn btn-sm btn-danger">
                <input type="submit" class="btn btn-sm btn-primary" name="simpan" value="simpan">
            </div>
        </form>
     <div>
 </div>