<?php
    // CREDITS
    $title = "Dried Flower";
    $artist = "Yuuri (Filipino Cover: @mgem.e)";
    $mood = "Sad, Reminisce";
    $year = 2020;

    // Nouns, Verbs, Adjectives
    $Noun = ["mo","ako", "natin", "Pasenysa", "talo"];
    $Verb = ["hinahanap","aayawan", "kumukupas", "lalaho"];
    $adjective = ["hindi", "pala", "talaga", "mali", "kulay"];

    // LYRICS
    $Verse1 = "<strong>Verse 1</strong><br>Baka $adjective[0] pala ako yung $Verb[0] $Noun[0]<br>
            Baka pinipilit lang $Noun[2] ang $adjective[0] $Noun[4] <br>
            Bago napagtano laging nag-aaway, pasensya ka na";

    $Verse2 = "<strong>Verse 2</strong><br> Sinusubukan ko naman ipaalam sayo <br>
            Siguro di lang talaga kayang maayos pa <br>
            Kahit sa iisang bahay tayong dalawa, <br>
            Parang $adjective[0] nag-aabot ang mga salita";

    $PreChorus1 = "<strong>Pre-Chorus:</strong><br>at kung biglang magtagpo at magsalubong ating landas <br>
            Kaya kaya nating tawanan na lang lahat ng to? <br>
            $adjective[0] ko malaman pa, kung pano sasabihin sa iyo <br>
            Ayokong lumuha sa iyong tabi gabi-gabi nalang";

    $Chorus1 = "<strong>Chorus:</strong><br>Boses $Noun[0], Mukha $Noun[0], kahit mga mali $Noun[0] <br>
            Wala doon<br> Wala doon<br> Walang $Verb[1] sayo <br>
            Parang bulaklak na $Verb[2] ang kulay <br>
            mga alaala $Noun[2] balang araw ay $Verb[3] rin";

    // ========================================================================
    $Verse3 = "<strong>Verse 3:</strong><br>Baka hini pala ikaw ang $Verb[0] ko <br>
            $adjective[0] na napapaiyak nang dahil sayo <br>
            Lagi ko pang tinatanong 'ba't ako?' <br>
            Pero hindi na ngayon"; 
    
    $Verse4 = "<strong>Verse 4:</strong><br>Kay hirap naman danasin ang sakit na to <br>
            Pagsasama $Noun[2] kaya lang malimutan <br>
            Nagtataka pano ka naging okay lang <br>
            Talaga bang masaya ka na sa iba?";

    $PreChorus2 = " <strong>Pre-Chorus 2:</strong><br>Aaminin ko <br>
            Ayokong makita ka muli <br>
            Mas gugustuhin ko pa <br>
            Kung malayo ka lang sakin <br>
            Wala kang pinagbago <br>

            Sunod ka parin sa gusto $Noun[0] <br>
            Pero di mapigilan ang sarili kong kausapin ka muli";

    $Chorus2 = "<strong>Chorus 2:</strong><br>Boses $Noun[0], mukha $Noun[0], kahit mga mali $Noun[0] <br>
            wala doon, <br>wala doon<br> walang $Verb[1] sayo <br>
            parang bulaklak na $Verb[2] ang kulay, <br>
            mga alaala $Noun[2] balang araw $Verb[3] rin";

    // ============================================================================
    $Bridge = "<strong>Bridge:</strong><br>Mga demonyo sa gabi na bumabati <br>
            baka nababaliw na <br>
            at wala nang isip <br>
            kahit sa dilim, <br>
            ang kulay walang maliw <br>

            Pula dilaw asul sinisigaw pangalan $Noun[1] <br>
            Di tumitigil, nanggagaling pa sa puso ko <br>
            pag ibig ko sayo gusto niya nang maglaho";

    $Chorus3 = "<strong>Chorus:</strong><br> Boses $Noun[0], iyong mukha, kahit mga mali $Noun[0] pa <br>
            lahat iyon <br>
            lahat iyon <br>
            ngayon ayoko na sayo <br>
            
            mga bulaklak na di kukupas <br>
            ibibigay ko na sayo <br>
            kaya $Noun[0]bang ingatan to <br>
            habang buhay"
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Santos PHP Lyrics</title>
    <h2>Song Title: <?php echo $title;?> </h2>
    <h3>Artist: <?php echo $artist;?></h3>
    <h3>Release Year: <?php echo $year;?></h3>
    
    <!-- CSS STYLES -->
    <style>
        body {
           max-width: 500px;
           margin: 20px auto;
           padding: 0;
           align:;
           text-align: center;
           background-color:#fbe1c7;
           font-family: arial, helvetica;
        }
        .box{
            background: #fbc98a;
            max-width: 700px;
            margin: 40px auto;
            padding: 25px 35px;
            border-radius: 10px;
        }
    </style>
</head>
<body>
<div class='box'>
    <p><?php echo $Verse1;?></p>
    <p><?php echo $Verse2;?></p>
    <p><?php echo $PreChorus1;?></p>
    <p><?php echo $Chorus1;?></p>
    <!-- ============================== -->
    <p><?php echo $Verse3;?></p>
    <p><?php echo $Verse4;?></p>
    <p><?php echo $PreChorus2;?></p>
    <p><?php echo $Chorus2;?></p>
    <!-- ============================== -->
    <p><?php echo $Bridge;?></p>
    <p><?php echo $Chorus3;?></p>
</div>
</body>
</html>

