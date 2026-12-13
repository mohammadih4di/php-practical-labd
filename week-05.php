<?php
// WEEK 05 — DATE/TIME FORMATTING, COUNTDOWNS, APPOINTMENTS, AGE, DEADLINES AND TIME ZONES.
date_default_timezone_set('Asia/Kabul');
function h($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
$now=new DateTimeImmutable('now',new DateTimeZone('Asia/Kabul'));
$event=new DateTimeImmutable('2027-01-01 00:00:00',new DateTimeZone('Asia/Kabul'));
$seconds=max(0,$event->getTimestamp()-$now->getTimestamp()); $days=(int)floor($seconds/86400);
$appointmentInput=$_POST['appointment']??''; $appointment=null; $appointmentError='';
if($_SERVER['REQUEST_METHOD']==='POST' && $appointmentInput!==''){
    try{$appointment=new DateTimeImmutable($appointmentInput,new DateTimeZone('Asia/Kabul'));if($appointment<$now){$appointmentError='Appointment must be in the future.';$appointment=null;}}
    catch(Throwable $e){$appointmentError='Enter a valid date and time.';}
}
$birth=$_POST['birth']??''; $age=null; $ageError='';
if($birth!==''){try{$dob=new DateTimeImmutable($birth);if($dob>$now)throw new Exception();$age=$dob->diff($now);}catch(Throwable $e){$ageError='Enter a valid birth date that is not in the future.';}}
$deadline=new DateTimeImmutable('2027-01-15 23:59:59',new DateTimeZone('Asia/Kabul'));
$utc=new DateTimeImmutable('now',new DateTimeZone('UTC'));
$kabul=$utc->setTimezone(new DateTimeZone('Asia/Kabul')); $tokyo=$utc->setTimezone(new DateTimeZone('Asia/Tokyo'));
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Week 05 — Date and Time</title><style>body{font:16px Arial;max-width:850px;margin:30px auto;padding:0 18px;color:#202938}section{border:1px solid #ccd5df;border-radius:9px;padding:16px;margin:16px 0}.error{color:#b42318}</style></head><body><h1>Week 05 — Date and Time</h1>
<section><h2>Lab 1 — Date formatter</h2><?php foreach(['Y-m-d','d/m/Y','l, F j, Y','D, M j, y','jS F Y'] as $format):?><p><code><?=h($format)?></code>: <?=h($now->format($format))?></p><?php endforeach;?><p>12-hour: <?=$now->format('h:i:s A')?> | 24-hour: <?=$now->format('H:i:s')?></p><p>Timezone: <?=h($now->getTimezone()->getName())?></p></section>
<section><h2>Lab 2 — Event countdown</h2><p>Event: <?=$event->format('l, d F Y H:i')?> (Asia/Kabul)</p><p><?=$seconds===0?'Event passed.':"$days days remaining."?></p></section>
<section><h2>Lab 3 — Appointment form</h2><form method="post"><label>Date and time <input type="datetime-local" name="appointment" required value="<?=h($appointmentInput)?>"></label><button>Validate appointment</button></form><?php if($appointmentError):?><p class="error"><?=h($appointmentError)?></p><?php elseif($appointment):?><p>Appointment: <?=h($appointment->format('l, d F Y — h:i A T'))?></p><?php endif;?></section>
<section><h2>Lab 4 — Age calculator</h2><form method="post"><label>Date of birth <input type="date" name="birth" required value="<?=h($birth)?>"></label><button>Calculate age</button></form><?php if($ageError):?><p class="error"><?=h($ageError)?></p><?php elseif($age):?><p>Age: <?=$age->y?> years, <?=$age->m?> months, <?=$age->d?> days.</p><?php endif;?></section>
<section><h2>Lab 5 — Assignment deadline</h2><p>Deadline: <?=$deadline->format('Y-m-d H:i T')?></p><p>Status: <?=$now<=$deadline?'Open':'Closed'?></p><?php if($now<=$deadline):$diff=$now->diff($deadline);?><p>Remaining: <?=$diff->days?> days, <?=$diff->h?> hours.</p><?php endif;?></section>
<section><h2>Lab 6 — Time zone converter</h2><p>UTC: <?=$utc->format('Y-m-d H:i:s T')?></p><p>Asia/Kabul: <?=$kabul->format('Y-m-d H:i:s T P')?></p><p>Asia/Tokyo: <?=$tokyo->format('Y-m-d H:i:s T P')?></p><p>Use DateTimeZone instead of manually adding offsets because daylight-saving and regional rules can change.</p></section>
<section><h2>Lab 7–8 — Date ranges and activity log</h2><p>Seven dates from today (one-day interval):</p><ol><?php for($i=0;$i<7;$i++):?><li><?=$now->modify("+$i days")->format('l, Y-m-d')?></li><?php endfor;?></ol><p>For an activity log, store timestamps in UTC using <code>gmdate('c')</code> or a UTC DateTime, then convert to the user's timezone when displaying.</p></section>
</body></html>
