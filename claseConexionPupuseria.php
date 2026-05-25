<?php
class Pupuseria{

    private $conexionPupuseria; 

    public function __construct(){

        $this->conexion = mysqli_connect("localhost","root","Hola","Pupuseria", "3306");

        if(!$this->conexion){
            die("Error de conexión");
        }
    }

    public function obtenerCliente($nombre){
        $sql="SELECT idCliente FROM Cliente WHERE nombre='$nombre'";
        $resultado=mysqli_query($this->conexion,$sql);
        if(mysqli_num_rows($resultado)>0){
            $fila=mysqli_fetch_assoc($resultado);
            return $fila['idCliente'];
        }else{
            mysqli_query($this->conexion,"INSERT INTO Cliente(nombre) VALUES('$nombre')");
            return mysqli_insert_id($this->conexion);
        }
    }

    public function mostrarPupusas(){
        $sql="SELECT * FROM Pupusa";
        return mysqli_query($this->conexion,$sql);
    }

    public function calcularTotal($r,$f,$q,$ch,$a){
        $sql="SELECT * FROM Pupusa";
        $resultado=mysqli_query($this->conexion,$sql);
        $precios=[];
        while($row=mysqli_fetch_assoc($resultado)){
            $precios[$row['tipo']]=$row['precio'];
        }

        $total=
        ($r * $precios['Revueltas']) +
        ($f * $precios['Frijol con queso']) +
        ($q * $precios['Queso']) +
        ($ch * $precios['Chicharron']) +
        ($a * $precios['Ayote']);

        return $total;
    }

    public function guardarPedido($clienteNombre,$r,$f,$q,$ch,$a,$despacho){

        $fecha=date("Y-m-d");

        $cliente=$this->obtenerCliente($clienteNombre);

        $sqlPedido="INSERT INTO Pedido(fecha,idCliente,despacho)
        VALUES('$fecha','$cliente','$despacho')";

        mysqli_query($this->conexion,$sqlPedido);

        $idPedido=mysqli_insert_id($this->conexion);

        $pupusas=mysqli_query($this->conexion,"SELECT * FROM Pupusa");

        while($p=mysqli_fetch_assoc($pupusas)){

            $cantidad=0;

            if($p['tipo']=="Revueltas") $cantidad=$r;
            if($p['tipo']=="Frijol con queso") $cantidad=$f;
            if($p['tipo']=="Queso") $cantidad=$q;
            if($p['tipo']=="Chicharron") $cantidad=$ch;
            if($p['tipo']=="Ayote") $cantidad=$a;

            if($cantidad>0){

                $sqlDetalle="INSERT INTO Detalle_Pedido(cantidad,idPedido,idPupusa)
                VALUES('$cantidad','$idPedido','".$p['idPupusa']."')";

                mysqli_query($this->conexion,$sqlDetalle);
            }
        }

        $total=$this->calcularTotal($r,$f,$q,$ch,$a);

        $sqlVenta="INSERT INTO Venta(fecha,total,idPedido)
        VALUES('$fecha','$total','$idPedido')";

        mysqli_query($this->conexion,$sqlVenta);
    }

   
    public function generarRecibo($cliente,$r,$f,$q,$ch,$a,$total){
        echo "<h2>Recibo de Pedido 🌸</h2>";
        echo "<b>Cliente:</b> ".$cliente."<br>";
        echo "<b>Fecha:</b> ".date("d-m-Y")."<br><br>";
        echo "<b>Pupusas Pedidas:</b><br>";

       
        if($r>0) echo "✨ Revueltas: ".$r."<br>";
        if($f>0) echo "✨ Frijol con queso: ".$f."<br>";
        if($q>0) echo "✨ Queso: ".$q."<br>";
        if($ch>0) echo "✨ Chicharrón: ".$ch."<br>";
        if($a>0) echo "✨ Ayote: ".$a."<br>";

       
        echo "<br><b style='color:var(--accent-pink); font-size: 18px;'>Total a pagar: $".$total."</b>";
    }

    
    public function verPedidos(){

        $sql="SELECT Pedido.idPedido, Cliente.nombre, Pedido.fecha, Pedido.despacho, Venta.total
        FROM Pedido 
        INNER JOIN Cliente ON Pedido.idCliente = Cliente.idCliente
        INNER JOIN Venta ON Pedido.idPedido = Venta.idPedido
        WHERE Pedido.despacho='En proceso'
        ORDER BY Pedido.idPedido DESC";

        return mysqli_query($this->conexion,$sql);
    }

    
    public function despacharPedido($idPedido){

        $sql="UPDATE Pedido 
        SET despacho='Despachado' 
        WHERE idPedido='$idPedido'";
        mysqli_query($this->conexion,$sql);
    }
    
    public function verDetalle($idPedido){

        $sql="SELECT Pupusa.tipo, Detalle_Pedido.cantidad
        FROM Detalle_Pedido
        INNER JOIN Pupusa ON Detalle_Pedido.idPupusa = Pupusa.idPupusa
        WHERE Detalle_Pedido.idPedido='$idPedido'";
        return mysqli_query($this->conexion,$sql);
    }

}
?>