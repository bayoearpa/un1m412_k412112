<?php defined('BASEPATH') OR exit('No direct script access allowed');
/*
 * Header bersama (halaman publik Pusat Karir).
 * Variabel opsional: $km_title (judul tab), $km_active (beranda|tentang|jobinfo|berita|kontak), $km_solid (true = navbar langsung solid)
 */
$km_title  = isset($km_title) ? $km_title . ' | ' : '';
$km_active = isset($km_active) ? $km_active : '';
$km_solid  = !empty($km_solid);
$asset     = base_url() . 'assets/karir/';
if (!function_exists('km_cut')) {
	/* Potong teks (tanpa HTML) agar aman walau ekstensi mbstring tidak aktif. */
	function km_cut($text, $max) {
		$t = trim(preg_replace('/\s+/', ' ', strip_tags((string) $text)));
		if (function_exists('mb_strimwidth')) { return mb_strimwidth($t, 0, $max, '…', 'UTF-8'); }
		return strlen($t) > $max ? substr($t, 0, $max - 3) . '...' : $t;
	}
}
if (!function_exists('km_on')) { function km_on($a, $b) { return $a === $b ? ' class="on"' : ''; } }
?><!DOCTYPE html>
<html lang="id">
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?php echo html_escape($km_title) ?>Pusat Karir UNIMAR AMNI Semarang</title>
	<meta name="description" content="Pusat Karir Universitas Maritim AMNI Semarang: info lowongan kerja, kegiatan, dan tracer study alumni.">
	<meta name="theme-color" content="#06142b">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
	<link rel="stylesheet" href="<?php echo $asset ?>css/modern.css?v=2">
</head>
<body class="km">

<header class="km-nav<?php echo $km_solid ? ' scrolled solid' : '' ?>" id="kmNav">
	<div class="wrap bar">
		<a class="brand" href="<?php echo base_url() ?>" aria-label="Pusat Karir UNIMAR AMNI Semarang">
			<img src="<?php echo $asset ?>img/logo.png" alt="Pusat Karir UNIMAR AMNI Semarang">
		</a>
		<button class="km-burger" id="kmBurger" aria-label="Buka menu" aria-expanded="false" aria-controls="kmMenu"><span></span></button>
		<ul class="km-menu" id="kmMenu">
			<li><a<?php echo km_on($km_active, 'beranda') ?> href="<?php echo base_url() ?>">Beranda</a></li>
			<li><a<?php echo km_on($km_active, 'tentang') ?> href="<?php echo base_url() ?>tentang">Tentang</a></li>
			<li><a<?php echo km_on($km_active, 'jobinfo') ?> href="<?php echo base_url() ?>jobinfo">Job Info</a></li>
			<li><a<?php echo km_on($km_active, 'berita') ?> href="<?php echo base_url() ?>berita">Kegiatan Terkini</a></li>
			<li><a<?php echo km_on($km_active, 'kontak') ?> href="<?php echo base_url() ?>kontak">Kontak</a></li>
			<li class="cta"><a href="<?php echo base_url() ?>login/">Tracer Study</a></li>
		</ul>
	</div>
</header>

<main>
