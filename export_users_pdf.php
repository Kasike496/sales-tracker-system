<?php
require 'db.php';
require 'dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

$options = new Options();
$options->set('defaultFont', 'Arial');
$dompdf = new Dompdf($options);

// Fetch users
$sql = "SELECT id, username, email, role FROM users ORDER BY role, username";
$result = $conn->query($sql);

$html = '<h2>User List - Sales Tracker</h2>
<table border="1" cellspacing="0" cellpadding="8" width="100%">
<tr><th>ID</th><th>Username</th><th>Email</th><th>Role</th></tr>';

while ($row = $result->fetch_assoc()) {
  $html .= '<tr>
    <td>' . $row['id'] . '</td>
    <td>' . ucfirst($row['username']) . '</td>
    <td>' . $row['email'] . '</td>
    <td>' . ucfirst($row['role']) . '</td>
  </tr>';
}

$html .= '</table>';

$dompdf->loadHtml($html);
$dompdf->setPaper('A4', 'portrait');
$dompdf->render();
$dompdf->stream("user_list.pdf", array("Attachment" => false));
exit;
