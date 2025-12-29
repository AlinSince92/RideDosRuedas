<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="utf-8">
	<title>Touring</title>
	<link rel="stylesheet" href="css/touring.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
	<?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
	<?php include __DIR__ . '/../text/touring_textos.php'; ?>
</head>

<body>
	<div style="height: 80px;"></div>
	<div class="contenedor-tour">
		<h1 id="titTouring">Hasta donde lleve la carretera</h1>
		<div id="textTouring"><?php echo mostrarHistoria(); ?></div>

		<div class="fila-marcas">
			<a href="#bmwTour" class="marca-logo"><img src="images/bmwredondo.png" alt="BMW"></a>
			<a href="#kawaTour" class="marca-logo"><img src="images/kawacustom.png" alt="Kawasaki"></a>
			<a href="#hondaTour" class="marca-logo"><img src="images/hondacustom.png" alt="Honda"></a>
			<a href="#suzukiTour" class="marca-logo"><img src="images/suzukicustom.png" alt="Suzuki"></a>
			<a href="#yamahaTour" class="marca-logo"><img src="images/yamaharedondo.png" alt="Yamaha"></a>
		</div>

		<!-- Sección BMW -->
		 <div style="height: 100px;"></div>
		<h2 class="marca" id="bmwTour">BMW</h2>
		<div class="info">
			<div class="historia"><?php echo mostrarBMW(); ?></div>
			<div class="fotos">
				<img src="images/bbdd/BMWK1600GTL1.webp" alt="BMW K1600GTL">
				<img src="images/bbdd/BMWK1600B1.webp" alt="BMW K1600B">
				<img src="images/bbdd/BMWR1250RT1.webp" alt="BMW R1250RT">
				<img src="images/bbdd/BMWF800GT1.webp" alt="BMW F800GT">
			</div>
		</div>

		<!-- Kawasaki -->
		<h2 class="marca" id="kawaTour">KAWASAKI</h2>
		<div class="info">
			<div class="historia"><?php echo mostrarKawasaki(); ?></div>
			<div class="fotos">
				<img src="images/bbdd/KawasakiVersys10001.webp" alt="Versys 1000">
				<img src="images/bbdd/KawasakiZ1000SX1.webp" alt="Z1000SX">
				<img src="images/bbdd/Kawasaki1400GTR1.webp" alt="1400GTR">
				<img src="images/bbdd/KawasakiVN1700Voyager1.webp" alt="VN1700 Voyager">
			</div>
		</div>

		<!-- Honda -->
		<h2 class="marca" id="hondaTour">HONDA</h2>
		<div class="info">
			<div class="historia"><?php echo mostrarHonda(); ?></div>
			<div class="fotos">
				<img src="images/bbdd/HondaNT11001.webp" alt="NT1100">
				<img src="images/bbdd/HondaGL1800GoldWing1.webp" alt="Gold Wing">
				<img src="images/bbdd/HondaVFR12001.webp" alt="VFR1200">
				<img src="images/bbdd/HondaCBF1000F1.webp" alt="CBF1000F">
			</div>
		</div>

		<!-- Suzuki -->
		<h2 class="marca" id="suzukiTour">SUZUKI</h2>
		<div class="info">
			<div class="historia"><?php echo mostrarSuzuki(); ?></div>
			<div class="fotos">
				<img src="images/bbdd/SuzukiGSX-S1000GT1.webp" alt="GSX-S1000GT">
				<img src="images/bbdd/SuzukiGSX-S1000GX1.webp" alt="GSX-S1000GX">
				<img src="images/bbdd/SuzukiGSX1250F1.webp" alt="GSX1250F">
				<img src="images/bbdd/SuzukiV-Strom1050Tech1.webp" alt="V-Strom 1050">
			</div>
		</div>

		<!-- Yamaha -->
		<h2 class="marca" id="yamahaTour">YAMAHA</h2>
		<div class="info">
			<div class="historia"><?php echo mostrarYamaha(); ?></div>
			<div class="fotos">
				<img src="images/bbdd/YamahaFJR13001.webp" alt="FJR1300">
				<img src="images/bbdd/YamahaTracer9GT1.webp" alt="Tracer 9 GT">
				<img src="images/bbdd/YamahaNikenGT1.webp" alt="Niken GT">
				<img src="images/bbdd/YamahaTracer7GT1.webp" alt="Tracer 7 GT">
			</div>
		</div>
	</div>
	<div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" src="" alt="Imagen ampliada">
</div>


	<script src="js/touring.js"></script>
</body>
</html>
