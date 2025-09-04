<?php
session_start();
include 'dbconfig.inc.php';

$user_type = '';
$user_id = '';

if (isset($_SESSION['customer_id'])) {
    $user_type = 'customer';
    $user_id = $_SESSION['customer_id'];
} elseif (isset($_SESSION['owner_id'])) {
    $user_type = 'owner';
    $user_id = $_SESSION['owner_id'];
}

$sort_column = $_COOKIE['sort_column'] ?? 'reference_number';
$sort_order = $_COOKIE['sort_order'] ?? 'ASC';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $price = $_POST['price'] ?? '';
    $location = $_POST['location'] ?? '';
    $bedrooms = $_POST['bedrooms'] ?? '';

    $sql = "SELECT * FROM flats WHERE 1";
    if ($price) $sql .= " AND rent_price <= :price";
    if ($location) $sql .= " AND location LIKE :location";
    if ($bedrooms) $sql .= " AND bedrooms = :bedrooms";
    $sql .= " ORDER BY $sort_column $sort_order";

    $stmt = $pdo->prepare($sql);
    $params = [];
    if ($price) $params[':price'] = $price;
    if ($location) $params[':location'] = "%" . $location . "%";
    if ($bedrooms) $params[':bedrooms'] = $bedrooms;
    $stmt->execute($params);
} else {
    $sql = "SELECT * FROM flats ORDER BY $sort_column $sort_order";
    $stmt = $pdo->prepare($sql);
    $stmt->execute();
}

$flats = $stmt->fetchAll();

if (isset($_GET['sort_by'])) {
    $sort_column = $_GET['sort_by'];
    $sort_order = ($sort_order === 'ASC') ? 'DESC' : 'ASC';
    setcookie('sort_column', $sort_column, time() + 3600, '/');
    setcookie('sort_order', $sort_order, time() + 3600, '/');
    header("Location: search.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Search Flats</title>
    <link rel="stylesheet" href="style.css" />
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        header {
            background-color: #005f73;
            color: white;
            padding: 20px;
            text-align: center;
        }
        header h1 {
            font-size: 2.5em;
        }
        section {
            padding: 20px;
        }
        .search-container {
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            gap: 20px;
        }
        .search-container input,
        .search-container button {
            padding: 10px;
            font-size: 1em;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .search-container button {
            background-color: #005f73;
            color: white;
            cursor: pointer;
        }
        .search-container button:hover {
            background-color: #0a9396;
        }
        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 12px;
            text-align: center;
        }
        th {
            background-color: #000000;
            color: white;
        }
        tr:nth-child(even) {
            background-color: #f2f2f2;
        }
        tr:hover {
            background-color: #ddd;
        }
        .sort-icon {
            margin-left: 10px;
            font-size: 0.8em;
        }
        .success-message {
            background-color: #4CAF50;
            color: white;
            padding: 10px;
            text-align: center;
            font-size: 1.2em;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .back-btn {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 15px;
            background-color: #005f73;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }
        .back-btn:hover {
            background-color: #0a9396;
        }
    </style>
</head>
<body>

<header>
    <h1>Birzeit Flat Rent - Search</h1>
</header>

<main>
    <section>
        <form method="POST" action="search.php">
            <div class="search-container">
                <div>
                    <label for="price">Max Price:</label>
                    <input type="number" name="price" placeholder="Enter Max Price" />
                </div>
                <div>
                    <label for="location">Location:</label>
                    <input type="text" name="location" placeholder="Enter Location" />
                </div>
                <div>
                    <label for="bedrooms">Bedrooms:</label>
                    <input type="number" name="bedrooms" placeholder="Enter Number of Bedrooms" />
                </div>
                <div>
                    <button type="submit">Search</button> <br />
                </div>
            </div>
        </form>

        <?php if (isset($_SESSION['success_message'])): ?>
            <div class="success-message">
                <?= $_SESSION['success_message']; unset($_SESSION['success_message']); ?>
            </div>
        <?php endif; ?>

        <table>
            <thead>
                <tr>
                    <th><a href="search.php?sort_by=reference_number">Flat Reference <span class="sort-icon"><?= ($sort_column == 'reference_number') ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span></a></th>
                    <th><a href="search.php?sort_by=rent_price">Rent Price <span class="sort-icon"><?= ($sort_column == 'rent_price') ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span></a></th>
                    <th><a href="search.php?sort_by=location">Location <span class="sort-icon"><?= ($sort_column == 'location') ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span></a></th>
                    <th><a href="search.php?sort_by=bedrooms">Bedrooms <span class="sort-icon"><?= ($sort_column == 'bedrooms') ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span></a></th>
                    <th><a href="search.php?sort_by=size">Size <span class="sort-icon"><?= ($sort_column == 'size') ? ($sort_order == 'ASC' ? '▲' : '▼') : ''; ?></span></a></th>
                    <th>Details</th>
                </tr>
            </thead>
            <tbody>
                <?php if (!empty($flats)): ?>
                    <?php foreach ($flats as $flat): ?>
                        <tr>
                            <td><?= htmlspecialchars($flat['reference_number']); ?></td>
                            <td><?= htmlspecialchars($flat['rent_price']); ?> Dinar</td>
                            <td><?= htmlspecialchars($flat['location']); ?></td>
                            <td><?= htmlspecialchars($flat['bedrooms']); ?></td>
                            <td><?= htmlspecialchars($flat['size']); ?> m²</td>
                            <td>
                                 <a href="flat_detail.php?id=<?= urlencode($flat['id']); ?>&<?= htmlspecialchars($user_type) ?>_id=<?= htmlspecialchars($user_id) ?>">View Details</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="6">No flats found</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
        <a href="javascript:history.back()" class="back-btn">Back</a>
    </section>
</main>

<footer>
    <img src="logo.png" alt="Logo" style="width: 50px; height: auto; vertical-align: middle; margin-right: 10px;" />
    <p>&copy; 2025 Birzeit Flat Rent</p>
    <p>Palestine - Nablus - Jama'in - Old Mosque Street</p>
    <p>Email : asmarali@gmail.com</p>
    <p>Phone Number : 0594465114</p>
    <a href="contact.php" class="btn">Contact Us</a><br />
</footer>

</body>
</html>
