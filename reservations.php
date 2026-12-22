
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kraya - Reservations</title>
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

        <h1 class="text-2xl font-bold mb-6">Reservations</h1>

        <section class="bg-white p-6 rounded-lg shadow mb-8">
            <h2 class="text-xl font-bold mb-4">Add a reservation</h2>

            <form action="reservations.php" method="POST" class="space-y-4">

                <div>
                    <label class="block mb-1">Client</label>
                    <select name="id_client" required
                        class="w-full border rounded p-2">
                        <option value="">Select a client</option>
                        <!-- PHP will display clients here -->
                    </select>
                </div>

                <div>
                    <label class="block mb-1">Vehicle</label>
                    <select name="immatriculation" required
                        class="w-full border rounded p-2">
                        <option value="">Select a vehicle</option>
                        <!-- PHP will display vehicles here -->
                    </select>
                </div>

                <div>
                    <label class="block mb-1">Start date</label>
                    <input type="date" name="date_debut" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">End date</label>
                    <input type="date" name="date_fin" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Price per day (centimes)</label>
                    <input type="number" name="prix_par_jour"
                        min="20000" max="80000" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Deposit (centimes)</label>
                    <input type="number" name="caution" min="0" max="500000" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Status</label>
                    <select name="statut" required
                        class="w-full border rounded p-2">
                        <option value="enattente">Pending</option>
                        <option value="confirmee">Confirmed</option>
                        <option value="encours">In progress</option>
                        <option value="terminee">Completed</option>
                        <option value="annulee">Cancelled</option>
                    </select>
                </div>

                <button type="submit"
                    class="bg-blue-600 text-white px-5 py-2 rounded hover:bg-blue-700">
                    Add reservation
                </button>

            </form>
        </section>

        <section class="bg-white p-6 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-4">Reservations list</h2>

            <table class="w-full text-left">
                <thead>
                    <tr class="border-b">
                        <th class="p-3">Client</th>
                        <th class="p-3">Vehicle</th>
                        <th class="p-3">Start date</th>
                        <th class="p-3">End date</th>
                        <th class="p-3">Status</th>
                        <th class="p-3">Actions</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- PHP will display reservations here -->
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
