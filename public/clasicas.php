<!DOCTYPE html>
<html lang="es">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Clasicas</title>
	<link rel="stylesheet" href="css/clasicas.css">
	<link href="https://fonts.googleapis.com/css2?family=Dancing+Script&display=swap" rel="stylesheet">
	<?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
	<?php include __DIR__ . '/../text/clasicas_textos.php'; ?>
</head>

<body>
	<div style="height: 80px;"></div>
	<h1 id="titClasi">Espiritu libre!</h1>
	<div id="contenedor">
		<div id="textClasicas"><?php echo mostrarHistoria(); ?></div>
		<div id="logos">
			<div id="revolver"></div>
			<div id="div1"><a href="#harley"><img class="logo" src="images/harley-logo.png" alt="Logo Yamaha"></a></div>
			<div id="div2"><a href="#indian"><img class="logo" src="images/indian-logo.png" alt="Logo Kawasaki"></a></div>
			<div id="div3"><a href="#triumph"><img class="logo" src="images/triumph-logo.png" alt="Logo Ducati"></a></div>
			<div id="div4"><a href="#honda"><img class="logo" src="images/hondacustom.png" alt="Logo Honda"></a></div>
			<div id="div5"><a href="#suzuki"><img class="logo" src="images/suzukicustom.png" alt="Logo Suzuki"></a></div>
			<div id="div6"><a href="#kawasaki"><img class="logo" src="images/kawacustom.png" alt="Logo Kawasaki Agusta"></a></div>
		</div>
	</div>
	<div id="division"></div>

	<!--SECCION HARLEY, DESCRIPCION, IMAGENES-->
	
	<div class="info">
		<h2 class="marca" id="harley">Harley-Davidson</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/Harley-DavidsonStreetBob1.webp" alt="Street Bob">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/Harley-DavidsonLowRiderS1.webp" alt="Low Rider S">
			</div>
		</div>
		<div class="historia" id="storyHarley"><?php echo mostrarHarley(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/Harley-DavidsonFatBoy1.webp" alt="Fat Boy">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/Harley-DavidsonHeritageClassic1.webp" alt="Heritage Classic">
			</div>
		</div>
	</div>
	<div class="espacio"></div>

	<!--SECCION INDIAN, DESCRIPCION, IMAGENES-->

	<div class="info">
		<h2 class="marca" id="indian">Indian Motorcycle</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/IndianMotorcycleScout1.webp" alt="Scout">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/IndianMotorcycleScoutSixty1.webp" alt="Scout Sixty">
			</div>
		</div>
		<div class="historia" id="storyIndian"><?php echo mostrarIndian(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/IndianMotorcycleChiefDarkHorse1.webp" alt="Chief Dark Horse">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/IndianMotorcycleSpringfield1.webp" alt="Springfield">
			</div>
		</div>
	</div>
	<div class="espacio"></div>

	<!--SECCION TRIUMPH, DESCRIPCION, IMAGENES-->
	
	<div class="info">
		<h2 class="marca" id="triumph">Triumph</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/TriumphRocket3StormR1.webp" alt="Rocket 3 Storm R">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/TriumphBonnevilleBobber1.webp" alt="Boneville Bobber">
			</div>
		</div>
		<div class="historia" id="storyTriumph"><?php echo mostrarTriumph(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/TriumphBonnevilleT1201.webp" alt="Boneville T120">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/TriumphThunderbirdStorm1.webp" alt="Thunderbird Storm">
			</div>
		</div>
	</div>
	<div class="espacio"></div>

	<!--SECCION HONDA, DESCRIPCION, IMAGENES-->
	
	<div class="info">
		<h2 class="marca" id="honda">Honda</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/HondaRebel11001.webp" alt="Rebel 1100">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/HondaRebel5001.webp" alt="Rebel 500">
			</div>
		</div>
		<div class="historia" id="storyHonda"><?php echo mostrarHonda(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/HondaVT1300CX1.webp" alt="VT 1300 CX">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/HondaShadowVT7501.webp" alt="VT 750 DC Shadow">
			</div>
		</div>
	</div>
	<div class="espacio"></div>

	<!--SECCION SUZUKI, DESCRIPCION, IMAGENES-->
	
	<div class="info">
		<h2 class="marca" id="suzuki">Suzuki</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/SuzukiIntruderM1800R1.webp" alt="Intruder M1800R">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/SuzukiIntruderC1800R1.webp" alt="Intruder C1800R">
			</div>
		</div>
		<div class="historia" id="storySuzuki"><?php echo mostrarSuzuki(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/Suzuki IntruderC1500T1.webp" alt="Intruder C1500T">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/SuzukiIntruderC8001.webp" alt="Intruder C800">
			</div>
		</div>
	</div>

	<div class="espacio"></div>
	<!--SECCION KAWASAKI, DESCRIPCION, IMAGENES-->
	
	<div class="info">
		<h2 class="marca" id="kawasaki">Kawasaki</h2>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/KawasakiVN900Classic1.webp" alt="VN900 Classic">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/KawasakiVulcanS1.webp" alt="Vulcan S">
			</div>
		</div>
		<div class="historia" id="storyKawasaki"><?php echo mostrarKawasaki(); ?></div>
		<div class="lateral">
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/KawasakiEliminator5001.webp" alt="Eliminator 500">
			</div>
			<div class="img-container">
				<img class="clasicas" src="images/bbdd/KawasakiW8001.webp" alt="W800">
			</div>
		</div>
	</div>
	<div id="lightbox" class="lightbox">
		<span class="close">&times;</span>
		<img class="lightbox-img" src="" alt="Imagen ampliada">
	</div>
	<script src="js/clasicas.js"></script>
</body>

</html>