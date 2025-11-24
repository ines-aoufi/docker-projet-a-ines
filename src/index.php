<?php

$host = getenv("DB_HOST");
$user = getenv("DB_USER");
$pass = getenv("DB_PASS");
$dbname = getenv("DB_NAME");

$message = "";
$generatedNames = [];

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $message = "Communication avec la base de données établie";
} catch (Exception $e) {
    $message = "Impossible de se connecter à la base de données";
}

if (isset($_POST["generate"])) {
    $adjectives = $pdo->query("SELECT word FROM adjectives ORDER BY RAND() LIMIT 10")->fetchAll(PDO::FETCH_COLUMN);
    $nouns = $pdo->query("SELECT word FROM nouns ORDER BY RAND() LIMIT 10")->fetchAll(PDO::FETCH_COLUMN);

    for ($i = 0; $i < 10; $i++) {
        $generatedNames[] = "The " . $adjectives[$i] . " " . $nouns[$i];
    }
}

?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Band Names Generator</title>
</head>
<body>
    <h1>Band Names Generator</h1>

    <h2>Test DB</h2>
    <p><?= $message ?></p>

    <form method="POST">
        <button name="generate">Générer 10 noms</button>
    </form>

    <?php if ($generatedNames): ?>
        <h2>Noms générés :</h2>
        <ul>
            <?php foreach ($generatedNames as $name): ?>
                <li><?= htmlspecialchars($name) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>

</body>
</html>
