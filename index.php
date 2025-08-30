<?php
    include 'db.php';
    $result = $conn->query("SELECT * FROM contact ORDER BY created_at DESC");    //fetching result from db.php
?>

    <!-- in the add.php, if the header return the success= 1 -->
    <?php if (isset($_GET['success']) && $_GET['success'] == 1): ?> 
    <div class="alert alert-success text-center">Contact added successfully!</div>
    
    <?php elseif (isset($_GET['success']) && $_GET['success'] == 0): ?>
    <div class="alert alert-success text-center">Contact updated successfully!</div>

    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] == 1): ?>
    <div class="alert alert-success text-center">Contact deleted successfully!</div>

    <?php elseif (isset($_GET['deleted']) && $_GET['deleted'] == 0): ?>
    <div class="alert alert-danger text-center">Delete failed. Record not found.</div>
    <?php endif; ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <link rel="stylesheet" href="https:cdn.jsdelivr.net/npm/@mdi/font/css/materialdesignicons.min.css">

        <div class="container mt-5">
        <div class="card-body">


        <h2>Contact List</h2>
        

        <table class="table">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Message</th>
                <th>Actions</th>
            </tr>

            <?php while($row = $result->fetch_assoc()){ ?>
            <tr>
                <td><?= $row['id'] ?></td>
                <td><?= $row['name'] ?></td>
                <td><?= $row['email'] ?></td>
                <td><?= $row['phone'] ?></td>
                <td><?= $row['message'] ?></td>
                <td>
                <a href="edit.php?id=<?= $row['id'] ?>" class="btn btn-warning btn-sm"><i class="mdi mdi-pencil"></i></a>
                <a href="delete.php?id=<?= $row['id'] ?>" 
                    class="btn btn-danger btn-sm" 
                    onclick="return confirm('Are you sure you want to delete this contact?');">
                    <i class="mdi mdi-delete"></i>
                    </a>


                </td>
            </tr>
            <?php } ?>
            </table>

            </div>
            <a href="add.php" class="btn btn-primary">Add New Contact</a>
    </div>
