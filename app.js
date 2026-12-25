const $=s=>document.querySelector(s), $$=s=>document.querySelectorAll(s);
let cart={}; try{cart=JSON.parse(localStorage.getItem('kp_cart'))||{}}catch(e){}
for(const id in cart) if(!ITEMS[id]) delete cart[id];
const money=n=>(Math.round(n*100)/100)+' сом.';
const total=()=>Object.entries(cart).reduce((s,[id,q])=>s+ITEMS[id].p*q,0);
function el(tag,text,fn){const x=document.createElement(tag);x.textContent=text;if(fn)x.onclick=fn;return x}
function render(){
  try{localStorage.setItem('kp_cart',JSON.stringify(cart))}catch(e){}
  $('#count').textContent=Object.values(cart).reduce((a,b)=>a+b,0);
  const box=$('#items'); box.textContent='';
  for(const [id,q] of Object.entries(cart)){
    const row=el('div',''); row.className='row';
    const inf=el('div',''); inf.append(el('strong',ITEMS[id].t),el('small',money(ITEMS[id].p*q)));
    const ctr=el('div','');
    ctr.append(el('button','−',()=>{if(--cart[id]<1)delete cart[id];render()}),el('span',q),el('button','+',()=>{cart[id]++;render()}));
    row.append(inf,ctr); box.append(row);
  }
  if(!Object.keys(cart).length) box.append(el('p','Сабад холӣ аст.'));
  $('#total').textContent=money(total());
}
let timer;
function add(id){cart[id]=(cart[id]||0)+1;render();const t=$('#toast');t.classList.add('show');clearTimeout(timer);timer=setTimeout(()=>t.classList.remove('show'),1500)}
document.addEventListener('click',ev=>{
  const a=ev.target.closest('[data-add]'); if(a) add(a.dataset.add);
  const i=ev.target.closest('[data-info]');
  if(i){const x=ITEMS[i.dataset.info],d=$('#info');d.querySelector('h3').textContent=x.t;d.querySelector('.who').textContent=x.a+' · '+money(x.p);d.querySelector('.text').textContent=x.d;d.querySelector('.btn').onclick=()=>{add(i.dataset.info);d.close()};d.showModal()}
});
$('[data-x]').onclick=()=>$('#info').close();
$('#cartBtn').onclick=()=>$('#cart').classList.add('open');
$('[data-close]').onclick=()=>$('#cart').classList.remove('open');
$('#burger').onclick=()=>$('#nav').classList.toggle('open');
$$('#nav a').forEach(a=>a.onclick=()=>$('#nav').classList.remove('open'));
let filter='';
function apply(){const q=$('#search').value.trim().toLowerCase();let n=0;
  $$('#all .card').forEach(c=>{const ok=c.dataset.q.includes(q)&&(!filter||c.dataset.tags.split(' ').includes(filter));c.hidden=!ok;n+=ok});
  $('#none').hidden=n>0}
$('#search').oninput=apply;
$$('.chips button').forEach(b=>b.onclick=()=>{filter=b.dataset.f;$$('.chips button').forEach(x=>x.classList.toggle('on',x===b));apply()});
$('#order').onclick=()=>{
  const list=Object.entries(cart); if(!list.length) return alert('Сабад холӣ аст.');
  let m='Салом! Мехоҳам фармоиш диҳам:\n\n';
  list.forEach(([id,q],k)=>{const x=ITEMS[id];m+=`${k+1}. ${x.t} × ${q} = ${money(x.p*q)}\n`;if(x.t.startsWith('Набор'))m+=`   (${x.a})\n`});
  m+=`\nҲамагӣ: ${money(total())}\nНом: ${$('#name').value}\nСуроға: ${$('#addr').value}`;
  location.href=`https://wa.me/${WA}?text=${encodeURIComponent(m)}`;
};
render();
