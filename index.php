<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<main>
  <h2>Bienvenido</h2>
  <?php
    $fecha_actual = date("d/m/Y");
    echo "<p>Hoy es $fecha_actual</p>";
    echo "<p>Este sitio muestra ejemplos prácticos del uso de estructuras de control en PHP: condicionales, bucles y arreglos.</p>";
  ?>
</main>

<?php include('includes/footer.php'); ?>
