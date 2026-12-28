
<?php
require 'includes/functions.php' ;
require 'config/db.php';
$connection = db();

$vehicleToEdit = null;

if(isset($_GET['edit'])){
    $vehicleToEditId = $_GET['edit'];

    $stmt = $connection->prepare("SELECT * FROM vehicules WHERE immatriculation = :immatriculation");
    $stmt->execute([':immatriculation' => $vehicleToEditId]);
    $vehicleToEdit = $stmt->fetch(PDO::FETCH_ASSOC);

}elseif(isset($_GET['delete'])){
    $vehicleToDeleteId = $_GET['delete'];

    $stmt = $connection->prepare("SELECT COUNT(*) FROM reservation WHERE immatriculation = :immatriculation");
    $stmt->execute([':immatriculation' => $vehicleToDeleteId]);

    $reservationCount = $stmt->fetchColumn();

    if($reservationCount > 0){
        $errorDelete = "Impossible de supprimer ce véhicule car il possède des réservations.";
    }else{
        $stmt = $connection->prepare("DELETE FROM vehicules WHERE immatriculation = :immatriculation");
        $stmt->execute([':immatriculation' => $vehicleToDeleteId]);

        redirect('vehicles.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $infos = $_POST;
        foreach($infos as $key=>$info){
            $infos[$key] = trim($info);
        }

        $immatriculation = $infos['immatriculation'] ?? '';
        $marque = $infos['marque'] ?? '';
        $modele = $infos['modele'] ?? '';
        $annee = $infos['annee'] ?? '';
        $carburant = $infos['carburant'] ?? '';
        $couleur = $infos['couleur'] ?? '';
        $prix_jour_centimes = $infos['prix_jour_centimes'] ?? '';
        $kilometrage = $infos['kilometrage'] ?? '';

        $errorImmatriculation = validateImmatriculation($immatriculation);
        $errorMarque = validateName($marque);
        $errorModele = validateName($modele);
        $errorPrix = priceDay($prix_jour_centimes);

        if($errorImmatriculation == null && $errorMarque == null && $errorModele == null && $errorPrix == null)
        {
            if(empty($infos['ancienne_immatriculation'])){

                    $sql = "INSERT INTO vehicules (immatriculation, marque, modele, annee, carburant, couleur, prix_jour_centimes, kilometrage)
                        VALUES (:immatriculation, :marque, :modele, :annee, :carburant, :couleur, :prix_jour_centimes, :kilometrage)";

                    $stmt = $connection->prepare($sql);
                    $stmt->execute([
                        ':immatriculation' => $immatriculation,
                        ':marque' => $marque,
                        ':modele' => $modele,
                        ':annee' => $annee,
                        ':carburant' => $carburant,
                        ':couleur' => $couleur,
                        ':prix_jour_centimes' => $prix_jour_centimes,
                        ':kilometrage' => $kilometrage
                    ]);

            }else{
                    $sql = "UPDATE vehicules SET
                        immatriculation = :immatriculation,
                        marque = :marque,
                        modele = :modele,
                        annee = :annee,
                        carburant = :carburant,
                        couleur = :couleur,
                        prix_jour_centimes = :prix_jour_centimes,
                        kilometrage = :kilometrage
                        WHERE immatriculation = :ancienne_immatriculation";

                    $stmt = $connection->prepare($sql);
                    $stmt->execute([
                        ':immatriculation' => $immatriculation,
                        ':marque' => $marque,
                        ':modele' => $modele,
                        ':annee' => $annee,
                        ':carburant' => $carburant,
                        ':couleur' => $couleur,
                        ':prix_jour_centimes' => $prix_jour_centimes,
                        ':kilometrage' => $kilometrage,
                        ':ancienne_immatriculation' => $infos['ancienne_immatriculation']
                    ]);
            }

            redirect('vehicles.php');
        }
}

$stmt = $connection->query("SELECT * FROM vehicules");
$vehicles = [];

while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $vehicles[] = $row;
}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Véhicules</title>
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

        <h1 class="text-2xl font-bold mb-6">Véhicules</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Ajouter un véhicule</h2>

            <form action="vehicles.php" method="POST" class="space-y-4">

                <input type="hidden" name="ancienne_immatriculation"
                value="<?= e($vehicleToEdit['immatriculation'] ?? '') ?>">

                <div>
                    <label class="block mb-1">Immatriculation *</label>
                    <input type="text" name="immatriculation" placeholder="12345-A-6" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['immatriculation'] ?? '') ?>">

                    <?php if(isset($errorImmatriculation)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorImmatriculation) ?>
                    </p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Marque *</label>
                    <input type="text" name="marque" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['marque'] ?? '') ?>">

                    <?php if(isset($errorMarque)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorMarque) ?>
                    </p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Modèle *</label>
                    <input type="text" name="modele" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['modele'] ?? '') ?>">

                    <?php if(isset($errorModele)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorModele) ?>
                    </p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Année *</label>
                    <input type="number" name="annee" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['annee'] ?? '') ?>">
                </div>

                <div>
                    <label class="block mb-1">Carburant *</label>
                    <input type="text" name="carburant" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['carburant'] ?? '') ?>">
                </div>

                <div>
                    <label class="block mb-1">Couleur *</label>
                    <input type="text" name="couleur" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['couleur'] ?? '') ?>">
                </div>

                <div>
                    <label class="block mb-1">Prix par jour (centimes) *</label>
                    <input type="number" name="prix_jour_centimes" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['prix_jour_centimes'] ?? '') ?>">

                    <?php if(isset($errorPrix)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorPrix) ?>
                    </p>
                    <?php } ?>
                </div>

                <div>
                    <label class="block mb-1">Kilométrage *</label>
                    <input type="number" name="kilometrage" required
                    class="w-full border rounded p-2"
                    value="<?= e($vehicleToEdit['kilometrage'] ?? '') ?>">
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Ajouter le véhicule
                </button>

            </form>
        </section>

        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Liste des véhicules</h2>

            <?php if(isset($errorDelete)){ ?>
            <p class="text-red-600 mb-4">
                <?= e($errorDelete) ?>
            </p>
            <?php } ?>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Immatriculation</th>
                        <th class="p-3">Marque</th>
                        <th class="p-3">Modèle</th>
                        <th class="p-3">Année</th>
                        <th class="p-3">Carburant</th>
                        <th class="p-3">Couleur</th>
                        <th class="p-3">Prix par jour</th>
                        <th class="p-3">Kilométrage</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                   <?php foreach($vehicles as $vehicle){ ?>
                    <tr>
                        <td class="p-3"><?= e($vehicle['immatriculation']) ?></td>
                        <td class="p-3"><?= e($vehicle['marque']) ?></td>
                        <td class="p-3"><?= e($vehicle['modele']) ?></td>
                        <td class="p-3"><?= e($vehicle['annee']) ?></td>
                        <td class="p-3"><?= e($vehicle['carburant']) ?></td>
                        <td class="p-3"><?= e($vehicle['couleur']) ?></td>
                        <td class="p-3"><?= e($vehicle['prix_jour_centimes']) ?></td>
                        <td class="p-3"><?= e($vehicle['kilometrage']) ?></td>
                        <td class="p-3">
                            <a href="vehicles.php?edit=<?= e($vehicle['immatriculation']) ?>" class="text-blue-600">Modifier</a>
                            <a href="vehicles.php?delete=<?= e($vehicle['immatriculation']) ?>" class="text-red-500">Supprimer</a>
                        </td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
