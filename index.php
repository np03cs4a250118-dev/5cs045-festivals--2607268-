<?php

require 'connect.php';

try {
  $sql = "SELECT exam_festivals.festival_name,exam_festivals.days,exam_cities.city_name
FROM
exam_festivals
INNER JOIN exam_cities ON
exam_festivals.city_id=exam_cities.city_id";
  // Execute the SQL query
  $result = $conn->query($sql);
  $fest=$result->fetchALL(PDO::FETCH_ASSOC);
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}
?>


<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>My Festivals</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>
<body>

	<h1>Festivals</h1>


	<form action="add.php" method="post">
festival_name: <input type="text" name="festival_name"><br>
days: <input type="number" name="days"><br>
city_id: <input type="number" name="city_id"><br>
<input type="submit">
</form>

<table border="1" class="tab">
  <tr>
    <th>festival_name</th>
    <th>days</th>
    <th>city_name</th>
  </tr>

  <?php foreach ($fest as $fest) {?>

  	<tr>
  		
  		<td><?=htmlspecialchars($fest['festival_name'])?></td>
  		<td><?=htmlspecialchars($fest['days'])?></td>
  		<td><?=htmlspecialchars($fest['city_name'])?></td>




  	</tr>

  	<?php } ?>



  
</table>



</body>
</html>