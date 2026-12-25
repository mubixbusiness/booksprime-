<?php
const DB = __DIR__.'/data/db.php';
const GUARD = "<?php exit; ?>\n";
function e($s){ return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function seed(){
  $b=[]; $demo=[
    ['Атомные привычки','Ҷеймс Клир',75,95,['popular','russian']],
    ['Богатый папа, бедный папа','Роберт Кийосаки',60,80,['popular','russian']],
    ['Алхимик','Пауло Коэльо',45,0,['popular','russian']],
    ['Шоҳзодаи хурдакак','Антуан де Сент-Экзюпери',35,0,['new']],
    ['Ёддоштҳо','Садриддин Айнӣ',55,70,['new']],
    ['Преступление и наказание','Ф. М. Достоевский',65,0,['russian']]];
  foreach($demo as $i=>$d) $b[]=['id'=>'demo'.$i,'title'=>$d[0],'author'=>$d[1],'price'=>$d[2],'old'=>$d[3],'tags'=>$d[4],'img'=>'','desc'=>'Китоби намунавӣ. Онро аз админ-панел иваз ё нест кунед.'];
  return ['pass'=>'','books'=>$b,'sets'=>[],'ideas'=>[],'settings'=>[
    'whatsapp'=>'992119910064','telegram'=>'https://t.me/kitobprime',
    'instagram'=>'https://instagram.com/kitobprime','tiktok'=>'https://www.tiktok.com/@kitobprime',
    'hero'=>'Китоби хуб — беҳтарин тӯҳфа','sub'=>'Китобҳои машҳур, нав ва русӣ. Фармоиш тавассути WhatsApp.']];
}
function load(){
  if(!is_file(DB)) return seed();
  $d=json_decode(substr(file_get_contents(DB),strlen(GUARD)),true);
  if(!is_array($d)) exit('Файли data/db.php вайрон шудааст.');
  return $d;
}
function save($d){
  if(file_put_contents(DB, GUARD.json_encode($d,JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT), LOCK_EX)===false) exit('Ба папкаи data навишта намешавад. Иҷозати онро санҷед.');
}
function cover($x){
  if(!empty($x['img'])) return '<img src="'.e($x['img']).'" alt="'.e($x['title']).'" loading="lazy">';
  return '<div class="noimg"><b>'.e($x['title']).'</b><span>KitobPrime</span></div>';
}
function money($n){ return rtrim(rtrim(number_format((float)$n,2,'.',' '),'0'),'.').' сом.'; }
