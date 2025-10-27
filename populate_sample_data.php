<?php
require_once 'config.php';

try {
    // Insert Camarines Norte districts (municipalities)
    $districts = [
        'Basud',
        'Capalonga',
        'Daet',
        'Jose Panganiban',
        'Labo',
        'Mercedes',
        'Paracale',
        'San Lorenzo Ruiz',
        'San Vicente',
        'Santa Elena',
        'Talisay',
        'Vinzons'
    ];

    $stmt = $pdo->prepare("INSERT INTO districts (district_name) VALUES (?)");
    foreach ($districts as $district) {
        $stmt->execute([$district]);
        echo "Inserted district: $district<br>";
    }

    // Get district IDs
    $districtIds = $pdo->query("SELECT id, district_name FROM districts")->fetchAll(PDO::FETCH_ASSOC);

    // Insert sample schools for each district
    $schools = [
        1 => ['Basud Central School', 'Basud Elementary School', 'Basud High School'],
        2 => ['Capalonga Elementary School', 'Capalonga High School'],
        3 => ['Daet Central School', 'Daet National High School', 'Daet East Central School'],
        4 => ['Jose Panganiban Elementary School', 'Jose Panganiban High School'],
        5 => ['Labo Central School', 'Labo National High School', 'Labo Elementary School'],
        6 => ['Mercedes Elementary School', 'Mercedes High School'],
        7 => ['Paracale Central School', 'Paracale National High School'],
        8 => ['San Lorenzo Ruiz Elementary School', 'San Lorenzo Ruiz High School'],
        9 => ['San Vicente Elementary School', 'San Vicente High School'],
        10 => ['Santa Elena Elementary School', 'Santa Elena High School'],
        11 => ['Talisay Central School', 'Talisay National High School'],
        12 => ['Vinzons Elementary School', 'Vinzons High School']
    ];

    $stmt = $pdo->prepare("INSERT INTO schools (school_name, district_id) VALUES (?, ?)");
    foreach ($districtIds as $district) {
        $districtId = $district['id'];
        if (isset($schools[$districtId])) {
            foreach ($schools[$districtId] as $school) {
                $stmt->execute([$school, $districtId]);
                echo "Inserted school: $school in {$district['district_name']}<br>";
            }
        }
    }

    echo "<br><strong>Sample data populated successfully!</strong><br>";
    echo "You can now test the dependent dropdowns in the registration form.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>