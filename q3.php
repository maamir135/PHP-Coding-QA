<?php 
$employees = [
   ["name" => "Ali", "dept" => "HR", "salary" => 4000],
   ["name" => "John", "dept" => "IT", "salary" => 5000],
   ["name" => "Hassan", "dept" => "HR", "salary" => 6000],
   ["name" => "Ahmad", "dept" => "IT", "salary" => 7000],
];
$result = [];
foreach ($employees as $emp) {
    $dept = $emp['dept'];
    $salary = $emp['salary'];

    // Initialize department if not exists
    if (!isset($result[$dept])) {
        $result[$dept] = [
            'count' => 0,
            'highest_salary' => 0
        ];
    }

    // Increase count
    $result[$dept]['count']++;

    // Check highest salary
    if ($salary > $result[$dept]['highest_salary']) {
        $result[$dept]['highest_salary'] = $salary;
    }
}

// Output
foreach ($result as $dept => $data) {
    echo $dept . "[\n";
    echo "count " . $data['count'] . "\n";
    echo "highest salary " . $data['highest_salary'] . "\n";
    echo "]\n\n";
}

?>