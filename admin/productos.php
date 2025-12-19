<?php
include '../config/conexion.php';
session_start();
if(!isset($_SESSION['rol']) || $_SESSION['rol']!='admin'){
header('Location: ../auth/login.php');
}


// CREAR
if(isset($_POST['guardar'])){
$cn->query("INSERT INTO productos(nombre,precio) VALUES('$_POST[nombre]','$_POST[precio]')");
}


// ELIMINAR
if(isset($_GET['eliminar'])){
$cn->query("DELETE FROM productos WHERE id=$_GET[eliminar]");
}


// EDITAR
if(isset($_POST['editar'])){
$cn->query("UPDATE productos SET nombre='$_POST[nombre]', precio='$_POST[precio]' WHERE id=$_POST[id]");
}


$datos = $cn->query("SELECT * FROM productos");
?>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<div class="container mt-4">
<h3>CRUD Productos (Admin)</h3>

<form method="POST" class="row g-2">
<input type="hidden" name="id">
<div class="col-md-5"><input class="form-control" name="nombre" placeholder="Producto"></div>
<div class="col-md-3"><input class="form-control" name="precio" placeholder="Precio"></div>
<div class="col-md-2"><button class="btn btn-success" name="guardar">Guardar</button></div>
</form>
<table class="table table-bordered mt-3">
<tr><th>Nombre</th><th>Precio</th><th>Acciones</th></tr>
<?php while($p=$datos->fetch_assoc()){ ?>
<tr>
<td><?= $p['nombre'] ?></td>
<td><?= $p['precio'] ?></td>
<td>
<a class="btn btn-danger btn-sm" href="?eliminar=<?= $p['id'] ?>">Eliminar</a>
</td>
</tr>
<?php } ?>
</table>

<a href="../auth/logout.php" class="btn btn-danger mb-3">Cerrar sesión</a>

</div>