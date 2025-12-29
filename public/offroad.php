<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Las CUSTOM</title>
	<link rel="stylesheet" href="css/offroad.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
	<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
	<link href="https://fonts.googleapis.com/css2?family=Black+Ops+One&display=swap" rel="stylesheet">
	<?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
	<?php include __DIR__ . '/../text/offroad_textos.php'; ?>
</head>

<body>

	<h1 id="titDepor">Aventureros natos!</h1>
	<div id="contenedor">
		<div id="textOffroad"><?php echo mostrarHistoria(); ?></div>
		<div id="logos">
			<a href="#yamaha"><img class="logo" src="images/yamahaoffroad.png" alt="Logo Yamaha"></a>
			<a href="#kawasaki"><img class="logo" src="images/kawaoffroad.png" alt="Logo Kawasaki"></a>
			<a href="#husqvarna"><img class="logo" src="images/husqoffroad.png" alt="Logo Husqvarna"></a>
			<a href="#honda"><img class="logo" src="images/hondaoffroad.png" alt="Logo Honda"></a>
			<a href="#suzuki"><img class="logo" src="images/suzukioffroad.png" alt="Logo Suzuki"></a>
			<a href="#ktm"><img class="logo" src="images/ktmoffroad.png" alt="Logo KTM"></a>
		</div>
		<div><img class="imagenOff" src="images/offroad1.jpg" alt="Off-Road Arena"></div>
		<div><img class="imagenOff" src="images/offroad2.jpg" alt="Off-Road Tierra"></div>
	</div>
	<div style="height: 200px;"></div>

	<!--YAMAHA OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div  id="yamaha" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/YamahaXT1200Z1.webp" alt="Yamaha XT1200Z"><span class="alt-text"></span></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/YamahaTenere7001.webp" alt="Yamaha Tenere 700"><span class="alt-text"></span></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/YamahaYZ450F1.webp" alt="Yamaha YZ450F"><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/YamahaYZ2501.webp" alt="Yamaha YZ250"><span class="alt-text"></span></div>
		</div>
		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>YAMAHA</h3></div>
			<div class="contenido"><?php echo mostrarYamaha(); ?></div>
		</div>
	</div>

	<!--KAWASAKI OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div  id="kawasaki" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/KawasakiKX4501.webp" alt="Kawasaki KX450"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/KawasakiKX2501.webp" alt="Kawasaki KX250"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/KawasakiVersys-X3001.webp" alt="Kawasaki Versys-X300"></a><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/KawasakiKLX450R1.webp" alt="Kawasaki KLX 450R"></a><span class="alt-text"></span></div>
		</div>

		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>KAWASAKI</h3></div>
			<div class="contenido"><?php echo mostrarKawasaki(); ?></div>
		</div>
	</div>

	<!--HUSQVARNA OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div id="husqvarna" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/HusqvarnaNorden9011.webp" alt="Husqvarna Norden 901"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/Husqvarna701Enduro1.webp" alt="Husqvarna 701 Enduro"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/HusqvarnaTE3001.webp" alt="Husqvarna TE 300"></a><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/HusqvarnaFE5011.webp" alt="Husqvarna FE 501"></a><span class="alt-text"></span></div>
		</div>

		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>HUSQVARNA</h3></div>
			<div class="contenido"><?php echo mostrarVarna(); ?></div>
		</div>
	</div>

	<!--HONDA OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div id="honda" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/HondaAfricaTwin1.webp" alt="Honda Africa Twin"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/HondaTransalp7501.webp" alt="Honda Transalp 750"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/HondaCRF300Rally1.webp" alt="Honda CRF300 Rally"></a><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/HondaCB500X1.webp" alt="Honda CB500X"></a><span class="alt-text"></span></div>
		</div>

		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>HONDA</h3></div>
			<div class="contenido"><?php echo mostrarHonda(); ?></div>
		</div>
	</div>

	<!--SUZUKI OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div id="suzuki" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/SuzukiV-Strom1050DE1.webp" alt="Suzuki V-Strom 1050DE"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/SuzukiV-Strom800DE1.webp" alt="Suzuki V-Strom 800DE"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/SuzukiV-Strom650XT1.webp" alt="Suzuki V-Strom 650XT"></a><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/SuzukiRM-Z4501.webp" alt="Suzuki RM-Z450"></a><span class="alt-text"></span></div>
		</div>

		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>SUZUKI</h3></div>
			<div class="contenido"><?php echo mostrarSuzuki(); ?></div>
		</div>
	</div>

	<!--KTM OFF-ROAD------------------------------------------------------------------------------------------------------------------------------------->
	<div  id="ktm" class="caja_info">
		<div class="caja_img"><!--IMAGENES HEXAGONALES MOTOS--->
			<div class="hexagonal imagen1"><img src="images/bbdd/KTM890AdventureR1.webp" alt="KTM 890 Adventure R"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen2"><img src="images/bbdd/KTM1290SuperAdventureR1.webp" alt="KTM 1290 SuperAdventure R"><span class="alt-text"></span></a></div>
			<div class="hexagonal imagen3"><img src="images/bbdd/KTM690EnduroR1.webp" alt="KTM 690 Enduro R"></a><span class="alt-text"></span></div>
			<div class="hexagonal imagen4"><img src="images/bbdd/KTM450RallyReplica1.webp" alt="KTM 450 RallyReplica"></a><span class="alt-text"></span></div>
		</div>

		<div class="caja_txt"><!--DESCRIPCIÓN------------------>
			<div class="titulo"><h3>KTM</h3></div>
			<div class="contenido"><?php echo mostrarKTM(); ?></div>
		</div>
	</div>
	<div id="lightbox" class="lightbox">
    <span class="close">&times;</span>
    <img class="lightbox-img" src="" alt="Imagen ampliada">
</div>
	<script src="js/offroad.js"></script>
</body>

</html>