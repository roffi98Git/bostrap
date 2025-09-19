<div class="card">
    <div class="card-body row">
       <div class="card-title h3 col-8">DATA SISWA</div>
        <div class="col-4 mb-2">
            <a href="?m=siswa&s=tambah" class="btn btn-md btn-primary float-end">Tambah</a>
        </div>
        <table class="table table-striped table-bordered table-hover">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nomer Induk </th>
                    <th>nama Siswa</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat lahir</th>
                    <th>Tanggal lahir</th>
                    <th>Alamat</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>jurusan</th>
                    <th>Aksi</th>

                </tr>
            </thead>
            <tbody>
                <?php
                include_once "setting.php";
                $sql = "SELECT siswa. *, jurusan.* FROM siswa JOIN jurusan ON jurusan.id=siswa.jurusan_id";
                $result = mysqli_query($koneksi, $sql);
                if($r = mysqli_num_rows($result) >0) {
                    $no =1;
                    while($r = mysqli_fetch_assoc($result)) {
                        echo'<tr>
                        <td>' . $no . '</td>
                        <td style="color:blue;" >' . $r['nis']. '</td>
                        <td>' . $r['nama']. '</td>
                        <td>' . $r['jenis_kelamin']. '</td>
                        <td>' . $r['tempat_lahir']. '</td>
                        <td>' . date('d F Y', strtotime($r['tanggal_lahir'])). '</td>
                        <td>' . $r['alamat']. '</td>
                        <td>' . $r['nomer']. '</td>
                        <td>' . $r['email']. '</td>
                        <td>' . $r['jurusan']. '</td>
                  
                        <td>
                            <a href="?m=siswa&s=edit&id='.$r['nis'] .'" class="btn btn-sm btn-warning">Edit</a>
                            <a href="?m=siswa&s=hapus&id='.$r['nis'] .'" class="btn btn-sm btn-danger" onclick="return confirm(\'Apakah Anda Yakin?\')">Hapus</a>
                        </td>
                        </tr>';
                        $no++;
                    }
                }else {
                    echo '<tr>
                        <td colspan="5" align="center">Data Kosong</td>
                    </tr>';
                }
                ?>
            </tbody>
        </table>
    </div>
</div>