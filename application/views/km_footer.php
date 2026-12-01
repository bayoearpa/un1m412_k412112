<?php defined('BASEPATH') OR exit('No direct script access allowed');
$asset = base_url() . 'assets/karir/';
?>
</main>

<footer class="km-foot">
	<div class="wrap">
		<div class="cols">
			<div>
				<img src="<?php echo $asset ?>img/logo.png" alt="Pusat Karir UNIMAR AMNI Semarang">
				<p>Pusat Karir Universitas Maritim AMNI Semarang, menghubungkan taruna dan alumni dengan dunia kerja.</p>
				<p style="margin-top:12px">Jalan Soekarno-Hatta No. 180 Gedung Rektorat Lt. 3 Semarang 50199, Jawa Tengah</p>
			</div>
			<div>
				<h4>Menu</h4>
				<ul>
					<li><a href="<?php echo base_url() ?>tentang">Tentang</a></li>
					<li><a href="<?php echo base_url() ?>jobinfo">Job Info</a></li>
					<li><a href="<?php echo base_url() ?>berita">Kegiatan Terkini</a></li>
					<li><a href="<?php echo base_url() ?>login/">Tracer Study</a></li>
				</ul>
			</div>
			<div>
				<h4>Hubungi Kami</h4>
				<ul>
					<li><a href="tel:+62246710486">(024) 6710 486</a></li>
					<li><a href="mailto:pusatkarir180@gmail.com">pusatkarir180@gmail.com</a></li>
					<li><a href="<?php echo base_url() ?>kontak">Peta &amp; kontak lengkap</a></li>
				</ul>
			</div>
		</div>
		<div class="copy">
			<span>&copy; <?php echo date('Y') ?> Pusat Karir UNIMAR AMNI Semarang.</span>
			<span>Universitas Maritim AMNI Semarang</span>
		</div>
	</div>
</footer>

<div class="lb" id="kmLb" role="dialog" aria-label="Pratinjau gambar"><button aria-label="Tutup">&times;</button><img alt=""></div>
<script src="<?php echo $asset ?>js/modern.js?v=2"></script>
</body>
</html>
