<?php
require 'includes/functions.php' ;
require  'config/db.php';
$connection = db();

$clientToEdit = null;

if(isset($_GET['edit'])){
    $clientToEditId = $_GET['edit'] ;

    $stmt = $connection->prepare("SELECT * FROM clients WHERE id_client = :clientToEditId ");
    $stmt->execute([':clientToEditId' => $clientToEditId]);
    $clientToEdit = $stmt->fetch(PDO::FETCH_ASSOC);

}elseif(isset($_GET['delete'])){
    $clientToDeleteId = $_GET['delete'];

    $stmt = $connection->prepare("SELECT COUNT(*) FROM reservation WHERE id_client = :id_client");
    $stmt->execute([':id_client' => $clientToDeleteId]);

    $reservationCount = $stmt->fetchColumn();

    if($reservationCount > 0){
        $errorDelete = "Impossible de supprimer ce client car il possède des réservations.";
    }else{
        $stmt = $connection->prepare("DELETE FROM clients WHERE id_client = :id_client");
        $stmt->execute([':id_client' => $clientToDeleteId]);

        redirect('clients.php');
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $infos = $_POST ;
        foreach($infos as $key=>$info){
            $infos[$key] = trim($info);
        }
        $nom  =  $infos['nom'] ?? '';
        $prenom = $infos['prenom'] ?? '';
        $telephone = $infos['telephone'] ?? '';
        $email = $infos['email'] ?? '';
        $ville = $infos['ville'] ?? '' ;
        $date_permis = $infos['date_permis'] ?? '';

        $errorNom  =  validateName($nom);
        $errorPrenom = validateName($prenom);
        $errorTelephone = validatePhone($telephone) ;
        $errorEmail = validateEmail($email) ;

        if( $errorNom == null && $errorPrenom == null && $errorTelephone == null && $errorEmail == null )
        {
            if (empty($infos['id_client'])) {

                    $sql = "INSERT INTO clients (nom, prenom, telephone, email, ville, date_permis)
                        VALUES (:nom, :prenom, :telephone, :email, :ville, :date_permis)";
                    $stmt = $connection->prepare($sql) ;
                    $stmt->execute([
                        ':nom' => $nom ,
                        ':prenom' => $prenom ,
                        ':telephone' => $telephone ,
                        ':email' => $email ,
                        ':ville' => $ville ,
                        ':date_permis' => $date_permis 
                    ]);
                    }else{
                        $sql = "UPDATE clients SET
                        nom = :nom,
                        prenom = :prenom,
                        telephone = :telephone,
                        email = :email,
                        ville = :ville,
                        date_permis = :date_permis
                        WHERE id_client = :id_client";

                        $stmt = $connection->prepare($sql) ;
                        $stmt->execute([
                        ':id_client' => $infos['id_client'] ,
                        ':nom' => $nom ,
                        ':prenom' => $prenom ,
                        ':telephone' => $telephone ,
                        ':email' => $email ,
                        ':ville' => $ville ,
                        ':date_permis' => $date_permis 
                        ]);

                     }
        redirect('clients.php');
    }
}
    $stmt = $connection->query("SELECT * FROM clients") ;
    $clients = [] ;
    while($row = $stmt->fetch(PDO::FETCH_ASSOC)){
    $clients[] = $row ;
    }

?>



<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Clients</title>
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

        <h1 class="text-2xl font-bold mb-6">Clients</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Ajouter un client</h2>
            
            <form action="clients.php" method="POST" class="space-y-4">
                <input type="hidden" name="id_client"
                value="<?= e($clientToEdit['id_client'] ?? '') ?>">
                
                <div>
                    <label class="block mb-1">Prénom *</label>
                    <input type="text" name="prenom" required
                    class="w-full border rounded p-2"
                    value="<?= e($clientToEdit['prenom'] ?? '') ?>">

                    <?php if(isset($errorNom)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorNom) ?>
                    </p>
                    <?php } ?>
                </div>
                
                <div>
                    <label class="block mb-1">Nom *</label>
                    <input type="text" name="nom" required
                    class="w-full border rounded p-2"
                    value="<?= e($clientToEdit['nom'] ?? '') ?>">

                    <?php if(isset($errorPrenom)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorPrenom) ?>
                    </p>
                    <?php } ?>
                </div>
                
                <div>
                    <label class="block mb-1">Téléphone *</label>
                    <input type="tel" name="telephone" placeholder="06XXXXXXXX" required
                    class="w-full border rounded p-2"
                    value="<?= e($clientToEdit['telephone'] ?? '') ?>">

                    <?php if(isset($errorTelephone)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorTelephone) ?>
                    </p>
                    <?php } ?>
                </div>
                
                <div>
                    <label class="block mb-1">Adresse e-mail</label>
                    <input type="email" name="email"
                    class="w-full border rounded p-2"
                    value="<?= e($clientToEdit['email'] ?? '') ?>">

                    <?php if(isset($errorEmail)){ ?>
                    <p class="text-red-600 mb-4">
                    <?= e($errorEmail) ?>
                    </p>
                    <?php } ?>
                </div>
                
                <div>
                    <label class="block mb-1">Ville</label>
                    <input type="text" name="ville"
                    class="w-full border rounded p-2"
                    value="<?= e($clientToEdit['ville'] ?? '') ?>">
                </div>
                
                <div>
                    <label class="block mb-1">Date d'obtention du permis *</label>
                    <input type="date" name="date_permis"
                        class="w-full border rounded p-2"
                        value="<?= e($clientToEdit['date_permis'] ?? '') ?>">
                </div>
                
                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Ajouter le client
                </button>

            </form>
        </section>
        
        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Liste des clients</h2>
            
            <?php if(isset($errorDelete)){ ?>
            <p class="text-red-600 mb-4">
             <?= e($errorDelete) ?>
            </p>
            <?php } ?>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Prénom</th>
                        <th class="p-3">Nom</th>
                        <th class="p-3">Téléphone</th>
                        <th class="p-3">Adresse e-mail</th>
                        <th class="p-3">ville</th>
                        <th class="p-3">Date d'obtention du permis</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                   <?php foreach($clients as $client){ ?>
                    <tr>
                         <td class="p-3"> <?= e($client['prenom']) ?></td>
                         <td class="p-3">  <?= e($client['nom']) ?>     </td>
                         <td class="p-3">  <?= e($client['telephone']) ?> </td>
                         <td class="p-3">  <?= e($client['email'] ?? '' ) ?> </td>
                         <td class="p-3">  <?= e($client['ville'] ?? '' ) ?> </td>
                         <td class="p-3">  <?= e($client['date_permis'] ?? '' ) ?> </td>
                         <td class="p-3">
                        <a href="clients.php?edit=<?= $client['id_client'] ?>" class="text-blue-600">Modifier</a>
                        <a href="clients.php?delete=<?= $client['id_client'] ?>" class="text-red-500">Supprimer</a></td>
                    </tr>
                    <?php } ?>
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>


