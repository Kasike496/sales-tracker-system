<?php
session_start();
require 'db.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
  echo "❌ Access denied.";
  exit;
}

// Filter logic
$search = $_GET['search'] ?? '';
$filter = $_GET['role'] ?? '';

$sql = "SELECT id, username, email, role FROM users WHERE 1=1";

if (!empty($search)) {
  $sql .= " AND username LIKE '%" . $conn->real_escape_string($search) . "%'";
}
if (!empty($filter)) {
  $sql .= " AND role = '" . $conn->real_escape_string($filter) . "'";
}

$sql .= " ORDER BY role, username";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
  <title>User Management</title>
  <style>
    input, select, button { padding: 6px; margin: 5px; }
    table { width: 100%; border-collapse: collapse; font-family: Arial; margin-top: 10px; }
    th, td { padding: 10px; border: 1px solid #ddd; text-align: left; }
    th { background-color: #2563eb; color: white; }
    tr:nth-child(even) { background-color: #f3f4f6; }
    .actions a { margin-right: 10px; color: #1d4ed8; text-decoration: none; }
  </style>
</head>
<body>
  <h3>All Registered Users</h3>
<?php if (isset($_GET['msg']) && $_GET['msg'] === 'deleted'): ?>
  <p style="color: green;">✅ User deleted successfully.</p>
<?php endif; ?>

  <form method="GET">
    <input type="text" name="search" placeholder="Search by username" value="<?= htmlspecialchars($search) ?>">
    <select name="role">
      <option value="">-- Filter by role --</option>
      <option value="admin" <?= $filter === 'admin' ? 'selected' : '' ?>>Admin</option>
      <option value="salesperson" <?= $filter === 'salesperson' ? 'selected' : '' ?>>Salesperson</option>
      <option value="manager" <?= $filter === 'manager' ? 'selected' : '' ?>>Manager</option>
    </select>
    <button type="submit">Filter</button>
    <a href="export_users_pdf.php" target="_blank"><button type="button">Export to PDF</button></a>
  </form>

  <?php if ($result->num_rows > 0): ?>
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Username</th><th>Email</th><th>Role</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><?= $row['id']; ?></td>
            <td><?= ucfirst($row['username']); ?></td>
            <td><?= $row['email']; ?></td>
            <td><?= ucfirst($row['role']); ?></td>
            <td class="actions">
              <a href="edit_user.php?id=<?= $row['id']; ?>">Edit</a>
              <a href="delete_user.php?id=<?= $row['id']; ?>" onclick="return confirm('Are you sure to delete this user?')">Delete</a>
            </td>
          </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
  <?php else: ?>
    <p>No users found.</p>
  <?php endif; ?>

<?php $conn->close(); ?>
</body>
</html>
