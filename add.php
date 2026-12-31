<?php 

require 'connect.php';

$festival_name=$_POST['festival_name'];
$days=$_POST['days'];
$city_id=$_POST['city_id'];


try {
  $sql = "INSERT INTO exam_festivals (festival_name, days, city_id) VALUES (?, ?, ?)";
  // Prepare the SQL query template
  $stmt = $conn->prepare($sql);
  // Execute with values
  $stmt->execute([$festival_name, $days, $city_id]);
  header('location:index.php');
  exit;
} catch(PDOException $e) {
  echo "Error: " . $e->getMessage();
}