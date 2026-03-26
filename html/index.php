<?php
$host = 'db';
$db   = 'tec';
$user = 'tec';
$pass = 'Tec123.';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    echo "<h1>Conexión Exitosa - Listado de Alumnos</h1>";

    $query = $pdo->query("SELECT * FROM alumnos");
    echo "<table border='1'>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Carrera</th>
                <th>Promedio</th>
            </tr>";

    while ($row = $query->fetch(PDO::FETCH_ASSOC)) {
        echo "<tr>
                <td>{$row['id']}</td>
                <td>{$row['nombre']}</td>
                <td>{$row['carrera']}</td>
                <td>{$row['promedio']}</td>
              </tr>";
    }
    echo "</table>";

} catch (PDOException $e) {
    echo "<h1>Error: " . $e->getMessage() . "</h1>";
}
?>