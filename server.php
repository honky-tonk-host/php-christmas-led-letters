<?php 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pdo = new PDO("mysql:host=127.0.0.1;port=8889;dbname=nadal;charset=utf8mb4", "root", "root");

    $prohibides = ["fuck", "shit", "bitch", "bastard", "asshole", "dickhead", "wanker",
    "bollocks", "bullshit", "motherfucker", "cunt", "piss off", "prick",
    "twat", "douchebag", "jackass", "dumbass", "slut", "whore", "retard",
    "stupid", "idiot", "moron", "shut up",
    "mierda", "joder", "gilipollas", "cabrón", "cabron", "hostia", "coño",
    "pendejo", "imbécil", "imbecil", "idiota", "estúpido", "estupido",
    "subnormal", "capullo", "maricón", "zorra", "puto", "hijo de puta",
    "chinga", "pinche", "mamón", "tonto", "caca", "cállate",
     "merda", "collons", "fill de puta", "cagar", "imbècil", "burro", "fucking", "fucker", "shitty", "bitchy", "son of a bitch", "piece of shit",
    "goddamn", "dammit", "crap", "arsehole", "arse", "bellend", "knobhead",
    "tosser", "skank", "scumbag", "jerk", "loser", "dork", "freak", "ugly",
    "fatso", "nerd", "sucks", "go to hell", "screw you", "kill you", "joputa", "hijoputa", "malparido", "cabrona", "cojones", "huevón", "huevon", "boludo", "pelotudo", "cagón", "cagon", "mamada", "chingada", "verga",
    "carajo", "pajero", "zorrón", "baboso", "bobo", "pringado", "payaso",
    "mongolo", "tarado", "ete a la mierda", "que teden", "cabró", "gilipolles", "imbecil", "capullo", "pallasso", "fastigós",
    "vés a la merda", "quos de quòniam"];

    foreach ($prohibides as $paraula) {
    if ((str_contains(mb_strtolower($_POST['message']), $paraula))||(str_contains(mb_strtolower($_POST['name']), $paraula))) {
        header("Location: index.php"); exit;
    }
}



$stmt = $pdo->prepare("INSERT INTO Cartas (name, king, message) VALUES (?, ?, ?)");
$stmt->execute([$_POST['name'], $_POST['king'], $_POST['message']]);

$id = $pdo->lastInsertId();

// ---------- Send the chosen image to the LED matrix (ESP32) ----------
// CHANGE THIS to the matrix's real address and path
$matriu_url = "http://127.0.0.1:9000/";   // pretend matrix on this Mac. Real one: "http://IP_DE_LA_MATRIU/RUTA"

// 8x8 images: one string per row. . = off, Y = yellow, W = white, G = green, R = red, B = brown
$imatges = [
    'arbre' => ["W..YY...", "..YWWY.W", ".W.YY...", "...GGW.W",
                ".WGGRG..", ".GRGGGG.", "...BB...", "...BB..."],
    'estrella' => ["...Y....", "...Y....", "YYYYYYY.", ".YYYYY..",
                   "..YYY...", ".YY.YY..", "YY...YY.", "........"],
    'cireres' => ["....G...", "...GG...", "..G..G..", ".G....G.",
              "RRR..RRR", "RRR..RRR", ".R....R.", "........"],
];
$colors = ['.' => '#000000', 'Y' => '#FFFF00', 'W' => '#FFFFFF',
           'G' => '#00FF00', 'R' => '#FF0000', 'B' => '#8B4513'];

// Only accept images we know about; anything else becomes the tree
$triada = $_POST['imatge'] ?? 'arbre';
if (!isset($imatges[$triada])) {
    $triada = 'arbre';
}

// Turn the 8 rows into an array of 64 colours (left to right, top to bottom)

$pixels = [];
for ($i=1; $i<7; $i++) {
    foreach ($imatges[$triada] as $fila) {
        foreach (str_split($fila) as $lletra) {
            $pixels[] = $colors[$lletra];
        }
    }
}

// POST the array to the matrix as JSON. If the matrix is off, wait max 3 s and carry on.
$ch = curl_init($matriu_url);
curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_POSTFIELDS => json_encode(['pixels' => $pixels]),
    CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT => 3,
]);
curl_exec($ch);
// ---------------------------------------------------------------------

header("Location: server.php?id=" . $id);
exit;


}

// Opened without a form or an id: go back to the form
if (!isset($_GET['id'])) {
    header("Location: index.php"); exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ENVIAT!!</title>
     <link
      href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100..900;1,100..900&family=Rye&display=swap"
      rel="stylesheet"
    />
    <link rel="stylesheet" href="css/style.css" />
</head>
<body class="carta cartaGracies">
    <header>
        <h1>Enviat!</h1>
    </header>
    <main>
        <section class="enviat">
            
            <span class="tree">🎄</span>
            <div>
  <?php


    $pdo = new PDO("mysql:host=127.0.0.1;port=8889;dbname=nadal;charset=utf8mb4", "root", "root");


$stmt = $pdo->prepare("SELECT * FROM Cartas WHERE id = ?");
$stmt->execute([$_GET['id']]);
$carta = $stmt->fetch();

echo "Your name: " .  htmlspecialchars($carta['name']) . "<br>";  

echo "Your king: " . htmlspecialchars($carta['king']) . "<br>";

echo "Presents: " . htmlspecialchars($carta['message']) . "<br>";



?>
</div>
<span class="tree">🎄</span>
</section>
</main>
</body>
</html>


