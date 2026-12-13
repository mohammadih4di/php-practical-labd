<?php
// WEEK 07 — MYSQL DATABASE, PDO CONNECTION, REGISTRATION AND SECURE SQL.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
// Configure with environment variables; do not commit real credentials.
$host=getenv('DB_HOST')?:'127.0.0.1'; $db=getenv('DB_NAME')?:'webdev2'; $user=getenv('DB_USER')?:'root'; $pass=getenv('DB_PASS')?:'';
$pdo=null; $dbError=''; $message='';
try{
    $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS students (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY, name VARCHAR(100) NOT NULL, email VARCHAR(255) NOT NULL UNIQUE, phone VARCHAR(30) NULL, department VARCHAR(100) NOT NULL, created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    if($_SERVER['REQUEST_METHOD']==='POST'){
        $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$phone=trim($_POST['phone']??'');$department=trim($_POST['department']??'');
        if($name===''||$department===''||!filter_var($email,FILTER_VALIDATE_EMAIL))$message='Enter a name, valid email and department.';
        else{
            $stmt=$pdo->prepare('INSERT INTO students (name,email,phone,department) VALUES (:name,:email,:phone,:department)');
            try{$stmt->execute(['name'=>$name,'email'=>$email,'phone'=>$phone?:null,'department'=>$department]);$message='Student inserted. New ID: '.$pdo->lastInsertId();}
            catch(PDOException $e){if($e->getCode()==='23000')$message='That email already exists.';else throw $e;}
        }
    }
    $rows=$pdo->query('SELECT id,name,email,department FROM students ORDER BY id DESC LIMIT 20')->fetchAll();
}catch(Throwable $e){$dbError='Database connection or query failed. Check MySQL and the DB_* environment variables.';$rows=[];error_log($e->getMessage());}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 07 — PDO and MySQL</title><style>body{font:16px Arial;max-width:900px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}label{display:block;margin:9px 0}input{padding:7px}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccd5df;padding:8px;text-align:left}.error{color:#b42318}</style></head><body><h1>Week 07 — Database and PDO</h1>
<section><h2>Lab 1–2 — Database preparation and SQL INSERT</h2><p>Create database <code>webdev2</code> with utf8mb4 collation. This file creates the students table if it does not exist. The email column has a UNIQUE constraint.</p><pre>CREATE DATABASE webdev2 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;</pre></section>
<section><h2>Lab 3–6 — PDO, registration and prepared INSERT</h2><?php if($dbError):?><p class="error"><?=h($dbError)?></p><?php else:?><p><?=h($message)?></p><form method="post"><label>Name <input name="name" required maxlength="100"></label><label>Email <input type="email" name="email" required maxlength="255"></label><label>Phone <input name="phone" maxlength="30"></label><label>Department <input name="department" required maxlength="100"></label><button>Insert student</button></form><?php endif;?></section>
<section><h2>Lab 7 — OOP database design</h2><p>In a larger application, move the PDO creation into a Database class and SQL operations into a StudentRepository. Inject PDO through the constructor instead of opening a new connection inside every method.</p></section>
<section><h2>Lab 8 — Security review</h2><p>Unsafe SQL concatenation is vulnerable to SQL injection. Use placeholders and bound parameters. Keep credentials in environment variables, disable raw database errors in public pages, log technical details privately, and grant the database account only the permissions it needs.</p></section>
<section><h2>Current student records (latest 20)</h2><?php if($rows):?><table><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th></tr><?php foreach($rows as $r):?><tr><td><?=$r['id']?></td><td><?=h($r['name'])?></td><td><?=h($r['email'])?></td><td><?=h($r['department'])?></td></tr><?php endforeach;?></table><?php else:?><p>No records available, or database is not connected.</p><?php endif;?></section>
</body></html>
