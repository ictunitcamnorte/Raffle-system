<?php
include '../config.php';

header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="participants.csv"');

$output = fopen('php://output', 'w');
fputcsv($output, ['First Name', 'Middle Name', 'Last Name', 'Extension Name', 'District', 'School', 'Position', 'DepEd Email', 'Phone Number']);

$stmt = $pdo->query("
    SELECT
        p.first_name,
        p.middle_name,
        p.last_name,
        p.extension_name,
        d.district_name,
        s.school_name,
        p.position,
        p.deped_email,
        p.phone_number
    FROM participants p
    LEFT JOIN schools s ON p.school_id = s.id
    LEFT JOIN districts d ON s.district_id = d.id
    ORDER BY p.created_at ASC
");

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, $row);
}
fclose($output);
?>
