<?php require __DIR__ . '/inc/bootstrap.php'; ?>
<!DOCTYPE html>
<html lang="sk"><head><meta charset="utf-8">
<title>3D model hotela – Hotel Hrádok, Bystrička</title>
<meta name="description" content="Otáčateľný 3D model Hotela Hrádok a jeho areálu v Bystričke: hlavná budova, terasa, ohnisko, parkovisko aj okolie. Prezrite si hotel zo všetkých strán, cez deň aj večer, v lete aj v zime.">
<link rel="canonical" href="<?= SITE_URL ?>/3d-model">
<meta name="robots" content="index, follow, max-image-preview:large">
<meta name="keywords" content="<?= e(seo_keywords('/3d-model', '')) ?>">
<?php $_og = seo_og_image(['path' => '/3d-model', 'title' => '3D model hotela – Hotel Hrádok, Bystrička']); ?>
<meta property="og:locale" content="sk_SK"><meta property="og:type" content="website"><meta property="og:site_name" content="Hotel Hrádok">
<meta property="og:title" content="3D model hotela – Hotel Hrádok, Bystrička"><meta property="og:url" content="<?= SITE_URL ?>/3d-model">
<meta property="og:description" content="Otáčateľný 3D model Hotela Hrádok a jeho areálu v Bystričke. Prezrite si hotel zo všetkých strán, cez deň aj večer.">
<meta property="og:image" content="<?= e($_og['url']) ?>"><meta property="og:image:width" content="1200"><meta property="og:image:height" content="630"><meta property="og:image:alt" content="<?= e($_og['alt']) ?>">
<meta name="twitter:card" content="summary_large_image"><meta name="twitter:image" content="<?= e($_og['url']) ?>">
<?= seo_icons() ?>
<script type="application/ld+json"><?= json_encode(['@context' => 'https://schema.org', '@graph' => [
  ['@type' => 'WebPage', '@id' => SITE_URL . '/3d-model#webpage', 'url' => SITE_URL . '/3d-model', 'name' => '3D model hotela – Hotel Hrádok', 'inLanguage' => 'sk-SK', 'isPartOf' => ['@type' => 'WebSite', 'url' => SITE_URL . '/', 'name' => 'Hotel Hrádok'], 'about' => ['@type' => 'Hotel', 'name' => 'Hotel Hrádok', 'url' => SITE_URL . '/']],
  ['@type' => 'BreadcrumbList', 'itemListElement' => [['@type' => 'ListItem', 'position' => 1, 'name' => 'Domov', 'item' => SITE_URL . '/'], ['@type' => 'ListItem', 'position' => 2, 'name' => '3D model hotela', 'item' => SITE_URL . '/3d-model']]]]], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?></script>
<meta name="theme-color" content="#09382b">
<meta name="viewport" content="width=device-width,initial-scale=1">
<style>
:root{--ink:#0b2a21;--g:#0f6048;--gd:#09382b;--y:#ffc83d;--glass:rgba(255,255,255,.78);--line:rgba(255,255,255,.55)}
*{box-sizing:border-box;min-width:0}
html,body{height:100%}
body{margin:0;background:#b9d2e6;color:var(--ink);font:600 15px/1.2 "Plus Jakarta Sans",system-ui,sans-serif;overflow:hidden;-webkit-tap-highlight-color:transparent}
canvas{position:fixed;inset:0;width:100%;height:100%;display:block;touch-action:none;outline:none;cursor:grab}
canvas:active{cursor:grabbing}
.glass{background:var(--glass);-webkit-backdrop-filter:blur(14px) saturate(1.4);backdrop-filter:blur(14px) saturate(1.4);border:1px solid var(--line);box-shadow:0 10px 30px -8px rgba(5,40,30,.35)}
.back{position:fixed;left:16px;top:16px;display:flex;align-items:center;gap:8px;height:44px;padding:0 18px 0 12px;border-radius:99px;color:var(--gd);text-decoration:none;font-weight:700;transition:transform .2s,background .2s}
.back svg{width:20px;height:20px}
.back:hover{background:#fff;transform:translateX(-2px)}
.tools{position:fixed;right:16px;top:16px;display:flex;flex-direction:column;gap:6px;padding:6px;border-radius:22px}
.tools button{display:flex;align-items:center;gap:10px;height:44px;padding:0 16px 0 12px;border-radius:16px;justify-content:flex-start}
.tools svg{width:20px;height:20px;flex:none;fill:none;stroke:currentColor;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.dock{position:fixed;left:0;right:0;bottom:calc(16px + env(safe-area-inset-bottom));display:flex;justify-content:center;padding:0 16px;pointer-events:none}
.chips{pointer-events:auto;display:flex;gap:4px;padding:6px;border-radius:99px;max-width:100%;overflow-x:auto;scrollbar-width:none;scroll-snap-type:x proximity}
.chips::-webkit-scrollbar{display:none}
.chips{-webkit-overflow-scrolling:touch;overscroll-behavior-x:contain;touch-action:pan-x}
.chips.fade-r{-webkit-mask-image:linear-gradient(90deg,#000 calc(100% - 34px),transparent);mask-image:linear-gradient(90deg,#000 calc(100% - 34px),transparent)}
.chips.fade-l{-webkit-mask-image:linear-gradient(90deg,transparent,#000 34px);mask-image:linear-gradient(90deg,transparent,#000 34px)}
.chips.fade-l.fade-r{-webkit-mask-image:linear-gradient(90deg,transparent,#000 34px,#000 calc(100% - 34px),transparent);mask-image:linear-gradient(90deg,transparent,#000 34px,#000 calc(100% - 34px),transparent)}
.chips button{flex:none;height:42px;padding:0 16px;border-radius:99px;scroll-snap-align:center;white-space:nowrap}
button{border:0;background:transparent;color:var(--ink);font:inherit;cursor:pointer;transition:background .18s,color .18s,transform .18s,box-shadow .18s}
button:hover{background:rgba(15,96,72,.12)}
button:active{transform:scale(.96)}
button[aria-pressed=true]{background:var(--gd);color:#fff;box-shadow:0 6px 16px -6px rgba(9,56,43,.7)}
.tools button[aria-pressed=true]{background:var(--y);color:var(--gd);box-shadow:0 6px 16px -6px rgba(180,120,0,.7)}
button:focus-visible,.back:focus-visible{outline:3px solid var(--y);outline-offset:2px}
#msg{position:fixed;inset:0;display:grid;place-content:center;justify-items:center;gap:16px;text-align:center;padding:24px;background:linear-gradient(160deg,#0f6048,#09382b);color:#fff;font-size:17px;z-index:9;transition:opacity .5s}
#msg i{width:42px;height:42px;border-radius:50%;border:4px solid rgba(255,255,255,.25);border-top-color:var(--y);animation:sp .9s linear infinite}
@keyframes sp{to{transform:rotate(360deg)}}
.hint{position:fixed;left:50%;bottom:78px;transform:translateX(-50%);padding:8px 16px;border-radius:99px;font-size:13px;color:var(--gd);pointer-events:none;transition:opacity .6s;white-space:nowrap}
@media(max-width:700px){
 .back{left:10px;top:10px;height:40px;padding:0 14px 0 10px;font-size:14px}
 .tools{right:10px;top:10px;padding:5px;border-radius:20px}
 .tools button{width:42px;height:42px;padding:0;justify-content:center}
 .tools button span{display:none}
 .dock{bottom:calc(10px + env(safe-area-inset-bottom));padding:0 10px}.hint{bottom:68px}
}
@media(prefers-reduced-motion:reduce){*{transition:none!important}}
</style>
<link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Alegreya:ital,wght@0,700;1,700&family=Plus+Jakarta+Sans:wght@600;700&display=swap">
<link rel="modulepreload" href="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js">
<script type="importmap">{"imports":{"three":"https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.module.js","three/addons/":"https://cdn.jsdelivr.net/npm/three@0.160.0/examples/jsm/"}}</script>
</head><body>
<h1 style="position:absolute;width:1px;height:1px;overflow:hidden;clip:rect(0 0 0 0);white-space:nowrap">3D model Hotela Hrádok v Bystričke</h1>
<noscript><div style="position:fixed;inset:0;z-index:20;background:#09382b;color:#fff;padding:32px;font:17px/1.6 system-ui,sans-serif"><p>Interaktívny 3D model hotela vyžaduje zapnutý JavaScript. Fotografie hotela nájdete vo <a href="/galeria" style="color:#ffc83d">fotogalérii</a>, základné informácie na <a href="/" style="color:#ffc83d">úvodnej stránke</a>.</p></div></noscript>
<div id="msg"><i></i><div>Načítavam 3D model hotela…</div></div>
<a class="back glass" href="/" aria-label="Späť na web Hotela Hrádok"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M15 5l-7 7 7 7"/></svg>Hotel Hrádok</a>
<div class="tools glass" role="group" aria-label="Zobrazenie">
<button id="spin" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 12a9 9 0 1 1-3-6.7M21 4v5h-5"/></svg><span>Otáčať</span></button>
<button id="pan" aria-pressed="false" title="Ťahaním posúvať scénu"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M2 12h20M12 2l-3 3M12 2l3 3M12 22l-3-3M12 22l3-3M2 12l3-3M2 12l3 3M22 12l-3-3M22 12l-3 3"/></svg><span>Posúvať</span></button>
<button id="night" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M21 13A9 9 0 1 1 11 3a7 7 0 0 0 10 10z"/></svg><span>Večer</span></button>
<button id="snow" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 2v20M4.9 7l14.2 10M4.9 17L19.1 7"/></svg><span>Zima</span></button>
<button id="tent" aria-pressed="false"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 20L12 4l9 16zM12 4v16M9 20l3-6 3 6"/></svg><span>Stan</span></button>
</div>
<div class="hint glass" id="hint">Ťahaním otáčate · pohyb: pravé tlačidlo myši alebo klávesy WASD · koliesko približuje</div>
<nav class="dock" aria-label="Pohľady"><div id="views" class="chips glass" role="group" aria-label="Pohľady"></div></nav>
<script type="module">
import * as T from 'three';
import {OrbitControls} from 'three/addons/controls/OrbitControls.js';
import {mergeGeometries} from 'three/addons/utils/BufferGeometryUtils.js';
await new Promise(r=>requestAnimationFrame(()=>setTimeout(r,30)));
const $=i=>document.getElementById(i), V=(x,y,z)=>new T.Vector3(x,y,z);
let seed=7; const R=()=>(seed=(seed*16807)%2147483647)/2147483647, rr=(a,b)=>a+(b-a)*R();
const ss=(a,b,x)=>{const t=Math.min(1,Math.max(0,(x-a)/(b-a)));return t*t*(3-2*t)}, mix=(a,b,t)=>a+(b-a)*t;

/* ---------- terén ---------- */
const road=x=>41+(x<79?0:7*Math.sin((x-79)*.04))-(x<95?0:x<375?.0011*(x-95)**2:86.2+.616*(x-375)), onRoad=(x,z,w=5.5)=>(x>76&&x<=146&&Math.abs(z-road(x))<w)||swD(x,z)<w*1.15;
/* serpentíny nad bránou: os cesty v rovine (x,z) – ramená idú pozdĺž vrstevníc, otočky sú polkruhy */
const SW=(()=>{const X=[],Z=[],ST=1.2,r=20;let x=146,z=road(146),h=Math.atan2(road(146.5)-road(145.5),1);
  const fwd=l=>{for(let d=0;d<l;d+=ST){X.push(x);Z.push(z);x+=Math.cos(h)*ST;z+=Math.sin(h)*ST}};
  const turn=(a,R=r)=>{const sg=Math.sign(a),cx=x-sg*R*Math.sin(h),cz=z+sg*R*Math.cos(h),p0=Math.atan2(z-cz,x-cx),n=Math.ceil(Math.abs(a)*R/ST);for(let i=0;i<n;i++){const t=a*i/n;X.push(cx+R*Math.cos(p0+t));Z.push(cz+R*Math.sin(p0+t))}
    x=cx+R*Math.cos(p0+a);z=cz+R*Math.sin(p0+a);h+=a};
  fwd(6);turn(-h,40);fwd(266-x);turn(-Math.PI);fwd(x-176);turn(Math.PI);fwd(266-x);turn(-.65,34);fwd(46);X.push(x);Z.push(z);
  let x0=1e9,x1=-1e9,z0=1e9,z1=-1e9;for(let i=0;i<X.length;i++){x0=Math.min(x0,X[i]);x1=Math.max(x1,X[i]);z0=Math.min(z0,Z[i]);z1=Math.max(z1,Z[i])}
  const mk=(C,st)=>{const grid=new Map();for(let i=0;i<X.length;i+=st){const k=Math.floor(X[i]/C)*100003+Math.floor(Z[i]/C);(grid.get(k)||grid.set(k,[]).get(k)).push(i)}return grid};
  return{X,Z,x0,x1,z0,z1,C:10,grid:mk(10,1),key:(a,b)=>a*100003+b,G2:mk(24,3),RY:null}})();
const swD=(x,z)=>{if(x<SW.x0-13||x>SW.x1+13||z<SW.z0-13||z>SW.z1+13)return 1e9;const{C,grid,key,X,Z}=SW,a=Math.floor(x/C),b=Math.floor(z/C);let m=1e18;for(let i=-1;i<=1;i++)for(let j=-1;j<=1;j++){const l=grid.get(key(a+i,b+j));if(l)for(const k of l){const d=(X[k]-x)**2+(Z[k]-z)**2;if(d<m)m=d}}return Math.sqrt(m)};
const AX=.857,AZ=-.515,axS=(x,z)=>x*AX+z*AZ,axL=(x,z)=>-x*AZ+z*AX; // smer k mestu
const lerpPts=(p,x)=>{if(x<=p[0][0])return p[0][1];for(let i=1;i<p.length;i++)if(x<=p[i][0])return mix(p[i-1][1],p[i][1],(x-p[i-1][0])/(p[i][0]-p[i-1][0]));return p.at(-1)[1]};
const LV=[[-11.5,0],[11,-1.2],[14,-1.4],[24,-2.7],[35,-4.2]], MV=[[-34,-.1],[-14,-.3],[0,-1.9],[12,-2.7],[26,-3.2],[36,-3.4]];
// schodisko od vchodu k parkovisku: A = hore, B = dole
const SA=[12.3,-1.15,8.95],SB=[35.2,-4.15,14.7],SN=24,SL=Math.hypot(SB[0]-SA[0],SB[2]-SA[2]),SX=(SB[0]-SA[0])/SL,SZ=(SB[2]-SA[2])/SL;
const stair=(x,z)=>{const a=x-SA[0],b=z-SA[2];return[(a*SX+b*SZ)/SL,-a*SZ+b*SX]}; // [t, d]; d>0 = smerom k lúke
function H(x,z){
  let h=mix(lerpPts(LV,x),lerpPts(MV,x)-.75*ss(26,35,x)*(1-ss(17,23,z)),ss(x<-11?5:9.5,16,z));
  if(z>28)h+=.075*Math.pow(z-28,1.2)*(1-ss(38,44,x));
  const park=ss(35.2,35.9,x-Math.max(0,z-14)*.2)*(1-ss(82,96,x));
  h=mix(h,-4.2,park);
  const b=-11-Math.max(0,x-34)*.25; if(z<b)h+=.27*(b-z)*ss(0,9,b-z)*(1-ss(46,118,x));
  if(x<-46)h+=.16*(-46-x)*ss(0,14,-46-x);
  h-=46*ss(88,158,axS(x,z))*(1-ss(62,120,Math.abs(axL(x,z)+8)));
  {const[t,d]=stair(x,z);if(t>-.03&&t<1.02&&d>-4.5&&d<4.5){const y=mix(SA[1],SB[1],Math.min(1,Math.max(0,t))),e=ss(-.03,.02,t)*(1-ss(.99,1.02,t));
   const k=d>0?mix(y-.3,mix(y-.1,h,ss(1.2,4.4,d)),ss(.75,1.25,d)):mix(y-.3,mix(y+.35,h,ss(1.7,4.4,-d)),ss(1.05,1.6,-d));h=mix(h,k,e)}}
  return h+.12*Math.sin(x*.21+z*.13)*ss(20,34,z)*(1-park);
}

/* ---------- textúry ---------- */
const tex=(w,h,f,rep=true)=>{const c=document.createElement('canvas');c.width=w;c.height=h;f(c.getContext('2d'),w,h);const t=new T.CanvasTexture(c);t.colorSpace=T.SRGBColorSpace;t.anisotropy=8;if(rep)t.wrapS=t.wrapT=T.RepeatWrapping;return t};
const noise=(g,w,h,n,a)=>{for(let i=0;i<n;i++){g.fillStyle=`rgba(${R()<.5?'0,0,0':'255,255,255'},${R()*a})`;g.fillRect(R()*w,R()*h,1+R()*3,1+R()*3)}};
// škridla: 1 opakovanie = 1.2 m x 1.4 m (4 vlny, 4 rady)
const tile=tex(512,512,(g,w,h)=>{const id=g.createImageData(w,h);const sh=[...Array(64)].map(()=>rr(.86,1.1));for(let y=0;y<h;y++)for(let x=0;x<w;x++){const row=y>>7,f=(y&127)/127,u=Math.pow(Math.sin(x/w*Math.PI*8)*.5+.5,.7),q=sh[row*8+(x>>6)];let k=(.7+.3*u)*(f>.9?.42:f<.06?1.18:1)*(.97+R()*.07)*mix(1,q,.55);const i=(y*w+x)*4;id.data[i]=70*k;id.data[i+1]=81*k;id.data[i+2]=86*k;id.data[i+3]=255}g.putImageData(id,0,0)});
const tileB=tex(256,256,(g,w,h)=>{const id=g.createImageData(w,h);for(let y=0;y<h;y++)for(let x=0;x<w;x++){const f=(y&63)/63,u=Math.sin(x/w*Math.PI*8)*.5+.5,v=255*(.55*u+.45*f*(f>.93?.0:1)),i=(y*w+x)*4;id.data[i]=id.data[i+1]=id.data[i+2]=v;id.data[i+3]=255}g.putImageData(id,0,0)});
const rough=tex(256,256,(g,w,h)=>{g.fillStyle='#888';g.fillRect(0,0,w,h);noise(g,w,h,26000,.35)});
const curtain=(lit)=>tex(256,256,(g,w,h)=>{g.fillStyle=lit?'#5a3d1c':'#0d1114';g.fillRect(0,0,w,h);for(let x=0;x<w;x++){const k=.5+.5*Math.sin(x*.21+Math.sin(x*.05)*3),a=lit?.9:.62;const e=x/w,open=Math.abs(e-.5)<.13;const L=lit?`rgba(${225+30*k|0},${180+35*k|0},${110+40*k|0},${open?.35:a})`:`rgba(${150+62*k|0},${152+60*k|0},${148+58*k|0},${open?.12:a})`;g.fillStyle=L;g.fillRect(x,0,1,h*(open?.3:1))}const q=g.createLinearGradient(0,0,0,h);q.addColorStop(0,'rgba(0,0,0,.55)');q.addColorStop(.3,'rgba(0,0,0,.08)');q.addColorStop(1,'rgba(0,0,0,.25)');g.fillStyle=q;g.fillRect(0,0,w,h)},false);
const seam=tex(128,64,(g,w,h)=>{g.fillStyle='#4d585d';g.fillRect(0,0,w,h);g.fillStyle='#333c41';g.fillRect(0,0,7,h);g.fillStyle='#66737a';g.fillRect(7,0,5,h);noise(g,w,h,200,.05)});
const wood=c=>tex(128,128,(g,w,h)=>{g.fillStyle=c;g.fillRect(0,0,w,h);for(let y=0;y<h;y+=16){g.fillStyle='rgba(0,0,0,.45)';g.fillRect(0,y,w,2);for(let i=0;i<5;i++){g.fillStyle=`rgba(0,0,0,${R()*.13})`;g.fillRect(0,y+2+R()*13,w,1)}}});
const brick=tex(256,128,(g,w,h)=>{g.fillStyle='#c9b39c';g.fillRect(0,0,w,h);for(let r=0;r<4;r++)for(let i=-1;i<4;i++){g.fillStyle=`hsl(${18+R()*8},${46+R()*14}%,${60+R()*10}%)`;g.fillRect(i*64+(r%2)*32+2,r*32+2,60,28)}noise(g,w,h,500,.09)});
const plast=tex(256,256,(g,w,h)=>{g.fillStyle='#fff';g.fillRect(0,0,w,h);noise(g,w,h,5000,.045)});
const shingT=tex(256,256,(g,w,h)=>{g.fillStyle='#59605f';g.fillRect(0,0,w,h);for(let y=-1;y<9;y++)for(let x=-1;x<9;x++){const v=rr(118,168)|0,X=x*32+(y%2?16:0),Y=y*32;g.fillStyle=`rgb(${v},${v},${v-4})`;g.beginPath();g.moveTo(X+2,Y);g.lineTo(X+30,Y);g.lineTo(X+30,Y+22);g.lineTo(X+16,Y+31);g.lineTo(X+2,Y+22);g.fill()}noise(g,w,h,3000,.1)});
const logT=tex(256,64,(g,w,h)=>{g.fillStyle='#8f8272';g.fillRect(0,0,w,h);for(let i=0;i<420;i++){const v=rr(70,190)|0;g.fillStyle=`rgba(${v},${v*.9|0},${v*.78|0},.35)`;g.fillRect(R()*w,R()*h,rr(20,120),rr(.6,2.2))}});
const logE=tex(128,128,(g,w,h)=>{g.fillStyle='#b8a07c';g.fillRect(0,0,w,h);for(let q=62;q>3;q-=4.5){g.strokeStyle=`rgba(96,70,44,${rr(.3,.65)})`;g.lineWidth=rr(1,2);g.beginPath();g.arc(64,64,q,0,7);g.stroke()}g.fillStyle='rgba(70,55,40,.5)';for(let i=0;i<5;i++){g.save();g.translate(64,64);g.rotate(R()*6);g.fillRect(0,-.8,rr(25,60),1.8);g.restore()}},false);
const sign=(big,W=1024,HH=512)=>tex(W,HH,(g)=>{g.textAlign='center';g.fillStyle='#1d3f35';g.font='italic 700 '+(big?190:200)+'px Alegreya,Georgia,serif';
  g.font='90px sans-serif';g.fillText('★ ★ ★',W/2,100);g.font='italic 700 210px Alegreya,Georgia,serif';g.fillText('Hrádok',W/2,290);g.font='italic 700 112px Alegreya,Georgia,serif';g.fillText('Horský hotel',W/2,425)},false);
const drawS2=g=>{g.clearRect(0,0,768,640);g.fillStyle='#4a5148';g.textAlign='center';const arc=(t,f,R0,cy,maxW)=>{g.font=f;let w=[...t].map(c=>g.measureText(c).width+4),W=w.reduce((a,b)=>a+b,0);if(W>maxW){f=f.replace(/(\d+)px/,(m,p)=>Math.floor(p*maxW/W)+'px');g.font=f;w=[...t].map(c=>g.measureText(c).width+4);W=w.reduce((a,b)=>a+b,0)}let x=-W/2;[...t].forEach((c,i)=>{const a=(x+w[i]/2)/R0;g.save();g.translate(384+Math.sin(a)*R0,cy-Math.cos(a)*R0);g.rotate(a);g.fillText(c,0,0);g.restore();x+=w[i]})};
 arc('Hrádok','700 175px Alegreya,Georgia,serif',620,800,560);g.font='70px sans-serif';g.fillText('★ ★ ★',384,300);arc('Horský hotel','700 118px Alegreya,Georgia,serif',620,1075,520)};
await Promise.race([document.fonts.load('italic 700 100px Alegreya','Hrádok').catch(()=>0),new Promise(r=>setTimeout(r,2500))]);
const sign2=tex(768,640,drawS2,false);
const signGT=tex(1536,262,(g,w,h)=>{g.fillStyle='#1f4a3c';g.fillRect(0,0,w,h);g.strokeStyle='#e8d9ae';g.lineWidth=8;g.strokeRect(16,16,w-32,h-32);g.fillStyle='#f4ead0';g.textAlign='center';g.font='700 136px Alegreya,Georgia,serif';g.fillText('Horský hotel Hrádok',w/2,176)},false);

/* ---------- materiály ---------- */
const uSnow={value:0};
const NZ=`uniform float uSnow;varying vec3 vW;float nh(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5);}float nn(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(nh(i),nh(i+vec2(1,0)),f.x),mix(nh(i+vec2(0,1)),nh(i+vec2(1,1)),f.x),f.y);}float fb(vec2 p){return nn(p)*.55+nn(p*2.3)*.28+nn(p*5.1)*.17;}`;
function M(o,snowLo=.25,amt=1,x={}){const m=new T.MeshStandardMaterial({roughness:.9,...o});m.onBeforeCompile=s=>{s.uniforms.uSnow=uSnow;Object.assign(s.uniforms,x.u||{});
 s.vertexShader=s.vertexShader.replace('#include <common>','#include <common>\nvarying vec3 vW;').replace('#include <project_vertex>',`#include <project_vertex>
 {vec4 q=vec4(transformed,1.);
 #ifdef USE_INSTANCING
 q=instanceMatrix*q;
 #endif
 vW=(modelMatrix*q).xyz;}`);
 let f=s.fragmentShader.replace('#include <common>','#include <common>\n'+NZ+(x.pre||'')).replace('#include <map_fragment>','#include <map_fragment>\n'+(x.col??'{float w=fb(vec2(vW.x+vW.z,vW.y*1.6)*.55);float st=fb(vec2((vW.x-vW.z)*3.,vW.y*.25));diffuseColor.rgb*=mix(.86,1.08,w)*mix(.93,1.03,st);}'));
 if(x.leaf)f=f.replace('#include <normal_fragment_begin>','float faceDirection=1.;vec3 normal=normalize(vNormal);vec3 nonPerturbedNormal=normal;');
 s.fragmentShader=f.replace('#include <normal_fragment_maps>',`vec3 gN=normal;\n#include <normal_fragment_maps>
 {float ny=inverseTransformDirection(gN,viewMatrix).y;float sn=uSnow*${amt.toFixed(2)}*smoothstep(${snowLo.toFixed(2)},${(snowLo+.3).toFixed(2)},ny+(fb(vW.xz*1.3)-.5)*.25)${x.sn||''};diffuseColor.rgb=mix(diffuseColor.rgb,vec3(.9,.925,.96),sn);normal=normalize(mix(normal,gN,sn*.8));}`)};
 m.customProgramCacheKey=()=>'s'+snowLo+amt+(x.k||'');return m}
const mat={logD:M({map:logT,roughness:.95,side:T.DoubleSide}),shing:M({map:shingT,bumpMap:shingT,bumpScale:1.2,roughness:.8}),ochre:M({color:'#c98a4e',map:plast,bumpMap:rough,bumpScale:.8}),gdoor:M({color:'#34474a',roughness:.6}),log:M({map:logT,roughness:.95}),logE:M({map:logE,roughness:.95}),ash:M({color:'#4a4744',map:rough}),rock:M({color:'#8d8981',map:plast,bumpMap:rough,bumpScale:2}),redh:M({map:wood('#9c4030')}),brownR:M({map:wood('#4d4038'),roughness:.8}),signG:new T.MeshStandardMaterial({map:signGT,roughness:.7}),riser:M({color:'#4a4640',map:plast,bumpMap:rough,bumpScale:.8}),tread:M({color:'#8d877c',map:plast,bumpMap:rough,bumpScale:.8}),green:M({color:'#1f7a55',roughness:.5}),cloth:M({color:'#dfe3da'}),rim:M({color:'#b9bdc0',roughness:.35,metalness:.7},.95),lampW:M({color:'#e9eef2',roughness:.15},.95),lampR:M({color:'#8f1a16',roughness:.25},.95),sign2:new T.MeshStandardMaterial({map:sign2,transparent:true,roughness:.9,polygonOffset:true,polygonOffsetFactor:-2}),bark:M({color:'#5d4a3c',map:rough}),
 wall:M({color:'#efcd9c',map:plast,bumpMap:rough,bumpScale:.6}), grey:M({color:'#7d8a86',map:plast,bumpMap:rough,bumpScale:.6}), dark:M({color:'#2e3b3d',roughness:.55}), frame:M({color:'#232c2e',roughness:.5}),
 tile:M({map:tile,bumpMap:tileB,bumpScale:2.5,roughness:.5,metalness:.08}), seam:M({map:seam,roughness:.6,metalness:.05}), dwood:M({map:wood('#323f40')}), bwood:M({map:wood('#8c4a30')}),
 brick:M({map:brick}), stone:M({color:'#a3a68f',map:plast}), conc:M({color:'#b7b2a6',map:plast}), shade:M({color:'#15191a'}),
 glass:new T.MeshStandardMaterial({map:curtain(0),roughness:.06,metalness:0,envMapIntensity:1.6,emissive:'#fff',emissiveMap:curtain(1),emissiveIntensity:0}),
 glass2:new T.MeshStandardMaterial({map:curtain(0),roughness:.06,metalness:0,envMapIntensity:1.6}),pane:new T.MeshStandardMaterial({color:'#0e1417',roughness:.08,envMapIntensity:1.4}),
 white:M({color:'#f4f5f5',roughness:.6,side:T.DoubleSide}), umb:M({color:'#1d8a56',side:T.DoubleSide}), pipe:M({color:'#3a241c'}), dish:M({color:'#e9e9e6',side:T.DoubleSide}),
 sign:new T.MeshStandardMaterial({map:sign(1),transparent:true,roughness:.9,polygonOffset:true,polygonOffsetFactor:-2}),
 car1:M({color:'#20262b',roughness:.3,metalness:.4},.9), car2:M({color:'#e8eaec',roughness:.3,metalness:.2},.9), car3:M({color:'#2f5d75',roughness:.3,metalness:.4},.9), car4:M({color:'#7c8084',roughness:.3,metalness:.5},.9)
};

/* ---------- stavebnica ---------- */
const buckets={}; let grp='hotel', stack=[new T.Matrix4()];
const at=(x,y,z,ry,f)=>{const m=new T.Matrix4().makeRotationY(ry).setPosition(x,y,z);stack.push(stack.at(-1).clone().multiply(m));f();stack.pop()};
function add(g,m){g=g.index?g.toNonIndexed():g;for(const k in g.attributes)if(!['position','normal','uv'].includes(k))g.deleteAttribute(k);g.applyMatrix4(stack.at(-1));((buckets[grp]??={})[m]??=[]).push(g)}
function box(x,y,z,w,h,d,m,s=1){ // stred v x,z; y = spodok
  const g=new T.BoxGeometry(w,h,d),p=g.attributes.position,n=g.attributes.normal,u=g.attributes.uv;
  if(s)for(let i=0;i<p.count;i++){const a=Math.abs(n.getX(i))>.5?p.getZ(i):p.getX(i),b=Math.abs(n.getY(i))>.5?p.getZ(i):p.getY(i);u.setXY(i,a/s,b/s)}
  g.translate(x,y+h/2,z);add(g,m)}
function beam(a,b,t,m){const d=b.clone().sub(a),g=new T.BoxGeometry(t,t,d.length());g.applyQuaternion(new T.Quaternion().setFromUnitVectors(V(0,0,1),d.normalize()));const c=a.clone().add(b).multiplyScalar(.5);g.translate(c.x,c.y,c.z);add(g,m)}
// rovinný mnohouholník; normála smerom k "out", th = hrúbka dozadu
function poly(pts,m,out,su=1,sv=1,th=0,edge='dark'){
  pts=pts.map(p=>V(...p));let n=V(0,0,0);for(let i=0;i<pts.length;i++){const a=pts[i],b=pts[(i+1)%pts.length];n.add(V((a.y-b.y)*(a.z+b.z),(a.z-b.z)*(a.x+b.x),(a.x-b.x)*(a.y+b.y)))}n.normalize();
  if(n.dot(V(...out))<0){pts.reverse();n.negate()}
  let u=V(0,1,0).cross(n);if(u.length()<.05)u=V(1,0,0);u.normalize();const v=n.clone().cross(u);
  const p2=pts.map(p=>new T.Vector2(p.dot(u),p.dot(v))),tri=T.ShapeUtils.triangulateShape(p2,[]);
  const face=(sg,mm)=>{const P=[],N=[],U=[];for(const t of tri)for(const i of(sg>0?t:[t[0],t[2],t[1]])){const p=pts[i].clone();if(sg<0)p.addScaledVector(n,-th);P.push(p.x,p.y,p.z);N.push(n.x*sg,n.y*sg,n.z*sg);U.push(p2[i].x/su,p2[i].y/sv)}
    const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('normal',new T.Float32BufferAttribute(N,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));add(g,mm)};
  face(1,m);if(!th)return;face(-1,edge);
  const P=[],N=[],U=[];for(let i=0;i<pts.length;i++){const a=pts[i],b=pts[(i+1)%pts.length],c=b.clone().addScaledVector(n,-th),d=a.clone().addScaledVector(n,-th),q=b.clone().sub(a).cross(n).normalize();for(const p of[a,d,b,b,d,c]){P.push(p.x,p.y,p.z);N.push(q.x,q.y,q.z);U.push(p.x+p.z,p.y)}}
  const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('normal',new T.Float32BufferAttribute(N,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));add(g,edge)}
const roof=(p,out=[0,1,0],m='tile')=>poly(p,m,out,1.2,1.4,.2);
let wi=0;
function win(x,y,w,h,panes=2,o={}){ // na stene: z=0, von +z; y = spodok okna
  const b=.09;box(x,y-b,.03,w+2*b,h+2*b,.07,'frame');
  box(x,y,.055,w,h,.09,'frame');const pw=(w-.08*(panes+1))/panes;
  for(let i=0;i<panes;i++)box(x-w/2+.08+pw/2+i*(pw+.08),y+.08,.07,pw,h-.16,.08,(wi++*7)%5<3?'glass':'glass2',0);
  if(!o.noSill)box(x,y-.06,.1,w+.1,.05,.16,'dark')}
const wallAt=(x,z,ry,f)=>at(x,0,z,ry,f);
function railing(x0,x1,z,y,h,m='dwood'){const L=x1-x0,n=Math.round(L/2);for(let i=0;i<4;i++)box((x0+x1)/2,y+.12+i*(h-.1)/4,z,L,(h-.1)/4-.045,.06,'dark');for(let i=0;i<=n;i++)box(x0+L*i/n,y,z+.05,.13,h+.05,.13,'frame');box((x0+x1)/2,y+h,z+.02,L+.15,.07,.2,'frame')}

/* sedlový dom s lichobežníkovým vikierom; hrebeň pozdĺž x */
function house(o){
  const {w,d,base,eF,eB,ridge,rz,ov=.9,ox=.7,dm}=o,x=w/2,zf=d/2,zb=-d/2,sF=(ridge-eF)/(zf-rz),sB=(ridge-eB)/(rz-zb);
  for(const s of[-1,1])poly([[s*x,base,zf],[s*x,eF,zf],[s*x,ridge,rz],[s*x,eB,zb],[s*x,base,zb]],'wall',[s,0,0],3,3);
  poly([[-x,base,zf],[x,base,zf],[x,eF,zf],[-x,eF,zf]],'wall',[0,0,1],3,3);
  poly([[-x,base,zb],[x,base,zb],[x,eB,zb],[-x,eB,zb]],'wall',[0,0,-1],3,3);
  const X=x+ox,k=.16,yF=z=>ridge-(z-rz)*sF+k,ef=zf+ov;
  const fr=[[-X,ridge+k,rz],[X,ridge+k,rz],[X,yF(ef),ef]];
  if(dm&&dm.flush)fr.push([dm.b,yF(ef),ef],[dm.b,yF(zf),zf],[dm.a,yF(zf),zf],[dm.a,yF(ef),ef]);
  fr.push([-X,yF(ef),ef]);roof(fr);
  const eb=zb-ov;roof([[-X,ridge+k,rz],[X,ridge+k,rz],[X,ridge+k-(rz-eb)*sB,eb],[-X,ridge+k-(rz-eb)*sB,eb]]);
  box(0,ridge+k-.04,rz,2*X,.12,.34,'dark');
  // žľaby
  const gut=(x0,x1,y,z)=>box((x0+x1)/2,y-.2,z,x1-x0,.13,.14,'pipe');
  if(dm&&dm.flush){gut(-X,dm.a,yF(ef),ef+.05);gut(dm.b,X,yF(ef),ef+.05)}else gut(-X,X,yF(ef),ef+.05);
  if(dm){const {a,b,c,e,top,set}=dm,z=zf-set,y0=ridge-(z-rz)*sF,zt=rz+(ridge-top)/sF,f=z+(dm.over??.9),dr=dm.drop??0;
    poly([[a,y0,z],[b,y0,z],[e,top,z],[c,top,z]],'wall',[0,0,1],3,3);
    const lo=y0+.02,tz=zt-.35,ck=dm.ck??'tile';
    poly([[a,lo,f],[c,top,f],[c,top,tz],[a,lo,z-.1]],ck,[-1,1.2,0],1.2,1.4,.18);
    poly([[b,lo,f],[e,top,f],[e,top,tz],[b,lo,z-.1]],ck,[1,1.2,0],1.2,1.4,.18);
    roof([[c-.15,top+.05-dr,f+.12],[e+.15,top+.05-dr,f+.12],[e+.15,top+.2,tz],[c-.15,top+.2,tz]],[0,1,0],dm.m??'tile');
  }
}
const signAt=(x,y,z,w)=>{const g=new T.PlaneGeometry(w,w/2);g.translate(x,y,z);add(g,'sign')};

/* ---------- HLAVNÁ BUDOVA ---------- */
house({w:23,d:13,base:-2,eF:4.7,eB:4.7,ridge:11.4,rz:-.6,ov:.95,dm:{a:-7,b:8.6,c:-4.9,e:6.7,top:10.6,set:1.1,over:1,drop:.15,ck:'shing'}});
wallAt(0,6.5,0,()=>{
  for(let i=0;i<8;i++)win(-8.2+i*1.74,2.3,1.15,1.22,1,{b:0});
  for(const x of[2.9,4.4]){box(x,-.3,.02,1.2,.75,.06,'grey');box(x,-.23,.05,1.05,.6,.07,'frame');for(let i=0;i<9;i++)box(x-.44+i*.11,-.2,.1,.05,.54,.05,'green')}
  {const g=new T.PlaneGeometry(2.9,2.42);g.translate(7.1,2.5,.05);add(g,'sign2')}
  for(let i=0;i<10;i++)box(-10.35+i*2.3,-2,.04,2.3,2.3-i*.13,.08,'stone'); // stupňovitý sokel
});
wallAt(0,5.4,0,()=>{ // vikier + loggia
  for(const x of[-4,.4,4.8])win(x,6.35,1.75,1.35,2);
  box(.9,8.35,.02,11.4,2.1,.05,'shade');for(const x of[-3.6,-.2,3.2])win(x,8.7,1.5,1.5,2,{b:0,noSill:1});
  box(.9,8.25,.45,12.3,.12,.95,'frame');railing(-5.2,7,.9,8.3,.85);
  for(const x of[-4.6,-.9,2.8,6.4])box(x,8.3,.85,.14,2.25,.14,'frame');
});
wallAt(-11.5,0,-Math.PI/2,()=>{ // ľavý štít (x' = -z .. z)
  win(-1.9,8,1,1.35,1);win(.4,8,1,1.35,1);win(-3.6,5,1.2,1.35,2);win(-1.6,5,1,1.35,1);win(3,5,1.4,1.5,2);
  box(-3.5,0,.05,1.7,2.75,.14,'brick',1.3);box(-3.5,0,.09,1.05,2.2,.14,'shade');box(0,-.6,.04,13,1.25,.1,'brick',1.3);
  for(const x of[.2,2.4]){box(x,.42,.6,1.6,.07,.5,'dwood');box(x,.5,.36,1.6,.5,.06,'dwood');for(const s of[-.7,.7])box(x+s,0,.6,.07,.45,.45,'pipe')}
});
wallAt(11.5,0,Math.PI/2,()=>{win(-3.8,5,1.1,1.4,1);win(-1,5,1.1,1.4,1);win(2.6,5,1.1,1.4,1);win(-.6,8,1,1.35,1);win(1.6,8,1,1.35,1)});
box(-8.6,10.2,-1.5,1.15,2,.95,'conc');box(-8.6,12.2,-1.5,1.4,.1,1.15,'dark');for(const q of[-.45,.45])box(-8.6+q,12.3,-1.5,.08,.2,.7,'dark');box(-8.6,12.5,-1.5,1.4,.07,1.15,'dark');
const dish=(x,y,z,r)=>{const g=new T.SphereGeometry(r*1.6,18,6,0,7,0,.68);g.translate(0,-r*1.6,0);g.rotateX(1.1);g.translate(x,y,z+r);add(g,'dish');beam(V(x,y-.9,z-.1),V(x,y,z+r*.4),.07,'pipe')};
dish(12,12.2,-.6,.75);dish(12.3,8.2,3.4,.6);
beam(V(-11.35,4.2,6.7),V(-11.35,-.2,6.7),.11,'pipe');beam(V(11.4,4.2,6.75),V(11.4,-1.3,6.75),.11,'pipe');

/* vchod */
at(10.6,-1.25,8.2,0,()=>{
  box(0,-.95,0,3.4,1.05,3.4,'conc');
  {const q=[];for(let x=-1.75;x<=1.2;x+=.2)q.push([x,1.85]);for(let a=0;a<=5;a++)q.push([1.25+.6*Math.sin(a*.3),1.25+.6*Math.cos(a*.3)]);for(let z=1.6;z>-.9;z-=.2)q.push([-1.85,z]);q.forEach(([x,z],i)=>{const g=new T.CylinderGeometry(.1,.1,1.25,9);g.translate(x,-.47+(i%3)*.02,z);add(g,'conc')})}
  for(const x of[-1.4,1.4])for(const z of[-1.2,1.45])box(x,0,z,.17,2.7,.17,'dwood');
  for(const s of[-1,1])roof([[0,4.05,-1.75],[0,4.05,2.1],[s*2.05,2.5,2.1],[s*2.05,2.5,-1.75]]);
  poly([[-1.5,2.75,1.5],[1.5,2.75,1.5],[0,3.9,1.5]],'dwood',[0,0,1],1,1);box(0,2.6,1.5,3,.17,.15,'frame');
  box(-1.4,.05,.1,.08,.95,2.5,'dwood');box(-.45,.05,1.45,1.9,.95,.08,'dwood');
  box(.2,.05,-1.64,1.5,2.25,.1,'frame');box(.2,.2,-1.6,1.2,1.95,.1,'glass');
});

/* ---------- SPOJOVACIE KRÍDLO ---------- */
{const x0=11.5,x1=33,L=x1-x0,c=(x0+x1)/2;
 box(c,-4.5,-.5,L,6.1,9.6,'wall',3);           // prízemie, čelo z=4.3
 box(c,1.5,-2,L,2.75,6.6,'wall',3);              // poschodie, čelo z=1.3
 roof([[x0,2.75,1.3],[x1,2.75,1.3],[x1,1.55,5.1],[x0,1.55,5.1]],[0,1,0],'seam');
 roof([[x0,4.35,2],[x1,4.35,2],[x1,4.75,-5.6],[x0,4.75,-5.6]],[0,1,0],'seam');
 box(c,4.05,2.02,L,.3,.12,'dark');box(c,1.3,5.13,L,.2,.12,'dark');
 wallAt(0,4.3,0,()=>{for(let i=0;i<7;i++)win(14.6+i*2.65,-.8,1.4,1.45,1,{b:0});box(c,-4.5,.05,L,3.05,.1,'brick',1.3)});
 wallAt(0,1.3,0,()=>{for(let i=0;i<7;i++)win(15+i*2.6,2.88,1.3,1.08,1,{b:0})});
}

/* ---------- BUDOVA S BALKÓNOM ---------- */
const BY=-4.2, TH=.61;
at(38.6,BY,1,TH,()=>{
  house({w:15.4,d:14,base:-1,eF:8.5,eB:8.5,ridge:11.4,rz:-1.4,ov:1.1,ox:.9,dm:{a:-4.6,b:4.8,c:-2.9,e:3.1,top:11.05,set:0,over:1.1,flush:1,drop:.1,ck:'shing'}});
  wallAt(0,7,0,()=>{
    for(const x of[-5.4,.2,5.3])win(x,3.35,1.7,2.1,2,{b:0,noSill:1});
    for(const x of[-1.35,0,1.35])win(x+.1,8.95,1.2,1.35,1,{b:.1,noSill:1});
    signAt(.1,7.15,.05,4.4);
    box(0,3,.75,15.9,.14,1.5,'frame');for(let i=0;i<13;i++)box(-7.2+i*1.2,2.82,.75,.12,.2,1.5,'frame');railing(-7.9,7.9,1.45,3.1,1.02);
    for(const s of[-1,1])for(let i=0;i<4;i++)box(s*7.9,3.22+i*.23,.75,.06,.18,1.4,'dark');
    box(-3.1,0,.03,5.6,2.7,.06,'grey');win(-5,.75,1.3,1.5,2,{b:0});win(-1.2,.75,1.2,1.5,1,{b:0});box(-3,0,.07,1.05,2.2,.1,'frame');box(-3,.9,.09,.75,1.1,.1,'glass');
    box(4.4,0,.03,3.6,2.95,.06,'grey');box(4.4,0,.07,2.8,2.45,.1,'dark');for(let r=0;r<4;r++)for(let i=0;i<4;i++)box(3.4+i*.67,.12+r*.58,.11,.55,.42,.06,'dark');
    box(-6.9,0,.05,1.7,.7,.1,'brick',1.3);box(1.2,0,.05,2.6,.7,.1,'brick',1.3);box(7,0,.05,1.3,.7,.1,'brick',1.3);
    for(const x of[-4.6,1]){box(x,.42,.75,2,.07,.5,'dark');box(x,.5,.5,2,.45,.06,'dark')}
  });
  wallAt(-7.7,0,-Math.PI/2,()=>{win(-.5,6.4,1.1,1.5,1);win(1.7,6.9,.8,1,1);win(3.6,3.5,1.1,1.4,1)});
  wallAt(7.7,0,Math.PI/2,()=>{win(-3.5,6.4,1.1,1.4,1);win(0,6.4,1.1,1.4,1);win(3.5,6.4,1.1,1.4,1);win(0,3.4,1.1,1.4,1)});
  beam(V(-7.5,8,7.15),V(-7.5,.1,7.15),.11,'pipe');beam(V(7.5,8,7.15),V(7.5,.1,7.15),.11,'pipe');
});

/* ---------- HOSPODÁRSKA BUDOVA A LETNÁ TERASA ---------- */
{const gr=(x0,x1,zf,zb,e,r,rz)=>{roof([[x0,r,rz],[x1,r,rz],[x1,e,zf],[x0,e,zf]]);roof([[x0,r,rz],[x1,r,rz],[x1,e+.1,zb],[x0,e+.1,zb]]);box((x0+x1)/2,r-.02,rz,x1-x0,.12,.3,'dark')};
 box(-29,-1,-1,13,4.15,9,'ochre',3);for(const q of[-35.5,-22.5])poly([[q,3.1,3.5],[q,3.1,-5.5],[q,5.5,-1]],q<-30?'dwood':'ochre',[q<-30?-1:1,0,0],1.1,1.1);
 gr(-36,-21.7,4.9,-6.6,2.75,5.75,-1);
 // znížená prístavba na ľavom konci
 box(-37,-1,-1,3,3.6,8.6,'ochre',3);roof([[-35.4,3.75,4.9],[-35.4,3.75,-6.6],[-39.2,2.35,-6.6],[-39.2,2.35,4.9]]);wallAt(-38.5,-1,-Math.PI/2,()=>{box(2,0,.05,1,2,.08,'gdoor');win(-1.4,1.1,.9,.7,1,{noSill:1})});
 wallAt(0,3.5,0,()=>{box(-27.4,0,.04,6,2.6,.1,'gdoor');for(let i=0;i<6;i++)box(-27.4,.05+i*.43,.08,5.86,.38,.07,'gdoor');for(const x of[-30.5,-24.3])box(x,0,.07,.2,2.75,.14,'conc');box(-27.4,2.6,.07,6.4,.16,.14,'conc');box(-33.2,0,.04,1.9,2.15,.1,'gdoor');for(let i=0;i<8;i++)box(-34.02+i*.235,.04,.09,.2,2.06,.04,'gdoor');box(-23.2,0,.05,1.4,.35,.09,'brick',1.3);box(-31.6,0,.05,.9,.35,.09,'brick',1.3);box(-26.9,2.62,.2,.18,.2,.25,'lampW')});
 // krytá letná terasa
 box(-17,-1,-5.4,11,4.2,.3,'ochre',3);box(-17,-.12,-.9,11,.14,9,'tread');gr(-21.9,-12,4.3,-6.6,2.85,5.2,-1.6);
 for(const x of[-22.2,-18.9,-15.6,-12.3]){box(x,0,3.7,.24,2.95,.24,'ochre',3);for(const q of[-1,1])if(Math.abs(x+17+q)<5.4)beam(V(x,2.2,3.7),V(x+q*.7,2.88,3.7),.12,'bwood')}
 box(-17.2,2.82,3.7,10.2,.22,.24,'bwood');for(let i=0;i<13;i++)beam(V(-21.7+i*.78,2.68,4),V(-21.7+i*.78,4.82,-1.6),.1,'bwood');
 // vikier s oknom
 poly([[-18.7,3.7,1.5],[-15.3,3.7,1.5],[-15.6,5.35,1.5],[-18.4,5.35,1.5]],'dwood',[0,0,1],1,1);wallAt(-17,1.5,0,()=>{win(0,4.25,1.25,.95,2,{noSill:1});for(const q of[-1,1])box(q*.33,4.32,.115,.5,.8,.02,'glass',0)});
 for(const q of[-1,1])poly([[-17+q*1.75,3.75,1.7],[-17+q*1.45,5.35,1.7],[-17+q*1.45,5.35,-1.7],[-17+q*1.75,4.95,-1.5]],'shing',[q,.2,0],1.2,1.4,.08);
 roof([[-18.75,5.42,2.05],[-15.25,5.42,2.05],[-15.25,5.75,-1.8],[-18.75,5.75,-1.8]]);
 // komíny
 box(-26.2,5.2,-1.3,.8,1.35,.8,'conc');box(-26.2,6.55,-1.3,1,.1,1,'dark');for(const q of[-.35,.35])box(-26.2+q,6.6,-1.3,.08,.22,.08,'dark');box(-26.2,6.82,-1.3,1.05,.07,1.05,'dark');
 box(-25.4,3.6,2.2,.42,.75,.42,'brick',1.2);box(-25.4,4.35,2.2,.55,.07,.55,'dark');
 box(-14,5,-3.4,.7,1.3,.7,'brick',1.2);box(-14,6.3,-3.4,.85,.08,.85,'dark');
 // stoly na terase
 for(const x of[-20,-17.1,-14.2])for(const z of[-2.8,.8]){box(x,.74,z,1.9,.07,.85,'bwood');for(const q of[-.85,.85]){box(x,.42,z+q,1.9,.07,.32,'bwood');for(const u of[-.75,.75])box(x+u,0,z+q,.08,.42,.26,'pipe')}for(const u of[-.75,.75])box(x+u,0,z,.1,.74,.6,'pipe')}
 // krb na zadnej stene
 box(-17,-.05,-4.8,2.2,1.1,1,'brick',1.2);box(-17,1.05,-4.95,1.7,1.9,.7,'brick',1.2);box(-17,.35,-4.28,1.1,.65,.08,'shade');
}
/* ---------- drevený domček ---------- */
at(16.5,H(16.5,20.5),20.5,.1,()=>{box(0,-.5,0,3.4,2.7,2.5,'redh',.9);box(-.9,-.5,-3,.26,7,.26,'log',.6);box(1.5,-.5,-3,.22,4.3,.22,'log',.6);box(.3,3.55,-3,3.1,.2,.22,'log',.6);beam(V(-1.7,5.9,-3),V(-.1,6.2,-3),.14,'rim');for(const q of[-1.6,-.2]){const g=new T.CylinderGeometry(.24,.24,.09,16);g.rotateZ(Math.PI/2);g.translate(q,5.75,-3);add(g,'shade')};for(const s of[-1,1]){roof([[-2.1,3.05,0],[2.1,3.05,0],[2.1,2.05,s*1.7],[-2.1,2.05,s*1.7]]);poly([[s*1.7,2.2,1.25],[s*1.7,2.2,-1.25],[s*1.7,2.95,0]],'redh',[s,0,0],.9,.9)}box(-.8,.1,1.27,.8,1.8,.05,'pipe');wallAt(.7,1.25,0,()=>win(0,.9,.8,.7,2,{b:0}))});

/* ---------- PRÍSTREŠOK PRE AUTÁ (otvorený k parkovisku) ---------- */
at(42,-4.2,29,.2,()=>{
  box(-2.9,-.5,0,.35,2.9,25,'brick',1.3);for(const s of[-1,1])box(0,0,s*12.4,5.8,2.3,.15,'bwood',1.1);
  roof([[-1.2,3.35,-13.2],[-1.2,3.35,13.2],[-3.7,2.3,13.2],[-3.7,2.3,-13.2]]);roof([[-1.2,3.35,-13.2],[-1.2,3.35,13.2],[3.5,2.55,13.2],[3.5,2.55,-13.2]]);
  for(let i=0;i<=7;i++){const z=-12.3+i*3.51;box(2.9,0,z,.2,2.55,.2,'pipe');beam(V(-2.8,2.45,z),V(3.2,2.4,z),.16,'bwood')}
});
function loft(sec,n=20){ // sec: [z, šírka/2, spodok, vrch, exponent]
  const P=[],U=[],I=[];sec.forEach(([z,w,b,t,e=.45])=>{for(let k=0;k<n;k++){const a=k/n*Math.PI*2,c=Math.cos(a),q=Math.sin(a);P.push(Math.sign(c)*Math.pow(Math.abs(c),e)*w,(b+t)/2+Math.sign(q)*Math.pow(Math.abs(q),e)*(t-b)/2,z);U.push(k/n,z)}});
  for(let i=0;i<sec.length-1;i++)for(let k=0;k<n;k++){const a=i*n+k,b=i*n+(k+1)%n,c=a+n,d=b+n;I.push(a,b,c,b,d,c)}
  for(const[o,f]of[[0,0],[(sec.length-1)*n,1]])for(let k=1;k<n-1;k++)I.push(o,...(f?[o+k,o+k+1]:[o+k+1,o+k]));
  const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.setIndex(I);g.computeVertexNormals();
  return g}
const car=(x,z,ry,m,y=-4.2)=>at(x,y,z,ry,()=>{ // predok = +z
  add(loft([[-2.18,.72,.42,.8],[-2.1,.83,.32,.93],[-1.7,.9,.26,.98],[-.9,.92,.24,.97],[.4,.92,.24,.95],[1.2,.91,.25,.93],[1.75,.88,.27,.86],[2.08,.8,.32,.74],[2.17,.68,.42,.62]]),m);
  add(loft([[-1.98,.66,.86,.95,.5],[-1.5,.74,.86,1.33,.5],[-.95,.75,.86,1.47,.5],[-.1,.75,.86,1.5,.5],[.45,.74,.86,1.42,.5],[.95,.73,.86,1.17,.5],[1.4,.7,.84,.92,.5]]),'pane');
  add(loft([[-1.42,.6,1.3,1.375,.6],[-.95,.66,1.36,1.505,.6],[-.1,.67,1.36,1.535,.6],[.36,.63,1.36,1.465,.6]]),m);
  for(const q of[-1,1]){box(q*.6,.62,2.06,.3,.11,.12,'lampW');box(q*.64,.7,-2.12,.3,.13,.1,'lampR');box(q*.98,.93,.72,.16,.12,.1,m);
   for(const w of[-1.32,1.33]){let g=new T.CylinderGeometry(.34,.34,.22,22);g.rotateZ(Math.PI/2);g.translate(q*.82,.34,w);add(g,'shade');g=new T.CylinderGeometry(.22,.22,.235,10);g.rotateZ(Math.PI/2);g.translate(q*.82,.34,w);add(g,'rim')}}
  box(0,.45,2.13,.5,.11,.06,'lampW');box(0,.36,2.1,1,.1,.08,'shade');box(0,.52,-2.17,.5,.11,.04,'lampW');
});
['car1','car1','car4','car1','car3','car1'].forEach((m,i)=>{const s=-10.4+i*3.5;car(42+s*Math.sin(.2)+.4*Math.cos(.2),29+s*Math.cos(.2)-.4*Math.sin(.2),.2-Math.PI/2,m)});
[['car1',71,18],['car3',72,22],['car4',72,26],['car2',73,30],['car1',73,34]].forEach(([m,x,z])=>car(x,z,-1.35,m));

/* ---------- schodisko, oporné koly, zábradlie ---------- */
{const ry=-Math.atan2(SZ,SX),run=SL/SN,rise=(SA[1]-SB[1])/SN;
 at(SA[0],0,SA[2],ry,()=>{ // miestna os x = smer dole, z>0 = lúka
  const top=x=>SA[1]-Math.min(SN,Math.max(0,Math.ceil(x/run)))*rise, ln=x=>SA[1]-x/run*rise;
  for(let i=0;i<SN;i++){const y=SA[1]-(i+1)*rise,x=(i+.5)*run;box(x,y-1.1,0,run,1.05,1.6,'riser');box(x-.02,y-.06,0,run+.05,.065,1.66,'tread');box((i+1)*run-.03,y-.055,0,.07,.068,1.67,'riser')}
  box(-.25,SA[1]-1,0,.6,1,1.7,'conc');
  // palisáda na strane krídla, vrch kopíruje sklon
  for(let x=-.1,i=0;x<SL-.1;x+=.215,i++){const g=new T.CylinderGeometry(.105,.105,1.7,9),y=ln(x)+.42+(i%2)*.03;g.translate(x,y-.85,-.95);add(g,'conc')}
  // nízky obrubník na strane lúky
  for(let i=0;i<SN;i++)box((i+.5)*run,SA[1]-(i+1)*rise-1,.88,run,1.06,.12,'conc');
  // zábradlie s priečkami po oboch stranách
  for(const z of[-.95,.88]){const b=z<0?.45:0,P=(x,h)=>V(x,ln(x)+b+h,z);
   beam(P(.05,.92-b*.6),P(SL-.05,.92-b*.6),.055,'dark');beam(P(.05,.14),P(SL-.05,.14),.035,'dark');
   for(let i=0;i<=12;i++){const x=.05+(SL-.1)*i/12;beam(P(x,-.2),P(x,.94-b*.6),.055,'dark')}
   for(let x=.25;x<SL-.1;x+=.2)beam(P(x,.14),P(x,.92-b*.6),.016,'dark')}
 });
 // palisáda dole pozdĺž parkoviska po roh budovy
 const a=V(35.35,-4.2,13.7),b=V(36.3,-4.2,11.4);for(let i=0;i<13;i++){const p=a.clone().lerp(b,i/12),g=new T.CylinderGeometry(.105,.105,1.5,9);g.translate(p.x,p.y+(i%2)*.03,p.z);add(g,'conc')}
}

/* ---------- ohnisko: štyri lavice z rozpolených kmeňov ---------- */
const PX=-44.6,PZ=11;
const cyl=(rad,len,x,y,z,ax,m='log',e='logE',n=16)=>{ // ax: smer osi
  const g=new T.CylinderGeometry(rad,rad*1.03,len,n,1,true),q=new T.Quaternion().setFromUnitVectors(V(0,1,0),ax.clone().normalize());const u=g.attributes.uv;for(let i=0;i<u.count;i++){const a=u.getX(i);u.setXY(i,u.getY(i)*len/1.6,a)}g.applyQuaternion(q);g.translate(x,y,z);add(g,m);
  for(const sd of[1,-1]){const c=new T.CircleGeometry(rad*(sd>0?1:1.03),n);c.rotateX(-sd*Math.PI/2);c.translate(0,sd*len/2,0);c.applyQuaternion(q);c.translate(x,y,z);add(c,e)}};
at(PX,H(PX,PZ)+.02,PZ,.3,()=>{
  for(let k=0;k<4;k++)at(0,0,0,k*Math.PI/2+.05*(k%2),()=>{const L=3.1,z=2.15,y=.44;
    // polená pod lavicou, ležia kolmo na ňu
    for(const q of[-1.05,1.05])cyl(.2,.62,q+.03*k,.2,z,V(.06*q,0,1));
    // lavica: polkruhový prierez, rovná plocha hore
    const N=12,P=[],Nn=[],U=[],w=.25;const pt=i=>{const a=Math.PI+Math.PI*i/N;return[Math.sin(a)*w*.72,Math.cos(a)*w]};
    for(let i=0;i<N;i++){const a=pt(i),b=pt(i+1),f=(p,x,u)=>{P.push(x,y+.18+p[0],z+p[1]);const l=Math.hypot(...p);Nn.push(0,p[0]/l,p[1]/l);U.push(x/1.6,u)};f(a,-L/2,i/N);f(b,-L/2,(i+1)/N);f(a,L/2,i/N);f(a,L/2,i/N);f(b,-L/2,(i+1)/N);f(b,L/2,(i+1)/N)}
    const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('normal',new T.Float32BufferAttribute(Nn,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.userData.d=1;add(g,'logD');
    poly([[-L/2,y+.18,z-w],[L/2,y+.18,z-w],[L/2,y+.18,z+w],[-L/2,y+.18,z+w]],'log',[0,1,0],1.6,.5);
    for(const q of[-1,1]){const e=[];for(let i=0;i<=N;i++){const a=pt(i);e.push([q*L/2,y+.18+a[0],z+a[1]])}poly(e,'logE',[q,0,0],.5,.5)}});
  // kruh z kameňov, popol a polená
  {const g=new T.CylinderGeometry(.74,.8,.07,28);add(g,'ash')}
  for(let i=0;i<17;i++){const a=i/17*6.283,g=new T.DodecahedronGeometry(rr(.12,.17),0);g.scale(1.15,.8,1);g.rotateY(R()*6);g.translate(Math.cos(a)*.86,.07,Math.sin(a)*.86);add(g,'rock')}
  for(let i=0;i<8;i++){const a=i/8*6.283+.2,b=V(Math.cos(a)*.5,.06,Math.sin(a)*.5),t=V(Math.cos(a+2.6)*.07,.62,Math.sin(a+2.6)*.07),c=b.clone().add(t).multiplyScalar(.5);cyl(.055,b.distanceTo(t),c.x,c.y,c.z,t.clone().sub(b),i%3?'log':'bark','logE',9)}
  for(let i=0;i<4;i++)cyl(.06,.75,rr(-.25,.25),.09,rr(-.25,.25),V(rr(-1,1),0,rr(-1,1)),'ash','ash',8);
  // klátiky a zásoba dreva
  for(const[x,z,h,q]of[[-1.4,-3.9,.62,.24],[-.8,-4.05,.7,.26],[-.15,-3.95,.55,.22],[-3.9,-1.2,.5,.25],[3.7,-2.3,.48,.25]])cyl(q,h,x,h/2,z,V(rr(-.03,.03),1,rr(-.03,.03)));
  for(let y=0;y<3;y++)for(let i=0;i<7-y;i++)cyl(.11,1,1.5+i*.23+y*.115,.12+y*.2,-4.3,V(0,0,1),'bark','logE',9);
});
// lavička s operadlom pri terase
at(-41.2,H(-41.2,18.5),18.5,.12,()=>{for(let i=0;i<4;i++)box(0,.44,-.18+i*.13,2.3,.045,.11,'pipe');for(let i=0;i<4;i++)box(0,.56+i*.13,-.27-i*.025,2.3,.1,.04,'pipe');for(const q of[-1,0,1]){box(q,0,.18,.07,.44,.07,'dark');box(q,0,-.24,.07,1.02,.07,'dark');box(q,.4,0,.07,.05,.5,'dark')}});
/* sedenie na svahu za hotelom */
at(13,H(13,-31),-31,.35,()=>{box(0,.72,0,1.9,.07,.8,'log',.8);for(const q of[-.8,.8])for(const u of[-.3,.3])box(q,-.3,u,.1,1.05,.1,'pipe');
  at(3.4,0,-.4,-.4,()=>{for(let i=0;i<4;i++)box(0,.5,-.3+i*.18,1.5,.05,.15,'log',.8);for(let i=0;i<5;i++)box(0,.65+i*.2,-.42-i*.05,1.5,.15,.05,'log',.8);for(const q of[-.68,.68]){box(q,-.3,.3,.1,.8,.1,'pipe');box(q,-.3,-.45,.1,2,.1,'pipe')}box(0,1.75,-.45,1.9,.08,.9,'brownR')})});
/* altánok na okraji parkoviska */
at(74.6,-4.2,4.2,.25,()=>{const oc=(rx,rz,y)=>[[-rx,y,-rz*.5],[-rx*.62,y,-rz],[rx*.62,y,-rz],[rx,y,-rz*.5],[rx,y,rz*.5],[rx*.62,y,rz],[-rx*.62,y,rz],[-rx,y,rz*.5]],E=oc(4.6,2.9,2.25),Tt=oc(2.2,.35,3.6);
  for(let i=0;i<8;i++){const j=(i+1)%8,mx=(E[i][0]+E[j][0])/2,mz=(E[i][2]+E[j][2])/2;poly([E[i],E[j],Tt[j],Tt[i]],'brownR',[mx,3,mz*1.5],1,1,.1);beam(V(...E[i]),V(...Tt[i]),.12,'pipe')}
  poly(Tt,'brownR',[0,1,0],1,1);for(const q of oc(4.1,2.5,0)){box(q[0],0,q[2],.2,2.4,.2,'log',.6)}
  box(0,.02,0,8.4,.06,5.2,'tread');for(const u of[-1.9,1.9]){cyl(.2,5.2,0,.42,u,V(1,0,0));for(const q of[-1.8,1.8])box(q,0,u,.22,.3,.34,'log',.6)}for(const x of[-1.5,1.5]){box(x,.74,0,2.5,.1,1,'log',.8);for(const q of[-.9,.9])box(x+q,0,0,.18,.74,.7,'log',.6)}
  for(const q of[-1,1])box(q*3.95,.85,0,.08,.12,2.4,'log',.6)});
/* drevený stĺp na lúke */
box(36.5,H(36.5,44)-.5,44,.3,8,.3,'log',.7);

/* ---------- brána a plot ---------- */
{const X=82.2,Z=41,y=H(X,Z)-.02;
 at(X,y,Z,Math.PI/2,()=>{ // miestne x ide pozdĺž plota, +z = von
  for(const q of[-1,1]){box(q*3.5,-.6,0,.75,3.1,.75,'brick',1.2);box(q*3.5,2.5,0,.95,.12,.95,'conc');box(q*3.5,2.62,0,.28,.38,.28,'glass',0);box(q*3.5,3,0,.38,.06,.38,'dark');
   box(q*2.95,0,.2,.2,4.3,.2,'bwood');beam(V(q*2.95,3.4,.2),V(q*2.1,4.1,.2),.13,'bwood');
   // otvorené krídlo
   at(q*3.05,0,-.35,q*1.25,()=>{const L=2.85,s=-q;box(s*L/2,.12,0,L,.07,.06,'dark');box(s*L/2,1.75,0,L,.07,.06,'dark');box(s*L/2,.95,0,L,.05,.05,'dark');for(let i=0;i<=16;i++)box(s*L*i/16,.12,0,i%16?.025:.08,1.7+.22*Math.sin(i/16*Math.PI),i%16?.025:.08,'dark')})}
  box(0,4.15,.2,7,.22,.26,'bwood');for(const d of[-1,1])roof([[-3.9,4.95,.2],[3.9,4.95,.2],[3.9,4.45,.2+d*.75],[-3.9,4.45,.2+d*.75]]);
  box(0,3.35,.2,4.3,.78,.1,'dark');for(const x of[-1.7,1.7])box(x,4.1,.2,.04,.1,.04,'pipe');
  for(const d of[-1,1]){const g=new T.PlaneGeometry(4.1,.7);if(d<0)g.rotateY(Math.PI);g.translate(0,3.74,.2+d*.062);add(g,'signG')}
 });
 for(const[z0,z1]of[[-5,Z-3.9],[Z+3.9,53]]){const n=Math.round((z1-z0)/2.4);for(let i=0;i<=n;i++){const z=mix(z0,z1,i/n),h=H(X,z);box(X,h-.3,z,.07,1.85,.07,'dark');if(i<n){const w=mix(z0,z1,(i+1)/n),k=H(X,w);for(const q of[.12,.8,1.45])beam(V(X,h+q,z),V(X,k+q,w),.035,'dark');for(let j=1;j<16;j++){const t=j/16,b=mix(h,k,t);box(X,b+.1,mix(z,w,t),.012,1.4,.012,'dark')}}}}
}

/* ---------- stan, slnečníky ---------- */
grp='tent';
const TY=Math.max(H(-22,9),H(-14,9),H(-18,12))+.02;
at(-18.2,TY,9.7,.05,()=>{const w=4.5,d=2.6,E=2.15,A=3.3;
  for(const q of[-1,1]){roofW([[-w-.12,E-.04,q*(d+.1)],[w+.12,E-.04,q*(d+.1)],[w+.12,A,0],[-w-.12,A,0]],q);
    poly([[q*w,E,d],[q*w,E,-d],[q*w,A,0]],'white',[q,0,0],1,1);
    box(0,E-.22,q*d,2*w,.24,.05,'white');box(0,0,q*d,2*w,.42,.05,'white');
    for(let i=0;i<=4;i++)box(-w+.2+i*(2*w-.4)/4,0,q*d,.42,E,.06,'white');
    for(let i=0;i<4;i++){const c=-w+.2+(i+.5)*(2*w-.4)/4;box(c,.42,q*(d-.015),(2*w-.4)/4-.4,E-.62,.015,'pane');for(const u of[-.33,.33])box(c+u*.95,.42,q*(d+.012),.025,E-.62,.02,'white');box(c,1.12,q*(d+.012),(2*w-.4)/4-.4,.025,.02,'white')}
    for(let i=0;i<=4;i++)beam(V(-w+i*w/2,0,q*(d-.1)),V(-w+i*w/2,E,q*(d-.1)),.05,'rim')}
  for(let i=0;i<=4;i++)for(const q of[-1,1])beam(V(-w+i*w/2,E-.06,q*(d-.1)),V(-w+i*w/2,A-.08,0),.045,'rim');
  for(const q of[-1,1])box(-w,0,q*(d-.55),.05,E,1.1,'white');
  for(const x of[-2.4,1.6]){box(x,.72,0,3,.05,.8,'cloth');box(x,.45,0,2.95,.28,.76,'cloth');for(const q of[-1.35,1.35])for(const u of[-.3,.3])box(x+q,0,u,.05,.72,.05,'pipe');for(const q of[-.75,.75])box(x,.42,q,2.8,.05,.28,'bwood')}
});
function roofW(p,q){poly(p,'white',[0,1,q],1,1,.03,'white')}
// dva slnečníky pred garážou, každý má vlastný stôl
for(const[x,z]of[[-31.6,7.6],[-26.4,7.6]]){const y=Math.max(H(x-1,z),H(x+1,z));at(x,y+.01,z,0,()=>{const Rr=1.85,n=8,a=i=>(i+.5)/n*Math.PI*2,P=(i,rr,h)=>[Math.cos(a(i))*rr,h,Math.sin(a(i))*rr];
  for(let i=0;i<n;i++){const m=(a(i)+a(i+1))/2;poly([P(i,Rr,2.45),P(i+1,Rr,2.45),[0,3.15,0]],'umb',[Math.cos(m)*.3,1,Math.sin(m)*.3],1,1,.015,'umb');poly([P(i,Rr,2.45),P(i+1,Rr,2.45),P(i+1,Rr*1.005,2.24),P(i,Rr*1.005,2.24)],'umb',[Math.cos(m),0,Math.sin(m)],1,1,.012,'umb');beam(V(...P(i,Rr*.97,2.43)),V(0,3.1,0),.025,'rim');beam(V(...P(i,Rr*.5,2.74)),V(0,2.35,0),.018,'rim')}
  box(0,0,0,.055,3.2,.055,'rim');box(0,0,0,.6,.1,.6,'riser');
  box(0,.74,.0,2,.05,.85,'bwood');box(0,.79,0,1.9,.012,.5,'cloth');for(const q of[-.8,.8]){box(q,0,0,.09,.74,.7,'pipe');box(q,.36,0,.09,.08,1.9,'pipe')}for(const u of[-.82,.82]){box(0,.44,u,2,.05,.3,'bwood');for(const q of[-.8,.8])box(q,0,u,.09,.44,.2,'pipe')}
 })}
grp='hotel';

/* ---------- scéna ---------- */
let ren;try{ren=new T.WebGLRenderer({antialias:true,powerPreference:'high-performance'})}catch(e){$('msg').innerHTML='<div>Tento prehliadač nevie zobraziť 3D (WebGL). Skús iný prehliadač alebo zapni hardvérovú akceleráciu.</div>';throw e}
document.body.prepend(ren.domElement);ren.domElement.setAttribute('aria-label','3D model hotela, otáčaj ťahaním');
ren.setPixelRatio(Math.min(devicePixelRatio,3));ren.shadowMap.enabled=true;ren.shadowMap.type=T.PCFShadowMap;ren.shadowMap.autoUpdate=false;
ren.toneMapping=T.ACESFilmicToneMapping;
const sc=new T.Scene();sc.fog=new T.Fog('#9dbbdb',700,12500);
const groups={};
for(const g in buckets){groups[g]=new T.Group();groups[g].name=g;for(const m in buckets[g]){const me=new T.Mesh(mergeGeometries(buckets[g][m]),mat[m]);me.name=g+'_'+m;me.castShadow=!m.startsWith('sign');me.receiveShadow=true;groups[g].add(me)}sc.add(groups[g])}

/* zem: farby maľované zhora */
const LOWX=innerWidth<900||(navigator.hardwareConcurrency||8)<6;
const GX=-130,GZ=-130,GS=280,TX=LOWX?2048:3072;
const pathPts=[[-14,8],[-9,13],[-1,16.6],[9,17.6],[20,17.2],[29,17.2],[35,16.4],[41,14.6]];
const ground=tex(TX,TX,(g,w)=>{const k=w/GS;g.scale(k,k);g.translate(-GX,-GZ);
  g.fillStyle='#6f8b3d';g.fillRect(GX,GZ,GS,GS);
  for(let i=0;i<2200;i++){const x=rr(GX,GX+GS),z=rr(GZ,GZ+GS),r=rr(2,9),q=g.createRadialGradient(x,z,0,x,z,r),c=R()<.55?'176,164,98':'66,98,42';q.addColorStop(0,`rgba(${c},${rr(.08,.26)})`);q.addColorStop(1,`rgba(${c},0)`);g.fillStyle=q;g.fillRect(x-r,z-r,2*r,2*r)}
  g.fillStyle='rgba(66,74,40,.75)';g.fillRect(GX,GZ,GS,78);for(let i=0;i<60;i++){g.fillStyle='rgba(66,74,40,.35)';g.beginPath();g.arc(rr(-120,140),-52+rr(-3,3),rr(3,8),0,7);g.fill()}
  for(let i=0;i<46;i++){g.fillStyle=`rgba(150,112,82,${rr(.06,.16)})`;g.beginPath();g.ellipse(rr(-34,34),rr(-20,-12),rr(.5,2),rr(.4,1),0,0,7);g.fill()}
  for(let i=0;i<420;i++){const x=rr(-30,72),z=-43+rr(-5,5)+3*Math.sin(x*.09),q=rr(1.5,4),k2=g.createRadialGradient(x,z,0,x,z,q);k2.addColorStop(0,'rgba(178,154,92,.6)');k2.addColorStop(1,'rgba(178,154,92,0)');g.fillStyle=k2;g.fillRect(x-q,z-q,2*q,2*q)}
  {for(let i=0;i<70;i++){const a=R()*6.3,d=Math.sqrt(R())*3.6,q=rr(.6,1.5),x=PX+Math.cos(a)*d,z=PZ+Math.sin(a)*d,k2=g.createRadialGradient(x,z,0,x,z,q);k2.addColorStop(0,'rgba(140,116,76,.4)');k2.addColorStop(1,'rgba(140,116,76,0)');g.fillStyle=k2;g.fillRect(x-q,z-q,2*q,2*q)}g.fillStyle='rgba(60,52,44,.6)';g.beginPath();g.arc(PX,PZ,1.15,0,7);g.fill()}
  
  {const f=(x,y,w,h,x0,y0,x1,y1)=>{const q=g.createLinearGradient(x0,y0,x1,y1);q.addColorStop(0,'rgba(70,87,58,1)');q.addColorStop(1,'rgba(70,87,58,0)');g.fillStyle=q;g.fillRect(x,y,w,h)};f(GX,GZ,75,GS,GX,0,GX+75,0);f(GX+GS-62,GZ,62,GS,GX+GS,0,GX+GS-62,0);f(GX,110,75,40,0,150,0,112);f(40,60,110,90,0,150,0,70)}
  g.fillStyle='#6b5540';g.beginPath();g.moveTo(11.5,4);g.lineTo(11.8,8.4);g.lineTo(35.6,14.3);g.lineTo(36.4,11);g.lineTo(32,4);g.fill();
  const pt='#b5aea5';
  const area=(f,st=pt)=>{g.beginPath();f();g.fillStyle=st;g.fill()};
  g.lineCap=g.lineJoin='round';g.strokeStyle=pt;g.lineWidth=3;g.beginPath();pathPts.forEach((q,i)=>{if(!i)g.moveTo(...q);else{const n=pathPts[i+1];n?g.quadraticCurveTo(...q,(q[0]+n[0])/2,(q[1]+n[1])/2):g.lineTo(...q)}});g.stroke();
  area(()=>{g.moveTo(-34.6,3);g.lineTo(-11.5,3);g.lineTo(-11.5,7.3);g.quadraticCurveTo(-11,12,-15,13.6);g.lineTo(-24,14.2);g.quadraticCurveTo(-27,14,-34.6,6.4);g.closePath()});
  area(()=>g.rect(-22,-5.4,10.5,9.5));area(()=>g.rect(-12,6.4,24,1.3));
  area(()=>{g.moveTo(36.7,17.4);g.lineTo(35.2,15.9);g.lineTo(35.2,14);g.lineTo(37,11);g.lineTo(52,-4);g.lineTo(64,-6);g.quadraticCurveTo(80,0,80,24);g.lineTo(80,46);g.lineTo(46,46);g.lineTo(41.7,42);g.closePath()});
  g.lineWidth=5.6;g.beginPath();for(let x=76;x<=152;x+=3)g.lineTo(x,road(x));g.stroke();
  g.strokeStyle='rgba(176,104,84,.8)';g.lineWidth=.7;g.beginPath();g.arc(55.5,20,5.2,0,7);g.stroke();
  for(const[x,z]of[[58,34]]){g.beginPath();for(let i=0;i<=6;i++)g.lineTo(x+2.6*Math.cos(i*Math.PI/3),z+2.6*Math.sin(i*Math.PI/3));g.stroke()}
  area(()=>g.arc(55.5,20,4.8,0,7),'#5d4a38');
},false);
const small=document.createElement('canvas');small.width=small.height=1024;small.getContext('2d',{willReadFrequently:true}).drawImage(ground.image,0,0,1024,1024);const gpx=small.getContext('2d').getImageData(0,0,1024,1024).data;
const gcol=(x,z)=>{const i=((Math.min(1023,Math.max(0,(z-GZ)/GS*1024|0)))*1024+Math.min(1023,Math.max(0,(x-GX)/GS*1024|0)))*4;return[gpx[i],gpx[i+1],gpx[i+2]]};
const gd=tex(1024,1024,(g,w,h)=>{g.fillStyle='#77806a';g.fillRect(0,0,w,h);g.lineCap='round';for(let i=0;i<52000;i++){const x=R()*w,y=R()*h,l=rr(6,20),a=rr(0,6.3),v=rr(52,208);g.strokeStyle=`rgba(${v*1.0|0},${v*1.04|0},${v*.8|0},.5)`;g.lineWidth=rr(.8,2.1);for(const ox of[0,-w])for(const oy of[0,-h]){if(ox&&x<w-24||oy&&y<h-24)continue;g.beginPath();g.moveTo(x+ox,y+oy);g.lineTo(x+ox+Math.cos(a)*l,y+oy+Math.sin(a)*l);g.stroke()}}});
const pd=tex(512,512,(g,w,h)=>{g.fillStyle='#5d5953';g.fillRect(0,0,w,h);for(let y=0;y<8;y++)for(let x=-1;x<8;x++){const v=rr(118,152),X=x*64+(y%2)*32,Y=y*64;g.fillStyle=`rgb(${v+4|0},${v|0},${v-4|0})`;g.beginPath();g.moveTo(X+3,Y+18);g.lineTo(X+18,Y+3);g.lineTo(X+46,Y+3);g.lineTo(X+61,Y+18);g.lineTo(X+61,Y+46);g.lineTo(X+46,Y+61);g.lineTo(X+18,Y+61);g.lineTo(X+3,Y+46);g.fill()}noise(g,w,h,24000,.12)});gd.colorSpace=pd.colorSpace=T.NoColorSpace;

{const N=innerWidth<900?280:360,g=new T.PlaneGeometry(GS,GS,N,N);g.rotateX(-Math.PI/2);g.translate(GX+GS/2,0,GZ+GS/2);const p=g.attributes.position;for(let i=0;i<p.count;i++)p.setY(i,H(p.getX(i),p.getZ(i)));g.computeVertexNormals();
 const m=new T.Mesh(g,M({map:ground,roughness:1},.2,.9,{k:'g',u:{tG:{value:gd},tP:{value:pd}},pre:'uniform sampler2D tG,tP;',col:`{vec3 c=diffuseColor.rgb;float gr=smoothstep(.01,.05,c.g-c.b*1.25);vec3 a=texture2D(tG,vW.xz*.42).rgb,b=texture2D(tG,vW.zx*.093+.3).rgb;vec3 P=texture2D(tP,vW.xz*.45).rgb;
 float d=fb(vW.xz*.16),e=fb(vW.xz*.9);vec3 G=c*(.25+1.55*a)*(.55+.9*b);G=mix(G,G*vec3(1.3,1.12,.9),smoothstep(.42,.72,d)*.7);G*=vec3(1.,.93,.95);G*=mix(.82,1.12,e);vec3 Q=c*(P*1.95)*mix(.8,1.08,fb(vW.xz*.35));diffuseColor.rgb=mix(Q,G,gr);}`}));m.name='teren';m.receiveShadow=true;sc.add(m);groups.ground=m}

/* okolitá krajina: plynule nadväzuje na okraj areálu */
const EX=GX+GS,EZ=GZ+GS,OUT=900;
function HA(x,z){const b=HA0(x,z);if(!SW.RY||(x>=GX&&x<=EX&&z>=GZ&&z<=EZ)||x<SW.x0-24||x>SW.x1+24||z<SW.z0-24||z>SW.z1+24)return b;
  const{X,Z,RY,G2,key}=SW,a=Math.floor(x/24),c=Math.floor(z/24);let dm=1e18,S=0,SY=0;
  for(let i=-1;i<=1;i++)for(let j=-1;j<=1;j++){const l=G2.get(key(a+i,c+j));if(l)for(const k of l){const d2=(X[k]-x)**2+(Z[k]-z)**2;if(d2<dm)dm=d2;if(d2<576){const w=1/((d2+4)*(d2+4));S+=w;SY+=w*RY[k]}}}
  if(!S)return b;return mix(SY/S,b,ss(5.6,22,Math.sqrt(dm)))}
function HA0(x,z){if(x>=GX&&x<=EX&&z>=GZ&&z<=EZ)return H(x,z);
  const cx=Math.min(EX,Math.max(GX,x)),cz=Math.min(EZ,Math.max(GZ,z)),d=Math.hypot(x-cx,z-cz),a=Math.atan2(z-10,x-10),east=ss(.7,.96,Math.cos(a+.541));
  const up=1-Math.exp(-d/230);return mix(H(cx,cz),-12,ss(120,1300,d))+up*mix(50,-105,east)-ss(200,1650,d)*470*east+ss(0,120,d)*(9*Math.sin(x*.011+1)*Math.cos(z*.013)+5*Math.sin(x*.027+z*.021))*(1-east*.6)}
{const n=SW.X.length,y=Array.from({length:n},(_,i)=>HA0(SW.X[i],SW.Z[i]));let cur=y;for(let p=0;p<3;p++){const w=30,nx=new Array(n);for(let i=0;i<n;i++){let sum=0,c=0;for(let k=-w;k<=w;k++){const j=i+k;if(j<0||j>=n)continue;sum+=cur[j];c++}nx[i]=i<4?cur[i]:sum/c}cur=nx}SW.RY=cur}
const wood2=(x,z)=>!(x>-54+7*Math.sin(z*.07)+3*Math.sin(z*.19)&&x<37+(z>44?6*Math.sin(z*.083)+3*Math.sin(z*.21)-3:0)&&z>20&&z<208+9*Math.sin(x*.12))&&!onRoad(x,z,6); // les okrem svahu a údolia
{const land=tex(2048,2048,(g,w)=>{const k=w/(2*OUT);g.scale(k,k);g.translate(OUT,OUT);g.fillStyle='#46573a';g.fillRect(-OUT,-OUT,2*OUT,2*OUT);
  for(let i=0;i<5000;i++){g.fillStyle=`hsla(${rr(82,125)|0},${rr(18,32)|0}%,${rr(18,34)|0}%,.35)`;g.beginPath();g.arc(rr(-OUT,OUT),rr(-OUT,OUT),rr(4,16),0,7);g.fill()}
    g.filter='blur(5px)';g.fillStyle='#7d8a4b';g.fillRect(-50,60,84,152);g.filter='none'},false);
 const n=180,st=2*OUT/n,P=[],U=[],I=[];for(let j=0;j<=n;j++)for(let i=0;i<=n;i++){const x=-OUT+i*st,z=-OUT+j*st;P.push(x,HA(x,z),z);U.push(i/n,1-j/n)}
 for(let j=0;j<n;j++)for(let i=0;i<n;i++){const x=-OUT+i*st,z=-OUT+j*st;if(x>=GX&&x+st<=EX&&z>=GZ&&z+st<=EZ)continue;const a=j*(n+1)+i;I.push(a,a+n+1,a+1,a+1,a+n+1,a+n+2)}
 const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.setIndex(I);g.computeVertexNormals();
 const m=new T.Mesh(g,M({map:land,roughness:1},.2,.88,{k:'land',col:'diffuseColor.rgb*=mix(.68,1.22,fb(vW.xz*.11))*mix(.85,1.12,nn(vW.xz*.021));'}));m.name='krajina';sc.add(m)}

/* cesta: skutočná stuha na teréne (ostré okraje, štrkové krajnice, koľaje) */
{const rt=tex(256,512,(g,w,h)=>{g.fillStyle='#6f6a5f';g.fillRect(0,0,w,h);
  const gr=g.createLinearGradient(0,0,w,0);gr.addColorStop(0,'#5a5346');gr.addColorStop(.1,'#8e887c');gr.addColorStop(.5,'#a9a396');gr.addColorStop(.9,'#8e887c');gr.addColorStop(1,'#5a5346');g.fillStyle=gr;g.fillRect(0,0,w,h);
  for(const x of[.34,.66]){const q=g.createLinearGradient((x-.07)*w,0,(x+.07)*w,0);q.addColorStop(0,'rgba(60,56,48,0)');q.addColorStop(.5,'rgba(60,56,48,.28)');q.addColorStop(1,'rgba(60,56,48,0)');g.fillStyle=q;g.fillRect((x-.07)*w,0,.14*w,h)}
  noise(g,w,h,9000,.22);for(let i=0;i<900;i++){const v=rr(90,200)|0;g.fillStyle=`rgba(${v},${v-4},${v-12},.55)`;g.beginPath();g.arc(rr(0,w),rr(0,h),rr(.6,1.8),0,7);g.fill()}
  const e=g.createLinearGradient(0,0,w,0);e.addColorStop(0,'rgba(70,84,48,.9)');e.addColorStop(.07,'rgba(70,84,48,0)');e.addColorStop(.93,'rgba(70,84,48,0)');e.addColorStop(1,'rgba(70,84,48,.9)');g.fillStyle=e;g.fillRect(0,0,w,h)});
 rt.wrapS=T.ClampToEdgeWrapping;rt.anisotropy=16;
 const W=6.4,{X:SX,Z:SZ}=SW,n=SX.length,P=[],U=[],Cc=[],I=[],FADE=28;let len=0,gmax=0;
 for(let i=0;i<n;i++){const i0=Math.max(0,i-1),i1=Math.min(n-1,i+1),dx=SX[i1]-SX[i0],dz=SZ[i1]-SZ[i0],tl=Math.hypot(dx,dz),nx=-dz/tl,nz=dx/tl;if(i)len+=Math.hypot(SX[i]-SX[i-1],SZ[i]-SZ[i-1]);
  const al=Math.min(1,(n-1-i)*1.2/FADE);
  for(const s of[-1,1]){const X=SX[i]+nx*s*W/2,Z=SZ[i]+nz*s*W/2;P.push(X,HA(X,Z)+.12,Z);U.push(s<0?0:1,len/12);Cc.push(1,1,1,al)}
  if(i){const a=(i-1)*2;I.push(a,a+1,a+2,a+1,a+3,a+2)}}
 window.__roadLen=len;
 const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.setAttribute('color',new T.Float32BufferAttribute(Cc,4));g.setIndex(I);g.computeVertexNormals();
 const m=new T.Mesh(g,M({map:rt,vertexColors:true,transparent:true,depthWrite:false,roughness:.95,polygonOffset:true,polygonOffsetFactor:-2,polygonOffsetUnits:-2},.2,.9));m.name='cesta';m.receiveShadow=true;sc.add(m)}

/* stromy */
function paint(g,f){const n=g.attributes.position,c=new Float32Array(n.count*3);for(let i=0;i<n.count;i++){const q=f(n.getX(i),n.getY(i),n.getZ(i));c.set(q,i*3)}g.setAttribute('color',new T.BufferAttribute(c,3));return g}
// vetvička smreka a trs lístia: farba zvlášť, priehľadnosť zvlášť
const lin=t=>{t.colorSpace=T.NoColorSpace;return t};
const twigA=lin(tex(256,256,(g,w,h)=>{g.fillStyle='#000';g.fillRect(0,0,w,h);g.strokeStyle='#fff';g.lineCap='round';const nd=(x,y,a,l)=>{g.beginPath();g.moveTo(x,y);g.lineTo(x+Math.cos(a)*l,y+Math.sin(a)*l);g.stroke()};
  const tw=(x,y,a,L)=>{g.lineWidth=3;nd(x,y,a,L);g.lineWidth=2;for(let t=0;t<L;t+=3.4){const X=x+Math.cos(a)*t,Y=y+Math.sin(a)*t,l=12*(1-t/L*.45);nd(X,Y,a+.75+rr(-.2,.2),l);nd(X,Y,a-.75+rr(-.2,.2),l)}};
  const m=128;g.lineWidth=5;nd(m,250,-Math.PI/2,225);for(let i=0;i<11;i++){const y=238-i*19,l=(1-i/12)*92*(i<2?.75:1)+18;tw(m,y,-Math.PI/2-1.0+i*.022,l);tw(m,y-6,-Math.PI/2+1.0-i*.022,l)}tw(m,44,-Math.PI/2,36)},false));
const leafA=lin(tex(256,256,(g,w,h)=>{g.fillStyle='#000';g.fillRect(0,0,w,h);g.fillStyle='#fff';for(let i=0;i<210;i++){const a=R()*6.3,q=Math.sqrt(R())*108,x=128+Math.cos(a)*q,y=128+Math.sin(a)*q;g.beginPath();g.ellipse(x,y,rr(6,10),rr(3,5),R()*6,0,7);g.fill()}},false));
const grassA=lin(tex(256,128,(g,w,h)=>{g.fillStyle='#000';g.fillRect(0,0,w,h);g.fillStyle='#fff';for(let i=0;i<46;i++){const x=rr(14,242),t=x+rr(-26,26),y=rr(8,70);g.beginPath();g.moveTo(x-3.5,h);g.quadraticCurveTo(x-1,h*.6,t,y);g.quadraticCurveTo(x+2.5,h*.6,x+3.5,h);g.fill()}},false));
const mott=tex(128,128,(g,w,h)=>{g.fillStyle='#d5d5d5';g.fillRect(0,0,w,h);for(let i=0;i<2600;i++){const v=rr(120,255)|0;g.fillStyle=`rgba(${v},${v},${v*.9|0},.5)`;g.fillRect(R()*w,R()*h,rr(1,5),rr(1,3))}});
function cards(list){const P=[],N=[],U=[],C=[];for(const{q,n,c}of list){const uv=[[0,0],[1,0],[1,1],[0,1]];for(const i of[0,1,2,0,2,3]){P.push(...q[i].toArray());N.push(...n[i].toArray());U.push(...uv[i]);C.push(c[i],c[i],c[i])}}const g=new T.BufferGeometry();for(const[k,a,z]of[['position',P,3],['normal',N,3],['uv',U,2],['color',C,3]])g.setAttribute(k,new T.Float32BufferAttribute(a,z));return g}
function conifer(L,B,b0=.1){const l=[];for(let i=0;i<L;i++){const a=i/(L-1),y=b0+a*(.94-b0),len=.225*Math.pow(1-a,.78)+.04,n=Math.max(4,Math.round(B*(1-a*.45)));for(let k=0;k<n;k++){const an=(k+R()*.7)/n*6.283+i*2.4,Ln=len*rr(.78,1.16),wd=Ln*rr(.42,.55)+.012,dr=mix(-.42,.35,a)+rr(-.1,.1),d=V(Math.cos(an),0,Math.sin(an)),t=V(-d.z,0,d.x),roll=rr(-.25,.25),o=V(0,y+rr(-.012,.012),0),e=o.clone().addScaledVector(d,Ln).add(V(0,Ln*dr,0));
   const w1=t.clone().multiplyScalar(wd).add(V(0,roll*wd,0)),q=[o.clone().sub(w1),o.clone().add(w1),e.clone().add(w1),e.clone().sub(w1)];q[2].y-=wd*.25;q[3].y-=wd*.25;
   const ni=V(d.x*.35,.94,d.z*.35).normalize(),no=V(d.x*.8,.62,d.z*.8).normalize();l.push({q,n:[ni,ni,no,no],c:[.42,.42,1.35,1.35]})}}
  for(let k=0;k<3;k++){const an=k*1.05,t=V(Math.cos(an)*.02,0,Math.sin(an)*.02),o=V(0,.9,0),e=V(0,1.03,0),n=V(0,1,0);l.push({q:[o.clone().sub(t),o.clone().add(t),e.clone().add(t),e.clone().sub(t)],n:[n,n,n,n],c:[.8,.8,1.1,1.1]})}return cards(l)}
function leafy(N=110,big=1){const l=[],bl=[...Array(9)].map(()=>[V(rr(-.2,.2),rr(.4,.84),rr(-.2,.2)),rr(.13,.21)]);for(let i=0;i<N;i++){const[bc,br]=bl[i%9],d=V(rr(-1,1),rr(-.75,1),rr(-1,1)).normalize(),o=bc.clone().addScaledVector(d,br*rr(.55,1)),s=rr(.065,.11)*big,t=V(rr(-1,1),rr(-.4,.4),rr(-1,1)).cross(d).normalize().multiplyScalar(s),b=d.clone().cross(t).normalize().multiplyScalar(s).add(d.clone().multiplyScalar(s*rr(-.4,.4)));const n=d.clone().add(V(0,.35,0)).normalize(),c=(.42+.75*Math.max(0,(o.y-.25)/.75))*(.78+.3*Math.max(0,d.y+.3));l.push({q:[o.clone().sub(t).sub(b),o.clone().add(t).sub(b),o.clone().add(t).add(b),o.clone().sub(t).add(b)],n:[n,n,n,n],c:[c,c,c,c]})}return cards(l)}
function tuft(){const l=[];for(let k=0;k<2;k++){const a=k*1.57,t=V(Math.cos(a)*.5,0,Math.sin(a)*.5),n=V(0,1,0),h=V(0,1,0);l.push({q:[t.clone().negate(),t.clone(),t.clone().add(h),t.clone().negate().add(h)],n:[n,n,n,n],c:[.85,.85,1.45,1.45]})}return cards(l)}
const trunkG=new T.CylinderGeometry(.35,1,1,7);trunkG.translate(0,.5,0);
const SNP='*smoothstep(.4,.66,nn(vec2((vW.x+vW.z)*.8,vW.y*1.5))*.7+nn(vec2((vW.x-vW.z)*2.1,vW.y*3.3))*.3)';
const vegM=(al,snow,amt,at=.44,k='veg',sn='')=>M({vertexColors:true,map:mott,alphaMap:al,alphaTest:at,alphaToCoverage:false,side:T.DoubleSide,roughness:.95,envMapIntensity:.55},snow,amt,{leaf:1,k,sn,col:''});
const inst=(g,list,al,snow,amt,tr)=>{const m=new T.InstancedMesh(g,al===twigA?vegM(al,.3,.85,.44,'les',SNP):vegM(al,snow,amt),list.length),o=new T.Object3D(),tk=tr?new T.InstancedMesh(trunkG,mat.bark,list.length):null;list.forEach((t,i)=>{const y=(t[5]??H(t[0],t[1]))-.15,w=t[2]*(t[3]??1);o.position.set(t[0],y,t[1]);o.rotation.set(rr(-.025,.025),R()*6,rr(-.025,.025));o.scale.set(w,t[2],w);o.updateMatrix();m.setMatrixAt(i,o.matrix);m.setColorAt(i,new T.Color(t[4]));if(tk){const q=t[2]*(tr>1?.02:.014);o.scale.set(q,t[2]*(tr>1?.6:.7),q);o.updateMatrix();tk.setMatrixAt(i,o.matrix)}});m.castShadow=m.receiveShadow=true;m.frustumCulled=false;sc.add(m);if(tk){tk.castShadow=tk.receiveShadow=true;tk.frustumCulled=false;sc.add(tk)}return m};
const near=[],far=[],lf=[],GR=()=>`hsl(${rr(88,128)|0},${rr(17,30)|0}%,${rr(25,36)|0}%)`,LG=()=>`hsl(${rr(74,102)|0},${rr(30,44)|0}%,${rr(36,48)|0}%)`;
for(let i=0;i<820;i++){const x=rr(-125,145),z=rr(-125,-62);far.push([x,z,rr(15,23),rr(.85,1.2),GR()])}
for(let i=0;i<120;i++)far.push([rr(-125,-56),rr(-34,66),rr(14,22),1,GR()]);
for(let i=0;i<130;i++){const x=rr(84,145),z=rr(-10,90);far.push([x,z,rr(13,20),1,GR()])}
for(let i=0;i<150;i++){const x=rr(56,146),z=rr(-62,-13);if(z>-24&&x<62)continue;far.push([x,z,rr(10,16),1.05,GR()])}
for(let i=0;i<80;i++)far.push([rr(-70,-26),rr(-62,-30),rr(9,18),1.1,GR()]);
for(let i=0;i<44;i++){const x=rr(-66,-50),z=rr(-6,34);far.push([x,z,rr(13,20),1.2,GR()])} // stena smrekov za ohniskom
const tall=[];for(let i=0;i<150;i++){const x=rr(-34,62),z=-50-3*Math.sin(x*.09)-R()*13;tall.push([x,z,rr(22,30),rr(.62,.85),GR()])}
for(let i=0;i<58;i++)lf.push([rr(-56,-13),rr(-30,-10.5),rr(4,8.5),rr(1,1.5),LG()]);
for(let i=0;i<26;i++)lf.push([rr(-30,60),rr(-56,-49),rr(2.2,5),1.5,LG()]);
for(let i=0;i<20;i++)near.push([rr(-54,-13),rr(-28,-11),rr(4,9),1.25,GR()]);
near.push([-3,-19,5.4,1.2,'#5b7a42'],[41,-15,4,1.3,'#5b7a42']);
for(let i=0;i<22;i++)lf.push([rr(80,92),rr(-12,60),rr(6,12),1.1,LG()]);

for(const t of[[24.6,7.9,3.6,1.5,'#7d9a92'],[30.4,8.5,8.2,.95,'#56774f'],[33.4,10.2,5,1.15,'#7d9a92'],[27.6,9.7,2,1.5,'#47683f'],[46,42,15,1.15,'#4b6a44'],[44,48,12,1.1,'#4b6a44'],[53.6,21.4,3.6,1.3,'#3f6236'],[57.6,18.4,2.6,1.3,'#4f7040']])near.push(t);
at(38.6,0,1,TH,()=>{for(const x of[-6.8,-4,1.9,6.8]){const v=V(x,0,8.6).applyMatrix4(stack.at(-1));near.push([v.x,v.z,1.7,1.7,'#a3ad4a',-4.1])}});
for(let i=0;i<70;i++)far.push([rr(86,147),rr(-32,-6),rr(12,19),1,GR()]);
for(const q of[near,far,lf])for(let i=q.length-1;i>=0;i--){const[x,z]=q[i];if(Math.hypot(x-PX,z-PZ)<6.2||(x>69&&x<81&&z>-1&&z<9)||(x>-40&&x<-11&&z>-8&&z<16))q.splice(i,1)}
for(const q of[far,lf])for(let i=q.length-1;i>=0;i--){const[x,z]=q[i];if(onRoad(x,z,x<114?12:6)||(x>76&&x<88&&z>-8&&z<54&&(x<84.5||Math.abs(z-41)<9)))q.splice(i,1)}
for(let i=0;i<(innerWidth<700?34:74);i++){const x=rr(14.2,33.8),z=rr(5.6,SA[2]+(x-SA[0])*SZ/SX-1.75);if(z<5.4||(x>31&&z<8))continue;lf.push([x,z,rr(.75,1.35),2,`hsl(${rr(85,120)|0},34%,${rr(22,34)|0}%)`])}
for(let i=0;i<9;i++)lf.push([55.5+rr(-3.4,3.4),20+rr(-3.4,3.4),rr(.8,1.5),1.8,LG()]);
const LOW=innerWidth<900||(navigator.hardwareConcurrency||8)<6;
inst(conifer(LOW?15:22,LOW?6:8),far,twigA,.35,.55,1);inst(conifer(LOW?16:27,LOW?7:9,.33),tall,twigA,.35,.55,1);const nearI=inst(conifer(LOW?20:26,LOW?8:10),near,twigA,.35,.6,1);
const big=lf.filter(t=>t[2]>=3),bush=lf.filter(t=>t[2]<3);const lfI=inst(leafy(LOW?170:330),big,leafA,.3,.45,2);inst(leafy(150),bush,leafA,.3,.6,0);
{const treeA=lin(tex(256,512,(g,w,h)=>{g.fillStyle='#000';g.fillRect(0,0,w,h);g.fillStyle='#fff';g.fillRect(123,440,10,72);for(let i=0;i<30;i++){const a=i/29,y=14+a*440,l=6+a*106;for(const q of[-1,1])for(let k=0;k<3;k++){const L=l*rr(.62,1.06),Y=y+rr(-7,9);g.beginPath();g.moveTo(128-q*3,Y-9);g.quadraticCurveTo(128+q*L*.6,Y-2,128+q*L,Y+12+a*9);g.quadraticCurveTo(128+q*L*.55,Y+15,128-q*3,Y+17);g.fill()}}},false));
 const l=[];for(let k=0;k<3;k++){const a=k*Math.PI/3,t=V(Math.cos(a)*.24,0,Math.sin(a)*.24),h=V(0,1,0),n=V(0,.75,0),nl=t.clone().normalize();l.push({q:[t.clone().negate(),t.clone(),t.clone().add(h),t.clone().negate().add(h)],n:[n.clone().addScaledVector(nl,-.6),n.clone().addScaledVector(nl,.6),n.clone().addScaledVector(nl,.35),n.clone().addScaledVector(nl,-.35)].map(v=>v.normalize()),c:[.5,.5,1.3,1.3]})}
 const L=[],want=LOW?4000:8500;for(let i=0;i<want*4&&L.length<want;i++){const a=R()*6.283,d=130*Math.sqrt(1+R()*(LOW?6:11)),x=10+Math.cos(a)*d,z=10+Math.sin(a)*d;if(wood2(x,z)&&!(x>60&&x<100&&z>-20&&z<8))L.push([x,z])}
 for(let i=0;i<(LOW?400:700);i++){const west=R()<.5,x=west?rr(-128,-58):rr(44,148),z=west?rr(20,150):rr(56,150);if(wood2(x,z))L.push([x,z])}
 const far2=[];for(let i=0;i<(LOW?4000:11000);i++){const q=300+Math.pow(R(),1.15)*(LOW?1500:1780),l2=q*rr(-1.05,1),x=q*AX-l2*AZ,z=q*AZ+l2*AX;if(!onRoad(x,z,8)){L.push([x,z,1+ss(600,2000,q)*.5])}}
 const m=new T.InstancedMesh(cards(l),vegM(treeA,.3,.8,.4,'les',SNP),L.length),o=new T.Object3D();L.forEach(([x,z,big=1],i)=>{const h=big*(axS(x,z)>110&&Math.abs(axL(x,z))<axS(x,z)*.7?rr(9,15):rr(12,21));o.position.set(x,HA(x,z)-.4,z);o.rotation.set(0,R()*6,0);o.scale.set(h*big*rr(.85,1.2),h,h*big*rr(.85,1.2));o.updateMatrix();m.setMatrixAt(i,o.matrix);m.setColorAt(i,new T.Color(R()<.1?`hsl(${rr(80,105)|0},${rr(26,36)|0}%,${rr(30,38)|0}%)`:GR()))});m.frustumCulled=false;m.receiveShadow=false;sc.add(m)}
{ // suchá vysoká tráva na okraji lesa a kosená lúka za hotelom
 const G=[];for(let i=0;i<(LOW?5000:13000);i++){const x=rr(-32,72),z=-43+rr(-6,5.5)+3*Math.sin(x*.09);G.push([x,z,1])}for(let i=0;i<(LOW?3500:13000);i++){const x=rr(-14,66),z=rr(-38,-8);if(z>-9.5&&x<50)continue;if(x>28&&z>-12&&x<48)continue;G.push([x,z,0])}
 const m=new T.InstancedMesh(tuft(),vegM(grassA,.1,.75,.4),G.length),o=new T.Object3D(),k=new T.Color();G.forEach(([x,z,d],i)=>{const h=d?rr(.35,.85):rr(.06,.15),w=d?rr(.35,.7):rr(.12,.26);o.position.set(x,H(x,z)-.02,z);o.rotation.set(0,R()*6,0);o.scale.set(w,h,w);o.updateMatrix();m.setMatrixAt(i,o.matrix);if(d)k.setHSL(rr(.095,.135),rr(.34,.5),rr(.24,.36));else{const c=gcol(x,z),q=1.18+R()*.2;k.setRGB(c[0]/255*q,c[1]/255*q,c[2]/255*q*.85,T.SRGBColorSpace)}m.setColorAt(i,k)});m.receiveShadow=true;m.frustumCulled=false;sc.add(m)}
{const G=[],want=LOW?20000:55000;for(let i=0;i<want*2&&G.length<want;i++){const n=R(),x=rr(-48,66),z=mix(6.6,74,n*n*.35+n*.65),c=gcol(x,z);if(c[1]<c[2]*1.3||c[1]<c[0]||(x>34&&z<13)||(x>8.6&&x<12.6&&z<10.3)||(x>11&&x<37&&z<16&&stair(x,z)[1]<1.15)||(x<-10.5&&x>-39.5&&z<14.6)||Math.hypot(x-PX,z-PZ)<1.3)continue;if(x>13.8&&x<19.2&&z>18.5&&z<22.5)continue;G.push([x,z,c])}
 const m=new T.InstancedMesh(tuft(),vegM(grassA,.1,.9,.42),G.length),o=new T.Object3D(),k=new T.Color();G.forEach(([x,z,c],i)=>{const h=rr(.05,.13);o.position.set(x,H(x,z)-.01,z);o.rotation.set(0,R()*6,0);o.scale.set(rr(.1,.24),h,rr(.1,.24));o.updateMatrix();m.setMatrixAt(i,o.matrix);const d=1.18+R()*.2;k.setRGB(c[0]/255*d,c[1]/255*d*1.01,c[2]/255*d*.85,T.SRGBColorSpace);m.setColorAt(i,k)});m.receiveShadow=true;m.frustumCulled=false;sc.add(m);groups.grass=m}

/* pohoria: výškový terén okolo celej kotliny */
const vh=(x,z)=>{const n=Math.sin(x*127.1+z*311.7)*43758.5453;return n-Math.floor(n)},vn=(x,z)=>{const i=Math.floor(x),j=Math.floor(z);let f=x-i,g=z-j;f=f*f*(3-2*f);g=g*g*(3-2*g);return mix(mix(vh(i,j),vh(i+1,j),f),mix(vh(i,j+1),vh(i+1,j+1),f),g)};
const mount=(x,z)=>{const d=Math.hypot(x,z);if(d<4500)return 0;let a=1,f=1/2300,h=0,w=0,p=1;const wx=x+420*vn(x/1500+7,z/1500),wz=z+420*vn(x/1500,z/1500+5);for(let o=0;o<6;o++){const v0=vn(wx*f+o*13.1,wz*f+o*7.7);let n=mix(1-Math.abs(2*v0-1),v0,.45);n=n*n*(1.6-.6*n);h+=n*a*p;w+=a;p=Math.min(1,n*1.5+.25);a*=.5;f*=2.05}h/=w;
  return ss(4500,5900,d)*(40+260*vn(x/900,z/900))+ss(5300,9000,d)*(h*1750+330*vn(x/3100+3,z/3100))*(1-.35*ss(9000,11500,d))};
{const na=LOWX?360:600,nr=LOWX?40:64,P=[],C=[],I=[],c=new T.Color();for(let j=0;j<=nr;j++){const q=4400*Math.pow(11800/4400,j/nr);for(let i=0;i<=na;i++){const a=i/na*Math.PI*2,x=Math.cos(a)*q,z=Math.sin(a)*q,m=mount(x,z),y=HA(x,z)+m-(j<2?14:0);P.push(x,y,z);const k=vn(x/260,z/260)*.6+vn(x/90,z/90)*.4;
   if(m<120)c.setHSL(mix(.2,.3,k),.32,mix(.085,.17,k));else c.setHSL(mix(.3,.4,k),mix(.2,.3,k),mix(.07,.13,k));if(m>820)c.lerp(new T.Color('#5f6c4c'),ss(820,1150,m+120*k)*.7);if(k>.62&&m<560)c.lerp(new T.Color('#6d7f42'),.5);C.push(c.r,c.g,c.b)}}
 for(let j=0;j<nr;j++)for(let i=0;i<na;i++){const a=j*(na+1)+i;I.push(a,a+1,a+na+1,a+1,a+na+2,a+na+1)}
 const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('color',new T.Float32BufferAttribute(C,3));g.setIndex(I);g.computeVertexNormals();{const N=g.attributes.normal,A=V(0,0,0),B=V(0,0,0);for(let j=0;j<=nr;j++){const a=j*(na+1),b=a+na;A.fromBufferAttribute(N,a).add(B.fromBufferAttribute(N,b)).normalize();N.setXYZ(a,A.x,A.y,A.z);N.setXYZ(b,A.x,A.y,A.z)}}
 const m=new T.Mesh(g,M({vertexColors:true,roughness:1,side:T.DoubleSide},.66,.8,{k:'mt',col:'diffuseColor.rgb*=mix(.55,1.35,fb(vW.xz*.014));'}));m.frustumCulled=false;sc.add(m)}
/* ďaleká krajina */
{const O2=4800,st=60,n=O2*2/st,land2=tex(2048,2048,(g,w)=>{g.scale(w/(2*O2),w/(2*O2));g.translate(O2,O2);g.fillStyle='#4a5f45';g.fillRect(-O2,-O2,2*O2,2*O2);for(let i=0;i<1600;i++){g.fillStyle=`hsla(${rr(90,130)|0},${rr(16,28)|0}%,${rr(24,36)|0}%,.4)`;g.beginPath();g.arc(rr(-O2,O2),rr(-O2,O2),rr(20,90),0,7);g.fill()}
   g.rotate(-.698);g.beginPath();g.moveTo(2050,-1500);g.lineTo(8000,-6200);g.lineTo(8000,6200);g.lineTo(2050,1500);g.clip();g.fillStyle='#5b7040';g.fillRect(0,-7000,8000,14000);
   for(let i=0;i<1500;i++){g.fillStyle=['#7d7548','#5c743a','#8a7f50','#4b6532','#667a40','#94885a','#445c34','#607a3a','#b59a2c'][R()*(R()<.12?9:8)|0];g.save();g.translate(rr(2050,6200),rr(-4800,4800));g.rotate(.15+rr(-.25,.25));g.fillRect(0,0,rr(90,380),rr(50,170));g.restore()}
   for(let i=0;i<260;i++){g.fillStyle='rgba(46,68,38,.55)';g.beginPath();g.ellipse(rr(2050,6200),rr(-4800,4800),rr(20,130),rr(10,36),rr(-.4,.6),0,7);g.fill()}
   },false);
 const P=[],U=[],I=[];for(let j=0;j<=n;j++)for(let i=0;i<=n;i++){const x=-O2+i*st,z=-O2+j*st,e=Math.max(Math.abs(x),Math.abs(z));P.push(x,HA(x,z)-(e<=900?3.5:0),z);U.push(i/n,1-j/n)}
 for(let j=0;j<n;j++)for(let i=0;i<n;i++){const x=-O2+i*st,z=-O2+j*st;if(x>=-840&&x+st<=840&&z>=-840&&z+st<=840)continue;const a=j*(n+1)+i;I.push(a,a+n+1,a+1,a+1,a+n+1,a+n+2)}
 const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.setIndex(I);g.computeVertexNormals();
 sc.add(new T.Mesh(g,M({map:land2,roughness:1},.2,.72,{k:'l2',col:'diffuseColor.rgb*=mix(.8,1.15,nn(vW.xz*.03));'})));
}
/* ===== MESTO v 3D: štvrte, zakrivené ulice, paneláky, fabriky, zeleň ===== */
{const CQ=3180,pos=(q,l)=>[q*AX-l*AZ,q*AZ+l*AX],
 W=(u,v)=>[u+95*Math.sin(v/330+1)+42*Math.sin(u/210+v/390)+26*Math.sin(v/120),v+120*Math.sin(u/430+.6)+48*Math.sin(v/190+u/270)],
 rad=(u,v)=>Math.hypot((u-CQ)/960,v/1720)+.2*(vn(u/300+3,v/300)-.5),dens=(u,v)=>vn(u/210+11,v/240+4)*.65+vn(u/80,v/80+9)*.35,kind=(u,v)=>vn(u/330+31,v/330+17),ind=(u,v)=>Math.hypot((u-2660)/330,(v+760)/520)<1||Math.hypot((u-3300)/240,(v-1150)/300)<1,
 river=v=>2330+110*Math.sin(v/520)+60*Math.sin(v/230+2);
 // ulice
 const VS=[],US=[];for(let v=-1800;v<1800;v+=rr(52,72))VS.push(v);for(let u=2200;u<4200;u+=rr(100,190))US.push(u);
 // povrch mesta
 const G0=2000,GW=2400,GH=4000,ct=tex(LOW?1024:2048,LOW?1700:3400,(g,w,h)=>{g.scale(w/GW,h/GH);g.translate(-G0,GH/2);
   for(let i=0;i<2600;i++){const u=rr(2100,4300),v=rr(-1900,1900),e=rad(u,v);if(e>1.02)continue;const[a,b]=W(u,v),q=rr(24,80),k=g.createRadialGradient(a,b,0,a,b,q),c=dens(u,v)>.44?['82,92,62','96,96,76','72,86,54'][i%3]:['50,72,38','62,84,42','44,66,34'][i%3];k.addColorStop(0,`rgba(${c},.75)`);k.addColorStop(1,`rgba(${c},0)`);g.fillStyle=k;g.fillRect(a-q,b-q,2*q,2*q)}
   const ln=(f,a,b,c,lw)=>{g.strokeStyle=c;g.lineWidth=lw;g.lineCap='round';let on=false;g.beginPath();for(let t=a;t<=b;t+=14){const[u,v]=f(t);if(rad(u,v)>1.0){on=false;continue}const q=W(u,v);on?g.lineTo(...q):g.moveTo(...q);on=true}g.stroke()};
   for(const v of VS)ln(t=>[t,v],2100,4300,'rgba(98,98,94,.85)',6);for(const u of US)ln(t=>[u,t],-1900,1900,'rgba(104,104,100,.85)',7);ln(t=>[3000+t*.12,t],-1900,1900,'#7d7b76',13);ln(t=>[t,140+(t-3200)*.2],2100,4300,'#7d7b76',13);
   g.strokeStyle='#5c7f93';g.lineWidth=24;g.beginPath();for(let v=-2000;v<=2000;v+=20)g.lineTo(river(v),v);g.stroke()},false);
 {const nu=40,nv=66,P=[],U=[],I=[];for(let j=0;j<=nv;j++)for(let i=0;i<=nu;i++){const q=G0+GW*i/nu,l=-GH/2+GH*j/nv,[x,z]=pos(q,l);P.push(x,HA(x,z)+2.5,z);U.push(i/nu,1-j/nv)}for(let j=0;j<nv;j++)for(let i=0;i<nu;i++){const a=j*(nu+1)+i;I.push(a,a+nu+1,a+1,a+1,a+nu+1,a+nu+2)}
  const g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute(P,3));g.setAttribute('uv',new T.Float32BufferAttribute(U,2));g.setIndex(I);g.computeVertexNormals();const m=new T.Mesh(g,M({map:ct,transparent:true,roughness:1,side:T.DoubleSide,polygonOffset:true,polygonOffsetFactor:-4,polygonOffsetUnits:-4},.2,.55,{k:'cg',col:''}));m.receiveShadow=false;sc.add(m)}
 const wt=(lit,nx,ny,fx,fy)=>tex(nx*24,ny*24,(g,w,h)=>{g.fillStyle=lit?'#000':'#fff';g.fillRect(0,0,w,h);for(let y=0;y<ny;y++)for(let x=0;x<nx;x++){if(lit){if(R()>.42)continue;g.fillStyle=['#ffcf85','#ffb95e','#ffe2ae'][R()*3|0]}else{const v=rr(70,128)|0;g.fillStyle=`rgb(${v},${v+10},${v+20})`}g.fillRect(x*24+12-fx/2,y*24+12-fy/2,fx,fy)}},false);
 const wm=(nx,ny,fx,fy)=>M({map:wt(0,nx,ny,fx,fy),emissive:'#fff',emissiveMap:wt(1,nx,ny,fx,fy),emissiveIntensity:0,roughness:.85},.3,1,{k:'v',col:''});
 mat.city=[wm(4,2,11,13),wm(18,8,13,12),wm(16,3,20,8)];const pl=(o,k)=>M({roughness:.85,...o},.2,.95,{k:'v',col:''}),rm=pl({side:T.DoubleSide}),flat=pl({});
 const bg=new T.BoxGeometry(1,1,1);bg.translate(0,.5,0);
 const roofG=hip=>{const x=.56,z=.6,k=hip?.26:.56,a=[-x,0,z],b=[x,0,z],c=[x,0,-z],d=[-x,0,-z],e=[-k,1,0],f=[k,1,0],g=new T.BufferGeometry();g.setAttribute('position',new T.Float32BufferAttribute([a,b,f,a,f,e,c,d,e,c,e,f,b,c,f,d,a,e].flat(),3));g.computeVertexNormals();return g};
 const Hs=[[],[]],Bl=[],In=[],Tr=[],Lt=[];
 const free=(u,v)=>{const[q,l]=W(u,v);return Math.abs(q-river(l))>38};
 // rodinné domy pozdĺž zakrivených ulíc
 for(const v0 of VS)for(let u=2150;u<4250;u+=rr(14,19.5))for(const sd of[-1,1]){const v=v0+sd*rr(13,17);if(rad(u,v)>.98||!free(u,v))continue;const dn=dens(u,v);if(dn<.31||kind(u,v)>.66||ind(u,v)||R()<.06)continue;if(US.some(q=>Math.abs(q-u)<11)||Math.abs(u-3000-v*.12)<17||Math.abs(v-140-(u-3200)*.2)<17)continue;
   const a=W(u,v),b=W(u+4,v),an=Math.atan2(b[1]-a[1],b[0]-a[0]),[x,z]=pos(...a);Hs[R()<.42?1:0].push([x,z,-(an-.541)+(R()<.35?Math.PI/2:0)+rr(-.08,.08)]);if(R()<.42)Lt.push([x,z,7])}
 // sídliská: skupiny panelákov rôzne natočené
 for(let u=2350;u<4000;u+=62)for(let v=-1500;v<1500;v+=88){if(rad(u,v)>.86||kind(u,v)<=.66||ind(u,v)||!free(u,v)||R()<.16)continue;const a=W(u+rr(-9,9),v+rr(-12,12)),[x,z]=pos(...a),t=R();if(t<.72)Bl.push([x,z,.541+(vn(u/260,v/260+40)>.5?0:Math.PI/2)+rr(-.06,.06),rr(48,78),[14,20,26,26,34][R()*5|0],13]);else Bl.push([x,z,.541+rr(-.1,.1),rr(19,24),rr(36,50),19]);for(let k=0;k<3;k++)Lt.push([x+rr(-30,30),z+rr(-30,30),10])}
 // priemysel
 for(let u=2300;u<3600;u+=88)for(let v=-1350;v<1500;v+=112){if(!ind(u,v)||!free(u,v)||R()<.2)continue;const[x,z]=pos(...W(u+rr(-12,12),v+rr(-14,14)));In.push([x,z,.541+(R()<.5?0:Math.PI/2)+rr(-.05,.05),rr(48,92),rr(8,17),rr(28,54)]);Lt.push([x+20,z,14])}
 // centrum
 for(let i=0;i<150;i++){const a=R()*6.28,d=Math.sqrt(R())*210,u=3020+Math.cos(a)*d,v=170+Math.sin(a)*d*1.3;if(!free(u,v))continue;const[x,z]=pos(...W(u,v));Bl.push([x,z,.541+rr(-.3,.3),rr(16,34),rr(10,19),rr(13,18),1]);Lt.push([x,z,14])}
 // zeleň v meste, brehy rieky a remízky
 for(let i=0;i<(LOW?2000:6500);i++){const u=rr(2150,4250),v=rr(-1850,1850);if(rad(u,v)>1.05||R()<.25&&dens(u,v)>.5)continue;Tr.push(pos(...W(u,v)))}
 for(let v=-2000;v<2000;v+=LOW?16:8)for(const q of[-1,1])Tr.push(pos(river(v)+q*rr(18,40),v+rr(-6,6)));
 for(let i=0;i<(LOW?40:110);i++){const q=rr(2100,4700),l=rr(-3000,3000),a=rr(-.3,.6),n=rr(8,26);if(Math.hypot((q-CQ)/1050,l/1850)<1)continue;for(let k=0;k<n;k++)Tr.push(pos(q+Math.cos(a)*k*13+rr(-5,5),l+Math.sin(a)*k*13+rr(-5,5)))}
 // dedinky v kotline
 for(const[q0,l0,n,rd]of[[2500,-2250,90,190],[2550,2150,110,210],[4350,-1500,80,190],[4420,900,90,200],[4100,2350,80,190],[3700,-2700,70,170]])for(let i=0;i<n;i++){const a=R()*6.28,d=Math.sqrt(R())*rd,[x,z]=pos(q0+Math.cos(a)*d,l0+Math.sin(a)*d*1.5);Hs[R()<.4?1:0].push([x,z,R()*3]);Tr.push([x+rr(-16,16),z+rr(-16,16)]);if(R()<.5)Lt.push([x,z,7])}
 const o=new T.Object3D(),c=new T.Color(),IM=(g,m,n)=>{const k=new T.InstancedMesh(g,m,n);k.frustumCulled=false;sc.add(k);return k},pick=a=>a[R()*a.length|0],
  wc=['#efe6d2','#f4f0e6','#e8d6ae','#e6cdb2','#dfe2dc','#efe0c4','#d8c7a8','#e9e2da'],rc=['#93503a','#7f4030','#a35f44','#6b4236','#4c5258','#8a4835','#6f4a3a','#ab6a4a','#4e3d36'];
 Hs.forEach((L,ti)=>{if(LOW&&L.length>1700){L.sort(()=>R()-.5);L.length=1700}const B=IM(bg,mat.city[0],L.length),Rf=IM(roofG(ti),rm,L.length);L.forEach(([x,z,an],i)=>{const w=rr(11.5,16.5),d=rr(10,13),h=rr(5,8.6),y=HA(x,z);o.position.set(x,y-1.5,z);o.rotation.set(0,an,0);o.scale.set(w,h+1.5,d);o.updateMatrix();B.setMatrixAt(i,o.matrix);B.setColorAt(i,c.set(pick(wc)));o.position.y=y+h-.05;o.scale.set(w,rr(3.8,6),d);o.updateMatrix();Rf.setMatrixAt(i,o.matrix);Rf.setColorAt(i,c.set(pick(rc)).multiplyScalar(rr(.85,1.12)))})});
 const box3=(L,mt,cols,top)=>{const B=IM(bg,mt,L.length),F=IM(bg,flat,L.length);L.forEach(([x,z,an,w,h,d],i)=>{const y=HA(x,z);o.position.set(x,y-2,z);o.rotation.set(0,an,0);o.scale.set(w,h+2,d);o.updateMatrix();B.setMatrixAt(i,o.matrix);B.setColorAt(i,c.set(pick(cols)));o.position.y=y+h;o.scale.set(w+.8,1.1,d+.8);o.updateMatrix();F.setMatrixAt(i,o.matrix);F.setColorAt(i,c.set(pick(top)))})};
 box3(Bl,mat.city[1],['#ece4d2','#e6d3a8','#d9dfe2','#ecc9a6','#dcd6ca','#e3dcc0','#cfd8d2'],['#7c7d7c','#8b8a86','#6f7274']);box3(In,mat.city[2],['#d5d8d8','#c4cbd0','#dad3c4','#b9a08c','#cdd3cf'],['#a9aeb0','#8f9698','#b8b9b4','#7f6a5e']);
 // nadstavby výťahov
 {const L=Bl.filter(b=>b[4]>18&&!b[6]),F=IM(bg,flat,L.length);L.forEach(([x,z,an,w,h],i)=>{o.position.set(x,HA(x,z)+h,z);o.rotation.set(0,an,0);o.scale.set(6,4,5);o.updateMatrix();F.setMatrixAt(i,o.matrix);F.setColorAt(i,c.set('#c9c6bd'))})}
 // komíny s pruhmi, kostoly
 const put=(q,l,g,m,sx,sy,sz,dy=0,dx=0)=>{const[x,z]=pos(q+dx,l),k=new T.Mesh(g,m);k.position.set(x,HA(...pos(q,l))-1+dy,z);k.rotation.y=.541;k.scale.set(sx,sy,sz);k.frustumCulled=false;sc.add(k)},cg=new T.CylinderGeometry(.9,1,1,18);cg.translate(0,.5,0);const py=new T.ConeGeometry(.72,1,4);py.rotateY(Math.PI/4);py.translate(0,.5,0);
 const wh=pl({color:'#eee9df'}),rd=pl({color:'#a94a3c'}),cu=pl({color:'#5d8574'}),bk=pl({color:'#a0705a'});
 for(let i=0;i<9;i++)put(2720,-700,cg,i>4&&i%2?rd:wh,5.2-i*.28,17,5.2-i*.28,i*17);for(let i=0;i<4;i++)put(3330,1180,cg,i==3?rd:bk,3.2-i*.2,13,3.2-i*.2,i*13);
 put(2660,-640,bg,bk,58,34,30);put(2700,-600,bg,wh,34,24,40);
 for(const[q,l,k]of[[3040,190,1.25],[2860,820,1],[3480,-520,1],[2500,-2250,.8],[2550,2150,.8],[4420,900,.8]]){put(q,l,bg,wh,9*k,34*k,9*k);put(q,l,py,cu,10.5*k,19*k,10.5*k,34*k);put(q,l,bg,wh,32*k,14*k,15*k,0,19*k);put(q,l,roofG(0),rd,32*k,9*k,15*k,14*k,19*k)}
 // stromy
 {const tg=new T.IcosahedronGeometry(1,1),pp=tg.attributes.position;for(let i=0;i<pp.count;i++){const f=1+.22*Math.sin(pp.getX(i)*7+pp.getY(i)*9)*Math.cos(pp.getZ(i)*8);pp.setXYZ(i,pp.getX(i)*f,pp.getY(i)*f*1.15+.9,pp.getZ(i)*f)}tg.computeVertexNormals();const cn=new T.ConeGeometry(.8,2.8,7);cn.translate(0,1.4,0);
  const A=[],B=[];Tr.forEach(t=>(R()<.78?A:B).push(t));for(const[L,g]of[[A,tg],[B,cn]]){const m=IM(g,M({roughness:1},.35,.45,{k:'v',col:''}),L.length);L.forEach(([x,z],i)=>{const h=rr(3.6,7.2);o.position.set(x,HA(x,z)-.5,z);o.rotation.set(0,R()*6,0);o.scale.set(h*rr(.8,1.15),h,h*rr(.8,1.15));o.updateMatrix();m.setMatrixAt(i,o.matrix);m.setColorAt(i,c.setHSL(rr(.22,.33),rr(.25,.4),rr(.07,.16)))})}}
 // večerné svetlá
 const lp=[],lc=[];for(const[x,z,h]of Lt){lp.push(x,HA(x,z)+h,z);const w=rr(.5,1);lc.push(w,w*rr(.7,.86),w*rr(.36,.62))}const pg=new T.BufferGeometry();pg.setAttribute('position',new T.Float32BufferAttribute(lp,3));pg.setAttribute('color',new T.Float32BufferAttribute(lc,3));groups.lights=new T.Points(pg,new T.PointsMaterial({vertexColors:true,size:1.6*Math.min(devicePixelRatio,1.5),sizeAttenuation:false,fog:false,transparent:true,toneMapped:false}));groups.lights.frustumCulled=false;groups.lights.visible=false;sc.add(groups.lights);
 window.__n=[Hs[0].length+Hs[1].length,Bl.length,In.length,Tr.length,Lt.length];
}
/* oheň – horí večer */
{const g=new T.Group(),fm=(c,o)=>new T.MeshBasicMaterial({color:c,transparent:true,opacity:o,blending:T.AdditiveBlending,depthWrite:false,fog:false});for(let i=0;i<13;i++){const h=rr(.5,1.25),k=new T.ConeGeometry(rr(.09,.2),h,8,4,true),p=k.attributes.position;for(let j=0;j<p.count;j++){const y=p.getY(j)/h+.5;p.setX(j,p.getX(j)+Math.sin(y*4+i)*.07*y);p.setZ(j,p.getZ(j)+Math.cos(y*5+i*2)*.06*y)}const m=new T.Mesh(k,fm(['#ff6a14','#ff9a2a','#ffd060'][i%3],[.5,.55,.7][i%3]));const a=R()*6.3,d=R()*.24;m.position.set(Math.cos(a)*d,.15+h/2,Math.sin(a)*d);g.add(m)}
 const l=new T.PointLight('#ff8a35',55,17,1.7);l.position.y=1.2;g.add(l);g.position.set(PX,H(PX,PZ),PZ);g.visible=false;groups.fire=g;sc.add(g)}

const skyU={a:{value:new T.Color()},b:{value:new T.Color()},n:{value:0}};
sc.add(new T.Mesh(new T.SphereGeometry(13500,32,16),new T.ShaderMaterial({side:T.BackSide,depthWrite:false,uniforms:skyU,vertexShader:'varying vec3 d;void main(){d=position;gl_Position=projectionMatrix*modelViewMatrix*vec4(position,1.);}',
 fragmentShader:`varying vec3 d;uniform vec3 a,b;uniform float n;float h(vec2 p){return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5);}float ns(vec2 p){vec2 i=floor(p),f=fract(p);f=f*f*(3.-2.*f);return mix(mix(h(i),h(i+vec2(1,0)),f.x),mix(h(i+vec2(0,1)),h(i+vec2(1,1)),f.x),f.y);}
 void main(){vec3 v=normalize(d);float t=clamp(v.y,0.,1.);vec3 c=mix(b,a,pow(t,.55));vec2 p=v.xz/(t+.18)*1.6;p*=.8;vec2 wv=vec2(ns(p*1.7),ns(p*1.7+9.))*.35;p+=wv;float f=0.,am=.5;vec2 q=p;for(int i=0;i<6;i++){f+=am*ns(q);q=q*2.07+3.1;am*=.5;}float g2=0.;am=.5;q=p+vec2(-.06,.12);for(int i=0;i<4;i++){g2+=am*ns(q);q=q*2.07+3.1;am*=.5;}float k=smoothstep(.47,.68,f)*smoothstep(.03,.2,t);float li=clamp(.62+(f-g2)*2.6,0.,1.);vec3 cc=mix(mix(vec3(.66,.71,.79),vec3(1.),li),mix(vec3(.2,.2,.3),vec3(.85,.5,.42),li*.7),n);c=mix(c,cc,k*.92);gl_FragColor=vec4(c,1.);
 #include <colorspace_fragment>
 }`})));
const hemi=new T.HemisphereLight('#cfe2f5','#7d7a55',1),sun=new T.DirectionalLight('#fff',3);sc.add(hemi,sun,sun.target);
sun.castShadow=true;const sm=2048;sun.shadow.mapSize.set(sm,sm);Object.assign(sun.shadow.camera,{left:-78,right:78,top:62,bottom:-62,near:20,far:330});sun.shadow.bias=-.0004;sun.shadow.normalBias=.06;sun.target.position.set(14,0,8);sun.shadow.radius=1.6;
const sky=(LOW?[[-60,120,40],[80,110,70]]:[[-120,90,60],[110,95,70],[10,150,-40],[-30,70,140],[60,80,130]]).map(q=>{const l=new T.DirectionalLight('#cfe0f5',1);l.position.set(...q);l.target=sun.target;l.castShadow=false;l.shadow.mapSize.set(256,256);Object.assign(l.shadow.camera,{left:-66,right:66,top:56,bottom:-56,near:10,far:330});l.shadow.radius=4.5;l.shadow.bias=-.001;l.shadow.normalBias=.12;sc.add(l);return l});
groups.tent.visible=false;
const pm=new T.PMREMGenerator(ren),cubeRT=new T.WebGLCubeRenderTarget(256,{type:T.HalfFloatType,generateMipmaps:true,minFilter:T.LinearMipmapLinearFilter}),cube=new T.CubeCamera(.5,14500,cubeRT);cube.position.set(12,3.5,27);sc.add(cube);let envT=null;
const lamps=[[10.6,1,8.6],[45,-.9,11.2],[-17,2.4,0],[84,-.2,41]].map(p=>{const l=new T.PointLight('#ffc070',0,26,1.6);l.position.set(...p);sc.add(l);return l});

const cam=new T.PerspectiveCamera(42,1,.9,15000),ctl=new OrbitControls(cam,ren.domElement);
Object.assign(ctl,{enableDamping:true,dampingFactor:.08,maxPolarAngle:1.53,minDistance:3,maxDistance:650,panSpeed:1.3,screenSpacePanning:true,autoRotateSpeed:.7,zoomToCursor:false});
let dirty=true,moved=0,hi=true;const DPR=Math.min(devicePixelRatio,3),DPRM=Math.min(devicePixelRatio,2);let rq=1,fAvg=16,fLast=0;const applyR=()=>{const r=hi?DPR:DPRM*rq;if(Math.abs(r-ren.getPixelRatio())<.01)return;ren.setPixelRatio(r);ren.setSize(innerWidth,innerHeight,false)},setR=h=>{if(h===hi)return;hi=h;if(groups.grass)groups.grass.visible=h||rq>=.85;applyR()};ctl.addEventListener('change',()=>{const y=HA(cam.position.x,cam.position.z)+1.2;if(cam.position.y<y)cam.position.y=y;{const t=ctl.target;t.x=Math.min(360,Math.max(-360,t.x));t.z=Math.min(360,Math.max(-360,t.z));t.y=Math.min(140,Math.max(-140,t.y))}dirty=true});

let night=false,snow=false;
function mood(){
  uSnow.value=snow?1:0;mat.city.forEach(m=>m.color.set(snow?'#a39c92':'#fff'));
  if(night){sun.color.set('#ff9a66');sun.intensity=.55;sun.position.set(-120,34,70);hemi.color.set('#6f86c4');hemi.groundColor.set('#3a3a4a');hemi.intensity=.35;skyU.a.value.set('#1b2a55');skyU.b.value.set('#e59a77');sc.fog.color.set('#7f7a92');mat.city.forEach(m=>m.emissiveIntensity=1.1);mat.glass.emissiveIntensity=1.25;ren.toneMappingExposure=1.05;}
  else{sun.color.set('#fff0d8');sun.intensity=4.3;sun.position.set(-22,118,112);hemi.color.set('#cfe2f5');hemi.groundColor.set('#8b8763');hemi.intensity=.35;skyU.a.value.set('#3a74b8');skyU.b.value.set('#c9dcea');sc.fog.color.set(snow?'#c3d2e2':'#98b8dc');mat.city.forEach(m=>m.emissiveIntensity=0);mat.glass.emissiveIntensity=0;ren.toneMappingExposure=.78;}
  skyU.n.value=night?1:0;groups.lights.visible=groups.fire.visible=night;lamps.forEach(l=>{l.intensity=night?60:0;l.visible=night});
  sky.forEach(l=>{l.intensity=(night?.16:.42)*(LOW?2.2:1);l.color.set(night?'#7f92cf':'#cfe0f5')});sc.environment=null;ren.shadowMap.needsUpdate=true;cube.update(ren,sc);envT?.dispose();envT=pm.fromCubemap(cubeRT.texture);sc.environment=envT.texture;
  ren.shadowMap.needsUpdate=true;dirty=true}

const views={'Celý areál':[[-31,35,70],[11,3,-7]],'Výhľad':[[-60,50,62],[88,6,-39]],'Hlavná budova':[[-16,3.2,33],[1,4.2,2]],'Vchod':[[22,2.2,25],[9.5,2,4]],'Schodisko':[[37.5,.6,21.5],[23,-1.8,9.5]],'Terasa':[[-31,6.5,27],[-22,1.4,2]],'Ohnisko':[[-37.6,2.5,18.4],[-45,.5,10.4]],'Budova s balkónom':[[56,-1.4,25],[42,1.4,3]],'Z parkoviska':[[68,5,42],[27,1,4]],'Brána':[[101,-.6,47.5],[80,-.6,39.5]],'Mesto':[[24,64,-2],[88,47,-41]],'Zhora':[[16,98,34],[13,0,6]]};
let fly=null;const calm=matchMedia('(prefers-reduced-motion:reduce)').matches;
function go(n,now){const[p,t]=views[n].map(q=>V(...q));if(cam.aspect<1)p.sub(t).multiplyScalar(Math.min(2.7,1.3/cam.aspect)).add(t);
  document.querySelectorAll('#views button').forEach(b=>{const on=b.textContent===n;b.setAttribute('aria-pressed',on);if(on&&!now){const v=$('views');v.scrollTo({left:b.offsetLeft-(v.clientWidth-b.offsetWidth)/2,behavior:'smooth'})}});
  if(now||calm){cam.position.copy(p);ctl.target.copy(t);ctl.update();fly=null;dirty=true}else fly={p0:cam.position.clone(),t0:ctl.target.clone(),p,t,s:performance.now()}}
for(const n in views){const b=document.createElement('button');b.textContent=n;b.onclick=()=>go(n);$('views').append(b)}
{const v=$('views'),fd=()=>{v.classList.toggle('fade-l',v.scrollLeft>6);v.classList.toggle('fade-r',v.scrollLeft+v.clientWidth<v.scrollWidth-6)};v.addEventListener('scroll',fd,{passive:true});addEventListener('resize',fd);fd();setTimeout(fd,300)}
const tog=(id,f)=>$(id).onclick=e=>{const v=e.currentTarget.getAttribute('aria-pressed')!=='true';e.currentTarget.setAttribute('aria-pressed',v);f(v)};
tog('spin',v=>ctl.autoRotate=v);
tog('pan',v=>{ctl.mouseButtons.LEFT=v?T.MOUSE.PAN:T.MOUSE.ROTATE;ctl.mouseButtons.RIGHT=v?T.MOUSE.ROTATE:T.MOUSE.PAN;ctl.touches.ONE=v?T.TOUCH.PAN:T.TOUCH.ROTATE});
const keys={};addEventListener('keydown',e=>{if(e.key==='Shift')keys.Shift=1;if(e.ctrlKey||e.metaKey||e.altKey)return;const k=e.key.length===1?e.key.toLowerCase():e.key;if('wasdqe'.includes(k)&&k.length===1||k.startsWith('Arrow')){keys[k]=1;fly=null;const h=$('hint');if(h)h.style.opacity=0;e.preventDefault()}});
addEventListener('keyup',e=>{delete keys[e.key.length===1?e.key.toLowerCase():e.key];delete keys.shift});addEventListener('blur',()=>{for(const k in keys)delete keys[k]});
let kT=0;const _f=V(0,0,0),_r=V(0,0,0),_d=V(0,0,0);
function keyMove(nw){const dt=Math.min(.05,(nw-kT)/1000||.016);kT=nw;if(!Object.keys(keys).length)return;
  _f.subVectors(ctl.target,cam.position);_f.y=0;if(_f.lengthSq()<1e-6)_f.set(0,0,-1);_f.normalize();_r.set(-_f.z,0,_f.x);_d.set(0,0,0);
  if(keys.w||keys.ArrowUp)_d.add(_f);if(keys.s||keys.ArrowDown)_d.addScaledVector(_f,-1);if(keys.d||keys.ArrowRight)_d.add(_r);if(keys.a||keys.ArrowLeft)_d.addScaledVector(_r,-1);if(keys.e)_d.y+=1;if(keys.q)_d.y-=1;
  if(_d.lengthSq()){const sp=(ctl.getDistance()*.7+10)*dt*(keys.Shift?3:1);_d.normalize().multiplyScalar(sp);cam.position.add(_d);ctl.target.add(_d);dirty=true}}
tog('night',v=>{night=v;mood()});tog('snow',v=>{snow=v;mood()});tog('tent',v=>{groups.tent.visible=v;ren.shadowMap.needsUpdate=true;dirty=true});
ctl.addEventListener('start',()=>{$('hint').style.opacity=0;fly=null;document.querySelectorAll('#views button').forEach(b=>b.setAttribute('aria-pressed',false))});
function size(){cam.aspect=innerWidth/innerHeight;cam.updateProjectionMatrix();ren.setSize(innerWidth,innerHeight,false);dirty=true}
addEventListener('resize',size);size();mood();go('Celý areál',true);
/* Veľké sady (stromy, tráva) rozdelíme na sektory okolo hotela: prehliadač kreslí len tie, ktoré sú v zábere */
function chunkify(m,S=16,bands=[160,700]){
  const N=m.count,A=m.instanceMatrix.array,C=m.instanceColor?m.instanceColor.array:null,buckets=new Map();
  for(let i=0;i<N;i++){const x=A[i*16+12],z=A[i*16+14],r=Math.hypot(x,z);let b=0;while(b<bands.length&&r>bands[b])b++;
    const k=b*S+Math.min(S-1,Math.floor((Math.atan2(z,x)+Math.PI)/(2*Math.PI)*S));(buckets.get(k)||buckets.set(k,[]).get(k)).push(i)}
  const g=new T.Group();g.name=m.name||'sada';g.visible=m.visible;
  for(const ids of buckets.values()){
    const c=new T.InstancedMesh(m.geometry,m.material,ids.length);ids.forEach((i,j)=>{c.instanceMatrix.array.set(A.subarray(i*16,i*16+16),j*16);if(C)c.setColorAt(j,new T.Color(C[i*3],C[i*3+1],C[i*3+2]))});
    c.instanceMatrix.needsUpdate=true;if(c.instanceColor)c.instanceColor.needsUpdate=true;
    c.castShadow=m.castShadow;c.receiveShadow=m.receiveShadow;c.computeBoundingSphere();c.boundingSphere.radius+=8;c.frustumCulled=true;g.add(c)}
  const p=m.parent;p.remove(m);p.add(g);if(groups.grass===m)groups.grass=g;return g}
for(const m of sc.children.filter(o=>o.isInstancedMesh&&o.count>=600&&o.frustumCulled===false))chunkify(m);
const draw=()=>ren.render(sc,cam);
function loop(){keyMove(performance.now());if(fly){const k=Math.min(1,(performance.now()-fly.s)/1400),e=k*k*(3-2*k);cam.position.lerpVectors(fly.p0,fly.p,e);cam.position.y+=Math.sin(e*Math.PI)*fly.p0.distanceTo(fly.p)*.12;ctl.target.lerpVectors(fly.t0,fly.t,e);if(k===1)fly=null;dirty=true}
  ctl.update();const nw=performance.now();if(dirty){dirty=false;moved=nw;setR(false);if(fLast&&nw-fLast<250){fAvg=fAvg*.9+(nw-fLast)*.1;const nq=fAvg>30?Math.max(.6,rq-.1):fAvg<20?Math.min(1,rq+.05):rq;if(nq!==rq){rq=nq;if(groups.grass)groups.grass.visible=hi||rq>=.85;applyR()}}draw();fLast=nw}else if(!hi&&nw-moved>50){setR(true);draw();fLast=0}if(!window.__stop)requestAnimationFrame(loop)}
window.__dbg={T,sc,groups,nearI,lfI,go,draw,ren,cam,ctl,mood};
draw();const m=$('msg');m.style.opacity=0;setTimeout(()=>m.remove(),600);setTimeout(()=>{const q=$('hint');if(q)q.style.opacity=0},7000);loop();
</script></body></html>