<?php defined('BASEPATH') OR exit('No direct script access allowed');
$this->load->view('km_header', array('km_active' => 'jobinfo', 'km_title' => 'Job Info', 'km_solid' => true));
$rows = $data->result();
?>
<section class="ph">
	<div class="wrap">
		<div class="crumb"><a href="<?php echo base_url() ?>">Beranda</a> / Job Info</div>
		<h1>Lowongan kerja untuk taruna &amp; alumni</h1>
		<p class="lead">Pusat informasi lowongan kerja dari perusahaan mitra Pusat Karir UNIMAR AMNI Semarang.</p>
	</div>
</section>

<section class="pg">
	<div class="wrap">
		<?php if (empty($rows)): ?>
			<div class="empty">Belum ada lowongan yang dipublikasikan. Pantau terus halaman ini.</div>
		<?php else: ?>
		<div class="posts">
			<?php foreach ($rows as $i => $row):
				$img = empty($row->file) ? '' : base_url() . 'assets/upload/jobinfo/' . $row->file . $row->file_type;
			?>
			<article class="post poster rv<?php echo ($i % 3) ? ' d' . ($i % 3) : '' ?>">
				<?php if ($img): ?>
				<button type="button" class="thumb" data-lb data-full="<?php echo html_escape($img) ?>" data-alt="<?php echo html_escape($row->nama) ?>" aria-label="Perbesar poster">
					<img src="<?php echo html_escape($img) ?>" alt="<?php echo html_escape($row->nama) ?>" loading="lazy">
				</button>
				<?php else: ?>
				<div class="thumb" style="cursor:default"><div class="noimg"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="7" width="18" height="13" rx="2"/><path d="M8 7V5a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg></div></div>
				<?php endif; ?>
				<div class="info">
					<div class="meta">
						<span><?php echo html_escape($row->tanggal) ?></span>
						<span>oleh <?php echo html_escape($row->uploader) ?></span>
					</div>
					<h3><?php echo html_escape($row->nama) ?></h3>
					<?php if (!empty($row->keterangan)): ?>
					<p><?php echo html_escape(km_cut($row->keterangan, 160)) ?></p>
					<?php endif; ?>
				</div>
			</article>
			<?php endforeach; ?>
		</div>
		<?php endif; ?>

		<?php echo $pagination; ?>
	</div>
</section>
<?php $this->load->view('km_footer'); ?>
