<?php
include 'conexion_corregida.php';
$mensaje = "";

$developers = $pdo->query("SELECT developer_id, developer_name FROM developers ORDER BY developer_name")->fetchAll();
$publishers = $pdo->query("SELECT publisher_id, publisher_name FROM publishers ORDER BY publisher_name")->fetchAll();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $title = trim($_POST['title'] ?? '');
    $developer_id = (int)($_POST['developer_id'] ?? 0);
    $publisher_id = (int)($_POST['publisher_id'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($title !== '' && $developer_id > 0 && $publisher_id > 0) {
        try {
            $stmt = $pdo->prepare("INSERT INTO games (title, developer_id, publisher_id, notes, is_active) VALUES (?, ?, ?, ?, ?)");
            $stmt->execute([$title, $developer_id, $publisher_id, $notes !== '' ? $notes : null, $is_active]);
            $mensaje = "<p style='color: green; font-weight: bold;'>✅ Juego guardado exitosamente.</p>";
        } catch (PDOException $e) {
            $mensaje = "<p style='color: red; font-weight: bold;'>❌ Error al guardar: " . htmlspecialchars($e->getMessage()) . "</p>";
        }
    } else {
        $mensaje = "<p style='color: orange; font-weight: bold;'>⚠️ Llene los campos obligatorios.</p>";
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ingreso de Juegos</title>
    <style>
        body{font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; color: #333;}
        header, footer{text-align: center; margin-bottom: 20px;}
        header h1{color: #1a365d;}
        nav{margin: 10px 0 20px 0; background: #1a365d; padding: 10px; border-radius: 8px;}
        nav a{margin-right: 15px; color: white; text-decoration: none; font-weight: bold;}
        nav a:hover{text-decoration: underline;}
        main{border: 1px solid #cbd5e1; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);}
        form{max-width: 500px;}
        label{display: block; margin-top: 10px; font-weight: bold;}
        input, select, textarea{width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; margin-top: 5px;}
        input[type="checkbox"]{width: auto;}
        input[type="submit"]{margin-top: 15px; width: auto; background: #1a365d; color: white; border: none; font-weight: bold; cursor: pointer; padding: 10px 20px;}
        input[type="submit"]:hover{background: #2a4d7c;}
        .logo{width: 500px; height: 200px;}
        footer{font-size: 0.9rem; color: #666; margin-top: 30px;}
    </style>
</head>
<body>

<header>
    <img src="Imagen Logo.png" alt="Logo" class="logo">
    <h1>Base de Datos Video Games</h1>
    <p>Ingreso de juegos</p>
</header>

<nav>
    <a href="ingreso_de_registros_corregido.php">Ingreso</a>
    <a href="Consulta_de_Registro_corregido.php">Consultar</a>
    <a href="labo_4_corregido.php">Listado</a>
    <a href="index.php">Editar registros</a>
</nav>

<main>
    <h2>Formulario de ingreso</h2>
    <?php echo $mensaje; ?>

    <form action="ingreso_de_registros_corregido.php" method="post">
        <label for="title">Título</label>
        <input type="text" id="title" name="title" required>

        <label for="developer_id">Genero</label>
        <select id="developer_id" name="developer_id" required>
            <option value="">Seleccione...</option>
            <?php foreach ($developers as $dev): ?>
                <option value="<?php echo htmlspecialchars($dev['developer_id']); ?>"><?php echo htmlspecialchars($dev['developer_name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="publisher_id">Desarrollador</label>
        <select id="publisher_id" name="publisher_id" required>
            <option value="">Seleccione...</option>
            <?php foreach ($publishers as $pub): ?>
                <option value="<?php echo htmlspecialchars($pub['publisher_id']); ?>"><?php echo htmlspecialchars($pub['publisher_name']); ?></option>
            <?php endforeach; ?>
        </select>

        <label for="notes">Notas</label>
        <textarea id="notes" name="notes" rows="4"></textarea>

        <label>
            <input type="checkbox" name="is_active" checked>
            Activo
        </label>

        <input type="submit" value="Guardar">
    </form>
</main>

<footer>
    <p>Base conectada a MySQL</p>
 <p>&copy; 2026 Base de Datos de PlayStation. Todos los derechos reservados.</p>
        <p class="disclaimer">
            Este sitio web es una base de datos independiente creada por fans y no está afiliada, 
            asociada, autorizada, respaldada ni conectada oficialmente con Sony Interactive Entertainment 
            o PlayStation. Las marcas, logotipos e imágenes pertenecen a sus respectivos propietarios.
        </p>
</footer>

</body>
</html>
