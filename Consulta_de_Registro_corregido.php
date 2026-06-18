<?php
include 'conexion_corregida.php';

$resultados = [];
$busqueda_realizada = false;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $id_game = trim($_POST['id_game'] ?? '');
    $busqueda = trim($_POST['busqueda'] ?? '');
    $busqueda_realizada = true;

    if ($id_game !== '') {
        $stmt = $pdo->prepare("SELECT g.game_id, g.title, d.developer_name, p.publisher_name, g.notes, g.created_at, g.is_active FROM games g INNER JOIN developers d ON g.developer_id = d.developer_id INNER JOIN publishers p ON g.publisher_id = p.publisher_id WHERE g.game_id = ?");
        $stmt->execute([$id_game]);
        $resultados = $stmt->fetchAll();
    } elseif ($busqueda !== '') {
        $termino = "%$busqueda%";
        $stmt = $pdo->prepare("SELECT g.game_id, g.title, d.developer_name, p.publisher_name, g.notes, g.created_at, g.is_active FROM games g INNER JOIN developers d ON g.developer_id = d.developer_id INNER JOIN publishers p ON g.publisher_id = p.publisher_id WHERE g.title LIKE ? OR d.developer_name LIKE ? OR p.publisher_name LIKE ? OR g.notes LIKE ?");
        $stmt->execute([$termino, $termino, $termino, $termino]);
        $resultados = $stmt->fetchAll();
    } else {
        $busqueda_realizada = false;
    }
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Juegos</title>
    <style>
        body{font-family: Arial, sans-serif; margin: 20px; background-color: #f4f6f9; color: #333;}
        header, footer{text-align: center; margin-bottom: 20px;}
        header h1{color: #1a365d;}
        nav{margin: 10px 0 20px 0; background: #1a365d; padding: 10px; border-radius: 8px;}
        nav a{margin-right: 15px; color: white; text-decoration: none; font-weight: bold;}
        nav a:hover{text-decoration: underline;}
        main{border: 1px solid #cbd5e1; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.05);}
        form{max-width: 500px; margin-bottom: 20px;}
        label{display: block; margin-top: 10px; font-weight: bold;}
        input{width: 100%; padding: 8px; box-sizing: border-box; border: 1px solid #ccc; border-radius: 4px; margin-top: 5px;}
        input[type="submit"]{margin-top: 15px; width: auto; background: #1a365d; color: white; border: none; font-weight: bold; cursor: pointer; padding: 10px 20px;}
        input[type="submit"]:hover{background: #2a4d7c;}
        table{width: 100%; border-collapse: collapse; margin-top: 15px;}
        th, td{border: 1px solid #cbd5e1; padding: 10px; text-align: left;}
        th{background-color: #1a365d; color: white;}
        tr:nth-child(even){background-color: #f8fafc;}
        .logo{width: 500px; height: 200px;}
        footer{font-size: 0.9rem; color: #666; margin-top: 30px;}
    </style>
</head>
<body>

<header>
    <img src="Imagen Logo.png" alt="Logo" class="logo">
    <h1>Base de Datos Video Games</h1>
    <p>Consulta de juegos</p>
</header>

<nav>
    <a href="ingreso_de_registros_corregido.php">Ingreso</a>
    <a href="Consulta_de_Registro_corregido.php">Consultar</a>
    <a href="labo_4_corregido.php">Listado</a>
    <a href="index.php">Editar registros</a>
</nav>

<main>
    <h2>Formulario de consulta</h2>

    <form action="Consulta_de_Registro_corregido.php" method="post">
        <label for="id_game">Buscar por ID</label>
        <input type="number" id="id_game" name="id_game">

        <label for="busqueda">Buscar por palabra</label>
        <input type="text" id="busqueda" name="busqueda">

        <input type="submit" value="Consultar">
    </form>

    <?php if ($busqueda_realizada): ?>
        <h3>Resultados</h3>
        <?php if (!empty($resultados)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Desarrollador</th>
                        <th>Publicador</th>
                        <th>Notas</th>
                        <th>Fecha</th>
                        <th>Activo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($resultados as $row): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row['game_id']); ?></td>
                            <td><?php echo htmlspecialchars($row['title']); ?></td>
                            <td><?php echo htmlspecialchars($row['developer_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['publisher_name']); ?></td>
                            <td><?php echo htmlspecialchars($row['notes'] ?? ''); ?></td>
                            <td><?php echo htmlspecialchars($row['created_at']); ?></td>
                            <td><?php echo $row['is_active'] ? 'Sí' : 'No'; ?></td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <p style="color:red;">❌ No se encontraron registros.</p>
        <?php endif; ?>
    <?php endif; ?>
</main>

<footer>
    <p>Consulta conectada a la base de datos</p>
 <p>&copy; 2026 Base de Datos de PlayStation. Todos los derechos reservados.</p>
        <p class="disclaimer">
            Este sitio web es una base de datos independiente creada por fans y no está afiliada, 
            asociada, autorizada, respaldada ni conectada oficialmente con Sony Interactive Entertainment 
            o PlayStation. Las marcas, logotipos e imágenes pertenecen a sus respectivos propietarios.
        </p>
</footer>
</body>
</html>
