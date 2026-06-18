<?php
include 'conexion_corregida.php';

$stmt = $pdo->query("SELECT g.game_id, g.title, d.developer_name, p.publisher_name, g.notes, g.created_at, g.is_active FROM games g INNER JOIN developers d ON g.developer_id = d.developer_id INNER JOIN publishers p ON g.publisher_id = p.publisher_id ORDER BY g.game_id DESC");
$registros = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Juegos</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f4f6f9;
            color: #333;
        }

        header,
        footer {
            text-align: center;
            margin-bottom: 20px;
        }

        header h1 {
            color: #1a365d;
        }

        nav {
            margin: 10px 0 20px 0;
            background: #1a365d;
            padding: 10px;
            border-radius: 8px;
        }

        nav a {
            margin-right: 15px;
            color: white;
            text-decoration: none;
            font-weight: bold;
        }

        nav a:hover {
            text-decoration: underline;
        }

        main {
            border: 1px solid #cbd5e1;
            padding: 20px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }

        th,
        td {
            border: 1px solid #cbd5e1;
            padding: 10px;
            text-align: left;
        }

        th {
            background-color: #1a365d;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f8fafc;
        }

        .logo {
            width: 500px;
            height: 200px;
        }

        footer {
            font-size: 0.9rem;
            color: #666;
            margin-top: 30px;
        }
    </style>
</head>

<body>

    <header>
        <img src="Imagen Logo.png" alt="Logo" class="logo">
        <h1>Base de Datos Video Games</h1>
        <p>Listado de juegos</p>
    </header>

    <nav>
        <a href="ingreso_de_registros_corregido.php">Ingreso</a>
        <a href="Consulta_de_Registro_corregido.php">Consultar</a>
        <a href="labo_4_corregido.php">Listado</a>
        <a href="index.php">Editar registros</a>
    </nav>

    <main>
        <h2>Registros guardados</h2>

        <?php if (!empty($registros)): ?>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Título</th>
                        <th>Genero</th>
                        <th>Desarrollador</th>
                        <th>Notas</th>
                        <th>Fecha</th>
                        <th>Activo</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($registros as $row): ?>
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
            <p>No hay registros todavía.</p>
        <?php endif; ?>
    </main>

    <footer>
        <p>Listado conectado a la base de datos</p>
        <p>&copy; 2026 Base de Datos de PlayStation. Todos los derechos reservados.</p>
        <p class="disclaimer">
            Este sitio web es una base de datos independiente creada por fans y no está afiliada,
            asociada, autorizada, respaldada ni conectada oficialmente con Sony Interactive Entertainment
            o PlayStation. Las marcas, logotipos e imágenes pertenecen a sus respectivos propietarios.
        </p>
    </footer>
</body>

</html>