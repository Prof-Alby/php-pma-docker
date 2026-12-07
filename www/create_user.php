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
        CREATE TABLE IF NOT EXISTS esempio (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(100) NOT NULL,
        email VARCHAR(100) NOT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP)
    ';
    //$stmt = $pdo->prepare($sql);
    //$stmt->execute();
    $pdo->exec($sql);
    echo "<p>Tabella creata con successo!</p>";

    // 3. Inserimento di un record di prova se la tabella è ancora vuota
    $count = $pdo->query("SELECT COUNT(*) FROM esempio")->fetchColumn();
    if ($count == 0) {
        $stmtInsert = $pdo->prepare("INSERT INTO esempio (name, email) VALUES (:name, :email)");
        $stmtInsert->execute([
            ':name'  => 'Mario Rossi',
            ':email' => 'mario.rossi@scuola.it'
        ]);
        echo "<p>Inserito un record di esempio.</p>";
    }

    // 4. Lettura e stampa dei record presenti
    $stmtSelect = $pdo->query("SELECT id, name, email, created_at FROM esempio");
    $righe = $stmtSelect->fetchAll();

    echo "<h3>Contenuto della tabella 'esempio':</h3><ul>";
    foreach ($righe as $riga) {
        echo "<li>"
            . htmlspecialchars($riga['id']) . " - "
            . "<strong>" . htmlspecialchars($riga['name']) . "</strong> "
            . "(" . htmlspecialchars($riga['email']) . ") - "
            . "Creato il: " . htmlspecialchars($riga['created_at'])
            . "</li>";
    }
    echo "</ul>";
?>
