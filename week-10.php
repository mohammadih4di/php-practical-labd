<?php
// WEEK 10 — SESSIONS, COOKIES, LOGIN, DASHBOARD, LOGOUT, ROLES AND CSRF.
session_start();
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
if(empty($_SESSION['csrf']))$_SESSION['csrf']=bin2hex(random_bytes(32));
$notice='';$error='';
// Demonstration user. In a real application, retrieve a user from the database.
$demoUser=['id'=>1,'name'=>'Demo Student','email'=>'student@example.com','password_hash'=>password_hash('DemoPass123!',PASSWORD_DEFAULT),'role'=>'student'];
if(isset($_GET['action'])&&$_GET['action']==='set-language'){
    setcookie('language','en',['expires'=>time()+86400*30,'path'=>'/','secure'=>!empty($_SERVER['HTTPS']),'httponly'=>true,'samesite'=>'Lax']);
    $_COOKIE['language']='en';$notice='Language cookie set to English.';
}
if($_SERVER['REQUEST_METHOD']==='POST'){
    $action=$_POST['action']??'';
    if(!hash_equals($_SESSION['csrf'],$_POST['csrf']??''))$error='Invalid security token.';
    elseif($action==='login'){
        $email=trim($_POST['email']??'');$password=$_POST['password']??'';
        if($email===$demoUser['email']&&password_verify($password,$demoUser['password_hash'])){
            session_regenerate_id(true);
            $_SESSION['user']=['id'=>$demoUser['id'],'name'=>$demoUser['name'],'role'=>$demoUser['role']];
            $_SESSION['last_activity']=time();$notice='Login successful.';
        }else{$error='Invalid email or password.';}
    }elseif($action==='logout'){
        $_SESSION=[];if(ini_get('session.use_cookies')){$p=session_get_cookie_params();setcookie(session_name(),'',['expires'=>time()-42000,'path'=>$p['path'],'domain'=>$p['domain'],'secure'=>$p['secure'],'httponly'=>$p['httponly'],'samesite'=>'Lax']);}
        session_destroy();$notice='You have been logged out.';
    }elseif($action==='admin'){
        if(($_SESSION['user']['role']??'')!=='admin'){$error='403 Forbidden: administrator role required.';}else{$notice='Admin-only action allowed.';}
    }
}
$timeout=300;
if(isset($_SESSION['user']) && isset($_SESSION['last_activity']) && time()-$_SESSION['last_activity']>$timeout){
    $_SESSION=[];session_destroy();session_start();$error='Session expired due to inactivity. Please log in again.';
}
if(isset($_SESSION['user']))$_SESSION['last_activity']=time();
$loggedIn=isset($_SESSION['user']);
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 10 — Sessions and Authentication</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}label{display:block;margin:9px 0}.error{color:#b42318}.ok{color:#087443}</style></head><body><h1>Week 10 — Sessions, Cookies and Authorization</h1>
<?php if($error):?><p class="error"><?=h($error)?></p><?php endif;?><?php if($notice):?><p class="ok"><?=h($notice)?></p><?php endif;?>
<section><h2>Lab 1–2 — Basic session and shared values</h2><p>Session is <?=session_status()===PHP_SESSION_ACTIVE?'active':'inactive'?>. Values stored in <code>$_SESSION</code> are available on subsequent requests for the same session.</p><p>After login, the session stores user ID, name and role.</p></section>
<section><h2>Lab 3 — Language cookie</h2><p>Current language cookie: <?=h($_COOKIE['language']??'(not set)')?></p><p><a href="?action=set-language">Set language cookie</a></p><p>Cookie flags: HttpOnly prevents JavaScript access; Secure requires HTTPS; SameSite=Lax helps limit cross-site cookie sending. Choose SameSite according to application requirements.</p><p>Delete with the same path/domain and an expiry in the past.</p></section>
<section><h2>Lab 4–5 — Registration/login and session ID</h2><p>Demo login: <strong>student@example.com</strong> / <strong>DemoPass123!</strong></p><?php if(!$loggedIn):?><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="login"><label>Email <input type="email" name="email" required></label><label>Password <input type="password" name="password" required></label><button>Login</button></form><?php else:?><p>Authenticated as <?=h($_SESSION['user']['name'])?>. Session ID is regenerated after successful login.</p><?php endif;?></section>
<section><h2>Lab 6 — Protected dashboard</h2><?php if($loggedIn):?><p>Welcome, <?=h($_SESSION['user']['name'])?>. You are authenticated.</p><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="logout"><button>Logout</button></form><?php else:?><p>Please log in to access the protected dashboard.</p><?php endif;?></section>
<section><h2>Lab 7 — Logout and timeout</h2><p>Inactivity timeout for this demonstration: <?=$timeout?> seconds. Logout clears session data and expires the session cookie. Production apps should enforce timeout on every protected request.</p></section>
<section><h2>Lab 8 — Authorization and CSRF</h2><p>Current role: <?=h($_SESSION['user']['role']??'guest')?>. Admin-only action returns 403 for non-admin users.</p><form method="post"><input type="hidden" name="csrf" value="<?=h($_SESSION['csrf'])?>"><input type="hidden" name="action" value="admin"><button>Try admin-only action</button></form><p>CSRF tokens must be random, stored in the session, included in state-changing forms, and verified server-side. Authentication asks who the user is; authorization checks what that user may do.</p></section>
</body></html>
