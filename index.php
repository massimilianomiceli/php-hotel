<?php

$hotels = [

    [
        'name' => 'Hotel Belvedere',
        'description' => 'Hotel Belvedere Descrizione',
        'parking' => true,
        'vote' => 4,
        'distance_to_center' => 10.4
    ],
    [
        'name' => 'Hotel Futuro',
        'description' => 'Hotel Futuro Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 2
    ],
    [
        'name' => 'Hotel Rivamare',
        'description' => 'Hotel Rivamare Descrizione',
        'parking' => false,
        'vote' => 1,
        'distance_to_center' => 1
    ],
    [
        'name' => 'Hotel Bellavista',
        'description' => 'Hotel Bellavista Descrizione',
        'parking' => false,
        'vote' => 5,
        'distance_to_center' => 5.5
    ],
    [
        'name' => 'Hotel Milano',
        'description' => 'Hotel Milano Descrizione',
        'parking' => true,
        'vote' => 2,
        'distance_to_center' => 50
    ],

];

$parkFilter = $_GET['parkFilter'] ?? '';
$voteFilter = $_GET['voteFilter'] ?? '';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
    
<form action="./index.php">
  <div class="mb-3">
    <label for="parkFilter" class="form-label">Do you need a park?</label>
    <select class="form-select" id="parkFilter" name="parkFilter">
        <option value="" default>All</option>
        <option value="0">No</option>
        <option value="1">Yes</option>
    </select>
  </div>
  <div class="mb-3">
    <label for="voteFilter" class="form-label">Vote</label>
    <input type="number" class="form-control" id="voteFilter" min="1" max="5" name="voteFilter">
  </div>
  <button type="submit" class="btn btn-primary">Filter</button>
</form>

<table class="table">
  <thead>
    <tr>
      <th scope="col">Name</th>
      <th scope="col">Description</th>
      <th scope="col">Parking</th>
      <th scope="col">Vote</th>
      <th scope="col">Distance to center</th>
    </tr>
  </thead>
  <tbody>
    
    <?php

foreach ($hotels as $hotel) {
    $showHotel = true;

    if ($parkFilter !== '') {
        $parkingValue = $hotel['parking'] ? '1' : '0';

        if ($parkingValue !== $parkFilter) {
            $showHotel = false;
        }
    }

    if ($voteFilter !== '') {
        if ($hotel['vote'] < $voteFilter) {
            $showHotel = false;
        }
    }

    if ($showHotel) {
        echo "<tr>";
        echo "<td>" . $hotel['name'] . "</td>";
        echo "<td>" . $hotel['description'] . "</td>";
        echo "<td>" . ($hotel['parking'] ? 'Yes' : 'No') . "</td>";
        echo "<td>" . $hotel['vote'] . "</td>";
        echo "<td>" . $hotel['distance_to_center'] . "</td>";
        echo "</tr>";
    }
}

?> 
  
  </tbody>
</table>



</body>
</html>