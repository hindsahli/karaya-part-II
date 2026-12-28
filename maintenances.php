
<?php
require 'includes/functions.php';
require 'config/db.php';

$connection = db();

$maintenanceError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $infos = $_POST;

    foreach ($infos as $key => $info) {
        $infos[$key] = trim($info);
    }

    $immatriculation = $infos['immatriculation'] ?? '';
    $le_type = $infos['le_type'] ?? '';
    $date_prevue = $infos['date_prevue'] ?? '';
    $date_realisee = $infos['date_realisee'] ?? '';
    $cout_centimes = $infos['cout_centimes'] ?? '';

    if (empty($immatriculation) || empty($le_type) || empty($date_prevue) || $cout_centimes === '' || !is_numeric($cout_centimes) || $cout_centimes < 0) {

        $maintenanceError = "Please enter valid maintenance information.";

    } else {

        $sql = "INSERT INTO entretien
                (immatriculation, le_type, date_prevue, date_realisee, cout_centimes)
                VALUES
                (:immatriculation, :le_type, :date_prevue, :date_realisee, :cout_centimes)";

        $stmt = $connection->prepare($sql);

        $stmt->execute([
            ':immatriculation' => $immatriculation,
            ':le_type' => $le_type,
            ':date_prevue' => $date_prevue,
            ':date_realisee' => $date_realisee == '' ? null : $date_realisee,
            ':cout_centimes' => $cout_centimes
        ]);

        redirect('maintenances.php');
    }
}

$stmt = $connection->query("SELECT * FROM vehicules");

$vehicules = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $vehicules[] = $row;
}

$sql = "SELECT entretien.*, vehicules.marque, vehicules.modele
        FROM entretien
        INNER JOIN vehicules
        ON entretien.immatriculation = vehicules.immatriculation";

$stmt = $connection->query($sql);

$entretiens = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $entretiens[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Maintenances</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-white p-4 shadow flex justify-between">
        <a href="index.php" class="text-xl font-bold text-blue-700">Kraya</a>
        <div class="flex gap-4">
            <a href="clients.php">Clients</a>
            <a href="vehicles.php">Vehicles</a>
            <a href="reservations.php">Reservations</a>
            <a href="payments.php">Payments</a>
            <a href="maintenances.php">Maintenances</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">

        <h1 class="text-2xl font-bold mb-6">Maintenances</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Add a maintenance</h2>

            <?php if ($maintenanceError != null) { ?>
                <p class="text-red-600 mb-4">
                    <?= e($maintenanceError) ?>
                </p>
            <?php } ?>

            <form action="maintenances.php" method="POST" class="space-y-4">

                <div>
                    <label class="block mb-1">Vehicle</label>
                    <select name="immatriculation" required
                        class="w-full border rounded p-2">
                        <option value="">Select a vehicle</option>

                        <?php foreach ($vehicules as $vehicule) { ?>
                            <option value="<?= e($vehicule['immatriculation']) ?>">
                                <?= e($vehicule['immatriculation']) ?>
                                - <?= e($vehicule['marque']) ?>
                                <?= e($vehicule['modele']) ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-1">Maintenance type</label>
                    <input type="text" name="le_type" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Planned maintenance date</label>
                    <input type="date" name="date_prevue" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Actual maintenance date (optional)</label>
                    <input type="date" name="date_realisee"
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Cost (centimes)</label>
                    <input type="number" name="cout_centimes" min="0" required
                        class="w-full border rounded p-2">
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Add maintenance
                </button>

            </form>
        </section>

        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Maintenance history</h2>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Vehicle</th>
                        <th class="p-3">Type</th>
                        <th class="p-3">Planned date</th>
                        <th class="p-3">Actual date</th>
                        <th class="p-3">Cost</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach ($entretiens as $entretien) { ?>
                        <tr class="border-b">
                            <td class="p-3">
                                <?= e($entretien['immatriculation']) ?>
                                - <?= e($entretien['marque']) ?>
                                <?= e($entretien['modele']) ?>
                            </td>

                            <td class="p-3">
                                <?= e($entretien['le_type']) ?>
                            </td>

                            <td class="p-3">
                                <?= e($entretien['date_prevue']) ?>
                            </td>

                            <td class="p-3">
                                <?= e($entretien['date_realisee'] ?? 'Not completed') ?>
                            </td>

                            <td class="p-3">
                                <?= e($entretien['cout_centimes']) ?>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
