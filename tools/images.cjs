// Spusti: node tools/images.cjs  — vytvorí optimalizované WebP (800 a 1600 px) z priečinka pics/
const fs=require('fs'),path=require('path'),{spawnSync}=require('child_process');
const src='pics',out='assets/img';
const root={hradok_den:'hotel-den',hradok_noc:'hotel-noc',hradok_50:'oslava-1',hradok_50_1:'oslava-2',hradok_svadba:'svadba-1',hradok_svadba_5:'svadba-2',hradok_svadba_dialka:'svadba-3',hradok_tabor:'tabor-1',hradok_tabor_2:'tabor-2',hradok_tabor_3:'tabor-3',hradok_team:'firma-1',hradok_team_1:'firma-2',hradok_team_2:'firma-3'};
const dirs={ubytovanie:'ubytovanie',bar:'bar',detsky_kutik:'detsky-kutik',herna:'herna',jedalen:'jedalen',kuchyna:'kuchyna',spolocenska_miestnost:'spolocenska',vinaren:'vinaren',vonkajsia_zahrada:'zahrada',welness:'wellness',hotel_hradok:'exterier'};
const jobs=[];
for(const [k,v] of Object.entries(root))jobs.push([`${src}/${k}.webp`,v]);
const num=s=>parseInt((s.match(/-(\d+)\.webp$/)||s.match(/(\d+)\.webp$/)||[0,0])[1]);
for(const [d,v] of Object.entries(dirs)){const fs_=fs.readdirSync(`${src}/${d}`).sort((a,b)=>num(a)-num(b));fs_.forEach((f,i)=>jobs.push([`${src}/${d}/${f}`,`${v}-${String(i+1).padStart(2,'0')}`]));}
for(const [f,n] of jobs)for(const w of [800,1600]){
  const o=`${out}/${n}-${w}.webp`; if(fs.existsSync(o))continue;
  const r=spawnSync('ffmpeg',['-loglevel','error','-y','-i',f,'-vf',`scale='min(${w},iw)':-2`,'-c:v','libwebp','-quality','76','-compression_level','6',o]);
  if(r.status)console.log('ERR',f,r.stderr+'');
}
// OG obrázok 1200x630
spawnSync('ffmpeg',['-loglevel','error','-y','-i',`${src}/hradok_noc.webp`,'-vf','scale=1200:630:force_original_aspect_ratio=increase,crop=1200:630','-c:v','libwebp','-quality','80',`${out}/og-image.webp`]);
spawnSync('ffmpeg',['-loglevel','error','-y','-i',`${src}/hradok_noc.webp`,'-vf','scale=1200:630:force_original_aspect_ratio=increase,crop=1200:630','-q:v','4',`${out}/og-image.jpg`]);
console.log(jobs.length,'obrázkov');
