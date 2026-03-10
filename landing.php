<?php


require 'insert.php';
require 'update.php';
require 'delete.php';
require 'select.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Simple PDO CRUD</title>
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }

    body {
      font-family: Arial, sans-serif;
      max-width: 1100px;
      margin: 0 auto;
      padding: 30px 20px;
      background-color: #f4f4f4;
    }
    h2 {
      color: #2c3e50;
      margin-bottom: 20px;
      font-size: 24px;
    }
    h3 {
      color: #333;
      margin-bottom: 12px;
      font-size: 18px;
    }
    form {
      background-color: white;
      padding: 24px;
      border-radius: 8px;
      margin-bottom: 24px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    label {
      display: block;
      margin: 12px 0 5px;
      font-weight: bold;
      color: #444;
      font-size: 14px;
    }
    input {
      width: 100%;
      padding: 9px 12px;
      border: 1px solid #ddd;
      border-radius: 5px;
      font-size: 14px;
      margin-bottom: 4px;
      transition: border-color 0.2s;
    }
    input:focus {
      outline: none;
      border-color: #4CAF50;
    }
    button {
      background-color: #4CAF50;
      color: white;
      padding: 10px 22px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      font-size: 14px;
      margin-top: 12px;
      margin-right: 10px;
      transition: background-color 0.2s;
    }
    button:hover background-color:{  #43a047; }
    a { color: #007bff; text-decoration: none; font-size: 14px; }
    a:hover { text-decoration: underline; }
    table {
      width: 100%;
      border-collapse: collapse;
      background-color: white;
      margin-bottom: 30px;
      border-radius: 8px;
      overflow: hidden;
      box-shadow: 0 2px 6px rgba(0,0,0,0.08);
    }
    table th, table td {
      padding: 12px 16px;
      text-align: left;
      border-bottom: 1px solid #eee;
      font-size: 14px;
    }
    table th {
      background-color: #4CAF50;
      color: white;
      font-weight: bold;
    }
    table tr:last-child td { border-bottom: none; }
    table tr:hover td { background-color: #f9f9f9; }
    .delete-link { color: #e53935; }
    .delete-link:hover { color: #b71c1c; }
    hr {
      margin: 30px 0;
      border: none;
      border-top: 1px solid #ddd;
    }
  </style>
</head>
<body>

<h2>Simple PDO CRUD</h2>

<?php
$editUser = null;
if (isset($_GET['edit'])) {
  $users_id = $_GET['edit'];
  
  
  $stmt = $pdo->prepare("
    SELECT users.*, orders.product, orders.amount 
    FROM users 
    LEFT JOIN orders ON users.users_id = orders.users_id
    WHERE users.users_id = ?
  ");
  $stmt->execute([$users_id]);
  $editUser = $stmt->fetch(PDO::FETCH_ASSOC);
}


$nameVal    = !empty($editUser) ? htmlspecialchars($editUser['name'])    : '';
$emailVal   = !empty($editUser) ? htmlspecialchars($editUser['email'])   : '';
$productVal = !empty($editUser) ? htmlspecialchars($editUser['product']) : '';
$amountVal  = !empty($editUser) ? htmlspecialchars($editUser['amount'])  : '';
?>

<h3><?= $editUser ? 'Update User' : 'Add User' ?></h3>

<form method="POST">
  <?php if (!empty($editUser)): ?>
    <input type="hidden" name="users_id" value="<?= $editUser['users_id'] ?>">
  <?php endif; ?>

  <label>Name:</label>
  <input type="text" name="name" value="<?= $nameVal ?>" required>

  <label>Email:</label>
  <input type="email" name="email" value="<?= $emailVal ?>" required>

  <label>Product:</label>
  <input type="text" name="product" value="<?= $productVal ?>" placeholder="Product" required>

  <label>Amount:</label>
  <input type="number" step="0.01" name="amount" value="<?= $amountVal ?>" placeholder="Amount" required>

   <?php if (!empty($editUser)): ?>
    <button type="submit" name="update">Update</button>
    <a href="landing.php">Cancel</a>
  <?php else: ?>                 
    <button type="submit" name="add">Add</button>
  <?php endif; ?>
</form>

<hr>

<h3>User List</h3>

<table>
  <tr>
    <th>users_id</th>
    <th>Name</th>
    <th>Email</th>
    <th>Product</th>   
    <th>Amount</th>    
    <th>Action</th>
  </tr>
  <?php foreach ($users as $user): ?>
  <tr>
    <td><?= htmlspecialchars($user['users_id']) ?></td>
    <td><?= htmlspecialchars($user['name']) ?></td>
    <td><?= htmlspecialchars($user['email']) ?></td>
    <td><?= htmlspecialchars($user['product']) ?></td>  
    <td><?= htmlspecialchars($user['amount']) ?></td>   
    <td>
      <a href="?edit=<?= $user['users_id'] ?>">Edit</a> |
      <a class="delete-link" href="?delete=<?= $user['users_id'] ?>">Delete</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

</body>
</html>