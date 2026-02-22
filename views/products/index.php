<!doctype html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>Products</title>
    <style>
        table {
            border-collapse: collapse;
            width: 700px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: left;
        }
    </style>
</head>

<body>
    <h1>Products</h1>

    <table>
        <thead>
            <tr>
                <th>ProductNo</th>
                <th>Name</th>
                <th>Type</th>
            </tr>
        </thead>
        <tbody>
            <?php if (empty($products)) : ?>
                <tr>
                    <td colspan="3">No products found.</td>
                </tr>
            <?php else : ?>
                <?php foreach ($products as $p) : ?>
                    <tr>
                        <td><?= htmlspecialchars($p['ProductNo']) ?></td>
                        <td><?= htmlspecialchars($p['Name']) ?></td>
                        <td><?= htmlspecialchars($p['Type']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php endif; ?>
        </tbody>
    </table>
</body>

</html>