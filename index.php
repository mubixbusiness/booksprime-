<?php require 'lib.php'; $d=load(); $s=$d['settings'];
$byId=array_column($d['books'],null,'id');
function prices($x){ return '<div class="price"><b>'.money($x['price']).'</b>'.($x['old']>$x['price']?'<s>'.money($x['old']).'</s>':'').'</div>'; }
function card($b){
  $off=$b['old']>$b['price']?'<i class="off">−'.round(100-$b['price']*100/$b['old']).'%</i>':'';
  return '<article class="card" data-q="'.e(mb_strtolower($b['title'].' '.$b['author'])).'" data-tags="'.e(implode(' ',$b['tags'])).'">'
  .'<button class="pic" data-info="'.e($b['id']).'">'.$off.cover($b).'</button>'
  .'<h3>'.e($b['title']).'</h3><p>'.e($b['author']).'</p>'.prices($b)
  .'<button class="btn" data-add="'.e($b['id']).'">Ба сабад</button></article>';
}
function section($id,$name,$books){
  if(!$books) return '';
  return '<section id="'.$id.'"><h2>'.$name.'</h2><div class="grid">'.implode('',array_map('card',$books)).'</div></section>';
}
$tag=fn($t)=>array_values(array_filter($d['books'],fn($b)=>in_array($t,$b['tags'])));
$js=[];
foreach($d['books'] as $b) $js[$b['id']]=['t'=>$b['title'],'a'=>$b['author'],'p'=>(float)$b['price'],'d'=>$b['desc'],'img'=>$b['img']];
foreach($d['sets'] as $x){
  $g=array_values(array_filter(array_map(fn($i)=>$byId[$i]['title']??null,$x['gifts'])));
  $names=array_values(array_filter(array_map(fn($i)=>$byId[$i]['title']??null,$x['books'])));
  $js[$x['id']]=['t'=>'Набор: '.$x['title'],'a'=>implode(', ',$names).($g?' + тӯҳфа: '.implode(', ',$g):''),'p'=>(float)$x['price'],'d'=>$x['desc'],'img'=>''];
}
?><!doctype html><html lang="tg"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>KitobPrime — мағозаи китоб</title><meta name="description" content="<?=e($s['sub'])?>"><link rel="stylesheet" href="style.css"></head><body>
<header><a class="logo" href="#">Kitob<span>Prime</span></a>
<button id="burger" aria-label="Меню">☰</button>
<nav id="nav"><a href="#catalog">Каталог</a><a href="#popular">Машҳур</a><a href="#new">Нав</a><a href="#russian">Китобҳои русӣ</a><a href="#sets">Наборҳо</a><a href="#ideas">Фикрҳо</a><a href="#contact">Тамос</a></nav>
<button id="cartBtn">🛒 <b id="count">0</b></button></header>
<div class="hero"><h1><?=e($s['hero'])?></h1><p><?=e($s['sub'])?></p><a class="btn" href="#catalog">Дидани каталог</a></div>
<main>
<?=section('popular','Китобҳои машҳур',$tag('popular'))?>
<?=section('new','Китобҳои нав',$tag('new'))?>
<?=section('russian','Китобҳои русӣ',$tag('russian'))?>
<section id="sets"><h2>Наборҳо</h2><?php if(!$d['sets']): ?><p class="empty">Наборҳо ба зудӣ илова мешаванд.</p><?php endif ?><div class="sets">
<?php foreach($d['sets'] as $x): ?><article class="set"><div class="stack">
<?php foreach($x['books'] as $i) if(isset($byId[$i])) echo '<div>'.cover($byId[$i]).'</div>'; ?></div>
<h3><?=e($x['title'])?></h3><p><?=nl2br(e($x['desc']))?></p>
<?php $g=array_filter($x['gifts'],fn($i)=>isset($byId[$i])); if($g): ?><div class="gift"><strong>🎁 Тӯҳфа:</strong><?php foreach($g as $i) echo '<span>'.cover($byId[$i]).'<em>'.e($byId[$i]['title']).'</em></span>'; ?></div><?php endif ?>
<?=prices($x)?><button class="btn" data-add="<?=e($x['id'])?>">Ба сабад</button></article><?php endforeach ?>
</div></section>
<section id="catalog"><h2>Каталог</h2><input id="search" type="search" placeholder="Ҷустуҷӯ: номи китоб ё муаллиф">
<div class="chips"><button class="on" data-f="">Ҳама</button><button data-f="popular">Машҳур</button><button data-f="new">Нав</button><button data-f="russian">Русӣ</button></div>
<div class="grid" id="all"><?=implode('',array_map('card',$d['books']))?></div><p class="empty" id="none" hidden>Чизе ёфт нашуд.</p></section>
<section id="ideas"><h2>Фикрҳо</h2><?php if(!$d['ideas']): ?><p class="empty">Ба зудӣ.</p><?php endif ?><div class="ideas">
<?php foreach($d['ideas'] as $x): ?><article><h3><?=e($x['title'])?></h3><p><?=nl2br(e($x['text']))?></p></article><?php endforeach ?></div></section>
<section id="contact"><h2>Тамос бо мо</h2><p>Савол доред? Ба мо нависед.</p><a class="btn" target="_blank" rel="noopener" href="https://wa.me/<?=e($s['whatsapp'])?>">WhatsApp: +<?=e($s['whatsapp'])?></a></section>
</main>
<footer><a class="logo" href="#">Kitob<span>Prime</span></a><div>
<a target="_blank" rel="noopener" href="<?=e($s['instagram'])?>">Instagram</a><a target="_blank" rel="noopener" href="<?=e($s['tiktok'])?>">TikTok</a><a target="_blank" rel="noopener" href="<?=e($s['telegram'])?>">Telegram</a></div><small>© <?=date('Y')?> kitobprime.ru</small></footer>
<aside id="cart" aria-label="Сабад"><div class="head"><h2>Сабад</h2><button data-close>✕</button></div><div id="items"></div>
<div class="total">Ҳамагӣ: <b id="total">0</b></div>
<input id="name" placeholder="Номи шумо" autocomplete="name"><input id="addr" placeholder="Шаҳр / суроға">
<button class="btn" id="order">Заказ кардан (WhatsApp)</button></aside>
<dialog id="info"><button data-x>✕</button><h3></h3><p class="who"></p><p class="text"></p><button class="btn">Ба сабад</button></dialog>
<div id="toast">Ба сабад илова шуд ✓</div>
<script>const ITEMS=<?=json_encode((object)$js,JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)?>,WA=<?=json_encode($s['whatsapp'],JSON_HEX_TAG)?>;</script>
<script src="app.js"></script></body></html>
