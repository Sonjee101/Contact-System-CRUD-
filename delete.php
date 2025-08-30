<?php
include 'db.php';

 
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;   //  sanitize incoming input from URL


if ($id > 0) {
    $sql = "DELETE FROM contact WHERE id = $id";
    $conn->query($sql);

    if ($conn->affected_rows > 0) {
        // Row deleted
        header("Location: index.php?deleted=1");
        exit;
    } else {
        // No row deleted (id not found)
        header("Location: index.php?deleted=0");
        exit;
    }
} else {
    header("Location: index.php?deleted=0");
    exit;
}
