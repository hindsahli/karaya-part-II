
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

            <form action="payments.php" method="POST" class="space-y-4">

                <div>
                    <label class="block mb-1">Reservation</label>
                    <select name="id_reservation" required
                        class="w-full border rounded p-2">
                        <option value="">Select a reservation</option>
                        <!-- PHP will display reservations here -->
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
                    <!-- PHP will display payments here -->
                </tbody>
            </table>
        </section>

    </main>

</body>
</html>
