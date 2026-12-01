<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('km_header', array('km_active' => 'berita', 'km_title' => 'Kegiatan Terkini', 'km_solid' => true));
$rows = $data->result();
?>
<section class="ph">
	<div class="wrap">
		<div class="crumb"><a href="<?php echo base_url() ?>">Beranda</a> / Kegiatan Terkini</div>
		<h1>Kegiatan Terkini</h1>
		<p class="lead">Kegiatan yang telah dilakukan tim Pusat Karir UNIMAR AMNI Semarang.</p>
	</div>
</section>

<section class="pg">
	<div class="wrap">
		<?php if (empty($rows)): ?>
			<div class="empty">Belum ada kegiatan yang dipublikasikan.</div>
		<?php else: ?>
		<div class="posts">
			<?php foreach ($rows as $i => $row):
				$url = base_url() . 'welcome/detailberita/' . $row->id_berita;
				$img = empty($row->file) ? '' : base_url() . 'assets/upload/berita/' . $row->file . $row->file_type;
			?>
			<article class="post rv<?php echo ($i % 3) ? ' d' . ($i % 3) : '' ?>">
				<a class="thumb" href="<?php echo $url ?>" aria-label="<?php echo html_escape($row->nama) ?>">
					<?php if ($img): ?>
						<img src="<?php echo html_escape($img) ?>" alt="<?php echo html_escape($row->nama) ?>" loading="lazy">
					<?php else: ?>
						<div class="noimg"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="9" cy="10" r="2"/><path d="m21 16-5-5-8 8"/></svg></div>
					<?php endif; ?>
				</a>
				<div class="info">
					<div class="meta">
						<span><?php echo html_escape($row->tanggal) ?></span>
						<span>oleh <?php echo html_escape($row->uploader) ?></span>
					</div>
					<h3><a href="<?php echo $url ?>"><?php echo html_escape($row->nama) ?></a></h3>
					<?php if (!empty($row->keterangan)): ?>
					<p><?php echo html_escape(km_cut($row->keterangan, 140)) ?></p>
					<?php endif; ?>
					<a class="more" href="<?php echo $url ?>">Baca selengkapnya &rarr;</a>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<?php echo $pagination; ?>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
