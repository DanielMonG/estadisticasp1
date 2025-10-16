<?php
	$alumnos = ["Daniel", "Eduardo", "Josue", "Gael", "Danna", "Ximena", "Maximiliano", "Alejandro", "Brandon", "Ailyn"];
	$calificaciones = ["10", "9", "8", "7", "6", "5", "4", "3", "2", "1", "0", "NP"];
?>


<html>
	<head></head>
	<body>
		<h1>Mis alumnos</h1>
		<form method="POST" action="estadisticasp1.php">
			<table border>
				<tr>
					<th>Nombre</th>
					<th>Calificación</th>
				</tr>
				<?php foreach ($alumnos as $alumno):?>
				<tr>
					<td><label><?php echo $alumno?></label></td>

					<td><select name="cbo<?php echo $alumno ?>">
						<?php foreach($calificaciones as $calif): ?>
							<option><?php echo $calif ?>
						</option>
						<?php endforeach; ?>
						
						</select>
					</td>
				<?php endforeach; ?>

				</tr>
			</table>
			<br>
			<input type="submit">
		</form>
	</body>
</html>