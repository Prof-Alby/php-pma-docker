<?php
    $host     = getenv('MYSQL_HOST') ?: 'db';
    $dbname   = getenv('MYSQL_DATABASE') ?: 'scuola';
    $user     = getenv('MYSQL_USER') ?: 'studente';
    $password = getenv('MYSQL_PASSWORD') ?: 'scuola123';
    $charset  = 'utf8mb4';

    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $user,
        $password
    );

    $sql =  '
        CREATE TABLE IF NOT EXISTS utenti (
        id INT AUTO_INCREMENT PRIMARY KEY,
        nome VARCHAR(100) NOT NULL,
        cognome VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        password_hash VARCHAR(255) NOT NULL)
    ';
    //$stmt = $pdo->prepare($sql);
    //$stmt->execute();
    $pdo->exec($sql);
    echo "<h1>Benvenuto in php_con_pma</h1>";
    echo "<p>Tabella utenti</p>";

    // 3. Inserimento di un record di prova se la tabella è ancora vuota
    $count = $pdo->query("SELECT COUNT(*) FROM utenti")->fetchColumn();
    if ($count == 0) {
        $stmtInsert = $pdo->prepare("INSERT INTO utenti (nome, cognome, email, password_hash) VALUES (:nome, :cognome, :email, :password_hash)");
        $stmtInsert->execute([
            ':nome'  => 'Mario',
            ':cognome' => 'Rossi',
            ':email' => 'mario.rossi@scuola.it',
            ':password_hash' => password_hash('password123', PASSWORD_DEFAULT)
        ]);
        echo "<p>Inserito un record di esempio.</p>";
    }

    // 4. Lettura e stampa dei record presenti
    $stmtSelect = $pdo->query("SELECT id, nome, cognome, email, password_hash FROM utenti");
    $righe = $stmtSelect->fetchAll();

    echo "<h3>Contenuto della tabella 'utenti':</h3><ul>";
    foreach ($righe as $riga) {
        echo "<li>"
            . htmlspecialchars($riga['id']) . " - "
            . "<strong>" . htmlspecialchars($riga['nome']) . " " . htmlspecialchars($riga['cognome']) . "</strong> "
            . "(" . htmlspecialchars($riga['email']) . ") - "
            . "Hash della password: " . htmlspecialchars($riga['password_hash'])
            . "</li>";
    }
    echo "</ul>";
    echo "<p>Puoi registrarti tramite il form in  <a href='sito1/registra.php'>sito1/registra.php</a>.</p>";
?>
