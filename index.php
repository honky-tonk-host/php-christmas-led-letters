<?php
// Countdown page, shown inside the <iframe> below (index.php?countdown)
if (isset($_GET['countdown'])) {
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="css/style.css" />
     <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Rye&display=swap"
      rel="stylesheet"
    />
    <meta http-equiv="refresh" content="1">

</head>
<body class="countdown">
    

<?php

date_default_timezone_set('Europe/Madrid');
$ara = time();
$cap_d_any = strtotime((date('Y') + 1) . '-01-01 00:00:00');
$restant = $cap_d_any - $ara;

$dies   = floor($restant / 86400);
$hores  = floor(($restant % 86400) / 3600);
$minuts = floor(($restant % 3600) / 60);
$segons = $restant % 60;

echo "Falten $dies dies, $hores hores, $minuts minuts i $segons segons per l'Any Nou!";
?>
    
</body>
</html>
<?php
    exit;
}
?>
<!doctype html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Country Wishes</title>
    <meta
      http-equiv="Cache-Control"
      content="no-cache, no-store, must-revalidate"
    />
    <link rel="icon" href="assets/favicon-96x96.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Rye&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
  </head>
  <body class="carta">
    <header>
      <div>
        <iframe src="index.php?countdown" class="countdown"></iframe>
        <h1>Merle Haggard Super Fanboys</h1>
        <h2>It's Christmas!!!</h2>
      </div>
    </header>
    <main>
      <form action="server.php" method="post">
        <h1>Christmas List for the Kings of their genre</h1>
        <div class="boxo">
          <label for="name">Name:</label>
          <input type="text" id="name" name="name" required />
        </div>
        <section class="boxo">
          <h2 class="obligatory">Choose your King!</h2>
          <div class="selectionbox">
            <div class="kingTable">
              <div>
                <label for="Merle-Haggard" title="Balthasar"
                  >Merle Haggard</label
                >
                <input
                  type="radio"
                  id="Merle-Haggard"
                  name="king"
                  value="Merle Haggard"
                  required
                  checked
                />
              </div>
              <p>King of Country</p>
            </div>
            <div class="kingTable">
              <div>
                <label for="Elvis-Presley" title="Melchior"
                  >Elvis Presley</label
                >
                <input
                  type="radio"
                  id="Elvis-Presley"
                  name="king"
                  value="Elvis Presley"
                  required
                />
              </div>
              <p>King of Rock'n'Roll</p>
            </div>
            <div class="kingTable">
              <div>
                <label for="Bob-Wills" title="Gaspar">Bob Wills</label>
                <input
                  type="radio"
                  id="Bob-Wills"
                  name="king"
                  value="Bob Wills"
                  required
                />
              </div>
              <p>King of Western-Swing</p>
            </div>
          </div>
        </section>
        <div class="boxo">
          <label for="message">Write your christmas list to your king!</label>
          <textarea id="message" name="message" rows="6"></textarea>
        </div>
        <section class="boxo">
          <h2 class="obligatory">Choose your lights!</h2>
          <div class="selectionbox">
            <div class="kingTable">
              <div>
                <label for="img-arbre">🎄 Tree</label>
                <input
                  type="radio"
                  id="img-arbre"
                  name="imatge"
                  value="arbre"
                  required
                  checked
                />
              </div>
            </div>
            <div class="kingTable">
              <div>
                <label for="img-estrella">⭐ Star</label>
                <input
                  type="radio"
                  id="img-estrella"
                  name="imatge"
                  value="estrella"
                  required
                />
              </div>
            </div>
            <div class="kingTable">
              <div>
                <label for="img-cireres">🍒 Cherries</label>
                <input
                  type="radio"
                  id="img-cireres"
                  name="imatge"
                  value="cireres"
                  required
                />
              </div>
            </div>
          </div>
        </section>
        <div class="buttons">
          <button type="submit">Submit</button>
          <button type="reset">Reset</button>
        </div>
      </form>
    </main>
  </body>
</html>
