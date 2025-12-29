<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Naked</title>
    <link rel="stylesheet" href="css/naked.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Righteous&display=swap" rel="stylesheet">
    <?php include $_SERVER['DOCUMENT_ROOT'] . "/ridedosruedas/public/includes/header.php"; ?>
    <?php include __DIR__ . '/../text/naked_textos.php'; ?>

</head>

<body>

    <div id="titNaked" class="naked visible">
        <p>Radicalmente hábiles</p>
    </div>

    
    
        <div id="textNaked" class="naked"><?php mostrarHistoria(); ?></div>
        <div class="logos">
            <a href="#hondaNaked"><img class="logo" id="honda" src="images/hondanaked.jpg" /></a>
            <a href="#suzukiNaked"><img class="logo" id="suzuki" src="images/suzukinaked.jpg" /></a>
            <a href="#kawaNaked"><img class="logo" id="kawa" src="images/kawanaked.jpg" /></a>
            <a href="#ducatiNaked"><img class="logo" id="ducati" src="images/ducatinaked.jpg" /></a>
            <a href="#triumphNaked"><img class="logo" id="triumph" src="images/triumphnaked.jpg" /></a>
            <a href="#yamahaNaked"><img class="logo" id="yamaha" src="images/yamahanaked.jpg" /></a>
            
        </div>
        <button onclick="intercambiar()">Click</button>
    </div>
    <div id="division1" style="height: 1000px;"></div>

    <!--Titulo de la seccion Honda y texto importado-->
    <h2 class="marca" id="hondaNaked">HONDA</h2>
    <div class="info">
        <div class="historia" id="storyHonda"><?php mostrarHonda(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/HondaCB1000Hornet1.webp" alt="CB1000 Hornet"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/HondaCB750Hornet1.webp" alt="CB750 Hornet"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/HondaCB650R1.webp" alt="CB650R"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/HondaCL5001.webp" alt="CL500"><span class="alt-text"></span></div>
        </div>
    </div>

    <div id="division"></div>

    <!--Titulo de la seccion Kawasaki y texto importado-->
    <h2 class="marca" id="kawaNaked">KAWASAKI</h2>
    <div class="info">
        <div class="historia" id="storyKawa"><?php mostrarKawasaki(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/KawasakiZH21.webp" alt="Z-H2"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/KawasakiZ9001.webp" alt="Z-900"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/KawasakiZ900RS1.webp" alt="Z-900RS"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/KawasakiZ650RS1.webp" alt="Z-650RS"><span class="alt-text"></span></div>
        </div>
    </div>
    </div>

    <div id="division"></div>

    <!--Titulo de la seccion Ducati y texto importado-->
    <h2 class="marca" id="ducatiNaked">DUCATI</h2>
    <div class="info">
        <div class="historia" id="storyDucati"><?php mostrarDucati(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/DucatiStreetfighterV4S1.webp" alt="Streetfighter V4S"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/DucatiStreetfighterV2S1.webp" alt="Streetfighter V2S"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/DucatiMonster1200R1.webp" alt="Monster 1200R"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/DucatiScrambler11001.webp" alt="Scrambler 1100"><span class="alt-text"></span></div>
        </div>
    </div>
    </div>

    <div id="division"></div>

    <!--Titulo de la seccion Suzuki y texto importado-->
    <h2 class="marca" id="suzukiNaked">SUZUKI</h2>
    <div class="info">
        <div class="historia" id="storySuzuki"><?php mostrarSuzuki(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/SuzukiGSX-S10001.webp" alt="GSX-S 1000"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/SuzukiGSX-8S1.webp" alt="GSX-8S"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/SuzukiGSX-S7501.webp" alt="GSX-S 750"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/SuzukiSV6501.webp" alt="SV-650"><span class="alt-text"></span></div>
        </div>
    </div>
    </div>

    <div id="division"></div>

    <!--Titulo de la seccion Suzuki y texto importado-->
    <h2 class="marca" id="yamahaNaked">YAMAHA</h2>
    <div class="info">
        <div class="historia" id="storyYamaha"><?php mostrarYamaha(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/YamahaMT-101.webp" alt="MT-10"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/YamahaMT-09SP1.webp" alt="MT-09 SP"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/YamahaXSR9001.webp" alt="XSR 900"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/YamahaXSR7001.webp" alt="XSR 700"><span class="alt-text"></span></div>
        </div>
    </div>
    </div>

    <div id="division"></div>

    <!--Titulo de la seccion Triumph y texto importado-->
    <h2 class="marca" id="triumphNaked">TRIUMPH</h2>
    <div class="info">
        <div class="historia" id="storyTriumph"><?php mostrarTriumph(); ?></div>
        <div class="fotos">
            <div class="rectangulo foto1"><img src="images/bbdd/TriumphSpeedTriple1200RS1.webp" alt="Triple 1200RS"><span class="alt-text"></span></div>
            <div class="rectangulo foto2"><img src="images/bbdd/TriumphStreetTriple765RS1.webp" alt="Triple 765RS"><span class="alt-text"></span></div>
            <div class="rectangulo foto3"><img src="images/bbdd/TriumphSpeedTwin1200RS1.webp" alt="SpeedTwin 1200RS"><span class="alt-text"></span></div>
            <div class="rectangulo foto4"><img src="images/bbdd/TriumphSpeed4001.webp" alt="Speed 400"><span class="alt-text"></span></div>
        </div>
    </div>
    </div>

    <div id="division"></div>

    <script src="js/naked.js"></script>
</body>

</html>