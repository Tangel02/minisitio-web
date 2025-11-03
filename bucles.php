<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<main>
  <h2>Ejemplos de Bucles</h2>

  <?php
    $numeros = [1, 2, 3, 4, 5];

    echo "<h3>Bucle for:</h3>";
    for ($i = 0; $i < count($numeros); $i++) {
      echo "Número: $numeros[$i]<br>";
    }

    echo "<h3>Bucle while:</h3>";
    $i = 0;
    while ($i < count($numeros)) {
      echo "Elemento $i: $numeros[$i]<br>";
      $i++;
    }

    echo "<h3>Bucle foreach:</h3>";
    foreach ($numeros as $valor) {
      echo "Valor: $valor<br>";
    }
  ?>
</main>

<?php include('includes/footer.php'); ?>
