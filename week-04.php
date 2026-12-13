<?php
// WEEK 04 — OBJECT-ORIENTED PHP: classes, encapsulation, inheritance, abstraction, interfaces, traits and namespaces.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
class Student {
    public function __construct(private int $id, private string $name, private string $email) {}
    public function introduce(): string { return "I am {$this->name}, student #{$this->id}."; }
    public function getEmail(): string { return $this->email; }
}
class Person { public function __construct(protected string $name) {} public function role(): string { return 'Person'; } public function getName(): string { return $this->name; } }
class StudentPerson extends Person { public function role(): string { return 'Student'; } public function course(): string { return 'Web Development'; } }
class Teacher extends Person { public function role(): string { return 'Teacher'; } public function subject(): string { return 'PHP'; } }
class BankAccount {
    private float $balance;
    public function __construct(float $openingBalance=0) { $this->balance=max(0,$openingBalance); }
    public function deposit(float $amount): bool { if($amount<=0)return false; $this->balance+=$amount; return true; }
    public function withdraw(float $amount): bool { if($amount<=0 || $amount>$this->balance)return false; $this->balance-=$amount; return true; }
    public function getBalance(): float { return $this->balance; }
}
abstract class Payment { abstract public function pay(float $amount): string; }
class CashPayment extends Payment { public function pay(float $amount): string { return "Cash payment received: $amount"; } }
class CardPayment extends Payment { public function pay(float $amount): string { return "Card payment processed: $amount"; } }
interface Notifier { public function send(string $message): string; }
class EmailNotifier implements Notifier { public function send(string $message): string { return "Email: $message"; } }
class SmsNotifier implements Notifier { public function send(string $message): string { return "SMS: $message"; } }
function notifyUser(Notifier $notifier,string $message): string { return $notifier->send($message); }
trait Logger { public function log(string $message): string { return '[LOG] '.$message; } }
class InventoryProduct { use Logger; private int $stock; public function __construct(private string $name, int $stock){$this->stock=max(0,$stock);} public function increaseStock(int $n):void{if($n>0)$this->stock+=$n;} public function decreaseStock(int $n):bool{if($n<=0||$n>$this->stock)return false;$this->stock-=$n;return true;} public function getInventoryValue(float $unitPrice):float{return $this->stock*$unitPrice;} public function getStock():int{return $this->stock;} }
$student=new Student(1,'Ahmad','ahmad@example.com'); $account=new BankAccount(100); $account->deposit(50); $withdrawOk=$account->withdraw(30);
$people=[new StudentPerson('Maryam'),new Teacher('Mr. Ali')]; $payments=[new CashPayment(),new CardPayment()];
$product=new InventoryProduct('Keyboard',10); $product->increaseStock(5); $product->decreaseStock(3);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 04 — OOP</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}h1{color:#126b91}</style></head><body><h1>Week 04 — Object-Oriented PHP</h1>
<section><h2>Lab 1 — Student class</h2><p><?=h($student->introduce())?></p><p>Email: <?=h($student->getEmail())?></p><p>Three objects can be created using the same class with different constructor values.</p></section>
<section><h2>Lab 2 — Bank account encapsulation</h2><p>Deposit 50 and withdraw 30 (success: <?= $withdrawOk?'yes':'no' ?>).</p><p>Balance: <?=number_format($account->getBalance(),2)?></p><p>Negative or over-balance withdrawals are rejected.</p></section>
<section><h2>Lab 3 — Inheritance</h2><?php foreach($people as $p):?><p><?=h($p->getName())?> — <?=h($p->role())?></p><?php endforeach;?></section>
<section><h2>Lab 4 — Abstract payment</h2><?php foreach($payments as $payment):?><p><?=h($payment->pay(250))?></p><?php endforeach;?></section>
<section><h2>Lab 5 — Interface and polymorphism</h2><p><?=h(notifyUser(new EmailNotifier(),'Your account was created.'))?></p><p><?=h(notifyUser(new SmsNotifier(),'Your code is 1234.'))?></p></section>
<section><h2>Lab 6 — Product inventory</h2><p><?=h($product->log('Stock updated'))?></p><p>Current stock: <?=$product->getStock()?>; inventory value at 20 per item: <?=$product->getInventoryValue(20)?></p></section>
<section><h2>Lab 7 — Traits and namespaces</h2><p>The Logger trait is reused by InventoryProduct. In a larger project, place related classes in a namespace such as <code>App\Models</code> and import them with <code>use App\Models\Student;</code>.</p></section>
<section><h2>Lab 8 — Form processing</h2><p>For form processing, validate submitted values first, then instantiate a Student only if validation succeeds. This keeps invalid data out of the object model.</p></section>
</body></html>
