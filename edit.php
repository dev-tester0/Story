<?php
require_once 'db.php';

$error = '';
$id = $_GET['id'] ?? null;

if (!$id) {
    header("Location: index.php");
    exit;
}

// Fetch current data
$stmt = $pdo->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->execute([$id]);
$medicine = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$medicine) {
    die("Medicine not found.");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $item_id = trim($_POST['item_id'] ?? '');
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $stockLevel = intval($_POST['stockLevel'] ?? 0);
    $price = floatval($_POST['price'] ?? 0);
    $expirationDate = trim($_POST['expirationDate'] ?? '');

    $status = calculateStatus($stockLevel);

    if (empty($item_id) || empty($name) || empty($category) || empty($expirationDate)) {
        $error = "Please fill in all required fields.";
    } else {
        try {
            $stmt = $pdo->prepare("UPDATE medicines SET item_id=?, name=?, category=?, stockLevel=?, price=?, status=?, expirationDate=? WHERE id=?");
            $stmt->execute([$item_id, $name, $category, $stockLevel, $price, $status, $expirationDate, $id]);
            header("Location: index.php");
            exit;
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) { // UNIQUE constraint failed
                $error = "Item ID must be unique.";
            } else {
                $error = "Database error: " . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Medicine - Pharmacy Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-zinc-50 font-sans text-zinc-900 min-h-screen py-8">
    <div class="max-w-2xl mx-auto px-4">
        <div class="flex items-center mb-6">
            <a href="index.php" class="text-blue-600 hover:underline flex items-center">&larr; Back to Dashboard</a>
        </div>

        <div class="bg-white rounded-xl shadow-sm border border-zinc-200 p-6">
            <h1 class="text-2xl font-bold mb-6">Edit Medicine</h1>

            <?php if ($error): ?>
                <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-6">
                    <?= htmlspecialchars($error) ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="edit.php?id=<?= $id ?>" class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Item ID</label>
                    <input type="text" name="item_id" value="<?= htmlspecialchars($medicine['item_id']) ?>" required class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Name</label>
                    <input type="text" name="name" value="<?= htmlspecialchars($medicine['name']) ?>" required class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Category</label>
                    <input type="text" name="category" value="<?= htmlspecialchars($medicine['category']) ?>" required class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 mb-1">Stock Level</label>
                        <input type="number" name="stockLevel" value="<?= htmlspecialchars($medicine['stockLevel']) ?>" required min="0" class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-zinc-700 mb-1">Price ($)</label>
                        <input type="number" name="price" value="<?= htmlspecialchars($medicine['price']) ?>" required min="0" step="0.01" class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-medium text-zinc-700 mb-1">Expiration Date</label>
                    <input type="date" name="expirationDate" value="<?= htmlspecialchars($medicine['expirationDate']) ?>" required class="w-full border border-zinc-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <div class="pt-4">
                    <button type="submit" class="w-full bg-blue-600 text-white font-medium py-2 px-4 rounded-lg hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">Update Medicine</button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>