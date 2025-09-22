<?php

// if (!isset($_SESSION["login"])) {
//     header("Location: login.php");
//     exit;
// }

// koneksi
// $conn = mysqli_connect("localhost", "root", "", "mahasiswa");

// cek apakah tombol submit sudah ditekan atau belum
if (isset($_POST["submit"])) {
    // cek data apakah berhasil dibuat dan dikirim ke situs
    // var_dump($_POST);
    // $_FILES TYPE files array asosiatif pada file yang dihapus ada(nama, type, tmp_name sebagaitempat penyimpanan sehingga file menjadi nama (MoveUploudedFile), error check(pesan), Size (dalam satuan byte jika ining gambar memiliki batas ukuran))
    // var_dump($_FILES);
    // die;

    // cek apakah data berhasil ditambahkan atau tidak
    // if (mysqli_affected_rows($conn) > 0) {
    //     echo "Data Berhasil Ditambahkan";
    // } else {
    //     echo "Data Gagal Ditambahkan";
    //     echo "<br>";
    //     echo mysqli_error($conn);
    // }
    if (tambah($_POST) >= 1) {
        echo "
        <script>

            alert('Selamat anda berhasil mendaftarkan formulir, silahkan tunggu informasi selanjutnya terkait pendaftaran.');
            document.location.href = 'index.php';

        </script>
        ";
    } else {
        echo "
        <script>

            alert('Mohon maaf, Anda belum bisa mengajukan formulir. Silahkan cek formulir anda kembali.');

        </script>
        ";
    }
}


// Automated Generated
function generateNomorInduk($format = 'numeric', $panjang = 8)
{
    // Variabel untuk menyimpan karakter yang diizinkan berdasarkan format
    $characters = '';

    // Memilih karakter berdasarkan format yang dipilih
    switch ($format) {
        case 'numeric':
            $characters = '0123456789';
            break;
        case 'alphanumeric':
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
            break;
            // Tambahkan kasus format tambahan jika diperlukan
        default:
            $characters = '0123456789';
            break;
    }

    // Panjang karakter yang diizinkan
    $charactersLength = strlen($characters);

    // Membuat nomor induk acak
    $nomorInduk = '';
    for ($i = 0; $i < $panjang; $i++) {
        $nomorInduk .= $characters[rand(0, $charactersLength - 1)];
    }

    return $nomorInduk;
}

// Contoh penggunaan
$nomorInduk1 = generateNomorInduk(); // Nomor induk numeric (default)
$nomorInduk2 = generateNomorInduk('alphanumeric', 10); // Nomor induk alphanumeric, panjang 10 karakter

// echo "Nomor Induk 1 (numeric): $nomorInduk1 <br>";
// echo "Nomor Induk 2 (alphanumeric): $nomorInduk2";

?>
<div class="container-content" style="display:flex; justify-content: center; align-items: center; margin: 0;">
    <div class="col-lg-8 my-1 mb-1 wow fadeInUp" data-wow-delay="0.1s">
        <div class="bg-primary text-center p-5">
            <h1 class="mb-4">Formulir Pendaftaran</h1>
            <form Action="" method="post" enctype="multipart/form-data">
                <div class="row g-3">
                    <input type="hidden" class="form-control border-0" name="nomor_induk" id="cage" placeholder="nim" value="<?= $nomorInduk1; ?>">
                    <input type="hidden" class="form-control border-0" name="status_daftar" id="cage" placeholder="status_daftar" value="MENDAFTAR">
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="nama_santri" id="cage" placeholder="Child Age" required>
                            <label for="cage">Nama Santri/Santriwati</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="jenis_kelamin" id="cage" placeholder="Child Age" required>
                            <label for="cage">Jenis Kelamin</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="TTL" id="cage" placeholder="Child Age" required>
                            <label for="cage">Tempat/tanggal lahir</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="status_anak" id="cage" placeholder="Child Age" required>
                            <label for="cage">status anak</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="jumlah_saudara" id="cage" placeholder="Child Age" required>
                            <label for="cage">Jumlah Saudara</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control border-0" name="alamat" placeholder="Leave a message here" id="message" style="height: 100px" required></textarea>
                            <label for="message">Alamat Lengkap</label>
                        </div>
                    </div>
                    <h2 class="mb-4">Data Orang tua</h2>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="nama_ortu" id="cage" placeholder="Child Age" required>
                            <label for="cage">Nama orang tua</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="pendidikan_ortu" id="cage" placeholder="Child Age">
                            <label for="cage">pendidikan orang tua</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="pekerjaan_ortu" id="cage" placeholder="Child Age" required>
                            <label for="cage">pekerjaan orang tua</label>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="form-floating">
                            <textarea class="form-control border-0" name="alamat_ortu" placeholder="Leave a message here" id="message" style="height: 100px" required></textarea>
                            <label for="message">Alamat orang tua</label>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-floating">
                            <input type="text" class="form-control border-0" name="no_telp" id="cage" placeholder="Child Age" required>
                            <label for="cage">Nomor Telpon</label>
                        </div>
                    </div>
                    <div class="custom-file light-input col-sm-6">
                        <label class="custom-file-label light-input" for="customFile" required>Foto</label>
                        <input type="file" class="custom-file-input" id="customFile" name="foto_santri">

                    </div>

                    <div class="custom-file light-input col-sm-6">
                        <label class="custom-file-label light-input" for="customFile">Kategori</label>
                        <select id="customFile" name="pembelajaran" required>
                            <option value="TPQ">TPQ</option>
                            <option value="Pondok Pesantren">Pondok Pesantren</option>
                            <option value="Madrasah Diniyah">Madrasah Diniyah</option>
                            <option value="Tahsinul Quran">Tahsinul Quran</option>
                        </select>
                    </div>

                    <div class="col-12">
                        <button class="btn btn-dark w-100 py-3" type="submit" name="submit">Ajukan formulir</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
</div>
</div>
</div>
<!-- pondok selesai -->