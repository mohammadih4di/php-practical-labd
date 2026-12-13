<?php
// WEEK 06 — SAFE FILE OPERATIONS, LOGS, DIRECTORY BROWSING AND FILE UPLOADS.
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$base=__DIR__.'/storage'; $uploadDir=$base.'/uploads'; $messages=[];
foreach([$base,$uploadDir] as $dir){if(!is_dir($dir)) mkdir($dir,0750,true);}
$textFile=$base.'/notes.txt';
if(!file_exists($textFile)) file_put_contents($textFile,"PHP file handling demo\nSecond line\nThird line\n",LOCK_EX);
$logFile=$base.'/activity.log';
if($_SERVER['REQUEST_METHOD']==='POST' && isset($_POST['activity'])){
    $activity=trim($_POST['activity']);
    if($activity!==''){file_put_contents($logFile,date('c')." | ".str_replace(["\r","\n"],' ',$activity).PHP_EOL,FILE_APPEND|LOCK_EX);$messages[]='Activity appended.';}
}
if(isset($_POST['upload']) && isset($_FILES['file'])){
    $f=$_FILES['file'];
    if($f['error']!==UPLOAD_ERR_OK)$messages[]='Upload failed (error code '.$f['error'].').';
    elseif($f['size']>2*1024*1024)$messages[]='File exceeds 2 MB.';
    else{
        $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        $allowed=['image/jpeg'=>'jpg','image/png'=>'png'];
        if(!isset($allowed[$mime]))$messages[]='Only JPEG and PNG images are accepted.';
        else{$stored=bin2hex(random_bytes(16)).'.'.$allowed[$mime];if(move_uploaded_file($f['tmp_name'],$uploadDir.'/'.$stored))$messages[]='Uploaded as '.$stored;else $messages[]='Could not store uploaded file.';}
    }
}
$readText=file_get_contents($textFile);
$entries=is_file($logFile)?file($logFile,FILE_IGNORE_NEW_LINES):[];
$items=array_values(array_diff(scandir($uploadDir)?:[],['.','..']));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 06 — File Handling</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}pre{white-space:pre-wrap;background:#f2f5f8;padding:10px}.msg{color:#087443}</style></head><body><h1>Week 06 — File Handling</h1><?php foreach($messages as $m):?><p class="msg"><?=h($m)?></p><?php endforeach;?>
<section><h2>Lab 1 — Create and read a text file</h2><p>File: storage/notes.txt</p><pre><?=h($readText)?></pre><p>Use <code>file_exists()</code> before reading and <code>htmlspecialchars()</code> before displaying file content.</p></section>
<section><h2>Lab 2 — Student activity log</h2><form method="post"><label>Student activity <input name="activity" required maxlength="200"></label><button>Append log</button></form><ol><?php foreach($entries as $line):?><li><?=h($line)?></li><?php endforeach;?></ol></section>
<section><h2>Lab 3 — File CRUD</h2><p>Read: <?=h(basename($textFile))?> (above). Append, rename, copy and delete operations must check return values. Example safe copy target: <code>storage/backup-notes.txt</code>.</p><?php if(isset($_GET['demo']) && $_GET['demo']==='copy'):?><p><?=copy($textFile,$base.'/backup-notes.txt')?'Copy succeeded.':'Copy failed.'?></p><?php endif;?><a href="?demo=copy">Run copy demonstration</a></section>
<section><h2>Lab 4 — Directory browser</h2><p>Controlled directory: storage/uploads</p><ul><?php foreach($items as $item):$path=$uploadDir.'/'.$item;?><li><?=h($item)?> — <?=filesize($path)?> bytes — <?=date('Y-m-d H:i',filemtime($path))?></li><?php endforeach;?></ul><p>Never accept a raw filesystem path from a user. Resolve selections against this controlled directory.</p></section>
<section><h2>Lab 5–6 — Basic and validated image upload</h2><form method="post" enctype="multipart/form-data"><input type="hidden" name="upload" value="1"><input type="file" name="file" accept="image/jpeg,image/png" required><button>Upload image</button></form><p>Server checks upload error, 2 MB limit, MIME type using finfo, random filename and move_uploaded_file(). The HTML accept attribute is only a user-interface hint.</p></section>
<section><h2>Lab 7 — Assignment PDF upload</h2><p>For a PDF assignment, add a student ID field, allow only <code>application/pdf</code>, enforce a size limit, generate a random filename, and store metadata (student ID, generated filename and timestamp) in a protected database or log. Do not trust the original filename as a storage path.</p></section>
<section><h2>Lab 8 — File manager safety</h2><p>Deletion should use POST, CSRF protection, an allow-listed filename, and a resolved path whose parent is exactly the controlled directory. Never delete arbitrary paths supplied by the browser.</p></section>
</body></html>
