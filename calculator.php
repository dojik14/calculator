<?php
// Initialize variables
$voltage = $current = $rate = "";
$results = [];

function calculateElectricity($voltage, $current, $rate, $hour) {
    $powerWatt = $voltage * $current;   
    $powerKW = $powerWatt / 1000;       
    $energy = $powerKW * $hour;      
    $total = $energy * ($rate / 100); 

    return [
        'powerKW' => $powerKW,
        'energy' => $energy,
        'total' => $total
    ];
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $voltage = $_POST['voltage'];
    $current = $_POST['current'];
    $rate = $_POST['rate'];

    for ($hour = 1; $hour <= 24; $hour++) {
        $results[$hour] = calculateElectricity($voltage, $current, $rate, $hour);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Electricity Calculator</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <h2 class="mb-4">Electricity Consumption Calculator</h2>

    <form method="post" class="card p-4 mb-4">
        <div class="form-group">
            <label>Voltage (V)</label>
            <input type="number" step="any" name="voltage" class="form-control" required value="<?= $voltage ?>">
        </div>

        <div class="form-group">
            <label>Current (A)</label>
            <input type="number" step="any" name="current" class="form-control" required value="<?= $current ?>">
        </div>

        <div class="form-group">
            <label>Current Rate (sen/kWh)</label>
            <input type="number" step="any" name="rate" class="form-control" required value="<?= $rate ?>">
        </div>

        <button type="submit" class="btn btn-primary">Calculate</button>
    </form>

<?php if (!empty($results)): ?>
    <div class="card p-4">
        <h5>Power: <?= number_format($results[1]['powerKW'], 5) ?> kW</h5>
        <h5>Rate: RM <?= number_format($rate / 100, 3) ?> / kWh</h5>

        <table class="table table-bordered mt-3">
            <thead class="thead-dark">
                <tr>
                    <th>#</th>
                    <th>Hour</th>
                    <th>Energy (kWh)</th>
                    <th>Total (RM)</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($results as $hour => $data): ?>
                <tr>
                    <td><?= $hour ?></td>
                    <td><?= $hour ?></td>
                    <td><?= number_format($data['energy'], 5) ?></td>
                    <td><?= number_format($data['total'], 2) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

</div>

</body>
</html>
