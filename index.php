<?php
// Mock Data for Pharmacy Inventory
$inventory = [
    [
        "id" => "MED-001",
        "name" => "Amoxicillin 500mg",
        "category" => "Antibiotics",
        "stockLevel" => 450,
        "price" => 12.99,
        "status" => "In Stock",
        "expirationDate" => "2025-10-15"
    ],
    [
        "id" => "MED-002",
        "name" => "Ibuprofen 400mg",
        "category" => "Pain Relief",
        "stockLevel" => 45,
        "price" => 8.50,
        "status" => "Low Stock",
        "expirationDate" => "2026-02-20"
    ],
    [
        "id" => "MED-003",
        "name" => "Lisinopril 10mg",
        "category" => "Cardiovascular",
        "stockLevel" => 0,
        "price" => 15.75,
        "status" => "Out of Stock",
        "expirationDate" => "2024-11-30"
    ],
    [
        "id" => "MED-004",
        "name" => "Metformin 500mg",
        "category" => "Diabetes",
        "stockLevel" => 320,
        "price" => 9.25,
        "status" => "In Stock",
        "expirationDate" => "2025-08-10"
    ],
    [
        "id" => "MED-005",
        "name" => "Omeprazole 20mg",
        "category" => "Gastrointestinal",
        "stockLevel" => 25,
        "price" => 14.00,
        "status" => "Low Stock",
        "expirationDate" => "2025-05-05"
    ],
    [
        "id" => "MED-006",
        "name" => "Amlodipine 5mg",
        "category" => "Cardiovascular",
        "stockLevel" => 150,
        "price" => 11.50,
        "status" => "In Stock",
        "expirationDate" => "2026-01-12"
    ],
    [
        "id" => "MED-007",
        "name" => "Sertraline 50mg",
        "category" => "Antidepressants",
        "stockLevel" => 85,
        "price" => 18.20,
        "status" => "In Stock",
        "expirationDate" => "2025-09-22"
    ]
];

// Handle search
$searchTerm = isset($_GET['search']) ? trim($_GET['search']) : '';

$filteredInventory = array_filter($inventory, function($item) use ($searchTerm) {
    if (empty($searchTerm)) return true;
    $term = strtolower($searchTerm);
    return strpos(strtolower($item['name']), $term) !== false ||
           strpos(strtolower($item['id']), $term) !== false ||
           strpos(strtolower($item['category']), $term) !== false;
});

// Calculate stats
$totalItems = count($inventory);
$totalValue = array_reduce($inventory, function($carry, $item) {
    return $carry + ($item['price'] * $item['stockLevel']);
}, 0);
$lowStockItems = count(array_filter($inventory, fn($item) => $item['status'] === "Low Stock"));
$outOfStockItems = count(array_filter($inventory, fn($item) => $item['status'] === "Out of Stock"));

function getStatusColor($status) {
    switch ($status) {
        case "In Stock":
            return "bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400";
        case "Low Stock":
            return "bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400";
        case "Out of Stock":
            return "bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400";
        default:
            return "bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-400";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pharmacy Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        zinc: {
                            50: '#fafafa',
                            100: '#f4f4f5',
                            200: '#e4e4e7',
                            300: '#d4d4d8',
                            400: '#a1a1aa',
                            500: '#71717a',
                            600: '#52525b',
                            700: '#3f3f46',
                            800: '#27272a',
                            900: '#18181b',
                            950: '#09090b',
                        }
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-zinc-50 dark:bg-black font-sans text-zinc-900 dark:text-zinc-50 min-h-screen">
    <main class="flex w-full justify-center py-8">
        <div class="flex flex-col gap-8 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div>
                <h1 class="text-3xl font-bold tracking-tight">Pharmacy Dashboard</h1>
                <p class="mt-2 text-zinc-600 dark:text-zinc-400">Manage your inventory, monitor stock levels, and track alerts.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Stat Card: Total Items -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 shadow-sm border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Items</h3>
                        <div class="p-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-3xl font-bold"><?= $totalItems ?></p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Unique medicines in stock</p>
                    </div>
                </div>

                <!-- Stat Card: Total Value -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 shadow-sm border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Total Value</h3>
                        <div class="p-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-3xl font-bold">$<?= number_format($totalValue, 2) ?></p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Estimated inventory value</p>
                    </div>
                </div>

                <!-- Stat Card: Low Stock -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 shadow-sm border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Low Stock Alerts</h3>
                        <div class="p-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-3xl font-bold"><?= $lowStockItems ?></p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Items needing reorder soon</p>
                    </div>
                </div>

                <!-- Stat Card: Out of Stock -->
                <div class="bg-white dark:bg-zinc-900 rounded-xl p-6 shadow-sm border border-zinc-200 dark:border-zinc-800">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-sm font-medium text-zinc-500 dark:text-zinc-400">Out of Stock</h3>
                        <div class="p-2 bg-zinc-100 dark:bg-zinc-800 rounded-lg text-zinc-600 dark:text-zinc-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                    </div>
                    <div>
                        <p class="text-3xl font-bold"><?= $outOfStockItems ?></p>
                        <p class="text-sm text-zinc-500 dark:text-zinc-400 mt-1">Items currently unavailable</p>
                    </div>
                </div>
            </div>

            <!-- Main Inventory Section -->
            <div class="bg-white dark:bg-zinc-900 rounded-xl shadow-sm border border-zinc-200 dark:border-zinc-800 overflow-hidden">
                <div class="p-6 border-b border-zinc-200 dark:border-zinc-800 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <h2 class="text-xl font-semibold">Inventory List</h2>

                    <div class="flex flex-col sm:flex-row gap-4">
                        <form method="GET" action="index.php" class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="h-4 w-4 text-zinc-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                            </div>
                            <input
                                type="text"
                                name="search"
                                placeholder="Search inventory..."
                                value="<?= htmlspecialchars($searchTerm) ?>"
                                class="block w-full pl-10 pr-3 py-2 border border-zinc-300 dark:border-zinc-700 rounded-lg bg-zinc-50 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent sm:text-sm"
                            />
                        </form>
                        <button class="inline-flex items-center justify-center px-4 py-2 border border-transparent text-sm font-medium rounded-lg shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                            <svg class="h-4 w-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                            Add Medicine
                        </button>
                    </div>
                </div>

                <div class="overflow-x-auto w-full">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-zinc-200 dark:border-zinc-800 bg-zinc-50 dark:bg-zinc-800/50">
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Item Name</th>
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Category</th>
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Stock Level</th>
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Price</th>
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Status</th>
                                <th class="py-4 px-4 font-semibold text-zinc-900 dark:text-zinc-50">Expiry Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-200 dark:divide-zinc-800">
                            <?php if (empty($filteredInventory)): ?>
                                <tr>
                                    <td colspan="6" class="py-8 text-center text-zinc-500 dark:text-zinc-400">
                                        No items found matching your search.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($filteredInventory as $item): ?>
                                    <tr class="hover:bg-zinc-50 dark:hover:bg-zinc-900/50 transition-colors">
                                        <td class="py-4 px-4">
                                            <p class="font-medium text-zinc-900 dark:text-zinc-100"><?= htmlspecialchars($item['name']) ?></p>
                                            <p class="text-xs text-zinc-500 dark:text-zinc-400"><?= htmlspecialchars($item['id']) ?></p>
                                        </td>
                                        <td class="py-4 px-4 text-zinc-600 dark:text-zinc-300"><?= htmlspecialchars($item['category']) ?></td>
                                        <td class="py-4 px-4 text-zinc-600 dark:text-zinc-300"><?= htmlspecialchars($item['stockLevel']) ?></td>
                                        <td class="py-4 px-4 text-zinc-600 dark:text-zinc-300">$<?= number_format($item['price'], 2) ?></td>
                                        <td class="py-4 px-4">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium <?= getStatusColor($item['status']) ?>">
                                                <?= htmlspecialchars($item['status']) ?>
                                            </span>
                                        </td>
                                        <td class="py-4 px-4 text-zinc-600 dark:text-zinc-300"><?= htmlspecialchars($item['expirationDate']) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
