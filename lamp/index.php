<?php
// CRUD minimo de herramientas (PDO con consultas preparadas)
$db = new PDO('mysql:host=db;dbname=inventario;charset=utf8mb4', 'web', getenv('DB_PASSWORD'),
              [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$db->exec('CREATE TABLE IF NOT EXISTS herramientas (id INT AUTO_INCREMENT PRIMARY KEY,
           nombre VARCHAR(80) NOT NULL, uso VARCHAR(120) NOT NULL)');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)($_POST['id'] ?? 0);
    $datos = [trim($_POST['nombre'] ?? ''), trim($_POST['uso'] ?? '')];
    if (isset($_POST['borrar'])) {
        $db->prepare('DELETE FROM herramientas WHERE id = ?')->execute([$id]);
    } elseif ($datos[0] !== '' && $id) {
        $db->prepare('UPDATE herramientas SET nombre = ?, uso = ? WHERE id = ?')->execute([...$datos, $id]);
    } elseif ($datos[0] !== '') {
        $db->prepare('INSERT INTO herramientas (nombre, uso) VALUES (?, ?)')->execute($datos);
    }
    header('Location: /');
    exit;
}
$e = fn($t) => htmlspecialchars($t, ENT_QUOTES);
?>
<!doctype html><meta charset="utf-8"><title>Inventario LAMP</title>
<h1>Herramientas (LAMP desplegado con Portainer)</h1>
<form method="post"><input name="nombre" placeholder="Nombre" required>
<input name="uso" placeholder="Para que sirve"><button>Crear</button></form>
<?php foreach ($db->query('SELECT * FROM herramientas ORDER BY id') as $f): ?>
<form method="post"><input type="hidden" name="id" value="<?= $f['id'] ?>">
<input name="nombre" value="<?= $e($f['nombre']) ?>"><input name="uso" value="<?= $e($f['uso']) ?>">
<button>Guardar</button><button name="borrar" value="1">Borrar</button></form>
<?php endforeach; ?>
