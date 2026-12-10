<?php
$host     = getenv('MYSQL_HOST') ?: 'db';
$dbname   = getenv('MYSQL_DATABASE') ?: 'scuola';
$user     = getenv('MYSQL_USER') ?: 'studente';
$password = getenv('MYSQL_PASSWORD') ?: 'scuola123';
$charset  = 'utf8mb4';

try {
    $pdo = new PDO(
        "mysql:host=$host;dbname=$dbname;charset=$charset",
        $user,
        $password
    );
    $stato = 'ok';
    $errore = '';
} catch (PDOException $e) {
    $stato = 'errore';
    $errore = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Benvenuto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="card mx-auto shadow-sm" style="max-width: 500px;">
            <div class="card-body p-4 text-center">
                <h1 class="h3 mb-3">Benvenuto!</h1>

                <?php if ($stato === 'ok'): ?>
                    <div class="alert alert-success" role="alert">
                        Connessione a MySQL riuscita: tutto è corretto.
                    </div>
                <?php else: ?>
                    <div class="alert alert-danger" role="alert">
                        <strong>Errore di connessione a MySQL:</strong><br>
                        <code><?php echo htmlspecialchars($errore, ENT_QUOTES, 'UTF-8'); ?></code>
                    </div>
                <?php endif; ?>

                <a href="http://localhost/pma" target="_blank" rel="noopener noreferrer" class="btn btn-outline-primary mt-2">
                    Apri phpMyAdmin
                </a>
            </div>
        </div>
    </div>
</body>
</html>