
<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "pharmacy_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>


<?php

$action = isset($_GET['action']) ? $_GET['action'] : 'list';

if ($action == 'delete' && isset($_GET['id']) && !empty($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM medicines WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: Pharmacy.PHP");
        exit;
    }
}


if ($action == 'list' || $action == '') {
$result = $conn->query("SELECT * FROM medicines ORDER BY id ASC");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Pharmacy Management System</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h1>Pharmacy Medicines List</h1>

<a href="Pharmacy.PHP?action=create" class="btn">Add New Medicine</a>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Category</th>
            <th>Quantity</th>
            <th>Price</th>
            <th>Expiry</th>
            <th>Supplier</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= htmlspecialchars($row['id']) ?></td>
            <td><?= htmlspecialchars($row['medicine_name']) ?></td>
            <td><?= htmlspecialchars($row['category']) ?></td>
            <td><?= htmlspecialchars($row['quantity']) ?></td>
            <td>Rwf <?= htmlspecialchars($row['price']) ?></td>
            <td><?= htmlspecialchars($row['expiry_date']) ?></td>
            <td><?= htmlspecialchars($row['supplier']) ?></td>
            <td>
                <a href="Pharmacy.PHP?action=edit&id=<?= $row['id'] ?>" class="btn edit">Edit</a>
                <a href="Pharmacy.PHP?action=delete&id=<?= $row['id'] ?>" class="btn delete" onclick="return confirm('Are you sure?')">Delete</a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

</body>
</html>

<?php
} elseif ($action == 'create') {
    if (isset($_POST['submit'])) {
    $name = $_POST['medicine_name'];
    $category = $_POST['category'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry_date'];
    $supplier = $_POST['supplier'];

    if ($name == "" || $category == "" || $qty == "" || $price == "" || $expiry == "" || $supplier == "") {
        $error = "All fields are required";
    } else {
     
        $availableId = null;
        
    
        $idResult = $conn->query("SELECT id FROM medicines ORDER BY id ASC");
        $existingIds = array();
        if ($idResult && $idResult->num_rows > 0) {
            while ($row = $idResult->fetch_assoc()) {
                $existingIds[] = (int)$row['id'];
            }
        }
        
        
        for ($i = 1; $i <= 999999; $i++) {
            if (!in_array($i, $existingIds)) {
                $availableId = $i;
                break;
            }
        }
        
    
        if ($availableId !== null) {
            $stmt = $conn->prepare("INSERT INTO medicines (id, medicine_name, category, quantity, price, expiry_date, supplier) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("issidss", $availableId, $name, $category, $qty, $price, $expiry, $supplier);
        } else {
            $stmt = $conn->prepare("INSERT INTO medicines (medicine_name, category, quantity, price, expiry_date, supplier) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssidss", $name, $category, $qty, $price, $expiry, $supplier);
        }

        if ($stmt->execute()) {
            header("Location: Pharmacy.PHP");
            exit;
        } else {
            $error = "Failed to save medicine";
        }
    }
    }
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Medicine</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>

<h2>Add New Medicine</h2>

<a href="Pharmacy.PHP" class="btn">Back to List</a>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="medicine_name" placeholder="Medicine Name" required>
    <input type="text" name="category" placeholder="Category" required>
    <input type="number" name="quantity" placeholder="Quantity">
    <input type="text" name="price" placeholder="Price">
    <input type="date" name="expiry_date">
    <input type="text" name="supplier" placeholder="Supplier">

    <button type="submit" name="submit">Save</button>
</form>

</body>
</html>

<?php
} elseif ($action == 'edit') {

    if (isset($_GET['id']) && !empty($_GET['id'])) {
$id = intval($_GET['id']); 
$stmt = $conn->prepare("SELECT * FROM medicines WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();

if (isset($_POST['update'])) {
    $name = $_POST['medicine_name'];
    $category = $_POST['category'];
    $qty = $_POST['quantity'];
    $price = $_POST['price'];
    $expiry = $_POST['expiry_date'];
    $supplier = $_POST['supplier'];

    $stmt = $conn->prepare("UPDATE medicines SET medicine_name=?, category=?, quantity=?, price=?, expiry_date=?, supplier=? WHERE id=?");
    $stmt->bind_param("sssdssi", $name, $category, $qty, $price, $expiry, $supplier, $id);

    if ($stmt->execute()) {
            header("Location: Pharmacy.PHP");
        exit;
    } else {
        $error = "Failed to update";
    }
    }
    }

    if (isset($data) && $data) {
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Medicine</title>
    <link rel="stylesheet" href="styles.css">
</head>
<body>
    <Style>
        body {
    font-family: Arial, sans-serif;
    padding: 20px;
}

h1, h2 {
    color: #333;
}

table {

    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
}

table, th, td {
    border: 1px solid #aaa;
}

th, td {
    padding: 10px;
}

.btn {
    background:rgb(255, 225, 0);
    padding: 6px 10px;
    color: #fff;
    text-decoration: none;
    border-radius: 4px;
}

.btn.edit {
    background: #2196F3;
}

.btn.delete {
    background: #f44336;
}

input, button {
    margin: 8px 0;
    padding: 10px;
    width: 300px;
}

button {
    background: #4CAF50;
    color: #fff;
    border: none;
    cursor: pointer;
}

.error {
    color: red;
}


    </Style>

<h2>Edit Medicine</h2>

<a href="Pharmacy.PHP" class="btn">Back to List</a>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<form method="POST">
    <input type="text" name="medicine_name" value="<?= htmlspecialchars($data['medicine_name']) ?>" placeholder="Medicine Name" required>
    <input type="text" name="category" value="<?= htmlspecialchars($data['category']) ?>" placeholder="Category" required>
    <input type="number" name="quantity" value="<?= $data['quantity'] ?>">
    <input type="text" name="price" value="<?= $data['price'] ?>">
    <input type="date" name="expiry_date" value="<?= $data['expiry_date'] ?>">
    <input type="text" name="supplier" value="<?= $data['supplier'] ?>">

    <button type="submit" name="update">Update</button>
</form>

</body>
</html>
<?php
    }
}
?>


