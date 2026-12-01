<?php defined('BASEPATH') OR exit('No direct script access allowed');
$asset = base_url() . 'assets/karir/';
$this->load->view('km_header', array('km_active' => 'beranda', 'km_title' => ''));
$galeri = array(
	array('g1', 'Pengarahan Pusat Karir oleh Psikolog',  'g1 w2 t2'),
	array('g2', 'Pengarahan oleh Ka. P3M',               ''),
	array('g3', 'Suasana kegiatan pengarahan',           ''),
	array('g4', 'Sambutan Ketua UNIMAR AMNI Semarang',   ''),
	array('g5', 'Taruna menyiapkan peserta',             ''),
	array('g6', 'Psikolog memberikan materi kepada peserta', 'w2'),
	array('g7', 'Ka. P3M memberikan arahan',             ''),
	array('g8', 'Peserta seminar Pusat Karir',           ''),
);
?>
<!-- ================= HERO ================= -->
<section class="hero">
	<div class="wrap">
		<span class="tag rv"><i></i> Pusat Karir UNIMAR AMNI Semarang</span>
		<h1 class="rv d1">Wujudkan karir <em>maritim</em> impianmu.</h1>
		<p class="lead rv d2">Temukan lowongan dari perusahaan mitra, ikuti kegiatan pengembangan karir, dan terhubung dengan jejaring alumni Universitas Maritim AMNI Semarang.</p>
		<div class="btns rv d2">
			<a class="btn btn-gold" href="<?php echo base_url() ?>jobinfo">
				Lihat Job Info
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
			</a>
			<a class="btn btn-ghost" href="<?php echo base_url() ?>login/">Isi Tracer Study</a>
		</div>
	</div>
	<span class="scroll-hint" aria-hidden="true"></span>
</section>

<!-- ================= PROGRAM STUDI ================= -->
<div class="strip">
	<div class="wrap">
		<div class="box rv">
			<span class="label">Program Studi</span>
			<div class="chips">
				<span class="chip">Nautika</span>
				<span class="chip">Teknika</span>
				<span class="chip">Ketatalaksanaan Pelayaran Niaga &amp; Kepelabuhan</span>
				<span class="chip">Transportasi</span>
				<span class="chip">Teknik Transportasi Laut</span>
				<span class="chip">Teknik Mesin</span>
				<span class="chip">Teknik Keselamatan</span>
				<span class="chip">Manajemen Pelabuhan &amp; Logistik Maritim</span>
				<span class="chip">Perdagangan Internasional</span>
				<span class="chip">Bisnis Digital</span>
			</div>
		</div>
	</div>
</div>

<!-- ================= LAYANAN ================= -->
<section class="s" id="layanan">
	<div class="wrap">
		<div class="s-head center rv">
			<span class="eyebrow">Layanan Kami</span>
			<h2>Semua kebutuhan karirmu, di satu tempat</h2>
			<p>Dari informasi lowongan sampai pendataan alumni, Pusat Karir mendampingi langkahmu setelah lulus.</p>
		</div>
		<div class="grid3">
			<article class="card rv">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 8v4l3 2"/></svg></div>
				<h3>Tentang Pusat Karir</h3>
				<p>Kenali program, layanan, dan segala hal yang berhubungan dengan Pusat Karir UNIMAR AMNI Semarang.</p>
				<a class="more" href="<?php echo base_url() ?>tentang">Selengkapnya &rarr;</a>
			</article>
			<article class="card rv d1">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2M3 13h18"/></svg></div>
				<h3>Job Info</h3>
				<p>UNIMAR AMNI Semarang telah menjalin MoU dengan berbagai perusahaan. Lowongan terbaru kami bagikan di sini.</p>
				<a class="more" href="<?php echo base_url() ?>jobinfo">Cari lowongan &rarr;</a>
			</article>
			<article class="card rv d2">
				<div class="ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 20V10M10 20V4M16 20v-7M22 20H2"/></svg></div>
				<h3>Tracer Study</h3>
				<p>Pengolahan data alumni untuk memetakan perjalanan karir lulusan dan meningkatkan mutu pendidikan.</p>
				<a class="more" href="<?php echo base_url() ?>login/">Isi sekarang &rarr;</a>
			</article>
		</div>
	</div>
</section>

<!-- ================= JOB INFO ================= -->
<section class="s jobs" id="jobinfo">
	<div class="wrap">
		<div class="top">
			<div class="s-head rv">
				<span class="eyebrow">Lowongan Terbaru</span>
				<h2>Job Info untuk taruna &amp; alumni</h2>
			</div>
			<a class="btn btn-gold rv" href="<?php echo base_url() ?>jobinfo">Semua lowongan &rarr;</a>
		</div>

		<?php if (!empty($last)): foreach ($last as $row): ?>
		<article class="job rv">
			<div class="pic">
				<?php if (empty($row->file)): ?>
					<img src="<?php echo base_url() ?>assets/upload/jobinfo/no_image_thumb.png" alt="" loading="lazy">
				<?php else: ?>
					<img src="<?php echo base_url() . 'assets/upload/jobinfo/' . html_escape($row->file . $row->file_type) ?>" alt="<?php echo html_escape($row->nama) ?>" loading="lazy">
				<?php endif; ?>
			</div>
			<div class="body">
				<span class="badge">LOWONGAN BARU</span>
				<h3><?php echo html_escape($row->nama) ?></h3>
				<p><?php echo html_escape(km_cut($row->keterangan, 280)) ?></p>
				<div><a class="btn btn-gold" href="<?php echo base_url() ?>jobinfo">Lihat detail &rarr;</a></div>
			</div>
		</article>
		<?php endforeach; else: ?>
		<div class="empty rv">Belum ada lowongan yang dipublikasikan. Pantau terus halaman ini.</div>
		<?php endif; ?>
	</div>
</section>

<!-- ================= GALERI ================= -->
<section class="s" id="kegiatan">
	<div class="wrap">
		<div class="s-head rv">
			<span class="eyebrow">Kegiatan Terkini</span>
			<h2>Momen dari kegiatan Pusat Karir</h2>
			<p>Dokumentasi pengarahan dan seminar yang kami selenggarakan bersama psikolog, P3M, dan pimpinan kampus.</p>
		</div>
		<div class="gallery">
			<?php foreach ($galeri as $g): ?>
			<figure class="g <?php echo $g[2] ?> rv" role="button" tabindex="0" data-full="<?php echo $asset ?>img/<?php echo $g[0] ?>.jpg" data-alt="<?php echo html_escape($g[1]) ?>" style="margin:0">
				<img src="<?php echo $asset ?>img/<?php echo $g[0] ?>.jpg" alt="<?php echo html_escape($g[1]) ?>" loading="lazy">
				<figcaption><?php echo html_escape($g[1]) ?></figcaption>
			</figure>
			<?php endforeach; ?>
		</div>
		<div style="margin-top:34px;text-align:center">
			<a class="btn btn-gold" href="<?php echo base_url() ?>berita">Lihat semua kegiatan &rarr;</a>
		</div>
	</div>
</section>

<!-- ================= CTA ================= -->
<section class="cta-band">
	<div class="wrap">
		<div class="cta-box rv">
			<div>
				<h2>Alumni UNIMAR AMNI? Bantu kami lewat Tracer Study.</h2>
				<p>Data karirmu membantu kampus meningkatkan kualitas pendidikan dan membuka lebih banyak peluang kerja bagi adik tingkat.</p>
			</div>
			<a class="btn btn-gold" href="<?php echo base_url() ?>login/">Mulai isi Tracer Study</a>
		</div>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
