
<?php

require 'includes/functions.php';
require 'config/db.php';

$connection = db();

$reservationToEdit = null;

if (isset($_GET['edit'])) {
    $reservationToEditId = $_GET['edit'];

    $stmt = $connection->prepare("SELECT * FROM reservation WHERE id_reservation = :id_reservation");
    $stmt->execute([':id_reservation' => $reservationToEditId]);
    $reservationToEdit = $stmt->fetch(PDO::FETCH_ASSOC);

} elseif (isset($_GET['delete'])) {
    $reservationToDeleteId = $_GET['delete'];

    $stmt = $connection->prepare("DELETE FROM reservation WHERE id_reservation = :id_reservation");
    $stmt->execute([':id_reservation' => $reservationToDeleteId]);

    redirect('reservations.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $infos = $_POST;

    foreach ($infos as $key => $info) {
        $infos[$key] = trim($info);
    }

    $id_reservation = $infos['id_reservation'] ?? '';
    $id_client = $infos['id_client'] ?? '';
    $immatriculation = $infos['immatriculation'] ?? '';
    $date_debut = $infos['date_debut'] ?? '';
    $date_fin = $infos['date_fin'] ?? '';
    $prix_par_jour = $infos['prix_par_jour'] ?? '';
    $caution = $infos['caution'] ?? '';
    $statut = $infos['statut'] ?? 'en_attente';

    $errorDate = validateReservationDates($date_debut, $date_fin);
    $errorPrix = priceDay($prix_par_jour);
    $errorCaution = validateCaution($caution);

    if ($errorDate == null && $errorPrix == null && $errorCaution == null) {

        if (empty($id_reservation)) {

            $sql = "INSERT INTO reservation
                    (id_client, immatriculation, date_debut, date_fin, prix_par_jour, caution, statut, date_creation)
                    VALUES
                    (:id_client, :immatriculation, :date_debut, :date_fin, :prix_par_jour, :caution, :statut, NOW())";

            $stmt = $connection->prepare($sql);

            $stmt->execute([
                ':id_client' => $id_client,
                ':immatriculation' => $immatriculation,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':prix_par_jour' => $prix_par_jour,
                ':caution' => $caution,
                ':statut' => $statut
            ]);

        } else {

            $sql = "UPDATE reservation SET
                    id_client = :id_client,
                    immatriculation = :immatriculation,
                    date_debut = :date_debut,
                    date_fin = :date_fin,
                    prix_par_jour = :prix_par_jour,
                    caution = :caution,
                    statut = :statut
                    WHERE id_reservation = :id_reservation";

            $stmt = $connection->prepare($sql);

            $stmt->execute([
                ':id_reservation' => $id_reservation,
                ':id_client' => $id_client,
                ':immatriculation' => $immatriculation,
                ':date_debut' => $date_debut,
                ':date_fin' => $date_fin,
                ':prix_par_jour' => $prix_par_jour,
                ':caution' => $caution,
                ':statut' => $statut
            ]);
        }

        redirect('reservations.php');
    }
}

$stmt = $connection->query("SELECT * FROM clients");
$clients = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $clients[] = $row;
}

$stmt = $connection->query("SELECT * FROM vehicules");
$vehicles = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $vehicles[] = $row;
}

$sql = "SELECT reservation.*, clients.nom, clients.prenom, vehicules.marque, vehicules.modele
        FROM reservation
        INNER JOIN clients ON reservation.id_client = clients.id_client
        INNER JOIN vehicules ON reservation.immatriculation = vehicules.immatriculation";

$stmt = $connection->query($sql);
$reservations = [];

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    $reservations[] = $row;
}

?>

<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Réservations</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-gray-100">

    <nav class="bg-white p-4 shadow flex justify-between">
        <a href="index.php" class="text-xl font-bold text-blue-700">Kraya</a>

        <div class="flex gap-4">
            <a href="clients.php">Clients</a>
            <a href="vehicles.php">Véhicules</a>
            <a href="reservations.php">Réservations</a>
            <a href="payments.php">Paiements</a>
            <a href="maintenances.php">Entretiens</a>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">

        <h1 class="text-2xl font-bold mb-6">Réservations</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">

            <h2 class="text-xl font-bold mb-4">Ajouter une réservation</h2>

            <form action="reservations.php" method="POST" class="space-y-4">

                <input type="hidden" name="id_reservation"
                    value="<?= e($reservationToEdit['id_reservation'] ?? '') ?>">

                <div>
                    <label class="block mb-1">Client *</label>

                    <select name="id_client" required class="w-full border rounded p-2">
                        <option value="">Choisir un client</option>

                        <?php foreach ($clients as $client) { ?>

                            <option value="<?= e($client['id_client']) ?>"
                                <?php
                                if (($reservationToEdit['id_client'] ?? '') == $client['id_client']) {
                                    echo 'selected';
                                }
                                ?>>
                                <?= e($client['prenom'] . ' ' . $client['nom']) ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-1">Véhicule *</label>

                    <select name="immatriculation" required class="w-full border rounded p-2">
                        <option value="">Choisir un véhicule</option>

                        <?php foreach ($vehicles as $vehicle) { ?>

                            <option value="<?= e($vehicle['immatriculation']) ?>"
                                <?php
                                if (($reservationToEdit['immatriculation'] ?? '') == $vehicle['immatriculation']) {
                                    echo 'selected';
                                }
                                ?>>
                                <?= e($vehicle['marque'] . ' ' . $vehicle['modele'] . ' - ' . $vehicle['immatriculation']) ?>
                            </option>

                        <?php } ?>

                    </select>
                </div>

                <div>
                    <label class="block mb-1">Date de début *</label>

                    <input type="date" name="date_debut" required
                        class="w-full border rounded p-2"
                        value="<?= e($reservationToEdit['date_debut'] ?? '') ?>">

                    <?php if (isset($errorDate)) { ?>
                        <p class="text-red-600"><?= e($errorDate) ?></p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Date de fin *</label>

                    <input type="date" name="date_fin" required
                        class="w-full border rounded p-2"
                        value="<?= e($reservationToEdit['date_fin'] ?? '') ?>">
                </div>

                <div>
                    <label class="block mb-1">Prix par jour (centimes) *</label>

                    <input type="number" name="prix_par_jour" required
                        class="w-full border rounded p-2"
                        value="<?= e($reservationToEdit['prix_par_jour'] ?? '') ?>">

                    <?php if (isset($errorPrix)) { ?>
                        <p class="text-red-600"><?= e($errorPrix) ?></p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Caution (centimes) *</label>

                    <input type="number" name="caution" required
                        class="w-full border rounded p-2"
                        value="<?= e($reservationToEdit['caution'] ?? '') ?>">

                    <?php if (isset($errorCaution)) { ?>
                        <p class="text-red-600"><?= e($errorCaution) ?></p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Statut *</label>

                    <select name="statut" required class="w-full border rounded p-2">

                        <?php
                        $statuts = ['en_attente', 'confirmee', 'en_cours', 'terminee', 'annulee'];

                        foreach ($statuts as $statutOption) {
                        ?>
                            <option value="<?= e($statutOption) ?>"
                                <?php
                                if (($reservationToEdit['statut'] ?? 'en_attente') == $statutOption) {
                                    echo 'selected';
                                }
                                ?>>
                                <?= e($statutOption) ?>
                            </option>
                        <?php } ?>

                    </select>
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Ajouter la réservation
                </button>

            </form>

        </section>

        <section class="bg-white p-6 rounded-lg shadow">

            <h2 class="text-xl font-bold mb-4">Liste des réservations</h2>

            <table class="w-full text-left">

                <thead>
                    <tr class="border-b">
                        <th class="p-3">Client</th>
                        <th class="p-3">Véhicule</th>
                        <th class="p-3">Date début</th>
                        <th class="p-3">Date fin</th>
                        <th class="p-3">Prix / jour</th>
                        <th class="p-3">Caution</th>
                        <th class="p-3">Statut</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>

                    <?php foreach ($reservations as $reservation) { ?>

                        <tr>
                            <td class="p-3">
                                <?= e($reservation['prenom'] . ' ' . $reservation['nom']) ?>
                            </td>

                            <td class="p-3">
                                <?= e($reservation['marque'] . ' ' . $reservation['modele']) ?>
                            </td>

                            <td class="p-3"><?= e($reservation['date_debut']) ?></td>
                            <td class="p-3"><?= e($reservation['date_fin']) ?></td>
                            <td class="p-3"><?= e($reservation['prix_par_jour']) ?></td>
                            <td class="p-3"><?= e($reservation['caution']) ?></td>
                            <td class="p-3"><?= e($reservation['statut']) ?></td>

                            <td class="p-3">
                                <a href="reservations.php?edit=<?= e($reservation['id_reservation']) ?>"
                                    class="text-blue-600">Modifier</a>

                                <a href="reservations.php?delete=<?= e($reservation['id_reservation']) ?>"
                                    class="text-red-500">Supprimer</a>
                            </td>
                        </tr>

                    <?php } ?>

                </tbody>

            </table>

        </section>

    </main>

</body>
</html>
