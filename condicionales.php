<?php include('includes/header.php'); ?>
<?php include('includes/menu.php'); ?>

<main>
  <h2>Ejemplos de Condicionales</h2>

  <?php
    $edad = 20;

    echo "<h3>Ejemplo con if, else y elseif:</h3>";
    if ($edad < 18) {
      echo "<p>Eres menor de edad.</p>";
    } elseif ($edad >= 18 && $edad < 65) {
      echo "<p>Eres adulto.</p>";
    } else {
      echo "<p>Eres adulto mayor.</p>";
    }

    echo "<h3>Ejemplo con switch:</h3>";
    $dia = "lunes";
    switch ($dia) {
      case "lunes":
        echo "<p>Inicio de semana.</p>";
        break;
      case "viernes":
        echo "<p>¡Por fin viernes!</p>";
        break;
      default:
        echo "<p>Día normal.</p>";
    }
  ?>
</main>

<?php include('includes/footer.php'); ?>
