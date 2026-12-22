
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

            <form action="maintenances.php" method="POST" class="space-y-4">

                <div>
                    <label class="block mb-1">Vehicle</label>
                    <select name="immatriculation" required
                        class="w-full border rounded p-2">
                        <option value="">Select a vehicle</option>
                        <!-- PHP will display vehicles here -->
                    </select>
                </div>

                <div>
                    <label class="block mb-1">Maintenance type</label>
                    <input type="text" name="type" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Maintenance date</label>
                    <input type="date" name="date_entretien" required
                        class="w-full border rounded p-2">
                </div>

                <div>
                    <label class="block mb-1">Cost (centimes)</label>
                    <input type="number" name="cout" min="0" required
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
                        <th class="p-3">Date</th>
                        <th class="p-3">Cost</th>
                    </tr>
                </thead>

                <tbody>
                    <!-- PHP will display maintenance records here -->
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
