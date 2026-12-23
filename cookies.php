<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$meta = ['title' => 'Používanie cookies | Hotel Hrádok', 'desc' => 'Podrobné informácie o cookies a službách tretích strán na webe Hotela Hrádok. Web nepoužíva analytické ani marketingové cookies a nenastavuje žiadne cookies návštevníkom.', 'path' => '/cookies', 'crumbs' => [['Cookies']]];
include ROOT . '/inc/header.php';
page_hero('Používanie <em>cookies</em>', 'Presne a zrozumiteľne o tom, čo si tento web ukladá vo vašom prehliadači a ktoré služby tretích strán sa môžu pri návšteve zapojiť.', 'hotel-noc', [['Cookies']], 'Cookies', 'Hotel Hrádok večer');
$mail = '<a href="mailto:' . e($SITE['email']) . '">' . e($SITE['email']) . '</a>';
?>
<section class="section">
  <div class="container prose">
    <p class="lead"><strong>Stručne:</strong> náš web nenastavuje žiadne cookies návštevníkom, nepoužíva analytiku ani reklamu a nesleduje vás. Jediné, čo sa môže pri návšteve stránky s mapou stať, je, že vám cookies nastaví služba Google Maps. Nižšie nájdete všetky podrobnosti. Platí od 23. decembra 2026.</p>

    <nav class="toc" aria-label="Obsah stránky">
      <b>Obsah</b>
      <ol>
        <li><a href="#co-su">Čo sú cookies</a></li>
        <li><a href="#nase">Cookies a úložisko, ktoré používame my</a></li>
        <li><a href="#treti">Služby tretích strán na webe</a></li>
        <li><a href="#nepouzivame">Čo nepoužívame</a></li>
        <li><a href="#pravny-zaklad">Právny základ a súhlas</a></li>
        <li><a href="#sprava">Ako cookies spravovať a vymazať</a></li>
        <li><a href="#kontakt">Otázky a zmeny</a></li>
      </ol>
    </nav>

    <h2 id="co-su">1. Čo sú cookies</h2>
    <p><strong>Cookies</strong> sú malé textové súbory, ktoré si web alebo služba tretej strany ukladá vo vašom prehliadači. Slúžia napríklad na zapamätanie prihlásenia, nastavení alebo (u niektorých služieb) na meranie návštevnosti či zobrazovanie reklamy. Podobné technológie sú napríklad lokálne úložisko prehliadača (<em>localStorage</em>, <em>sessionStorage</em>) alebo sledovacie pixely. V týchto zásadách pod pojmom „cookies“ zahŕňame všetky.</p>
    <p>Cookies delíme podľa pôvodu na <strong>vlastné</strong> (nastavuje ich priamo tento web) a <strong>cookies tretích strán</strong> (nastavuje ich iná služba zapojená do stránky, napr. mapa). Podľa účelu ich delíme na <strong>technické</strong> (nevyhnutné pre fungovanie), <strong>analytické</strong> (merajú návštevnosť) a <strong>marketingové</strong> (cielená reklama).</p>

    <h2 id="nase">2. Cookies a úložisko, ktoré používame my</h2>
    <p>Pre bežných návštevníkov tento web <strong>nenastavuje žiadne vlastné cookies</strong> a nepoužíva ani lokálne úložisko prehliadača. Aj formuláre sú chránené bez cookies (na ochranu využívame podpísaný časový údaj priamo vo formulári a skrytú poistku proti robotom).</p>
    <div class="table-wrap"><table>
      <thead><tr><th>Názov</th><th>Komu sa nastavuje</th><th>Účel</th><th>Platnosť</th><th>Druh</th></tr></thead>
      <tbody>
        <tr><td><code>hradok_admin</code></td><td>len správcovi webu po prihlásení do administrácie (nie návštevníkom)</td><td>Udržanie prihlásenia v administrácii. Obsahuje len náhodný identifikátor relácie.</td><td>do zatvorenia prehliadača, najviac 2 hodiny nečinnosti</td><td>vlastné, technické (HttpOnly, SameSite=Strict, Secure na HTTPS)</td></tr>
      </tbody>
    </table></div>
    <p>Nič iné si na vašom zariadení neukladáme. Obrázky, písma, štýly, skripty a video na stránkach sa sťahujú z nášho vlastného servera (výnimky sú popísané nižšie).</p>

    <h2 id="treti">3. Služby tretích strán na webe</h2>
    <p>Niektoré časti webu zobrazujú obsah od iných poskytovateľov. Pri ich načítaní sa váš prehliadač pripojí na servery týchto služieb a tie získajú vašu IP adresu, údaje o prehliadači a zariadení a môžu ukladať cookies. My tieto cookies nekontrolujeme.</p>
    <div class="table-wrap"><table>
      <thead><tr><th>Služba</th><th>Kde sa používa</th><th>Čo sa deje</th><th>Poskytovateľ a zásady</th></tr></thead>
      <tbody>
        <tr><td><strong>Google Maps</strong> (zobrazenie mapy)</td><td>Úvodná stránka, Lokalita, Kontakt</td>
          <td>Mapa sa načíta automaticky, keď sa na stránke priblížite k jej mapovej časti. Google získa vašu IP adresu a údaje o prehliadači a môže nastaviť vlastné cookies (napr. na zapamätanie nastavení, zabezpečenie a štatistiky).</td>
          <td>Google Ireland Limited / Google LLC – <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">zásady ochrany súkromia</a>, <a href="https://policies.google.com/technologies/cookies" target="_blank" rel="noopener noreferrer">cookies Google</a></td></tr>
        <tr><td><strong>Google Fonts</strong> (písma)</td><td>Len stránka 3D model</td>
          <td>Písma sa sťahujú zo serverov Google. Google získa vašu IP adresu. Ostatné stránky webu používajú písma z nášho vlastného servera.</td>
          <td>Google – <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">zásady ochrany súkromia</a></td></tr>
        <tr><td><strong>jsDelivr</strong> (CDN s knižnicou Three.js)</td><td>Len stránka 3D model</td>
          <td>Programová knižnica na vykreslenie 3D modelu sa sťahuje zo siete na doručovanie obsahu. Poskytovateľ získa vašu IP adresu. Služba na tento účel spravidla nenastavuje cookies.</td>
          <td>jsDelivr – <a href="https://www.jsdelivr.com/terms/privacy-policy-jsdelivr-net" target="_blank" rel="noopener noreferrer">zásady ochrany súkromia</a></td></tr>
        <tr><td><strong>Odkazy na Facebook a Instagram</strong></td><td>Pätička a kontakt</td>
          <td>Ide len o bežné odkazy, nie o vložené pluginy. Žiadne údaje sa týmto službám neprenášajú, kým na odkaz nekliknete. Po kliknutí platia ich vlastné zásady.</td>
          <td>Meta Platforms Ireland Limited</td></tr>
        <tr><td><strong>Navigačné odkazy</strong> (Google Maps, Apple Maps, Waze) a plánovač trasy</td><td>Pod mapou</td>
          <td>Po kliknutí otvoríte danú službu v novom okne. Údaje, ktoré tam zadáte (napríklad miesto, odkiaľ vyrážate), spracúva príslušná služba, nie my.</td>
          <td>Google, Apple, Waze</td></tr>
      </tbody>
    </table></div>
    <p><strong>Video z dronu</strong> na úvodnej stránke je uložené na našom serveri (nepoužívame YouTube ani iné externé prehrávače), takže pri jeho prehrávaní sa nič tretím stranám neprenáša.</p>
    <p><strong>Ako sa vyhnúť načítaniu mapy od Google?</strong> Mapu môžete zablokovať v nastaveniach prehliadača (blokovanie cookies a obsahu tretích strán) alebo cez rozšírenie na blokovanie obsahu. Mapa sa potom nezobrazí, no polohu hotela nájdete v texte (Bystrička, Malá Fatra, GPS 49.0541498, 18.8669067) a v odkazoch na navigáciu.</p>

    <h2 id="nepouzivame">4. Čo nepoužívame</h2>
    <ul>
      <li>Analytické nástroje (Google Analytics, Matomo, Hotjar a pod.).</li>
      <li>Reklamné a remarketingové cookies a pixely (Meta Pixel, Google Ads, Sklik a pod.).</li>
      <li>Sledovanie správania návštevníkov, profilovanie alebo fingerprinting prehliadača.</li>
      <li>Vložené prehrávače (YouTube, Vimeo) a tlačidlá sociálnych sietí so sledovaním.</li>
      <li>Cookies na zapamätanie vašich preferencií – web nemá nastavenia, ktoré by sa ukladali do prehliadača.</li>
    </ul>

    <h2 id="pravny-zaklad">5. Právny základ a súhlas</h2>
    <p>Podľa § 109 ods. 8 zákona č. 452/2021 Z. z. o elektronických komunikáciách je na ukladanie alebo získavanie informácií z koncového zariadenia potrebný súhlas používateľa, okrem prípadov, keď je to nevyhnutné na prenos komunikácie alebo na poskytnutie služby, ktorú si výslovne vyžiadate. Naše jediné vlastné cookies (<code>hradok_admin</code>) sú technické a nastavujú sa výlučne správcovi webu, preto na ne súhlas nevyžadujeme.</p>
    <p>Za cookies, ktoré nastavujú služby tretích strán (najmä Google Maps), zodpovedá ich poskytovateľ. Ak by ste s ich používaním nesúhlasili, môžete ich zablokovať spôsobom popísaným nižšie. Spracúvanie osobných údajov v súvislosti s našimi formulármi je opísané v <a href="/gdpr">zásadách ochrany osobných údajov</a>.</p>

    <h2 id="sprava">6. Ako cookies spravovať a vymazať</h2>
    <p>Cookies môžete kedykoľvek zobraziť, zablokovať alebo vymazať v nastaveniach vášho prehliadača. Postup sa mierne líši podľa prehliadača:</p>
    <ul>
      <li><strong>Google Chrome:</strong> Nastavenia → Súkromie a zabezpečenie → Súbory cookie a iné údaje stránok.</li>
      <li><strong>Mozilla Firefox:</strong> Nastavenia → Súkromie a zabezpečenie → Cookies a údaje stránok.</li>
      <li><strong>Microsoft Edge:</strong> Nastavenia → Súbory cookie a povolenia lokality → Spravovať a odstrániť súbory cookie.</li>
      <li><strong>Safari (Mac):</strong> Nastavenia → Súkromie → Spravovať údaje webových stránok. <strong>iPhone a iPad:</strong> Nastavenia → Safari → Vymazať históriu a údaje webových stránok.</li>
      <li><strong>Prehliadače v telefónoch s Androidom:</strong> v nastaveniach prehliadača nájdete časť Súkromie alebo Súbory cookie.</li>
    </ul>
    <p>Väčšina prehliadačov umožňuje blokovať iba cookies tretích strán, čo ochráni vaše súkromie bez toho, aby sa narušilo fungovanie nášho webu. Zablokovanie všetkých cookies web nenaruší – s výnimkou prihlásenia do administrácie, ktoré používa iba správca.</p>

    <h2 id="kontakt">7. Otázky a zmeny</h2>
    <p>Ak máte otázky k cookies alebo ochrane súkromia, napíšte nám na <?= $mail ?> alebo zavolajte na <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a>. Tieto informácie môžeme aktualizovať pri zmene služieb webu. <strong>Posledná aktualizácia: 23. decembra 2026.</strong></p>
    <p>Pozri aj: <a href="/gdpr">Ochrana osobných údajov</a>.</p>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
