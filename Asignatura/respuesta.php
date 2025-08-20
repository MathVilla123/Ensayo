<?php
$equipo = ($_POST['equipo']);
$p1 = ($_POST['p1']);
$p2 = ($_POST['p2']);
$p3 = ($_POST['p3']);
$p4 = ($_POST['p4']);
$p5 = ($_POST['p5']);
$e1 = ($_POST['e1']);
$e2 = ($_POST['e2']);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
    <div>
        <p>Encuesta equipo favoritos <?php echo $equipo ?></p>
        <table>
            
            <tr>
                <td>Fecha</td>
                <td></td>
                <td>Puntos y Encuesta</td>
            </tr>

            <tr>
                <td>Fecha 1</td>
                <td></td>
                <td> <?php echo $p1 ?> </td>
            </tr>

            <tr>
                <td>Fecha 2</td>
                <td></td>
                <td> <?php echo $p2 ?> </td>
            </tr>

            <tr>
                <td>Fecha 3</td>
                <td></td>
                <td> <?php echo $p3 ?> </td>
            </tr>

            <tr>
                <td>Fecha 4</td>
                <td></td>
                <td> <?php echo $p4 ?> </td>
            </tr>

            <tr>
                <td>Fecha 5</td>
                <td></td>
                <td> <?php echo $p5 ?> </td>
            </tr>

            <tr>
                <td>Equipo Favorito de Chile</td>
                <td></td>
                <td> <?php echo $e1 ?> </td>
            </tr>

            <tr>
                <td>Equipo Favorito de Argentina</td>
                <td></td>
                <td> <?php echo $e2 ?> </td>
            </tr>

        </table>

    </div>


    <div class="grafico">
<h2>GRAFICO ENCUESTA</h2>
<canvas id="miGrafico"></canvas>
<script>
const ctx = document.getElementById('miGrafico').getContext('2d');
const miGrafico = new Chart(ctx, {
type: 'bar',
data: {
labels: ['Fecha 1', 'Fecha 2', 'Fecha 3', 'Fecha 4', 'Fecha 5'],
datasets: [{
label: 'Nivel de interés',
data: [<?php echo $p1 ?>, <?php echo $p2 ?>, <?php echo $p3 ?>, <?php echo $p4 ?>, <?php echo $p5 ?>],
backgroundColor: [
'rgba(255, 99, 132, 0.6)',
'rgba(54, 162, 235, 0.6)',
'rgba(255, 206, 86, 0.6)',
'rgba(85, 192, 86, 0.6)',
'rgba(75, 85, 86, 0.6)',
'rgba(75, 50, 55, 0.6)'
],
borderColor: [
'rgba(255,99,132,1)',
'rgba(54,162,235,1)',
'rgba(255,206,86,1)',
'rgba(85,192,86,1)',
'rgba(75,85,86,1)',
'rgba(75,50,55,1)'
],
borderWidth: 1
}]
},
options: {
animation: {
duration: 1500, // duración en ms
easing: 'easeOutBounce' // tipo de animación
},
scales: {
y: {
beginAtZero: true,
max: 10
}
}
}
});
</script>
</div>
</body>
</html>