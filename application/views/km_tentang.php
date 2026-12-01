<?php defined('BASEPATH') OR exit('No direct script access allowed');
$asset = base_url() . 'assets/karir/';
$tim = array(
	array('team-supriyanto.jpg', 'Supryanto, S.Sos, MM',   'Wakil Rektor III'),
	array('team-kholis.jpg',     'M. Nurkholis M, S.Tr, MM', 'Kabag. Mahatar'),
	array('team-siti.jpg',       'Siti Khoriyatun, SE',    'Kasub. Pusat Karir'),
	array('team-iwan.jpg',       'Iwan Samsul',            'Tim Pusat Karir'),
);
$this->load->view('km_header', array('km_active' => 'tentang', 'km_title' => 'Tentang', 'km_solid' => true));
?>
<section class="ph">
	<div class="wrap">
		<div class="crumb"><a href="<?php echo base_url() ?>">Beranda</a> / Tentang</div>
		<h1>Tentang Pusat Karir</h1>
		<p class="lead">Pusat Karir UNIMAR AMNI Semarang didirikan pada tahun 2017.</p>
	</div>
</section>

<section class="pg">
	<div class="wrap">
		<div class="about-grid">
			<div class="rv">
				<span class="eyebrow">Siapa Kami</span>
				<h2 class="big" style="margin-top:10px">Menjembatani taruna dan alumni dengan dunia kerja.</h2>
				<p>Pusat Karir UNIMAR AMNI Semarang menyediakan informasi lowongan dari perusahaan mitra, menyelenggarakan kegiatan pengembangan karir, dan mengelola data alumni melalui Tracer Study.</p>
			</div>
			<div class="facts rv d1">
				<div class="fact"><b>2017</b><span>Tahun berdiri</span></div>
				<div class="fact"><b>Job Info</b><span>Lowongan dari perusahaan mitra</span></div>
				<div class="fact"><b>MoU</b><span>Kerja sama dengan perusahaan mitra</span></div>
				<div class="fact"><b>Tracer Study</b><span>Pendataan karir alumni</span></div>
			</div>
		</div>
	</div>
</section>

<section class="pg" style="padding-top:0">
	<div class="wrap">
		<div class="s-head center rv">
			<span class="eyebrow">Tim Kami</span>
			<h2>Tim Pusat Karir</h2>
			<p>Dalam mengelola Pusat Karir dibutuhkan tim yang solid. Berikut tim Pusat Karir UNIMAR AMNI Semarang.</p>
		</div>
		<div class="team">
			<?php foreach ($tim as $i => $m): ?>
			<article class="member rv<?php echo $i % 2 ? ' d1' : '' ?>">
				<img src="<?php echo $asset ?>img/<?php echo $m[0] ?>" alt="<?php echo html_escape($m[1]) ?>" loading="lazy">
				<div class="t">
					<h4><?php echo html_escape($m[1]) ?></h4>
					<p><?php echo html_escape($m[2]) ?></p>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
