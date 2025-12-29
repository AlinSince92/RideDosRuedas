<!DOCTYPE html>
<html>

<head>
	<title>Motos deportivas</title>
	<link rel="stylesheet" href="css/deportivas.css">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
	<?php include __DIR__ . '/../text/deportivas_textos.php'; ?>
</head>

<body>
	
	<script src="js/deportivas.js"></script>
	<div style="height: 70px;"></div>
	<h1 id="titDepor">AL LIMITE!</h1>
	<div style="height: 10px;"></div> <!--Separacion entre titulo y texto-->
	<div id="contenedor">
		<div id="textSport"><?php echo mostrarHistoria(); ?></div>
		<div id="logos">
			<div id="div1"><a href="#yamahaR"><img class="logo" src="images/yamaha-logo.jpg" alt="Logo Yamaha"></a></div>
			<div id="div2"><a href="#kawaR"><img class="logo" src="images/kawasaki-logo.jpg" alt="Logo Kawasaki"></a></div>
			<div id="div3"><a href="#ducatiR"><img class="logo" src="images/ducati-logo.jpg" alt="Logo Ducati"></a></div>
			<div id="div4"><a href="#hondaR"><img class="logo" src="images/honda-logo.jpg" alt="Logo Honda"></a></div>
			<div id="div5"><a href="#suzukiR"><img class="logo" src="images/suzuki-logo.jpg" alt="Logo Suzuki"></a></div>
			<div id="div6"><a href="#agustaR"><img class="logo" src="images/agusta-logo.jpg" alt="Logo MV Agusta"></a></div>
		</div>
	</div>

	<div style="height: 30px;"></div>
	<div class="nombre_marca" id="yamahaR">Yamaha</div>
	<div class="bloque-marca" id="yamaha">
		<div class="imagenes">
			<img src="images/bbdd/YamahaR11.webp" alt="Yamaha R1">
			<img src="images/bbdd/YamahaR71.webp" alt="Yamaha R7">
			<img src="images/bbdd/YamahaR71.webp" alt="Yamaha R7">
			<img src="images/bbdd/YamahaR91.webp" alt="Yamaha R9">
		</div>
		<div class="historia">
			<?php echo mostrarYamaha(); ?>
		</div>
	</div>
<div style="height: 30px;"></div>
	<div class="nombre_marca" id="kawaR">Kawasaki</div>
	<div class="bloque-marca" id="kawasaki">
		<div class="imagenes">
			<img src="images/bbdd/KawasakiZX-10R1.webp" alt="Kawasaki ZX-10R">
			<img src="images/bbdd/KawasakiZX-6R1.webp" alt="Kawasaki ZX-6R">
			<img src="images/bbdd/KawasakiZX-4RR1.webp" alt="Kawasaki ZX-4RR">
			<img src="images/bbdd/KawasakiH21.webp" alt="Kawasaki H2">
		</div>
		<div class="historia">
			<?php echo mostrarKawasaki(); ?>
		</div>
	</div>
<div style="height: 30px;"></div>
	<div class="nombre_marca" id="ducatiR">Ducati</div>
	<div class="bloque-marca" id="ducati">
		<div class="imagenes">
			<img src="images/bbdd/DucatiPanigaleV4S1.webp" alt="Ducati Panigale V4S">
			<img src="images/bbdd/DucatiDesmosediciRR1.webp" alt="Ducati Desmosedici RR">
			<img src="images/bbdd/DucatiPanigaleV2S1.webp" alt="Ducati Panigale V2S">
			<img src="images/bbdd/DucatiSuperSport9501.webp" alt="Ducati SuperSport 950">
		</div>
		<div class="historia">
			<?php echo mostrarDucati(); ?>
		</div>
	</div>
<div style="height: 30px;"></div>
	<div class="nombre_marca" id="hondaR">Honda</div>
	<div class="bloque-marca" id="honda">
		<div class="imagenes">
			<img src="images/bbdd/HondaCBR1000RR-R1.webp" alt="Honda CBR1000RR-R">
			<img src="images/bbdd/HondaCBR650R1.webp" alt="Honda CBR650R">
			<img src="images/bbdd/HondaCBR500R1.webp" alt="Honda CBR500R">
			<img src="images/bbdd/HondaCBR600RR1.webp" alt="Honda CBR600RR">
		</div>
		<div class="historia">
			<?php echo mostrarHonda(); ?>
		</div>
	</div>
<div style="height: 30px;"></div>
	<div class="nombre_marca" id="suzukiR">Suzuki</div>
	<div class="bloque-marca" id="suzuki">
		<div class="imagenes">
			<img src="images/bbdd/SuzukiGSX-R1000R1.webp" alt="Suzuki GSX-R1000R">
			<img src="images/bbdd/SuzukiGSX-R6001.webp" alt="Suzuki GSX-R600">
			<img src="images/bbdd/SuzukiHayabusa13001.webp" alt="Suzuki Hayabusa 1300">
			<img src="images/bbdd/SuzukiGSX-8R1.webp" alt="Suzuki GSX-8R">
		</div>
		<div class="historia">
			<?php echo mostrarSuzuki(); ?>
		</div>
	</div>
<div style="height: 30px;"></div>
	<div class="nombre_marca" id="agustaR">MV Agusta</div>
	<div class="bloque-marca" id="agusta">
		<div class="imagenes">
			<img src="images/bbdd/MVAgustaF410001.webp" alt="MV Agusta F4-1000">
			<img src="images/bbdd/MVAgustaF3RR1.webp" alt="MV Agusta F3-RR">
			<img src="images/bbdd/MVAgustaSuperveloce10001.webp" alt="MV Agusta Superveloce 1000">
			<img src="images/bbdd/MVAgustaSuperveloce8001.webp" alt="MV Agusta Superveloce 800">
		</div>
		<div class="historia">
			<?php echo mostrarAgusta(); ?>
		</div>
	</div>

	


	<script src="deportivas.js"></script>
</body>

</html>