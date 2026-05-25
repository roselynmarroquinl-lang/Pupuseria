<?php
require_once "claseConexionPupuseria.php";
$obj=new Pupuseria();
$total=0;
$fecha=date("Y-m-d");

if(isset($_GET['despachar'])){
    $id=$_GET['despachar'];
    $obj->despacharPedido($id);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pupuseria Rosario</title>
    <link rel="stylesheet" href="estiloPupuseria.css">
</head>
<body>

<div class="container">
    <img src="Logo.jpg" width="130" style="display:block; margin: 0 auto;">
    
    <?php
    if(isset($_POST['guardar'])){
        $cliente=$_POST['cliente'];
        $r=$_POST['r']; $f=$_POST['f']; $q=$_POST['q']; $ch=$_POST['ch']; $a=$_POST['a'];
        $despacho=$_POST['despacho'];
        $total=$obj->calcularTotal($r,$f,$q,$ch,$a);
        $obj->guardarPedido($cliente,$r,$f,$q,$ch,$a,$despacho);
        echo "<div class='recibo-box' style='text-align:center;'><h3>✨ Pedido guardado correctamente ✨</h3></div>";
        echo "<div class='recibo-box'>";
        $obj->generarRecibo($cliente,$r,$f,$q,$ch,$a,$total);
        echo "</div>";
    }
    ?>

    <h2>Pedido de Pupusas 🌸</h2>

    <form method="POST">
        <div class="form-grid">
            <div class="form-group full-width">
                <label>Cliente ❤️</label>
                <input type="text" name="cliente" required>
            </div>

            <div class="form-group">
                <label>Revueltas 🎀</label>
                <input type="number" name="r" value="0">
            </div>

            <div class="form-group">
                <label>Frijol con queso 🧀</label>
                <input type="number" name="f" value="0">
            </div>

            <div class="form-group">
                <label>Queso 🎀</label>
                <input type="number" name="q" value="0">
            </div>

            <div class="form-group">
                <label>Chicharrón y queso 🥩</label>
                <input type="number" name="ch" value="0">
            </div>

    
            <div class="form-group">
                <label>Ayote 🎃</label>
                <input type="number" name="a" value="0">
            </div>

            <div class="form-group">
                <label>Fecha pedido 📅</label>
                <input type="text" value="<?php echo $fecha ?>" readonly>
            </div>

            <div class="form-group full-width">
                <label>Estado del Despacho 🚚</label>
                <select name="despacho">
                    <option value="En proceso">En proceso</option>
                    <option value="Despachado">Despachado</option>
                </select>
            </div>
        </div>

   
        <input type="submit" name="guardar" value="Guardar Pedido 💾">
    </form>

    <hr style="border: 1px dashed var(--border-pink); margin: 30px 0;">

    <h2>Pedidos Tomados 🎀</h2>

    <table>
        <tr>
            <th>ID</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Total</th>
            <th>Estado</th>
            <th>Acción</th>
            <th>Detalle</th>
        </tr>
        <?php
        
        $pedidos=$obj->verPedidos();
        while($p=mysqli_fetch_assoc($pedidos)){
        ?>
        <tr>
            
            <td><?php echo $p['idPedido']; ?></td>
            <td><?php echo $p['nombre']; ?></td>
            <td><?php echo $p['fecha']; ?></td>
            <td><?php echo $p['total']; ?></td>
            <td><span style="font-size:11px; font-weight:bold; color:var(--accent-pink);"><?php echo $p['despacho']; ?></span></td>

            
            <td><a href="?despachar=<?php echo $p['idPedido']; ?>">Despachar</a></td>

            
            <td><a href="?ver=<?php echo $p['idPedido']; ?>">Ver detalle</a></td>
        </tr>
        <?php } ?>
    </table>
    <?php

    
    if(isset($_GET['ver'])){
        $id=$_GET['ver'];
        echo "<div class='recibo-box'><h3>Detalle del Pedido</h3>";
        $detalle=$obj->verDetalle($id);
        while($d=mysqli_fetch_assoc($detalle)){

            
            echo "🌸 ".$d['tipo']." - Cantidad: ".$d['cantidad']."<br>";
        }
        echo "</div>";
    }
    ?>
</div>

</body>
</html>