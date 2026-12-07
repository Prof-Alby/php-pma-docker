<?php
$pdo = new PDO(
    'mysql:host=' . (getenv('MYSQL_HOST') ?: 'database') .
        ';dbname=' . (getenv('MYSQL_DATABASE') ?: 'lamp_db') . ';charset=utf8mb4',
    getenv('MYSQL_USER') ?: 'lamp_user',
    getenv('MYSQL_PASSWORD') ?: 'lamp_password'
);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $stmt = $pdo->prepare(
        'INSERT INTO utenti (nome, cognome, email, password_hash) VALUES (?, ?, ?, ?)'
    );
    $stmt->execute([
        $_POST['nome'],
        $_POST['cognome'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);

    echo "<p>Utente registrato con successo!</p>";
}
?>

<form method="post">
    Nome: <input type="text" name="nome" required><br>
    Cognome: <input type="text" name="cognome" required><br>
    Email: <input type="email" name="email" required><br>
    Password: <input type="password" name="password" required><br>
    <button type="submit">Registra</button>
</form>