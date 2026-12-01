<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('km_header', array('km_active' => 'kontak', 'km_title' => 'Kontak', 'km_solid' => true));
?>
<section class="ph">
	<div class="wrap">
		<div class="crumb"><a href="<?php echo base_url() ?>">Beranda</a> / Kontak</div>
		<h1>Hubungi Kami</h1>
		<p class="lead">Kami siap melayani Anda dengan sepenuh hati.</p>
	</div>
</section>

<section class="pg">
	<div class="wrap contact">
		<div class="clist">
			<div class="citem rv">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s7-6.2 7-12a7 7 0 1 0-14 0c0 5.8 7 12 7 12z"/><circle cx="12" cy="10" r="2.5"/></svg></div>
				<div><small>Alamat</small><b>Jalan Soekarno-Hatta No. 180 Gedung Rektorat Lt. 3 Semarang 50199, Jawa Tengah, Indonesia</b></div>
			</div>
			<div class="citem rv d1">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.9v3a2 2 0 0 1-2.2 2 19.8 19.8 0 0 1-8.6-3.1 19.5 19.5 0 0 1-6-6A19.8 19.8 0 0 1 2.1 4.2 2 2 0 0 1 4.1 2h3a2 2 0 0 1 2 1.7c.1 1 .4 1.9.7 2.8a2 2 0 0 1-.5 2.1L8.1 9.9a16 16 0 0 0 6 6l1.3-1.3a2 2 0 0 1 2.1-.4c.9.3 1.8.6 2.8.7a2 2 0 0 1 1.7 2z"/></svg></div>
				<div><small>Telepon &amp; Fax</small><b><a href="tel:+62246710486">(024) 6710 486</a>, <a href="tel:+62246710648">6710 648</a><br>Fax: (024) 6714 745</b></div>
			</div>
			<div class="citem rv d2">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg></div>
				<div><small>Email</small><b><a href="mailto:pusatkarir180@gmail.com">pusatkarir180@gmail.com</a></b></div>
			</div>
			<div class="citem rv d2">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/></svg></div>
				<div><small>Homepage</small><b>karir.unimar-amni.ac.id</b></div>
			</div>
		</div>
		<div class="mapbox rv d1">
			<iframe title="Lokasi UNIMAR AMNI Semarang" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3960.1092079586606!2d110.45918331414562!3d-6.996418270464581!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e708cc6ee91822d%3A0x49c94cfdac1d37d2!2sSekolah+Tinggi+Maritim+dan+Transpor+AMNI!5e0!3m2!1sid!2sid!4v1554950732961!5m2!1sid!2sid"></iframe>
		</div>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
