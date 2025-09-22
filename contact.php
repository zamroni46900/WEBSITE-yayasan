<?php

// cek apakah tombol submit sudah ditekan atau belum
if (isset($_POST["submit"])) {
    if (tambahmasukkan($_POST) >= 1) {
        echo "
        <script>
            document.getElementById('loading').style.display = 'none';
            alert('Terimakasih atas masukkannya');
            document.location.href = 'index.php?page=contact';
        </script>
        ";
    } else {
        echo "
        <script>
            document.getElementById('loading').style.display = 'none';
            alert('Cek kembali pesan dan email anda!');
        </script>
        ";
    }
}

// Automated Generated
function generateNomorInduk($format = 'numeric', $panjang = 8)
{
    $characters = '';
    switch ($format) {
        case 'numeric':
            $characters = '0123456789';
            break;
        case 'alphanumeric':
            $characters = '0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz';
            break;
        default:
            $characters = '0123456789';
            break;
    }
    $charactersLength = strlen($characters);
    $nomorInduk = '';
    for ($i = 0; $i < $panjang; $i++) {
        $nomorInduk .= $characters[rand(0, $charactersLength - 1)];
    }
    return $nomorInduk;
}

$nomorInduk1 = generateNomorInduk();
$nomorInduk2 = generateNomorInduk('alphanumeric', 10);

date_default_timezone_set('Asia/Jakarta');
$currentDateTime = date('Y-m-d\TH:i');
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Form</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
    .footer {
        background-color: #343a40;
        color: #ffffff;
        padding: 40px 0;
    }

    .footer .logo {
        font-size: 24px;
        font-weight: bold;
    }

    .footer a {
        color: #ffffff;
        text-decoration: none;
    }

    .footer a:hover {
        text-decoration: underline;
    }

    .footer .social-icons a {
        margin: 0 10px;
        color: #ffffff;
    }

    .footer .social-icons a:hover {
        color: #17a2b8;
    }

    #loading {
        display: none;
        position: fixed;
        z-index: 9999;
        height: 100%;
        width: 100%;
        overflow: show;
        margin: auto;
        top: 0;
        left: 0;
        bottom: 0;
        right: 0;
        background: rgba(255, 255, 255, 0.8) url('https://i.stack.imgur.com/ATB3o.gif') 50% 50% no-repeat;
    }
    </style>
</head>

<body>

    <div id="loading"></div>

    <!-- Contact Start -->
    <div class="container-xxl py-6">
        <div class="container">
            <div class="row g-5">
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.1s" style="min-height: 450px;">
                    <div class="position-relative h-100">
                        <iframe class="position-relative w-100 h-100"
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.1795704688275!2d112.41444520990194!3d-6.869074393100921!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e77c2ba7e34f3f5%3A0x89644da46c886c8b!2sLamongan%20Shorebase%20Helipad!5e0!3m2!1sid!2sid!4v1717690774090!5m2!1sid!2sid"
                            width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>
                <div class="col-lg-6 wow fadeInUp" data-wow-delay="0.5s">
                    <h6 class="text-primary text-uppercase mb-2">Saran Dan Masukan</h6>
                    <p class="mb-4">saran dan masukan untuk Yayasan Griya Nurul Quran</p>
                    <form method="POST" action="" onsubmit="showLoading()">
                        <div class="row g-3">
                            <input type="hidden" class="form-control border-0 bg-light" id="kode_pesan"
                                name="kode_pesan" placeholder="kode" required value="MSG<?= $nomorInduk2; ?>">
                            <input type="hidden" class="form-control border-0 bg-light" id="tanggal_kirim"
                                name="tanggal_kirim" placeholder="tanggal" required value="<?= $currentDateTime; ?>">
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" id="name" name="name"
                                        placeholder="Your Name" required>
                                    <label for="name">Nama</label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-floating">
                                    <input type="email" class="form-control border-0 bg-light" id="email" name="email"
                                        placeholder="Your Email" required>
                                    <label for="email">Email</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <input type="text" class="form-control border-0 bg-light" id="subject"
                                        name="subject" placeholder="Subject" required>
                                    <label for="subject">Subject</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="form-floating">
                                    <textarea class="form-control border-0 bg-light" placeholder="Leave a message here"
                                        id="message" name="message" style="height: 150px" required></textarea>
                                    <label for="message">Pesan</label>
                                </div>
                            </div>
                            <div class="col-12">
                                <button class="btn btn-primary py-3 px-5" type="submit" name="submit">Kirim
                                    Pesan</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <!-- Contact End -->

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.js"></script>
    <script>
    function showLoading() {
        document.getElementById('loading').style.display = 'block';
    }
    </script>
</body>

</html>