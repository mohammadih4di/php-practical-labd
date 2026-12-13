<?php
// WEEK 03 — GET/POST FORMS, FILTERS, SERVER-SIDE VALIDATION AND REDIRECTS.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$errors=[]; $success=''; $name=''; $email=''; $age=''; $semester=''; $skills=[];
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $name=trim($_POST['name'] ?? '');
    $email=trim($_POST['email'] ?? '');
    $age=trim($_POST['age'] ?? '');
    $semester=$_POST['semester'] ?? '';
    $skills=$_POST['skills'] ?? [];
    if ($name==='') $errors['name']='Name is required.';
    elseif (mb_strlen($name)>80) $errors['name']='Name must be 80 characters or fewer.';
    if (!filter_var($email,FILTER_VALIDATE_EMAIL)) $errors['email']='Enter a valid email address.';
    if (filter_var($age,FILTER_VALIDATE_INT)===false || (int)$age<1 || (int)$age>120) $errors['age']='Age must be an integer from 1 to 120.';
    if (!in_array($semester,['1','2','3','4','5','6','7','8'],true)) $errors['semester']='Choose a valid semester.';
    $allowed=['PHP','JavaScript','HTML/CSS','Python'];
    if (!is_array($skills)) $skills=[];
    $skills=array_values(array_intersect($skills,$allowed));
    if (!$errors) $success='Registration data is valid. No database write is performed in this form demo.';
}
$q=trim($_GET['q'] ?? '');
$category=$_GET['category'] ?? 'books'; $sort=$_GET['sort'] ?? 'price';
$allowedCategories=['books','electronics','clothing']; if(!in_array($category,$allowedCategories,true)) $category='books';
if(!in_array($sort,['price','name'],true)) $sort='price';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 03 — Forms</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}label{display:block;margin:10px 0}input,select{padding:7px}.error{color:#b42318}.ok{color:#087443}</style></head><body><h1>Week 03 — Forms and Validation</h1>
<section><h2>Lab 1 — Simple registration (POST)</h2><form method="post">
<label>Full name <input name="name" required maxlength="80" value="<?= h($name) ?>"></label><?php if(isset($errors['name'])):?><p class="error"><?=h($errors['name'])?></p><?php endif;?>
<label>Email <input type="email" name="email" required value="<?=h($email)?>"></label><?php if(isset($errors['email'])):?><p class="error"><?=h($errors['email'])?></p><?php endif;?>
<label>Age <input type="number" name="age" min="1" max="120" required value="<?=h($age)?>"></label><?php if(isset($errors['age'])):?><p class="error"><?=h($errors['age'])?></p><?php endif;?>
<label>Semester <select name="semester" required><option value="">Select</option><?php for($i=1;$i<=8;$i++):?><option value="<?=$i?>" <?=$semester==(string)$i?'selected':''?>><?=$i?></option><?php endfor;?></select></label><?php if(isset($errors['semester'])):?><p class="error"><?=h($errors['semester'])?></p><?php endif;?>
<p>Skills:</p><?php foreach(['PHP','JavaScript','HTML/CSS','Python'] as $skill):?><label><input type="checkbox" name="skills[]" value="<?=h($skill)?>" <?=in_array($skill,$skills,true)?'checked':''?>> <?=h($skill)?></label><?php endforeach;?>
<button type="submit">Register</button></form>
<?php if($errors):?><ul class="error"><?php foreach($errors as $e):?><li><?=h($e)?></li><?php endforeach;?></ul><?php endif;?>
<?php if($success):?><p class="ok"><?=h($success)?></p><p><?=h($name)?> — <?=h($email)?> — <?=h($age)?> — semester <?=h($semester)?></p><p>Skills: <?=h(implode(', ',$skills))?></p><?php endif;?></section>
<section><h2>Lab 2 — GET search form</h2><form method="get"><input name="q" value="<?=h($q)?>" placeholder="Search term"><button>Search</button></form><?php if($q!==''):?><p>You searched for: <strong><?=h($q)?></strong></p><?php endif;?></section>
<section><h2>Lab 3 — GET filters</h2><form method="get"><input type="hidden" name="q" value="<?=h($q)?>"><label>Category <select name="category"><?php foreach($allowedCategories as $c):?><option <?=$category===$c?'selected':''?>><?=h($c)?></option><?php endforeach;?></select></label><label>Sort <select name="sort"><option value="price" <?=$sort==='price'?'selected':''?>>Price</option><option value="name" <?=$sort==='name'?'selected':''?>>Name</option></select></label><button>Apply filters</button></form><p>Selected category: <?=h($category)?>; sort: <?=h($sort)?></p></section>
<section><h2>Lab 4–7 — Validation and processing notes</h2><p>Validation occurs on the server even when HTML required/type/min/max attributes are present. Field-specific errors are shown beside fields. A password field should never be repopulated after a failed submission.</p><p>For production redirects, validate and save first, then use <code>header('Location: success.php'); exit;</code> before any output. Use Post/Redirect/Get to avoid duplicate form submissions on refresh.</p><p>Checkbox arrays must be checked with <code>is_array()</code> and intersected with an allow-list.</p></section>
</body></html>
