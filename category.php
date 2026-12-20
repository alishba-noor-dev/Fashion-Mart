<?php
include 'db.php';

// --- Category Save Karne Ka Logic ---
if (isset($_POST['add_category'])) {
    $cat_name = mysqli_real_escape_string($conn, $_POST['cat_name']);
    if (!empty($cat_name)) {
        mysqli_query($conn, "INSERT INTO categories (category_name) VALUES ('$cat_name')");
        header("Location: category.php?msg=Added");
    }
}

// --- Delete Logic ---
if (isset($_GET['delete_id'])) {
    $id = $_GET['delete_id'];
    mysqli_query($conn, "DELETE FROM categories WHERE id = '$id'");
    header("Location: category.php?msg=Deleted");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Categories | Fashion Mart</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7f6; font-family: 'Segoe UI', sans-serif; }
        .main-content { margin-left: 250px; padding: 30px; }
        .cat-card { background: white; border-radius: 15px; box-shadow: 0 5px 15px rgba(0,0,0,0.05); border: none; padding: 20px; }
    </style>
</head>
<body>

<?php include 'sidebar.php'; ?>

<div class="main-content">
    <h3 class="fw-bold mb-4">🏷️ Manage Categories</h3>

    <div class="row">
        <div class="col-md-4">
            <div class="cat-card">
                <h5 class="fw-bold mb-3">Add New Category</h5>
                <form method="POST">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Category Name</label>
                        <input type="text" name="cat_name" class="form-control" placeholder="e.g. Jewelry, Watches" required>
                    </div>
                    <button type="submit" name="add_category" class="btn btn-primary w-100">Save Category</button>
                </form>
            </div>
        </div>

        <div class="col-md-8">
            <div class="cat-card">
                <h5 class="fw-bold mb-3">Existing Categories</h5>
                <table class="table table-hover">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Category Name</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $q = mysqli_query($conn, "SELECT * FROM categories ORDER BY id DESC");
                        $i = 1;
                        while($row = mysqli_fetch_assoc($q)) {
                            echo "<tr>
                                    <td>{$i}</td>
                                    <td class='fw-bold'>{$row['category_name']}</td>
                                    <td class='text-end'>
                                        <a href='category.php?delete_id={$row['id']}' class='btn btn-sm btn-outline-danger' onclick='return confirm(\"Kya aap waqai ye delete karna chahte hain?\")'><i class='fa fa-trash'></i></a>
                                    </td>
                                  </tr>";
                            $i++;
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

</body>
</html>