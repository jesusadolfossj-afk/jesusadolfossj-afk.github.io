<?php
require_once 'config.php';

echo "<h1>Contenido de la base de datos</h1>";

// Ver usuarios
echo "<h2>Usuarios</h2>";
$stmt = $pdo->query("SELECT * FROM usuarios");
echo "<table border='1'><tr><th>ID</th><th>Email</th><th>Password</th></tr>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr><td>{$row['id']}</td><td>{$row['email']}</td><td>{$row['password']}</td></tr>";
}
echo "</table>";

// Ver reportes
echo "<h2>Reportes</h2>";
$stmt = $pdo->query("SELECT * FROM reportes ORDER BY id DESC LIMIT 10");
echo "<table border='1'><tr><th>ID</th><th>Nombre</th><th>Email</th><th>Tipo</th><th>Descripción</th><th>Fecha</th></tr>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['nombre']}</td>
        <td>{$row['email']}</td>
        <td>{$row['tipo']}</td>
        <td>" . substr($row['descripcion'], 0, 50) . "...</td>
        <td>{$row['fecha']}</td>
    </tr>";
}
echo "</table>";

// Ver contenido editable
echo "<h2>Contenido editable</h2>";
$stmt = $pdo->query("SELECT * FROM contenido ORDER BY seccion, clave");
echo "<table border='1'><tr><th>ID</th><th>Sección</th><th>Tipo</th><th>Clave</th><th>Valor</th></tr>";
while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    echo "<tr>
        <td>{$row['id']}</td>
        <td>{$row['seccion']}</td>
        <td>{$row['tipo']}</td>
        <td>{$row['clave']}</td>
        <td>" . htmlspecialchars($row['valor']) . "</td>
    </tr>";
}
echo "</table>";
?>