<?php
session_start();
if (!isset($_SESSION['user_id'])) { header('Location: ../login.php'); exit; }
include __DIR__ . '/../core/db.php';
//root folder for deleting img
$root = __DIR__ . '/../../';
//converts the product id into an interger to prevent SQL injection
$id = (int)$_POST['id'];
//looks up the products quantity and img path before deleting it from the database
$p = run_query($conn, "SELECT quantity, image_path FROM products WHERE id = ?", "i", [$id])
     ->get_result()->fetch_assoc();

if ($p) {
    //log first (ON DELETE CASCADE removes this log together with the product)
    run_query($conn, "INSERT INTO stock_logs (product_id, user_id, action_type, quantity_changed, platform)
                      VALUES (?, ?, 'DELETED', ?, 'WEB')", "iii", [$id, $_SESSION['user_id'], $p['quantity']]);
    //deletes the product from the database
    run_query($conn, "DELETE FROM products WHERE id = ?", "i", [$id]);
    //removes the product img from the server if it exists
    if ($p['image_path'] && file_exists($root . $p['image_path'])) {
        unlink($root . $p['image_path']);
    }
    $_SESSION['msg'] = ['success', 'Product deleted.'];
}
header('Location: ../products.php');