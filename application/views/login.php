<?php defined('BASEPATH') OR exit('No direct script access allowed');
$asset = base_url() . 'assets/karir/';
$pesan = isset($_GET['pesan']) ? $_GET['pesan'] : '';
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tracer Study | UNIMAR AMNI Semarang</title>
    <meta name="theme-color" content="#06142b">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="<?php echo $asset ?>css/modern.css?v=2">
</head>
<body class="km">
<div class="auth">
    <aside class="auth-side">
        <img src="<?php echo $asset ?>img/logo.png" alt="Pusat Karir UNIMAR AMNI Semarang">
        <h1>Tracer Study alumni UNIMAR AMNI</h1>
        <p>Data karirmu membantu kampus meningkatkan kualitas pendidikan dan membuka lebih banyak peluang bagi adik tingkat.</p>
    </aside>

    <div class="auth-main">
        <div class="auth-card">
            <?php if ($pesan === 'gagal'): ?>
                <div class="flash err">Login gagal! Username dan password salah.</div>
            <?php elseif ($pesan === 'logout'): ?>
                <div class="flash info">Anda telah logout.</div>
            <?php elseif ($pesan === 'belumlogin'): ?>
                <div class="flash ok">Silakan login dulu.</div>
            <?php endif; ?>
            <?php echo $this->session->flashdata('message'); ?>

            <div class="tabs" role="tablist">
                <button type="button" class="on" data-pane="signin" role="tab">Masuk</button>
                <button type="button" data-pane="signup" role="tab">Daftar</button>
            </div>

            <!-- MASUK -->
            <div class="pane on" id="signin">
                <form action="<?php echo base_url() ?>Login/login" method="post">
                    <div class="fld">
                        <label class="l" for="l_nim">NIM / NRP</label>
                        <input type="text" id="l_nim" name="nim" placeholder="Masukkan NIM / NRP" required autocomplete="username">
                    </div>
                    <div class="fld">
                        <label class="l" for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Masukkan password" required autocomplete="current-password">
                    </div>
                    <label class="check"><input type="checkbox" id="brand" onclick="myFunction()"> Tampilkan password</label>
                    <button type="submit" class="btn btn-gold">Masuk</button>
                </form>
            </div>

            <!-- DAFTAR -->
            <div class="pane" id="signup">
                <form action="<?php echo base_url() ?>Login/insertReg" method="post">
                    <div class="row2">
                        <div class="fld">
                            <label class="l" for="r_nim">NIM / NRP</label>
                            <input type="text" id="r_nim" name="nim" placeholder="NIM / NRP" required>
                        </div>
                        <div class="fld">
                            <label class="l" for="r_nik">NIK</label>
                            <input type="text" id="r_nik" name="nik" placeholder="Nomor Induk Kependudukan" required>
                        </div>
                    </div>
                    <div class="fld">
                        <label class="l" for="r_pw">Password</label>
                        <input type="password" id="r_pw" name="password" placeholder="Buat password" required autocomplete="new-password">
                    </div>
                    <div class="fld">
                        <span class="l" style="display:block;font-weight:700;font-size:.88rem;margin-bottom:6px">Bekerja</span>
                        <div class="radios">
                            <label><input type="radio" name="bekerja" value="1"> Ya</label>
                            <label><input type="radio" name="bekerja" value="2"> Tidak</label>
                        </div>
                    </div>
                    <div class="row2">
                        <div class="fld">
                            <label class="l" for="r_np">Nama Perusahaan</label>
                            <input type="text" id="r_np" name="nama_p" placeholder="Nama perusahaan" required>
                        </div>
                        <div class="fld">
                            <label class="l" for="r_jb">Jabatan</label>
                            <input type="text" id="r_jb" name="jabatan" placeholder="Jabatan" required>
                        </div>
                    </div>
                    <div class="row2">
                        <div class="fld">
                            <label class="l" for="r_tl">Tahun Lulus</label>
                            <input type="text" id="r_tl" name="thn_lulus" placeholder="Contoh: 2021" required>
                        </div>
                        <div class="fld">
                            <label class="l" for="r_jd">Jeda (bulan)</label>
                            <input type="text" id="r_jd" name="jeda" placeholder="Masa tunggu dapat kerja" required>
                        </div>
                    </div>
                    <div class="fld">
                        <label class="l" for="r_em">Email</label>
                        <input type="email" id="r_em" name="email" placeholder="Email aktif" required>
                    </div>
                    <div class="row2">
                        <div class="fld">
                            <label class="l" for="r_tp">No. Telp / HP</label>
                            <input type="text" id="r_tp" name="no_telp" placeholder="No. telp / HP" required>
                        </div>
                        <div class="fld">
                            <label class="l" for="r_npwp">NPWP</label>
                            <input type="text" id="r_npwp" name="npwp" placeholder="NPWP" required>
                        </div>
                    </div>
                    <div class="fld">
                        <label class="l" for="r_dm">Domisili Sekarang</label>
                        <input type="text" id="r_dm" name="domisili" placeholder="Domisili sekarang" required>
                    </div>
                    <button type="submit" class="btn btn-gold">Daftar</button>
                </form>
            </div>

            <a class="auth-home" href="<?php echo base_url() ?>">&larr; Kembali ke beranda</a>
        </div>
    </div>
</div>

<script>
function myFunction() {
    var x = document.getElementById("password");
    x.type = (x.type === "password") ? "text" : "password";
}
(function () {
    var tabs = document.querySelectorAll('.tabs button');
    tabs.forEach(function (t) {
        t.addEventListener('click', function () {
            tabs.forEach(function (b) { b.classList.toggle('on', b === t); });
            document.querySelectorAll('.pane').forEach(function (p) {
                p.classList.toggle('on', p.id === t.getAttribute('data-pane'));
            });
        });
    });
    // buka tab Daftar bila URL berakhiran #daftar
    if (location.hash === '#daftar') { tabs[1].click(); }
})();
</script>
</body>
</html>
