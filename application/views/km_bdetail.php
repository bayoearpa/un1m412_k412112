<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('km_header', array('km_active' => 'berita', 'km_title' => 'Kegiatan Terkini', 'km_solid' => true));
?>
<section class="ph">
	<div class="wrap">
		<div class="crumb"><a href="<?php echo base_url() ?>">Beranda</a> / <a href="<?php echo base_url() ?>berita">Kegiatan Terkini</a> / Detail</div>
		<h1>Kegiatan Terkini</h1>
		<p class="lead">Dokumentasi kegiatan tim Pusat Karir UNIMAR AMNI Semarang.</p>
	</div>
</section>

<section class="pg">
	<div class="wrap">
		<?php if (empty($berita)): ?>
			<div class="empty">Kegiatan tidak ditemukan.</div>
		<?php else: foreach ($berita as $row):
			$img = empty($row->file) ? '' : base_url() . 'assets/upload/berita/' . $row->file . $row->file_type;
			$k   = (string) $row->keterangan;
			// Jika isi murni teks, jaga baris baru; jika sudah berisi HTML (editor), tampilkan apa adanya seperti sebelumnya.
			$isi = ($k === strip_tags($k)) ? nl2br(html_escape($k)) : $k;
		?>
		<article class="article rv">
			<?php if ($img): ?>
			<img class="cover" src="<?php echo html_escape($img) ?>" alt="<?php echo html_escape($row->nama) ?>" data-lb data-full="<?php echo html_escape($img) ?>">
			<?php endif; ?>
			<div class="in">
				<div class="meta">
					<span><?php echo html_escape($row->tanggal) ?></span>
					<span>oleh <?php echo html_escape($row->uploader) ?></span>
				</div>
				<h2><?php echo html_escape($row->nama) ?></h2>
				<div class="prose"><?php echo $isi ?></div>
				<a class="back" href="<?php echo base_url() ?>berita">&larr; Kembali ke daftar kegiatan</a>
			</div>
		</article>
		<?php endforeach; endif; ?>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
