<?php
// WEEK 08 — STUDENT CRUD, SEARCH, SINGLE-RECORD READ, PDO REPOSITORY PATTERN.
session_start();
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));
$host=getenv('DB_HOST')?:'127.0.0.1';$db=getenv('DB_NAME')?:'webdev2';$user=getenv('DB_USER')?:'root';$pass=getenv('DB_PASS')?:'';
$pdo=null;$error='';$notice='';
class StudentRepository {
    public function __construct(private PDO $pdo){}
    public function all(string $q=''):array {
        if($q!==''){$s=$this->pdo->prepare('SELECT * FROM students WHERE name LIKE :q OR email LIKE :q ORDER BY id DESC');$s->execute(['q'=>'%'.$q.'%']);return $s->fetchAll();}
        return $this->pdo->query('SELECT * FROM students ORDER BY id DESC')->fetchAll();
    }
    public function find(int $id):?array{$s=$this->pdo->prepare('SELECT * FROM students WHERE id=:id');$s->execute(['id'=>$id]);$r=$s->fetch();return $r?:null;}
    public function create(array $d):void{$s=$this->pdo->prepare('INSERT INTO students(name,email,phone,department) VALUES(:name,:email,:phone,:department)');$s->execute($d);}
    public function update(int $id,array $d):void{$d['id']=$id;$s=$this->pdo->prepare('UPDATE students SET name=:name,email=:email,phone=:phone,department=:department WHERE id=:id');$s->execute($d);}
    public function delete(int $id):void{$s=$this->pdo->prepare('DELETE FROM students WHERE id=:id');$s->execute(['id'=>$id]);}
}
try{
    $pdo=new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4",$user,$pass,[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION,PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]);
    $pdo->exec("CREATE TABLE IF NOT EXISTS students(id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(255) NOT NULL UNIQUE,phone VARCHAR(30),department VARCHAR(100) NOT NULL,created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $repo=new StudentRepository($pdo);
    if($_SERVER['REQUEST_METHOD']==='POST'){
        if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??''))throw new RuntimeException('Invalid CSRF token.');
        $action=$_POST['action']??'';
        if($action==='delete'){$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);if(!$id)throw new InvalidArgumentException('Invalid student ID.');$repo->delete($id);$notice='Student deleted.';}
        if(in_array($action,['create','update'],true)){
            $d=['name'=>trim($_POST['name']??''),'email'=>trim($_POST['email']??''),'phone'=>trim($_POST['phone']??'')?:null,'department'=>trim($_POST['department']??'')];
            if($d['name']===''||$d['department']===''||!filter_var($d['email'],FILTER_VALIDATE_EMAIL))throw new InvalidArgumentException('Provide valid name, email and department.');
            if($action==='create'){$repo->create($d);$notice='Student created.';}else{$id=filter_var($_POST['id']??null,FILTER_VALIDATE_INT);if(!$id)throw new InvalidArgumentException('Invalid student ID.');$repo->update($id,$d);$notice='Student updated.';}
        }
    }
    $editId=filter_input(INPUT_GET,'edit',FILTER_VALIDATE_INT)?:0;$edit=$editId?$repo->find($editId):null;
    $viewId=filter_input(INPUT_GET,'id',FILTER_VALIDATE_INT)?:0;$view=$viewId?$repo->find($viewId):null;
    $q=trim($_GET['q']??'');$students=$repo->all($q);
}catch(Throwable $e){$error=$e instanceof PDOException?'Database operation failed. Check configuration and duplicate emails.':$e->getMessage();error_log($e->getMessage());$students=[];$edit=null;$view=null;$q='';}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 08 — Student CRUD</title><style>body{font:16px Arial;max-width:1000px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}label{display:block;margin:8px 0}input{padding:7px}table{border-collapse:collapse;width:100%}td,th{border:1px solid #ccd5df;padding:8px;text-align:left}.error{color:#b42318}form.inline{display:inline}</style></head><body><h1>Week 08 — CRUD and Repository Pattern</h1>
<?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><?php if($notice):?><p><?=h($notice)?></p><?php endif;?>
<section><h2><?= $edit?'Update student':'Create student' ?></h2><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="<?=$edit?'update':'create'?>"><?php if($edit):?><input type="hidden" name="id" value="<?=$edit['id']?>"><?php endif;?>
<label>Name <input name="name" required maxlength="100" value="<?=h($edit['name']??'')?>"></label><label>Email <input type="email" name="email" required maxlength="255" value="<?=h($edit['email']??'')?>"></label><label>Phone <input name="phone" maxlength="30" value="<?=h($edit['phone']??'')?>"></label><label>Department <input name="department" required maxlength="100" value="<?=h($edit['department']??'')?>"></label><button>Save</button></form></section>
<section><h2>Read one record</h2><?php if($view):?><p>ID <?=$view['id']?> — <?=h($view['name'])?> — <?=h($view['email'])?> — <?=h($view['department'])?></p><?php elseif($viewId):?><p>404: student not found.</p><?php else:?><p>Use a row's View link to select one record.</p><?php endif;?></section>
<section><h2>Search students</h2><form method="get"><input name="q" value="<?=h($q)?>" placeholder="Name or email"><button>Search</button></form><table><tr><th>ID</th><th>Name</th><th>Email</th><th>Department</th><th>Actions</th></tr><?php foreach($students as $s):?><tr><td><?=$s['id']?></td><td><?=h($s['name'])?></td><td><?=h($s['email'])?></td><td><?=h($s['department'])?></td><td><a href="?id=<?=$s['id']?>">View</a> | <a href="?edit=<?=$s['id']?>">Edit</a> | <form class="inline" method="post" onsubmit="return confirm('Delete this student?')"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="delete"><input type="hidden" name="id" value="<?=$s['id']?>"><button>Delete</button></form></td></tr><?php endforeach;?></table><?php if(!$students):?><p>No matching records.</p><?php endif;?></section>
<section><h2>Design notes</h2><p>Use GET for searches and selected-record reads; use POST for create, update and delete. Prepared statements protect values. CSRF tokens protect state-changing forms. The repository owns SQL methods and receives PDO through its constructor.</p></section>
</body></html>
