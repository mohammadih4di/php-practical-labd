<?php
// WEEK 02 — LOOPS, ARRAYS, FUNCTIONS, SCOPE AND STATIC VARIABLES.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function calculateTotal(float $price, int $quantity): float { return $price * $quantity; }
function calculateDiscount(float $total, float $rate): float { return $total * ($rate / 100); }
function calculatePayable(float $total, float $discount): float { return $total - $discount; }
function getGrade(int $marks): string {
    if ($marks >= 90) return 'A'; if ($marks >= 80) return 'B';
    if ($marks >= 70) return 'C'; if ($marks >= 60) return 'D'; return 'F';
}
function localCounter(): int { $count = 0; return ++$count; }
function staticCounter(): int { static $count = 0; return ++$count; }
$students = ['Ahmad','Maryam','Zahra','Omid','Farid'];
$marksList = [92,84,76,61,48];
$price=120; $quantity=3; $total=calculateTotal($price,$quantity);
$discount=calculateDiscount($total,10); $payable=calculatePayable($total,$discount);
$globalMessage = 'This value is passed into the function as an argument.';
function showMessage(string $message): string { return $message; }
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 02 — PHP Practice</title><style>body{font:16px Arial;max-width:900px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccd5df;padding:8px;text-align:left}h1{color:#126b91}</style></head><body>
<h1>Week 02 — Loops, Arrays and Functions</h1>
<section><h2>Lab 1 — Loop practice</h2>
<p>1–20 using while: <?php $i=1; while($i<=20){echo $i++ . ' ';} ?></p>
<p>20–1 using for: <?php for($i=20;$i>=1;$i--) echo $i . ' '; ?></p>
<p>Even numbers 1–20: <?php for($i=2;$i<=20;$i+=2) echo $i . ' '; ?></p>
<p>Odd numbers 1–20: <?php for($i=1;$i<=20;$i+=2) echo $i . ' '; ?></p>
<p>Sum 1–100: <?php $sum=0; for($i=1;$i<=100;$i++) $sum+=$i; echo $sum; ?></p></section>
<section><h2>Lab 2 — Multiplication table</h2><form method="get">Number: <input type="number" name="number" value="<?= h($_GET['number'] ?? 5) ?>"><button>Show</button></form>
<?php $n=filter_input(INPUT_GET,'number',FILTER_VALIDATE_INT); if($n!==null && $n!==false): ?><table><tr><th>Expression</th><th>Result</th></tr><?php for($i=1;$i<=10;$i++): ?><tr><td><?= $n ?> × <?= $i ?></td><td><?= $n*$i ?></td></tr><?php endfor; ?></table><?php endif; ?></section>
<section><h2>Lab 3 — foreach student list</h2><ol><?php foreach($students as $student): ?><li><?= h($student) ?></li><?php endforeach; ?></ol><p>Total students: <?= count($students) ?></p></section>
<section><h2>Lab 4 — Functions</h2><p>Total: <?= $total ?>; discount (10%): <?= $discount ?>; payable: <?= $payable ?></p></section>
<section><h2>Lab 5 — Grade function</h2><table><tr><th>Student</th><th>Marks</th><th>Grade</th></tr><?php foreach($students as $index=>$name): ?><tr><td><?= h($name) ?></td><td><?= $marksList[$index] ?></td><td><?= getGrade($marksList[$index]) ?></td></tr><?php endforeach; ?></table></section>
<section><h2>Lab 6 — Scope experiment</h2><p>Passing a value as a parameter is explicit and easy to test: <?= h(showMessage($globalMessage)) ?></p><p>A local variable is not available outside its function unless returned or passed.</p></section>
<section><h2>Lab 7 — Static counter</h2><p>Normal local counter calls: <?= localCounter() ?>, <?= localCounter() ?>, <?= localCounter() ?> (restarts each call).</p><p>Static counter calls: <?= staticCounter() ?>, <?= staticCounter() ?>, <?= staticCounter() ?> (retains value between calls).</p></section>
</body></html>
