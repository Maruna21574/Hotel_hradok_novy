<?php
require __DIR__ . '/inc/bootstrap.php';
global $SITE;
$meta = ['title' => 'Ochrana osobných údajov (GDPR) | Hotel Hrádok', 'desc' => 'Podrobné informácie o tom, aké osobné údaje spracúvame na webe Hotela Hrádok, prečo, ako dlho, komu ich poskytujeme a aké máte práva podľa GDPR.', 'path' => '/gdpr', 'crumbs' => [['Ochrana osobných údajov']], 'noindex' => false];
include ROOT . '/inc/header.php';
page_hero('Ochrana <em>osobných údajov</em>', 'Vaše súkromie je pre nás dôležité. Tu nájdete úplné informácie o tom, ako spracúvame a chránime vaše osobné údaje v súlade s nariadením GDPR.', 'hotel-noc', [['Ochrana osobných údajov']], 'GDPR', 'Hotel Hrádok večer');
$mail = '<a href="mailto:' . e($SITE['email']) . '">' . e($SITE['email']) . '</a>';
?>
<section class="section">
  <div class="container prose">
    <p class="lead">Tieto zásady vysvetľujú, aké osobné údaje o vás zbierame, keď navštívite náš web, pošlete dopyt, rezervujete pobyt alebo napíšete recenziu. Platia od 23. decembra 2026. Snažili sme sa ich napísať zrozumiteľne a úplne – ak vám niečo nie je jasné, napíšte nám na <?= $mail ?>.</p>

    <nav class="toc" aria-label="Obsah stránky">
      <b>Obsah</b>
      <ol>
        <li><a href="#prevadzkovatel">Kto je prevádzkovateľ</a></li>
        <li><a href="#udaje">Aké údaje spracúvame a prečo</a></li>
        <li><a href="#navsteva">Čo sa deje pri samotnej návšteve webu</a></li>
        <li><a href="#prijemcovia">Komu údaje poskytujeme</a></li>
        <li><a href="#prenos">Prenos údajov mimo EÚ</a></li>
        <li><a href="#doba">Ako dlho údaje uchovávame</a></li>
        <li><a href="#prava">Vaše práva</a></li>
        <li><a href="#staznost">Sťažnosť dozornému orgánu</a></li>
        <li><a href="#zabezpecenie">Zabezpečenie údajov</a></li>
        <li><a href="#dobrovolnost">Povinnosť poskytnúť údaje, deti, automatizované rozhodovanie</a></li>
        <li><a href="#odkazy">Odkazy na iné webové stránky</a></li>
        <li><a href="#zmeny">Zmeny týchto zásad</a></li>
      </ol>
    </nav>

    <h2 id="prevadzkovatel">1. Kto je prevádzkovateľ</h2>
    <p>Prevádzkovateľom vašich osobných údajov je <strong><?= e($SITE['legal']) ?></strong> (ďalej len „hotel“, „my“), <?= e($SITE['locality']) ?>, Slovensko.</p>
    <ul>
      <li>E-mail: <?= $mail ?></li>
      <li>Telefón: <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a></li>
    </ul>
    <p>Osobné údaje spracúvame v súlade s nariadením Európskeho parlamentu a Rady (EÚ) 2016/679 o ochrane fyzických osôb pri spracúvaní osobných údajov (<strong>GDPR</strong>) a so zákonom č. 18/2018 Z. z. o ochrane osobných údajov. Vo veciach ochrany osobných údajov sa na nás môžete obrátiť na vyššie uvedených kontaktoch.</p>

    <h2 id="udaje">2. Aké údaje spracúvame a prečo</h2>
    <p>Nižšie je prehľad všetkých situácií, pri ktorých od vás získavame osobné údaje. Žiadne iné údaje o vás cez web nezbierame.</p>
    <div class="table-wrap"><table>
      <thead><tr><th>Situácia</th><th>Aké údaje</th><th>Účel</th><th>Právny základ</th></tr></thead>
      <tbody>
        <tr><td><strong>Dopyt alebo rezervácia</strong> (formuláre Rezervácia, Kontakt, rýchly dopyt na úvodnej stránke)</td>
          <td>meno a priezvisko, e-mail, telefón (nepovinný), typ podujatia, termín, počet hostí, text vašej správy</td>
          <td>Odpovedať na váš dopyt, pripraviť cenovú ponuku a dohodnúť podmienky pobytu</td>
          <td>Opatrenia pred uzavretím zmluvy na vašu žiadosť (čl. 6 ods. 1 písm. b) GDPR); súhlas, ktorý vyjadríte zaškrtnutím políčka vo formulári (čl. 6 ods. 1 písm. a))</td></tr>
        <tr><td><strong>Plánovač akcie</strong> (návrh akcie)</td>
          <td>všetko ako pri dopyte a navyše vami zvolené priestory a služby, počet hostí na akcii a na prenocovanie a prípadné rozdelenie hostí do izieb (názvy skupín, ktoré si sami zadáte, napr. „Novákovci“), poznámka</td>
          <td>Pripraviť ponuku presne podľa vášho návrhu</td>
          <td>Rovnako ako pri dopyte (čl. 6 ods. 1 písm. b) a a) GDPR)</td></tr>
        <tr><td><strong>Potvrdenie dopytu</strong></td>
          <td>e-mail a údaje z dopytu</td>
          <td>Po odoslaní formulára vám automaticky pošleme potvrdenie, že sme dopyt prijali</td>
          <td>Čl. 6 ods. 1 písm. b) GDPR</td></tr>
        <tr><td><strong>Recenzia na webe</strong></td>
          <td>meno (uvedené vami), hodnotenie, text recenzie, typ podujatia (nepovinné), dátum</td>
          <td>Zverejniť vašu recenziu na webe po jej schválení hotelom</td>
          <td>Súhlas (čl. 6 ods. 1 písm. a) GDPR) vyjadrený zaškrtnutím políčka vo formulári recenzie</td></tr>
        <tr><td><strong>Komunikácia</strong> e-mailom, telefónom alebo cez sociálne siete</td>
          <td>kontaktné údaje a obsah komunikácie</td>
          <td>Vybavenie vašej otázky alebo požiadavky</td>
          <td>Čl. 6 ods. 1 písm. b) alebo f) GDPR (náš oprávnený záujem odpovedať na vaše otázky)</td></tr>
        <tr><td><strong>Zmluva a pobyt</strong> (ak sa rozhodnete rezervovať)</td>
          <td>identifikačné a kontaktné údaje objednávateľa, údaje o pobyte, platobné údaje, údaje hostí v rozsahu požadovanom zákonom (napr. evidencia ubytovaných)</td>
          <td>Plnenie zmluvy, vystavenie dokladov, plnenie zákonných povinností hotela (účtovníctvo, dane, miestny poplatok, evidencia ubytovaných)</td>
          <td>Plnenie zmluvy (čl. 6 ods. 1 písm. b)) a zákonná povinnosť (čl. 6 ods. 1 písm. c) GDPR)</td></tr>
        <tr><td><strong>Obhajoba právnych nárokov</strong></td>
          <td>údaje z dopytov, zmlúv a komunikácie</td>
          <td>Preukázanie, uplatnenie alebo obhajoba právnych nárokov (napr. pri reklamácii alebo sporu)</td>
          <td>Náš oprávnený záujem (čl. 6 ods. 1 písm. f) GDPR)</td></tr>
      </tbody>
    </table></div>
    <p><strong>Marketing.</strong> Neposielame vám bez vášho súhlasu newslettery ani reklamné ponuky a údaje z dopytov na marketing nepoužívame. Ak by sme v budúcnosti marketingovú komunikáciu zaviedli, budeme na to žiadať samostatný súhlas, ktorý môžete kedykoľvek odvolať.</p>

    <h2 id="navsteva">3. Čo sa deje pri samotnej návšteve webu</h2>
    <ul>
      <li><strong>Žiadne sledovanie.</strong> Web nepoužíva Google Analytics, Meta Pixel ani iné nástroje na meranie návštevnosti, reklamu či profilovanie. Nevytvárame o vás profil a nesledujeme vaše správanie na webe.</li>
      <li><strong>Žiadne cookies pre návštevníkov.</strong> Podrobnosti nájdete na stránke <a href="/cookies">Cookies</a>.</li>
      <li><strong>Serverové záznamy (logy).</strong> Pri každom zobrazení stránky náš server (hosting) automaticky zaznamenáva technické údaje: IP adresu, dátum a čas, požadovanú adresu stránky, typ prehliadača a zariadenia. Slúžia na zabezpečenie a bezproblémovú prevádzku webu a odhaľovanie útokov. Právnym základom je náš oprávnený záujem (čl. 6 ods. 1 písm. f) GDPR). Záznamy uchováva poskytovateľ hostingu po krátku dobu podľa svojich nastavení a my ich bežne nepreskúmavame.</li>
      <li><strong>Ochrana formulárov pred zneužitím.</strong> Aby sme zabránili robotom a hromadnému odosielaniu, formuláre obsahujú neviditeľné poistky a obmedzenie počtu odoslaní. Na to si na krátky čas ukladáme len nevratný zašifrovaný odtlačok (hash) vašej IP adresy – z neho nie je možné IP adresu spätne zistiť. Pri dopytoch je to najviac 1 hodina, pri recenziách najviac 24 hodín. Právny základ: oprávnený záujem (čl. 6 ods. 1 písm. f) GDPR).</li>
      <li><strong>Mapa a 3D model.</strong> Ak sa na stránke zobrazí mapa Google, alebo si otvoríte 3D model hotela, váš prehliadač sa pripojí k službám tretích strán (Google, jsDelivr) a tie získajú vašu IP adresu. Viac v časti <a href="#prijemcovia">Komu údaje poskytujeme</a> a na stránke <a href="/cookies">Cookies</a>.</li>
    </ul>

    <h2 id="prijemcovia">4. Komu údaje poskytujeme</h2>
    <p>Vaše údaje nepredávame ani neposkytujeme na reklamné účely. Sprístupňujeme ich len nasledujúcim príjemcom, a to v nevyhnutnom rozsahu:</p>
    <ul>
      <li><strong>Poskytovateľ hostingu a e-mailových služieb</strong> – prevádzkuje server, na ktorom beží web, ukladá údaje z formulárov a doručuje e-maily. Je našim sprostredkovateľom a údaje spracúva len podľa našich pokynov.</li>
      <li><strong>Účtovník, daňový poradca, právny zástupca</strong> – len ak dôjde k uzavretiu zmluvy alebo vzniknú právne nároky, a len v rozsahu potrebnom na ich činnosť.</li>
      <li><strong>Orgány verejnej moci</strong> (napr. obec, daňový úrad, polícia, súd) – ak nám to ukladá zákon.</li>
      <li><strong>Google Ireland Limited / Google LLC</strong> – mapa na stránkach Domov, Lokalita a Kontakt sa zobrazuje pomocou služby Google Maps. Keď sa mapa načíta, Google získa vašu IP adresu a údaje o prehliadači a môže nastaviť vlastné cookies. Google je v tomto prípade samostatným prevádzkovateľom. Zásady Google: <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">policies.google.com/privacy</a>.</li>
      <li><strong>Google Fonts a jsDelivr (CDN)</strong> – len na stránke <a href="/3d-model">3D model</a>: písma sa sťahujú zo serverov Google a knižnica na vykreslenie 3D zo siete jsDelivr. Tieto služby získajú vašu IP adresu. Ostatné stránky webu používajú písma a skripty z nášho vlastného servera.</li>
      <li><strong>Facebook (Meta) a Instagram</strong> – na webe máme iba odkazy na naše profily, neobsahuje žiadne pluginy ani sledovacie prvky. Údaje sa týmto službám prenášajú až po kliknutí na odkaz a vtedy ich spracúvajú podľa vlastných zásad.</li>
      <li><strong>Google, Apple, Waze</strong> – ak kliknete na navigačný odkaz (Google Maps, Apple Maps, Waze) alebo použijete plánovač trasy, opustíte náš web a údaje (napríklad adresu, odkiaľ vyrážate) spracúva príslušná služba. My sa vaše zadanie do plánovača trasy nedozvieme.</li>
    </ul>

    <h2 id="prenos">5. Prenos údajov mimo EÚ</h2>
    <p>Naše vlastné spracúvanie prebieha v rámci Európskej únie. Pri službách tretích strán uvedených vyššie (najmä Google) môže dôjsť k prenosu technických údajov (IP adresa) do USA. Prenos sa opiera o rozhodnutie Európskej komisie o primeranosti (Rámec ochrany osobných údajov EÚ – USA, <em>EU–US Data Privacy Framework</em>), alebo o štandardné zmluvné doložky, ktoré tieto spoločnosti uplatňujú.</p>

    <h2 id="doba">6. Ako dlho údaje uchovávame</h2>
    <div class="table-wrap"><table>
      <thead><tr><th>Údaje</th><th>Doba uchovávania</th></tr></thead>
      <tbody>
        <tr><td>Dopyt, ktorý nevyústil do zmluvy</td><td>najviac 12 mesiacov od posledného kontaktu, potom ho zmažeme</td></tr>
        <tr><td>Údaje zo zmluvy a komunikácia k zmluve</td><td>po dobu trvania zmluvy a následne po dobu premlčacej lehoty na uplatnenie nárokov (spravidla 3 roky od skončenia pobytu)</td></tr>
        <tr><td>Účtovné a daňové doklady</td><td>10 rokov podľa zákona o účtovníctve</td></tr>
        <tr><td>Recenzia zverejnená na webe</td><td>do odvolania súhlasu alebo do vašej žiadosti o odstránenie</td></tr>
        <tr><td>Odtlačok IP adresy pre ochranu formulárov</td><td>1 hodina (dopyty), 24 hodín (recenzie)</td></tr>
        <tr><td>Serverové záznamy (logy) u poskytovateľa hostingu</td><td>podľa nastavení poskytovateľa, spravidla niekoľko týždňov</td></tr>
        <tr><td>E-mailová komunikácia</td><td>podľa účelu, najdlhšie po dobu uvedenú vyššie</td></tr>
      </tbody>
    </table></div>
    <p>Po uplynutí uvedených dôb údaje zmažeme alebo anonymizujeme. Ak je potrebné údaje uchovať dlhšie z dôvodu prebiehajúceho sporu alebo kontroly, uchováme ich len na nevyhnutný čas.</p>

    <h2 id="prava">7. Vaše práva</h2>
    <p>Podľa GDPR máte tieto práva:</p>
    <ul>
      <li><strong>Právo na prístup</strong> (čl. 15) – môžete nás požiadať o potvrdenie, či vaše údaje spracúvame, a o kópiu týchto údajov.</li>
      <li><strong>Právo na opravu</strong> (čl. 16) – ak sú údaje nesprávne alebo neúplné, opravíme ich.</li>
      <li><strong>Právo na vymazanie</strong> („právo byť zabudnutý“, čl. 17) – údaje zmažeme, ak už nie sú potrebné, odvoláte súhlas alebo sa spracúvajú nezákonne (s výnimkou údajov, ktoré musíme uchovať zo zákona).</li>
      <li><strong>Právo na obmedzenie spracúvania</strong> (čl. 18) – za určitých okolností môžete požiadať, aby sme údaje len uchovávali a ďalej s nimi nepracovali.</li>
      <li><strong>Právo na prenosnosť</strong> (čl. 20) – údaje, ktoré ste nám poskytli, vám na požiadanie vydáme v bežne používanom strojovo čitateľnom formáte.</li>
      <li><strong>Právo namietať</strong> (čl. 21) – proti spracúvaniu založenému na našom oprávnenom záujme môžete namietať z dôvodov súvisiacich s vašou situáciou.</li>
      <li><strong>Právo odvolať súhlas</strong> (čl. 7) – súhlas, ktorý ste nám dali (napr. so zverejnením recenzie), môžete kedykoľvek odvolať. Odvolaním nie je dotknutá zákonnosť spracúvania pred jeho odvolaním.</li>
      <li><strong>Právo nebyť predmetom automatizovaného rozhodovania</strong> (čl. 22) – nerozhodujeme o vás výlučne automatizovane a nevykonávame profilovanie.</li>
    </ul>
    <p><strong>Ako si práva uplatniť:</strong> napíšte nám na <?= $mail ?> alebo zavolajte na <a href="tel:<?= e($SITE['phone_raw']) ?>"><?= e($SITE['phone']) ?></a>. Aby sme sa uistili, že žiadosť podáva správna osoba, môžeme vás požiadať o overenie totožnosti. Odpovieme vám bez zbytočného odkladu, najneskôr do jedného mesiaca (v zložitých prípadoch môžeme lehotu predĺžiť o ďalšie dva mesiace a budeme vás o tom informovať). Žiadosti vybavujeme bezplatne.</p>
    <p><strong>Odstránenie recenzie:</strong> ak chcete, aby sme vašu recenziu z webu odstránili alebo upravili meno, stačí nám napísať e-mail.</p>

    <h2 id="staznost">8. Sťažnosť dozornému orgánu</h2>
    <p>Ak sa domnievate, že vaše údaje spracúvame v rozpore s právnymi predpismi, máte právo podať sťažnosť alebo návrh na začatie konania na dozornom orgáne:</p>
    <p><strong>Úrad na ochranu osobných údajov Slovenskej republiky</strong><br>Hraničná 12, 820 07 Bratislava 27<br><a href="https://dataprotection.gov.sk" target="_blank" rel="noopener noreferrer">dataprotection.gov.sk</a></p>
    <p>Budeme však radi, ak sa najprv obrátite na nás – väčšinu vecí vieme vyriešiť rýchlo a bez formalít.</p>

    <h2 id="zabezpecenie">9. Zabezpečenie údajov</h2>
    <p>Prijali sme primerané technické a organizačné opatrenia na ochranu vašich údajov pred stratou, zneužitím, neoprávneným prístupom a zverejnením:</p>
    <ul>
      <li>komunikácia medzi vaším prehliadačom a webom je šifrovaná (HTTPS),</li>
      <li>formuláre sú chránené proti robotom a hromadnému odosielaniu,</li>
      <li>administrácia webu je chránená heslom, uložené je len v nevratne zašifrovanej podobe, a prístup k nej majú iba poverené osoby,</li>
      <li>údaje z formulárov nie sú verejne prístupné a ukladajú sa na serveri v nezverejnenej časti,</li>
      <li>prístup k údajom majú len osoby, ktoré ich potrebujú na vybavenie vašej požiadavky, a sú viazané mlčanlivosťou.</li>
    </ul>

    <h2 id="dobrovolnost">10. Povinnosť poskytnúť údaje, deti, automatizované rozhodovanie</h2>
    <ul>
      <li><strong>Poskytnutie údajov je dobrovoľné.</strong> Bez mena a e-mailu však nevieme na dopyt odpovedať. Povinné polia vo formulároch sú označené hviezdičkou.</li>
      <li><strong>Deti.</strong> Web je určený dospelým osobám. Vedome nezbierame údaje od osôb mladších ako 16 rokov. Ak ste rodič a zistíte, že nám dieťa poslo svoje údaje, napíšte nám a údaje zmažeme. Pri detských táboroch komunikujeme s dospelým objednávateľom.</li>
      <li><strong>Automatizované rozhodovanie a profilovanie</strong> neprebieha.</li>
    </ul>

    <h2 id="odkazy">11. Odkazy na iné webové stránky</h2>
    <p>Náš web obsahuje odkazy na stránky tretích strán (sociálne siete, mapové služby, zdroje fotografií). Za ich obsah a spracúvanie údajov nezodpovedáme – pred ich použitím si prečítajte ich zásady ochrany osobných údajov.</p>

    <h2 id="zmeny">12. Zmeny týchto zásad</h2>
    <p>Tieto zásady môžeme aktualizovať, napríklad pri zmene služieb alebo právnych predpisov. Aktuálne znenie je vždy zverejnené na tejto stránke. <strong>Posledná aktualizácia: 23. decembra 2026.</strong></p>
    <p>Pozri aj: <a href="/cookies">Používanie cookies</a>.</p>
  </div>
</section>
<?php include ROOT . '/inc/footer.php'; ?>
