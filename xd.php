<?php
// ==========================================
// PHP SIMPLE PARA LA BASE video_games_eda
// Tablas usadas: games, developers, publishers
// ==========================================

$host = 'localhost';
$db   = 'video_games_eda';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";

try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
    ]);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}

$mensaje = '';
$tipo_mensaje = 'success';
$modo_edicion = false;

// Datos vacíos para el formulario
$game_editar = [
    'game_id' => '',
    'title' => '',
    'developer_id' => '',
    'publisher_id' => '',
    'notes' => '',
    'is_active' => 1
];

// ==========================================
// ELIMINAR REGISTRO
// ==========================================
if (isset($_GET['eliminar'])) {
    $id = intval($_GET['eliminar']);

    try {
        $pdo->beginTransaction();

        // Primero borramos tablas hijas para evitar error por FOREIGN KEY
        $stmt = $pdo->prepare("DELETE FROM game_sources WHERE game_id = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM game_releases WHERE game_id = ?");
        $stmt->execute([$id]);

        $stmt = $pdo->prepare("DELETE FROM games WHERE game_id = ?");
        $stmt->execute([$id]);

        $pdo->commit();
        header("Location: index.php?msg=Registro eliminado correctamente&type=success");
        exit;
    } catch (PDOException $e) {
        $pdo->rollBack();
        die("Error al eliminar: " . $e->getMessage());
    }
}

// ==========================================
// CARGAR DATOS PARA EDITAR
// ==========================================
if (isset($_GET['editar'])) {
    $id = intval($_GET['editar']);
    $stmt = $pdo->prepare("SELECT * FROM games WHERE game_id = ?");
    $stmt->execute([$id]);
    $game = $stmt->fetch();

    if ($game) {
        $modo_edicion = true;
        $game_editar = $game;
    }
}

// ==========================================
// GUARDAR DATOS (INSERT / UPDATE)
// ==========================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $game_id = $_POST['game_id'] ?? '';
    $title = trim($_POST['title'] ?? '');
    $developer_id = intval($_POST['developer_id'] ?? 0);
    $publisher_id = intval($_POST['publisher_id'] ?? 0);
    $notes = trim($_POST['notes'] ?? '');
    $is_active = isset($_POST['is_active']) ? 1 : 0;

    if ($title === '' || $developer_id <= 0 || $publisher_id <= 0) {
        $mensaje = "Llena los campos obligatorios.";
        $tipo_mensaje = "error";
    } else {
        try {
            if ($game_id !== '') {
                $stmt = $pdo->prepare("UPDATE games SET title = ?, developer_id = ?, publisher_id = ?, notes = ?, is_active = ? WHERE game_id = ?");
                $stmt->execute([$title, $developer_id, $publisher_id, $notes, $is_active, $game_id]);
                header("Location: index.php?msg=Registro actualizado correctamente&type=success");
                exit;
            } else {
                $stmt = $pdo->prepare("INSERT INTO games (title, developer_id, publisher_id, notes, is_active) VALUES (?, ?, ?, ?, ?)");
                $stmt->execute([$title, $developer_id, $publisher_id, $notes, $is_active]);
                header("Location: index.php?msg=Registro guardado correctamente&type=success");
                exit;
            }
        } catch (PDOException $e) {
            $mensaje = "Error al guardar: " . $e->getMessage();
            $tipo_mensaje = "error";
        }
    }
}

if (isset($_GET['msg'])) {
    $mensaje = htmlspecialchars($_GET['msg']);
    $tipo_mensaje = $_GET['type'] ?? 'success';
}

// ==========================================
// DATOS PARA SELECTS Y LISTADO
// ==========================================
$developers = $pdo->query("SELECT developer_id, developer_name FROM developers ORDER BY developer_name")->fetchAll();
$publishers = $pdo->query("SELECT publisher_id, publisher_name FROM publishers ORDER BY publisher_name")->fetchAll();

$stmt = $pdo->query("
    SELECT 
        g.game_id,
        g.title,
        g.notes,
        g.created_at,
        g.is_active,
        d.developer_name,
        p.publisher_name
    FROM games g
    INNER JOIN developers d ON g.developer_id = d.developer_id
    INNER JOIN publishers p ON g.publisher_id = p.publisher_id
    ORDER BY g.game_id DESC
");
$games = $stmt->fetchAll();

$total_games = count($games);
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Video Games EDA</title>
    <style>
        body { font-family: Arial, sans-serif; background:#f4f4f4; margin:0; }
        .container { max-width: 1100px; margin: 20px auto; padding: 15px; }
        .card { background:#fff; padding:20px; border-radius:10px; box-shadow:0 2px 8px rgba(0,0,0,.08); margin-bottom:20px; }
        h1, h2 { margin-top:0; }
        input, select, textarea { width:100%; padding:10px; margin-top:5px; margin-bottom:15px; box-sizing:border-box; }
        button, .btn { display:inline-block; padding:10px 14px; border:none; border-radius:8px; text-decoration:none; cursor:pointer; }
        .btn-primary { background:#2563eb; color:white; }
        .btn-edit { background:#f59e0b; color:white; }
        .btn-delete { background:#dc2626; color:white; }
        .alert { padding:12px; border-radius:8px; margin-bottom:15px; }
        .success { background:#dcfce7; color:#166534; }
        .error { background:#fee2e2; color:#991b1b; }
        table { width:100%; border-collapse:collapse; background:#fff; }
        th, td { padding:10px; border:1px solid #ddd; text-align:left; vertical-align:top; }
        th { background:#e5e7eb; }
        .actions a { margin-right:6px; }
        .small { color:#666; font-size:14px; }
    </style>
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
<nav>
    <a href="ingreso_de_registros_corregido.php">Ingreso</a>
    <a href="Consulta_de_Registro_corregido.php">Consultar</a>
    <a href="labo_4_corregido.php">Listado</a>
    <a href="index.php">Editar registros</a>
</nav>
<body>
<div class="container">

    <div class="card">
        <h1>Base de Datos: Video Games EDA</h1>
        <p class="small">Conexión simple con PHP + MySQL usando las tablas <b>games</b>, <b>developers</b> y <b>publishers</b>.</p>
        <p><b>Total de juegos:</b> <?php echo $total_games; ?></p>
    </div>

    <?php if (!empty($mensaje)): ?>
        <div class="alert <?php echo $tipo_mensaje; ?>">
            <?php echo $mensaje; ?>
        </div>
    <?php endif; ?>

    <div class="card">
        <h2><?php echo $modo_edicion ? 'Editar juego' : 'Agregar juego'; ?></h2>

        <form action="index.php" method="POST">
            <input type="hidden" name="game_id" value="<?php echo htmlspecialchars($game_editar['game_id']); ?>">

            <label>Título</label>
            <input type="text" name="title" value="<?php echo htmlspecialchars($game_editar['title']); ?>" required>

            <label>Developer</label>
            <select name="developer_id" required>
                <option value="">Seleccionar...</option>
                <?php foreach ($developers as $dev): ?>
                    <option value="<?php echo $dev['developer_id']; ?>" <?php echo ($game_editar['developer_id'] == $dev['developer_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($dev['developer_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Publisher</label>
            <select name="publisher_id" required>
                <option value="">Seleccionar...</option>
                <?php foreach ($publishers as $pub): ?>
                    <option value="<?php echo $pub['publisher_id']; ?>" <?php echo ($game_editar['publisher_id'] == $pub['publisher_id']) ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($pub['publisher_name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>

            <label>Notas</label>
            <textarea name="notes" rows="4"><?php echo htmlspecialchars($game_editar['notes']); ?></textarea>

            <label>
                <input type="checkbox" name="is_active" <?php echo ($game_editar['is_active'] == 1) ? 'checked' : ''; ?>>
                Activo
            </label>
            <br><br>

            <button class="btn btn-primary" type="submit">
                <?php echo $modo_edicion ? 'Actualizar' : 'Guardar'; ?>
            </button>

            <?php if ($modo_edicion): ?>
                <a class="btn" href="index.php" style="background:#6b7280;color:white;">Cancelar</a>
            <?php endif; ?>
        </form>
    </div>
<footer>
    <p>Base conectada a MySQL</p>
 <p>&copy; 2026 Base de Datos de PlayStation. Todos los derechos reservados.</p>
        <p class="disclaimer">
            Este sitio web es una base de datos independiente creada por fans y no está afiliada, 
            asociada, autorizada, respaldada ni conectada oficialmente con Sony Interactive Entertainment 
            o PlayStation. Las marcas, logotipos e imágenes pertenecen a sus respectivos propietarios.
        </p>
</footer>