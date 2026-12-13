<?php
// WEEK 01 — PHP BASICS: environment, variables, arithmetic, conditions and loops.
date_default_timezone_set('Asia/Kabul');
$student = ['name' => 'Mohammad Hadi Mohammadi', 'age' => 20, 'semester' => 1, 'department' => 'Computer Science'];
$a = 25; $b = 7;
$marks = 79;
$role = 'student';
$salary = 500; $bonus = 50; $threshold = 450;
function h($value): string { return htmlspecialchars((string)$value, ENT_QUOTES, 'UTF-8'); }
function gradeLabel(int $marks): string {
    if ($marks >= 90) return 'Excellent';
    if ($marks >= 80) return 'Good';
    if ($marks >= 60) return 'Passed';
    return 'Failed';
}
function roleMessage(string $role): string {
    switch ($role) {
        case 'admin': return 'Welcome, administrator. Full dashboard access.';
        case 'teacher': return 'Welcome, teacher. Manage classes and grades.';
        case 'student': return 'Welcome, student. View your courses.';
        case 'guest': return 'Welcome, guest. Limited access.';
        default: return 'Unknown role.';
    }
}
$finalSalary = $salary + ($salary >= $threshold ? $bonus : 0);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 01 — PHP Basics</title>
<style>body{font:16px Arial;max-width:900px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}h1{color:#126b91}code{background:#eef3f7;padding:2px 5px}</style></head><body>
<h1>Week 01 — PHP Basics</h1>
<section><h2>Lab 1 — Environment setup</h2><p>Run this file from the XAMPP/WAMP document root, for example <code>http://localhost/php-practical-labs/week-01.php</code>.</p><p>PHP is running. Server time: <?= h(date('Y-m-d H:i:s')) ?></p><p>PHP version: <?= h(PHP_VERSION) ?></p></section>
<section><h2>Lab 2 — Student profile</h2>
<p>Name: <?= h($student['name']) ?></p><p>Age: <?= h($student['age']) ?></p><p>Semester: <?= h($student['semester']) ?></p><p>Department: <?= h($student['department']) ?></p>
<p><?= h($student['name'] . ' is ' . $student['age'] . ' years old and studies ' . $student['department'] . '.') ?></p></section>
<section><h2>Lab 3 — Arithmetic</h2><p><?= "$a + $b = " . ($a+$b) ?></p><p><?= "$a - $b = " . ($a-$b) ?></p><p><?= "$a × $b = " . ($a*$b) ?></p><p><?= "$a ÷ $b = " . ($a/$b) ?></p><p><?= "$a % $b = " . ($a%$b) ?></p></section>
<section><h2>Lab 4 — Grade checker</h2><p>Marks: <?= $marks ?> — <?= h(gradeLabel($marks)) ?></p><p>Boundary checks: 49 → <?= h(gradeLabel(49)) ?>; 50 → <?= h(gradeLabel(50)) ?>; 59 → <?= h(gradeLabel(59)) ?>; 60 → <?= h(gradeLabel(60)) ?>; 79 → <?= h(gradeLabel(79)) ?>; 80 → <?= h(gradeLabel(80)) ?>.</p></section>
<section><h2>Lab 5 — Role checker</h2><p><?= h(roleMessage($role)) ?></p><p>Unknown role test: <?= h(roleMessage('visitor')) ?></p></section>
<section><h2>Lab 6 — Simple salary decision</h2><p>Base salary: <?= $salary ?></p><p>Bonus: <?= $salary >= $threshold ? $bonus : 0 ?></p><p>Final salary: <?= $finalSalary ?></p></section>
<section><h2>Lab 7 — Loop preview</h2><p>Numbers 1–10:</p><p><?php for($i=1;$i<=10;$i++) echo $i . ($i<10?', ':''); ?></p></section>
</body></html>
