<?php require 'lib.php';
session_start(['cookie_httponly'=>true,'cookie_samesite'=>'Strict']);
$d=load(); $err='';
$_SESSION['t']??=bin2hex(random_bytes(16));
$post=$_SERVER['REQUEST_METHOD']==='POST';
if($post && !hash_equals($_SESSION['t'],(string)($_POST['t']??''))) exit('Саҳифаро нав кунед. Агар акс калон бошад, хурдтарашро интихоб кунед.');
$a=$_POST['a']??'';
function go($tab){ header('Location: admin.php?ok=1&tab='.$tab); exit; }
if($post && $a==='setup' && !$d['pass']){
  if(strlen($_POST['p'])<8) $err='Парол бояд камаш 8 аломат бошад.';
  else { $d['pass']=password_hash($_POST['p'],PASSWORD_DEFAULT); save($d); session_regenerate_id(true); $_SESSION['in']=1; go('books'); }
}
if($post && $a==='login' && $d['pass']){
  if(password_verify($_POST['p'],$d['pass'])){ session_regenerate_id(true); $_SESSION['in']=1; go('books'); }
  sleep(2); $err='Парол нодуруст.';
}
$in=!empty($_SESSION['in']);
function upload(){
  $f=$_FILES['img']??null;
  if(!$f || $f['error']===UPLOAD_ERR_NO_FILE) return null;
  if($f['error'] || $f['size']>5e6) return false;
  $i=@getimagesize($f['tmp_name']);
  $ext=[IMAGETYPE_JPEG=>'jpg',IMAGETYPE_PNG=>'png',IMAGETYPE_WEBP=>'webp'][$i[2]??0]??null;
  if(!$ext) return false;
  $path='uploads/'.bin2hex(random_bytes(8)).'.'.$ext;
  return move_uploaded_file($f['tmp_name'],__DIR__.'/'.$path)?$path:false;
}
function find($list,$id){ foreach($list as $k=>$x) if($x['id']===$id) return $k; return null; }
if($post && $in){
  $id=(string)($_POST['id']??'');
  $num=fn($k)=>max(0,(float)str_replace(',','.',$_POST[$k]??''));
  $txt=fn($k)=>trim((string)($_POST[$k]??''));
  if($a==='logout'){ session_destroy(); header('Location: admin.php'); exit; }
  if($a==='del' && in_array($_POST['type'],['books','sets','ideas'])){
    $k=find($d[$_POST['type']],$id); if($k!==null) array_splice($d[$_POST['type']],$k,1);
    save($d); go($_POST['type']);
  }
  if($a==='books'||$a==='sets'||$a==='ideas'){
    $k=find($d[$a],$id);
    $x=['id'=>$k!==null?$id:$a[0].bin2hex(random_bytes(5)),'title'=>$txt('title')];
    if($a==='ideas') $x['text']=$txt('text');
    else {
      $x+=['price'=>$num('price'),'old'=>$num('old'),'desc'=>$txt('desc')];
      if($a==='books'){
        $img=upload();
        if($img===false) $err='Акс қабул нашуд: танҳо JPG, PNG, WEBP то 5 МБ.';
        $x+=['author'=>$txt('author'),'tags'=>array_values(array_intersect($_POST['tags']??[],['popular','new','russian'])),'img'=>$img?:($k!==null?$d['books'][$k]['img']:'')];
      } else {
        $x+=['books'=>array_values($_POST['books']??[]),'gifts'=>array_values($_POST['gifts']??[])];
        if(!$x['books']) $err='Барои набор камаш як китоб интихоб кунед.';
      }
    }
    if($x['title']==='') $err='Ном холӣ аст.';
    if(!$err){ if($k!==null) $d[$a][$k]=$x; else array_unshift($d[$a],$x); save($d); go($a); }
  }
  if($a==='settings'){
    foreach(['hero','sub'] as $k) $d['settings'][$k]=$txt($k);
    foreach(['telegram','instagram','tiktok'] as $k) if(preg_match('~^https://~',$txt($k))) $d['settings'][$k]=$txt($k);
    $w=preg_replace('/\D/','',$txt('whatsapp')); if($w) $d['settings']['whatsapp']=$w;
    if($txt('newpass')!==''){ if(strlen($txt('newpass'))<8) $err='Пароли нав кӯтоҳ аст.'; else $d['pass']=password_hash($txt('newpass'),PASSWORD_DEFAULT); }
    if(!$err){ save($d); go('settings'); }
  }
}
$tab=in_array($_GET['tab']??'',['books','sets','ideas','settings'])?$_GET['tab']:'books';
$edit=null;
if($in && isset($_GET['edit'],$d[$tab])){ $k=find($d[$tab],$_GET['edit']); if($k!==null) $edit=$d[$tab][$k]; }
if($err && $post && isset($x)) $edit=$x;
$t='<input type="hidden" name="t" value="'.$_SESSION['t'].'">';
function field($n,$label,$v='',$type='text',$req=false){ return '<label>'.$label.'<input type="'.$type.'" name="'.$n.'" value="'.e($v).'"'.($type==='number'?' step="0.01" min="0"':'').($req?' required':'').'></label>'; }
function area($n,$label,$v=''){ return '<label>'.$label.'<textarea name="'.$n.'" rows="4">'.e($v).'</textarea></label>'; }
?><!doctype html><html lang="tg"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><meta name="robots" content="noindex">
<title>Админ — KitobPrime</title><link rel="stylesheet" href="style.css"><style>
body{background:var(--g)}.box{padding:20px;margin:20px 0;display:grid;gap:12px}.box label{font-weight:600;display:grid;gap:4px}
.picks{display:grid;grid-template-columns:repeat(auto-fill,minmax(100px,1fr));gap:10px;max-height:340px;overflow:auto;padding:4px}
.picks label{border:3px solid #eee;border-radius:10px;padding:4px;cursor:pointer;font-weight:400;font-size:12px;align-content:start;position:relative}
.picks label:has(:checked){border-color:var(--o);background:#fff1e6}.picks .th{aspect-ratio:2/3}.picks .noimg{font-size:11px}.box .picks input,.tags input{width:auto}.picks input{position:absolute;top:8px;left:8px;transform:scale(1.4);accent-color:var(--o)}
.box .tags{display:flex;gap:16px;flex-wrap:wrap}.tags label{display:flex;align-items:center}
.item{display:flex;gap:12px;align-items:center;background:var(--w);border-radius:12px;padding:10px;margin-bottom:8px}.item .th{width:44px;height:62px;flex:none;font-size:6px;overflow:hidden}.item .grow{flex:1;min-width:0}
.item a{color:var(--o);font-weight:700}.item button{border:0;background:var(--k);color:var(--w);border-radius:8px;padding:6px 10px}
.msg{background:var(--k);color:var(--w);border-left:6px solid var(--o);padding:12px;border-radius:8px;margin-top:16px}header form{margin-left:auto}
</style></head><body>
<header><a class="logo" href="index.php">Kitob<span>Prime</span></a><?php if($in): ?><form method="post"><?=$t?><button class="btn" name="a" value="logout">Баромадан</button></form><?php endif ?></header>
<div class="wrap">
<?php if($err) echo '<p class="msg">'.e($err).'</p>'; elseif(isset($_GET['ok'])&&$in) echo '<p class="msg">✓ Нигоҳ дошта шуд</p>';
if(!$in): $setup=!$d['pass']; ?>
<form method="post" class="box" style="max-width:380px;margin:50px auto"><?=$t?><h2><?=$setup?'Пароли нав созед':'Даромадан'?></h2>
<?=field('p','Парол','','password',true)?><button class="btn" name="a" value="<?=$setup?'setup':'login'?>">Даромадан</button></form>
<?php else: ?>
<div class="chips"><?php foreach(['books'=>'📚 Китобҳо','sets'=>'🎁 Наборҳо','ideas'=>'💡 Фикрҳо','settings'=>'⚙️ Танзимот'] as $k=>$n) echo '<a class="btn" style="'.($k===$tab?'':'background:var(--k)').'" href="?tab='.$k.'">'.$n.'</a>'; ?></div>
<?php if($tab==='settings'): $s=$d['settings']; ?>
<form method="post" class="box"><?=$t?><?=field('hero','Сарлавҳаи асосӣ',$s['hero']).field('sub','Матни зери сарлавҳа',$s['sub']).field('whatsapp','Рақами WhatsApp (бо 992)',$s['whatsapp'],'tel').field('instagram','Instagram',$s['instagram'],'url').field('tiktok','TikTok',$s['tiktok'],'url').field('telegram','Telegram',$s['telegram'],'url').field('newpass','Пароли нав (агар иваз кардан хоҳед)','','password')?>
<button class="btn" name="a" value="settings">Нигоҳ доштан</button></form>
<?php else: ?>
<form method="post" enctype="multipart/form-data" class="box" action="?tab=<?=$tab?>"><?=$t?><input type="hidden" name="id" value="<?=e($edit['id']??'')?>">
<h2><?=!empty($edit['id'])&&find($d[$tab],$edit['id'])!==null?'Таҳрир':'Илова кардан'?></h2>
<?php echo field('title',['books'=>'Номи китоб','sets'=>'Номи набор','ideas'=>'Сарлавҳа'][$tab],$edit['title']??'','text',true);
if($tab==='ideas') echo area('text','Матн',$edit['text']??'');
else {
  if($tab==='books') echo field('author','Муаллиф',$edit['author']??'').'<label>Акси китоб (JPG, PNG, WEBP, то 5 МБ)<input type="file" name="img" accept="image/jpeg,image/png,image/webp"></label>';
  echo field('price','Нархи ҳозира (сомонӣ)',$edit['price']??'','number',true).field('old','Нархи пештара (агар бошад)',$edit['old']??'','number').area('desc','Маълумот',$edit['desc']??'');
  if($tab==='books'){ echo '<div class="tags">'; foreach(['popular'=>'Машҳур','new'=>'Нав','russian'=>'Русӣ'] as $k=>$n) echo '<label><input type="checkbox" name="tags[]" value="'.$k.'"'.(in_array($k,$edit['tags']??[])?' checked':'').'> '.$n.'</label>'; echo '</div>'; }
  else foreach(['books'=>'Китобҳои набор — аксашонро пахш кунед','gifts'=>'🎁 Тӯҳфа (ихтиёрӣ)'] as $f=>$n){
    echo '<b>'.$n.'</b><div class="picks">'; foreach($d['books'] as $b) echo '<label><input type="checkbox" name="'.$f.'[]" value="'.e($b['id']).'"'.(in_array($b['id'],$edit[$f]??[])?' checked':'').'><div class="th">'.cover($b).'</div>'.e($b['title']).'</label>'; echo '</div>';
  }
} ?>
<button class="btn" name="a" value="<?=$tab?>">Нашр кардан</button></form>
<?php foreach($d[$tab] as $x): ?><div class="item"><?php if($tab==='books') echo '<div class="th">'.cover($x).'</div>'; ?><div class="grow"><b><?=e($x['title'])?></b><br><?=isset($x['price'])?money($x['price']):''?></div>
<a href="?tab=<?=$tab?>&edit=<?=e($x['id'])?>">Таҳрир</a><form method="post" onsubmit="return confirm('Нест карда шавад?')"><?=$t?><input type="hidden" name="type" value="<?=$tab?>"><input type="hidden" name="id" value="<?=e($x['id'])?>"><button name="a" value="del">Нест</button></form></div>
<?php endforeach; endif; endif ?></div></body></html>
