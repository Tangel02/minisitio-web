<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<main>
  <h2>Ejemplos de Arreglos</h2>

  <?php
    $frutas = ["Manzana", "Banana", "Cereza"];
    echo "<h3>Arreglo Indexado:</h3>";
    foreach ($frutas as $f) {
      echo "Fruta: $f<br>";
    }

    $persona = ["nombre" => "Ana", "edad" => 25, "ciudad" => "México"];
    echo "<h3>Arreglo Asociativo:</h3>";
    foreach ($persona as $clave => $valor) {
      echo "$clave: $valor<br>";
    }

    $productos = [
      ["nombre" => "Laptop", "precio" => 12000],
      ["nombre" => "Mouse", "precio" => 300],
      ["nombre" => "Teclado", "precio" => 500]
    ];

    echo "<h3>Arreglo Multidimensional:</h3>";
    foreach ($productos as $p) {
      echo "Producto: {$p['nombre']} - Precio: {$p['precio']}<br>";
    }

    echo "<h3>Productos caros (precio > 1000):</h3>";
    foreach ($productos as $p) {
      if ($p['precio'] > 1000) {
        echo "{$p['nombre']} cuesta más de 1000<br>";
      }
    }
  ?>
</main>

<?php include('includes/footer.php'); ?>
