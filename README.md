# Christmas letters with an LED matrix (PHP, MySQL, ESP32)

Christmas web app where you write a letter to your "King" (Merle Haggard, Elvis Presley or Bob Wills, as a nod to the Three Kings). Each letter is saved in MySQL, and the drawing you choose lights up on a physical LED matrix. Project from my ASIX course (Network Systems Administration) at La Salle Gràcia, Barcelona, module 0376.

## Features

- **New Year countdown** calculated on the server. The year isn't hard-coded (`date('Y') + 1`), so it always counts to the next 1 January and never shows a negative number. It sits in an `<iframe>` that refreshes every second without reloading the form.
- **Form:** name (required), King, gift list, and a drawing for the lights (tree, star or cherries).
- **Database:** letters are saved in MySQL. After sending, the page redirects (`server.php?id=…`), so reloading doesn't send the letter twice.
- **LED matrix:** `server.php` turns the chosen 8×8 drawing into a list of colours, repeats it for **6 chained matrices (384 LEDs)**, and sends it as JSON to an **ESP32** with `curl`. If the matrix is switched off, it waits at most 3 seconds and carries on: the letter is still saved.

## Security

- **SQL injection:** every query uses PDO prepared statements (`prepare()` + `?` + `execute()`), so user data never runs as SQL.
- **XSS:** output is escaped with `htmlspecialchars()`.
- **Banned words:** letters with insults (English, Spanish and Catalan list) aren't saved.
- **Input whitelist:** only the three known drawings are accepted. Any other value becomes the tree.

## Running it

1. Copy the folder into a PHP 8 + MySQL server (I used MAMP).
2. Create the database:

```sql
CREATE DATABASE nadal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE nadal;
CREATE TABLE Cartas (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  king VARCHAR(50) NOT NULL,
  message TEXT NOT NULL
);
```

3. The connection is set up for a local MAMP install (`127.0.0.1:8889`, MAMP's default user). Change the `new PDO(...)` lines in `server.php` for another server, and `$matriu_url` for your matrix's address.
4. Open `index.php`.

The background photos aren't included in this repository because they're copyrighted images. The page works without them.

## Skills

PHP · MySQL (PDO) · HTML · CSS · JSON · ESP32 · Web security
