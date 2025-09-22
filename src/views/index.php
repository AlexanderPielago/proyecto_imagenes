<?php
$config = require __DIR__ . '/../core/config.php';

require __DIR__ . '/../core/database.php';
$statusMessage = '';
$isSuccess = false;

try {
    $database = new Database($config);
    $statusMessage = "Conexión a la base de datos exitosa. 🎉";
    $isSuccess = true;
} catch (PDOException $e) {
    $statusMessage = "Error de conexión: " . $e->getMessage() . " 😞";
    $isSuccess = false;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Estado de la Conexión</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            background-color: #f0f0f0;
        }
        h1 {
            padding: 20px;
            border-radius: 8px;
            text-align: center;
            color: #fff;
        }
        .success {
            background-color: #28a745; 
        }
        .error {
            background-color: #dc3545; 
        }
    </style>
</head>
<body>
    <h1 class="<?php echo $isSuccess ? 'success' : 'error'; ?>">
        <?php echo $statusMessage; ?>
    </h1>
</body>
</html>