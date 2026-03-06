<?php

require_once("modelo/Link.php");

echo '<link rel="stylesheet" href="k.css">';

function desenharBotao($tabela){

    print("'<div class='dropdown'>
<button class='dropbtn'>Tabela</button>
<div class='dropText'>");
foreach($tabela as $t){
    print ("<span><img src='" . $t->getLinkImg() . "' width='20' height='20'>". $t->getInfo() . "</span>");
}
print("</div>
</div>'");

}

$times = array();
$bandas = array();
$artistas = array();
$jogadores = array();
$tabela = array();

//TIMES

$gremio = new Link();
$gremio->setInfo("Grêmio");
$gremio->setLinkImg("https://p2.trrsf.com/image/fget/cf/1200/1600/middle/images.terra.com/2023/04/22/1361410195-gremio-futebol-clube.png");
array_push($times, $gremio);

$inter = new Link();
$inter->setInfo("Inter");
$inter->setLinkImg("https://a.espncdn.com/combiner/i?img=/i/teamlogos/soccer/500/1936.png");
array_push($times, $inter);

$chapeco = new Link();
$chapeco->setInfo("Chapecoense");
$chapeco->setLinkImg("https://upload.wikimedia.org/wikipedia/commons/6/61/S%C3%ADmbolo_Chapecoense_sem_estrelas.svg");
array_push($times, $chapeco);


//BANDAS

$acdc = new Link();
$acdc->setInfo("AC/DC");
$acdc->setLinkImg("https://1000logos.net/wp-content/uploads/2016/10/ACDC-Logo.png");
array_push($bandas, $acdc);

$guns = new Link();
$guns->setInfo("Guns n Roses");
$guns->setLinkImg("https://gartic.com.br/imgs/mural/da/dayllonn/guns-n-roses-logo.png");
array_push($bandas, $guns);

$red = new Link();
$red->setInfo("Red Hot Chili Peppers");
$red->setLinkImg("https://logosmarcas.net/wp-content/uploads/2022/01/Red-Hot-Chili-Peppers-Logo.png");
array_push($bandas, $red);

//JOGADORES

$CR7 = new Link();
$CR7->setInfo("Cristiano Ronaldo");
$CR7->setLinkImg("https://upload.wikimedia.org/wikipedia/commons/8/8c/Cristiano_Ronaldo_2018.jpg");
array_push($jogadores, $CR7);    

$messi = new Link();
$messi->setInfo("Lionel Messi");
$messi->setLinkImg("https://diariodepernambuco.com.br/dpmais/wp-content/uploads/2025/11/Lionel-Messi.webp");
array_push($jogadores, $messi);

$neymar = new Link();
$neymar->setInfo("Neymar Jr");
$neymar->setLinkImg("https://sportbuzz.com.br/wp-content/uploads/2024/07/httpssportbuzz.com_.brmediauploadsselecao-brasileira-neymar-foca-na-copa-do-mundo.jpg");
array_push($jogadores, $neymar);

//ARTISTAS

$cb = new Link();
$cb->setInfo("Chico Buarque");
$cb->setLinkImg("https://cdn.jornalopcao.com.br/assets/2014/06/100_9002.jpg");
array_push($artistas, $cb);

$djavan = new Link();
$djavan->setInfo("Djavan");
$djavan->setLinkImg("https://i.scdn.co/image/ab67616d00001e0225b58a31f35a0878c3254a23");
array_push($artistas, $djavan);

$BK = new Link();
$BK->setInfo("BK");
$BK->setLinkImg("https://wikifavelas.com.br/images/a/aa/Bk.jpg");
array_push($artistas, $BK);

array_push($tabela, $times);
array_push($tabela, $bandas);
array_push($tabela, $artistas);
array_push($tabela, $jogadores);

desenharBotao($times, $bandas, $artistas, $jogadores);