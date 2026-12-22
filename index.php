
<?php

require_once 'config/db.php';

$connection = db(); 
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Home</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-gray-100">

    <nav class="bg-white p-4 shadow">
        <div class="max-w-6xl mx-auto flex justify-between">
            <h1 class="text-xl font-bold text-blue-700">Kraya</h1>

            <div class="flex gap-4">
                <a href="clients.php">Clients</a>
                <a href="vehicles.php">Vehicles</a>
                <a href="reservations.php">Reservations</a>
                <a href="payments.php">Payments</a>
                <a href="maintenances.php">Maintenances</a>
            </div>
        </div>
    </nav>

    <main class="max-w-6xl mx-auto p-8">
        <h2 class="text-3xl font-bold mb-2">Welcome to Kraya</h2>
        <p class="text-gray-600 mb-8">Car rental management system</p>

        <div class="grid grid-cols-3 gap-6">

            <a href="clients.php" class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-2">Clients</h3>
                <p class="text-gray-500">Manage your clients.</p>
            </a>

            <a href="vehicles.php" class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-2">Vehicles</h3>
                <p class="text-gray-500">Manage your vehicles.</p>
            </a>

            <a href="reservations.php" class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-2">Reservations</h3>
                <p class="text-gray-500">Manage reservations.</p>
            </a>

            <a href="payments.php" class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-2">Payments</h3>
                <p class="text-gray-500">Manage payments.</p>
            </a>

            <a href="maintenances.php" class="bg-white p-6 rounded-lg shadow">
                <h3 class="text-xl font-bold mb-2">Maintenances</h3>
                <p class="text-gray-500">Manage vehicle maintenance.</p>
            </a>

        </div>
    </main>

</body>
</html>
