<?php
// WEEK 09 — PHP ERROR TYPES, REPORTING, EXCEPTIONS, PDO ERRORS AND GLOBAL HANDLER.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$logs=__DIR__.'/week09-errors.log';
ini_set('log_errors','1'); ini_set('error_log',$logs);
error_reporting(E_ALL);
// In development only: display_errors=1. In production, display_errors=0 and log_errors=1.
ini_set('display_errors','0');
set_exception_handler(function(Throwable $e){
    error_log(get_class($e).': '.$e->getMessage().' in '.$e->getFile().':'.$e->getLine());
    http_response_code(500);
    echo '<h2>Something went wrong.</h2><p>Please try again later.</p>';
});
class InvalidArgumentExceptionDemo extends InvalidArgumentException {}
class DuplicateEmailException extends RuntimeException {}
function requireNonNegative(int $value): int { if($value<0)throw new InvalidArgumentExceptionDemo('Value cannot be negative.');return $value; }
function safeDivide(int $a,int $b): float { if($b===0)throw new DivisionByZeroError('Division by zero.');return $a/$b; }
function showErrorType(string $type): string {
    return match($type){'syntax'=>'Parse error: invalid PHP syntax; script cannot be parsed.','warning'=>'Warning: a recoverable runtime issue such as including a missing file.','logical'=>'Logical error: code runs but produces an incorrect result.','default'=>'Unknown'};
}
$messages=[];
try{$messages[]='Valid value: '.requireNonNegative(5);$messages[]='Caught negative value: '.requireNonNegative(-2);}
catch(InvalidArgumentExceptionDemo $e){$messages[]='Safe message: '.$e->getMessage();}
try{throw new DuplicateEmailException('Email already registered.');}
catch(DuplicateEmailException $e){$messages[]='Custom exception caught separately: '.$e->getMessage();}
catch(Exception $e){$messages[]='General exception: '.$e->getMessage();}
try{$messages[]='Division: '.safeDivide(10,2);$messages[]='Division: '.safeDivide(10,0);}
catch(Throwable $e){$messages[]='Caught arithmetic error: invalid operation.';error_log($e->getMessage());}
$pdoMessage='';
try{$pdo=new PDO('mysql:host=127.0.0.1;dbname=database_that_does_not_exist','invalid_user','invalid_pass',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);}
catch(PDOException $e){error_log('PDO technical detail: '.$e->getMessage());$pdoMessage='Database unavailable. Please contact the administrator.';}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 09 — Error Handling</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}</style></head><body><h1>Week 09 — Errors and Exceptions</h1>
<section><h2>Lab 1 — PHP error types</h2><ul><?php foreach(['syntax','warning','logical'] as $t):?><li><strong><?=h(ucfirst($t))?>:</strong> <?=h(showErrorType($t))?></li><?php endforeach;?></ul><p>Syntax errors are fixed in source code; warnings are investigated and handled; logical errors require correcting the algorithm.</p></section>
<section><h2>Lab 2 — Error reporting</h2><p><code>E_ALL</code> enables reporting of all error levels. During development, display errors locally. In production, disable display_errors and enable log_errors.</p></section>
<section><h2>Lab 3–4 — Exceptions and custom exception</h2><ul><?php foreach($messages as $m):?><li><?=h($m)?></li><?php endforeach;?></ul></section>
<section><h2>Lab 5 — PDO exception handling</h2><p><?=h($pdoMessage)?></p><p>Technical details are written to the server log, not shown to the visitor.</p></section>
<section><h2>Lab 6 — Global exception handler</h2><p>A registered exception handler logs uncaught exceptions, returns HTTP 500 and shows a generic message. The handler is installed for the remainder of this request.</p></section>
<section><h2>Lab 7 — Contact form validation</h2><p>Validate name, email and message length on the server. Return field-specific messages; do not expose SMTP credentials, server paths or raw mail transport errors. Send email only after all fields are valid.</p></section>
<section><h2>Lab 8 — CRUD hardening</h2><p>Wrap database operations in try/catch, log technical details, return safe messages, handle missing records and duplicate emails, use prepared statements, and remove <code>var_dump()</code> debugging output before deployment.</p></section>
</body></html>
