<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crud en php y mysql</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://kit.fontawesome.com/133166f029.js" crossorigin="anonymous"></script>
</head>

<body>
    <h1 class="text-center">SISTEMA DE CONTROL DE ACTIVIDADES</h1>
    <h1 class="text-center">usuarios</h1>
    <div class="container-fluid row">
        <form class="col-3 p-3">
            <h3 class="text-center text-secondary">Registrar Usuario</h3>
            <div class="mb-3">
                <label for="exampleInputId" class="form-label">Id_usuario</label>
                <input type="text" class="form-control" name="id">
            </div>
            <div class="mb-3">
                <label for="exampleInputnumero_empleado" class="form-label">numero_empleado</label>
                <input type="text" class="form-control" name="numero_empleado">
            </div>
            <div class="mb-3">
                <label for="exampleInputName" class="form-label">nombre</label>
                <input type="text" class="form-control" name="nombre">
            </div>
            <div class="mb-3">
                <label for="exampleInputCurp" class="form-label">curp</label>
                <input type="text" class="form-control" name="curp">
            </div>
            <div class="mb-3">
                <label for="exampleInputcontraseña" class="form-label">contraseña</label>
                <input type="text" class="form-control" name="contraseña">
            </div>
            <div class="mb-3">
                <label for="exampleInputInt" class="form-label">Nivel_acceso</label>
                <input type="int" class="form-control" name="nivel_acceso">
            </div>
            <div class="mb-3">
                <label for="exampleInputDate" class="form-label">fecha_ingreso</label>
                <input type="date" class="form-control" name="fecha_ingreso">
            </div>
            <div class="mb-3">
                <label for="exampleInputCategoria" class="form-label">categoria</label>
                <input type="text" class="form-control" name="categoria">
            </div>

            <button type="submit" class="btn btn-primary" name="btn_registrar" value="OK">Guardar</button>
        </form>     

        <!--creacion de tabla-->
        <div class="col-4 p-4">
            <table class="table table-bordered border-primary">
                <thead>
                    <tr>                      
                        <th scope="col">ID</th>
                        <th scope="col">NUM_EMPLEADO</th>
                        <th scope="col">NOMBRE COMPLETO</th>
                        <th scope="col">CURP</th>
                        <th scope="col">CONTRASENA</th>
                        <th scope="col">NIVEL ACCES</th>
                        <th scope="col">Fecha INGRESO</th>
                        <th scope="col">CATEGORIA</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                  include("modelo/conexion.php");
                  $sql=$mysqli->query("SELECT * FROM usuarios");
                  while($datos=$sql->fetch_object()){ ?>
                    <tr>
                        <td><?php echo $datos->id_usuario ?></td>
                        <td><?php echo $datos->numero_empleado ?></td>
                        <td><?php echo $datos->nombre ?></td>
                        <td><?php echo $datos->curp ?></td>
                        <td><?php echo $datos->contrasena ?></td>
                        <td><?php echo $datos->nivel_acceso ?></td>
                        <td><?php echo $datos->fecha_ingreso ?></td>
                        <td><?php echo $datos->categoria ?></td>
                        <td>
                            <a href="" class="btn btn-small btn-warning"><i class="fa-solid fa-pen-to-square"></i>
                                </script></a>
                            <a href="" class="btn btn-small btn-danger"><i class="fa-solid fa-trash"></i></i></script>
                                </a>
                        </td>
                    </tr>
                    <?php }
                  ?>

                </tbody>
            </table>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
    </script>
</body>

</html>