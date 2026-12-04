document.addEventListener('DOMContentLoaded', () => {
  const toggle = document.querySelector('[data-nav-toggle]');
  const nav = document.querySelector('[data-nav]');
  if (toggle && nav) {
    toggle.addEventListener('click', () => {
      const open = nav.classList.toggle('is-open');
      toggle.setAttribute('aria-expanded', String(open));
    });
  }

  if (!window.IntersectionObserver || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return;
  document.documentElement.classList.add("motion-ready");
  const observer = new IntersectionObserver((entries) => {
    for (const entry of entries) {
      if (entry.isIntersecting) entry.target.classList.add('is-visible');
    }
  }, {threshold: 0.12});

  document.querySelectorAll('.reveal').forEach((el) => observer.observe(el));
});
document.addEventListener('DOMContentLoaded',()=>{
  document.querySelectorAll('[data-confirm]').forEach(b=>b.addEventListener('click',e=>{if(!window.confirm(b.dataset.confirm))e.preventDefault();}));
  const file=document.querySelector('[data-poster-preview]'), preview=document.getElementById('poster-preview');
  if(file&&preview){let url;file.addEventListener('change',()=>{if(url)URL.revokeObjectURL(url);if(file.files[0]){url=URL.createObjectURL(file.files[0]);preview.src=url;}});}
});
document.addEventListener('DOMContentLoaded',()=>{
  const track=document.querySelector('[data-carousel]');
  if(track){const move=dir=>track.scrollBy({left:dir*((track.firstElementChild?.getBoundingClientRect().width||250)+16),behavior:matchMedia('(prefers-reduced-motion: reduce)').matches?'instant':'smooth'});document.querySelector('[data-carousel-prev]')?.addEventListener('click',()=>move(-1));document.querySelector('[data-carousel-next]')?.addEventListener('click',()=>move(1));}
  const form=document.querySelector('[data-ticket-select]');
  if(form){const fields=[...form.querySelectorAll('[data-ticket-price]')],total=form.querySelector('[data-ticket-total]');const money=new Intl.NumberFormat('id-ID',{style:'currency',currency:'IDR',maximumFractionDigits:0});const update=()=>{let sum=0,count=0;for(const el of fields){const n=el.disabled?0:Math.max(0,Number(el.value)||0);sum+=n*Number(el.dataset.ticketPrice);count+=n;}total.textContent=money.format(sum);return count;};form.addEventListener('input',update);form.addEventListener('submit',e=>{if(!update()){e.preventDefault();alert('Pilih minimal satu tiket yang tersedia.');}});update();}
});
