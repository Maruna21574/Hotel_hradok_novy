/* Generuje OG obrázky (1200x630 JPG) a favicony. Spustenie: node tools/seo-assets.cjs  (vyžaduje Google Chrome) */
const {spawn}=require('child_process');const fs=require('fs');const path=require('path');
const ROOT=path.resolve(__dirname,'..').replace(/\\/g,'/');
const IMG='file:///'+ROOT+'/assets/img/', FONT='file:///'+ROOT+'/assets/fonts/';
const PAGES=[
 ['home','Prenájom celého hotela v Malej Fatre','Svadby, firemné akcie, oslavy a tábory v absolútnom súkromí','hotel-noc-1600'],
 ['sluzby','Služby pre vašu akciu','Svadby · firemné akcie · oslavy · detské tábory','svadba-2-1600'],
 ['vybavenie','Vybavenie hotela','Wellness, vináreň, herňa, záhrada a ďalšie','wellness-03-1600'],
 ['rezervacia','Rezervácia a nezáväzný dopyt','Ozveme sa vám s ponukou na mieru','svadba-3-1600'],
 ['konfigurator','Plánovač akcie','Zostavte si akciu a získajte nezáväznú ponuku','svadba-1-1600'],
 ['o-nas','O nás','Rodinný horský hotel v Bystričke pod Malou Fatrou','hotel-den-1600'],
 ['lokalita','Lokalita a tipy na výlety','10 minút od Martina, v srdci Malej Fatry','okolie-zelena-voda-1600'],
 ['kontakt','Kontakt','Bystrička, Malá Fatra · +421 905 500 950','hotel-den-1600'],
 ['caste-otazky','Časté otázky','Všetko o prenájme celého hotela','hotel-den-1600'],
 ['galeria','Fotogaléria','Izby, wellness, jedáleň, svadby aj okolie','exterier-01-1600'],
 ['recenzie','Recenzie hostí','Skúsenosti tých, ktorí si hotel prenajali','svadba-2-1600'],
 ['3d-model','3D model hotela','Prezrite si hotel a areál zo všetkých strán','hotel-den-1600'],
 ['gdpr','Ochrana osobných údajov','Hotel Hrádok · GDPR','hotel-den-1600'],
 ['cookies','Používanie cookies','Hotel Hrádok','hotel-den-1600'],
 ['sluzby-svadby','Svadba v prírode','Prenájom celého hotela pre vašu svadbu','svadba-2-1600'],
 ['sluzby-firmy','Firemné akcie','Teambuilding, školenia a firemné oslavy','firma-3-1600'],
 ['sluzby-oslavy','Oslavy','Narodeniny, výročia a rodinné stretnutia','oslava-1-1600'],
 ['sluzby-tabory','Detské tábory a sústredenia','Celý hotel a areál len pre vašu skupinu','tabor-1-1600'],
 ['vybavenie-ubytovanie','Ubytovanie','12 izieb a 39 lôžok','ubytovanie-15-1600'],
 ['vybavenie-spolocenska-miestnost','Spoločenská miestnosť','Priestor na obrad, oslavu aj prednášky','spolocenska-01-1600'],
 ['vybavenie-jedalen','Jedáleň','Stravovanie pre celú vašu skupinu','jedalen-02-1600'],
 ['vybavenie-kuchyna','Plne vybavená kuchyňa','Pre vlastný catering alebo spoločné varenie','kuchyna-01-1600'],
 ['vybavenie-vinaren','Vináreň','Posedenie pri víne priamo v hoteli','vinaren-01-1600'],
 ['vybavenie-bar','Bar','Atmosféra na večer, ktorý si zapamätáte','bar-01-1600'],
 ['vybavenie-herna','Herňa','Biliard, šípky a stolný tenis','herna-02-1600'],
 ['vybavenie-detsky-kutik','Detský kútik','Priestor pre najmenších hostí','detsky-kutik-01-1600'],
 ['vybavenie-wellness','Súkromné wellness','Sauny a vírivka len pre vašu skupinu','wellness-03-1600'],
 ['vybavenie-zahrada-gril','Záhrada a ohnisko','Gril, ohnisko a priestor v prírode','zahrada-04-1600'],
];
const html=(t,s,img)=>`<!doctype html><meta charset=utf-8><style>
@font-face{font-family:J;src:url(${FONT}jakarta-latin-ext.woff2);font-weight:300 800}
@font-face{font-family:J;src:url(${FONT}jakarta-latin.woff2);font-weight:300 800}
@font-face{font-family:C;src:url(${FONT}cormorant-normal-latin.woff2);font-weight:600}
@font-face{font-family:C;font-style:italic;src:url(${FONT}cormorant-italic-latin.woff2);font-weight:500}
*{margin:0;box-sizing:border-box}body{width:1200px;height:630px;overflow:hidden;position:relative;background:#09382b;font-family:J,sans-serif;color:#fff}
.bg{position:absolute;inset:0;background:url(${IMG}${img}.webp) center/cover}
.sh{position:absolute;inset:0;background:linear-gradient(180deg,rgba(5,30,22,.55) 0,rgba(5,30,22,0) 32%,rgba(5,30,22,.2) 52%,rgba(5,30,22,.92) 100%)}
.logo{position:absolute;left:56px;top:44px;text-align:left}.logo b{display:block;font:600 52px/1 C,serif;letter-spacing:.01em}.logo i{display:block;font:italic 500 22px/1.2 C,serif;color:#ffe29a;margin-top:2px}
.st{position:absolute;left:56px;top:28px;color:#ffc83d;font-size:14px;letter-spacing:6px;display:none}
.cp{position:absolute;left:56px;right:56px;bottom:48px}.cp h1{font:700 62px/1.06 J,sans-serif;letter-spacing:-.02em;text-shadow:0 2px 24px rgba(0,0,0,.4);max-width:1040px}.cp p{margin-top:14px;font:500 27px/1.3 J,sans-serif;color:#e8f3ee}
.bar{position:absolute;left:0;right:0;bottom:0;height:10px;background:#ffc83d}
.url{position:absolute;right:56px;top:52px;font:600 20px J,sans-serif;color:#fff;background:rgba(9,56,43,.65);padding:9px 18px;border-radius:99px;border:1px solid rgba(255,255,255,.25)}
</style><div class=bg></div><div class=sh></div><div class=logo><b>Hrádok</b><i>Horský hotel · Malá Fatra</i></div><div class=url>hotelhradok.eu</div>
<div class=cp><h1>${t}</h1><p>${s}</p></div><div class=bar></div>`;
const fav=(bg,r,pad)=>`<!doctype html><body style="margin:0;background:transparent"><svg xmlns="http://www.w3.org/2000/svg" width="512" height="512" viewBox="0 0 48 48"><rect width="48" height="48" rx="${r}" fill="${bg}"/><text x="24" y="${35+pad}" text-anchor="middle" font-family="Georgia,'Times New Roman',serif" font-weight="700" font-size="${30-pad*1.4}" fill="#ffc83d">H</text></svg>`;
const sleep=ms=>new Promise(r=>setTimeout(r,ms));
(async()=>{
 const ch=spawn('C:/Program Files/Google/Chrome/Application/chrome.exe',['--headless=new','--allow-file-access-from-files','--remote-debugging-port=9494','--user-data-dir='+process.env.TEMP+'/shot/fm4','--hide-scrollbars','about:blank'],{stdio:'ignore'});
 setTimeout(()=>{ch.kill();process.exit(1)},300000);
 await sleep(3000);const tabs=await (await fetch('http://127.0.0.1:9494/json')).json();const ws=new WebSocket(tabs.find(t=>t.type==='page').webSocketDebuggerUrl);await new Promise(r=>ws.onopen=r);
 let id=0;const pend={};ws.onmessage=e=>{const m=JSON.parse(e.data);if(m.id&&pend[m.id])pend[m.id](m)};
 const send=(method,params={})=>new Promise(r=>{const i=++id;pend[i]=r;ws.send(JSON.stringify({id:i,method,params}))});
 const tmp=process.env.TEMP.replace(/\\/g,'/')+'/seo_tmp.html';
 const shot=async(h,w,hh,fmt,out,omit)=>{fs.writeFileSync(tmp,h);await send('Emulation.setDeviceMetricsOverride',{width:w,height:hh,deviceScaleFactor:1,mobile:false});
  if(omit)await send('Emulation.setDefaultBackgroundColorOverride',{color:{r:0,g:0,b:0,a:0}});
  await send('Page.navigate',{url:'file:///'+tmp});await sleep(900);
  const s=await send('Page.captureScreenshot',{format:fmt,quality:84,clip:{x:0,y:0,width:w,height:hh,scale:1}});fs.writeFileSync(out,Buffer.from(s.result.data,'base64'))};
 for(const [slug,t,s,img] of PAGES){ if(!fs.existsSync(ROOT+'/assets/img/'+img+'.webp')){console.log('chyba obrazok',img);continue}
  await shot(html(t,s,img),1200,630,'jpeg',ROOT+'/assets/img/og/'+slug+'.jpg');console.log('og',slug)}
 // favicony
 const out=ROOT+'/assets/img/icons';fs.mkdirSync(out,{recursive:true});
 for(const [n,sz,bg,r,pad] of [['icon-512',512,'#09382b',10,0],['icon-192',192,'#09382b',10,0],['apple-touch-icon',180,'#09382b',0,0],['maskable-512',512,'#09382b',0,4],['favicon-32',32,'#09382b',10,0],['favicon-16',16,'#09382b',10,0],['favicon-48',48,'#09382b',10,0]]){
  await shot(fav(bg,r,pad).replace('width="512" height="512"',`width="${sz}" height="${sz}"`),sz,sz,'png',out+'/'+n+'.png',true);console.log('icon',n)}
 // favicon.ico (PNG v ICO) 16/32/48
 const pngs=[16,32,48].map(s=>fs.readFileSync(out+'/favicon-'+s+'.png'));
 const head=Buffer.alloc(6);head.writeUInt16LE(1,2);head.writeUInt16LE(pngs.length,4);
 let off=6+16*pngs.length;const ents=[];pngs.forEach((p,i)=>{const e=Buffer.alloc(16);const s=[16,32,48][i];e[0]=s;e[1]=s;e.writeUInt16LE(1,4);e.writeUInt16LE(32,6);e.writeUInt32LE(p.length,8);e.writeUInt32LE(off,12);off+=p.length;ents.push(e)});
 fs.writeFileSync(ROOT+'/favicon.ico',Buffer.concat([head,...ents,...pngs]));
 fs.copyFileSync(out+'/icon-512.png',ROOT+'/assets/img/logo-512.png');
 ch.kill();process.exit(0)})();
