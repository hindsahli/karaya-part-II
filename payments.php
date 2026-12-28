<?php 
require 'includes/functions.php' ;
require 'config/db.php';
$connection = db();

$paiementError = null ; 

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $infos = $_POST;

    foreach ($infos as $key => $info) {
        $infos[$key] = trim($info);
    }

    $id_reservation = $infos['id_reservation'] ?? '';
    $montant = $infos['montant'] ?? '';
    $date_paiement = $infos['date_paiement'] ?? '';
    $mode = $infos['mode'] ?? '';

    $stmt = $connection->prepare("SELECT date_debut , date_fin , prix_par_jour FROM reservation where id_reservation = :id_reservation ");
    $stmt->execute([':id_reservation' => $id_reservation]) ;
    $currentPayment = $stmt->fetch(PDO::FETCH_ASSOC);

    $toPay = $currentPayment['prix_par_jour'] * (strtotime($currentPayment['date_fin'])-strtotime($currentPayment['date_debut'])) / (60*60*24);


    if($toPay ==  $montant){
    $sql = "INSERT INTO paiement
            (id_reservation, montant, date_paiement, mode)
            VALUES
            (:id_reservation, :montant, :date_paiement, :mode)";

    $stmt = $connection->prepare($sql);

    $stmt->execute([
        ':id_reservation' => $id_reservation,
        ':montant' => $montant,
        ':date_paiement' => $date_paiement,
        ':mode' => $mode
        ]);
        redirect('payments.php');
    }elseif($montant > $toPay){
       $paiementError = "Le montant dépasse le montant restant à payer." ;
    }else{
        $paiementError = "Le montant est inférieur au montant que le client doit payer.";
    }

}

$stmt = $connection->query("SELECT * FROM paiement") ;
$paiements = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $paiements[] = $row;
}

$stmt = $connection->query("SELECT * FROM reservation") ;
$reservations = [] ;

while($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $reservations[] = $row;
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Payments</title>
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

        <h1 class="text-2xl font-bold mb-6">Payments</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Add a payment</h2>
            <?php if ($paiementError != null) { ?>
                <p class="text-red-600 mb-4">
                    <?= e($paiementError) ?>
                </p>
            <?php } ?>

            <form action="payments.php" method="POST" class="space-y-4">

                <div>
                    <label class="block mb-1">Reservation</label>
                    <select name="id_reservation" required
                        class="w-full border rounded p-2">
                        <option value="">Select a reservation</option>
                        <?php foreach($reservations as $reservation){ ?>

                            <option value="<?= $reservation['id_reservation'] ?>">
                                Reservation <?= $reservation['id_reservation'] ?>
                                - Client <?= $reservation['id_client'] ?>
                                - <?= $reservation['immatriculation'] ?>
                            </option>

                        <?php } ?>
                    </select>
                </div>

                <div>
                    <label class="block mb-1">Amount (centimes)</label>
                    <input type="number" name="montant" min="1" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Payment date</label>
                    <input type="date" name="date_paiement" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Payment method</label>
                    <select name="mode" required
                        class="w-full border rounded p-2">
                        <option value="">Select a method</option>
                        <option value="especes">Cash</option>
                        <option value="carte">Card</option>
                        <option value="virement">Bank transfer</option>
                    </select>
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Add payment
                </button>

            </form>
        </section>

        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Payments list</h2>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Reservation</th>
                        <th class="p-3">Amount</th>
                        <th class="p-3">Date</th>
                        <th class="p-3">Method</th>
                    </tr>
                </thead>

                <tbody>
                    <?php foreach($paiements as $paiement){ ?>
                        <tr>
                            <td class="p-3"><?= e($paiement['id_reservation']) ?></td>
                            <td class="p-3"><?= e($paiement['montant']) ?></td>
                            <td class="p-3"><?= e($paiement['date_paiement']) ?></td>
                            <td class="p-3"><?= e($paiement['mode']) ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
