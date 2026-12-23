<?php
/** Obsah webu: vybavenie, služby, izby, okolie, FAQ, recenzie. */

/* [text, adresa, podmenu|null, štítok] – podmenu "vybavenie" a "sluzby" sa dopĺňa z dát nižšie (viď header.php) */
$NAV = [
    ['O nás', '/o-nas', [['Galéria', '/galeria'], ['Recenzie hostí', '/recenzie'], ['Časté otázky', '/caste-otazky']]],
    ['Vybavenie', '/vybavenie', 'vybavenie'],
    ['Služby', '/sluzby', 'sluzby'],
    ['Plánovač', '/konfigurator'],
    ['Lokalita', '/lokalita'],
    ['3D model', '/3d-model', null, '3D'],
    ['Kontakt', '/kontakt'],
];

$EVENT_TYPES = ['Svadba', 'Firemná akcia / teambuilding', 'Rodinná oslava / jubileum', 'Detský tábor / športové sústredenie', 'Iné'];

/* ---------- VYBAVENIE ---------- */
$AMENITIES = [
    'ubytovanie' => [
        'name' => 'Ubytovanie', 'icon' => 'bed', 'img' => 'ubytovanie', 'count' => 20, 'hero' => 15,
        'short' => 'Dvanásť izieb pre 39 hostí, ďalšie 4 prístelky. Dvojlôžkové, štvorlôžkové aj rodinné dvojspálňové izby.',
        'title' => 'Ubytovanie pre 39 hostí a 4 prístelky | Hotel Hrádok',
        'desc' => 'Ubytovanie v Hoteli Hrádok: 12 izieb, 39 lôžok a 4 prístelky. Dvojlôžkové, štvorlôžkové a rodinné izby v Malej Fatre. Pri väčšej skupine partnerský Penzión Eso.',
        'lead' => 'Komfortné izby, apartmány a spoločné priestory pre váš pobyt. Vhodné pre rodiny, skupiny aj firemné akcie.',
        'text' => [
            'Hotel Hrádok ponúka dvanásť izieb s celkovou kapacitou 39 lôžok a 4 prístelky. Pretože si prenajímate celý objekt, nikoho iného na chodbe nestretnete – izby si medzi sebou rozdelíte tak, ako vám vyhovuje: páry v dvojlôžkových izbách, rodiny v dvojspálňových apartmánoch a kamarátske partie v štvorlôžkových izbách.',
            'Izby sú zariadené v teplom horskom štýle s masívnym drevom a výhľadom do okolitej prírody. K dispozícii sú dvojlôžkové izby s manželskou posteľou, štvorlôžkové izby aj rodinné dvojspálňové izby, ktoré poskytujú dostatok súkromia rodičom aj deťom.',
        ],
        'features' => [['bed', 'Pestrá ponuka izieb', 'Dvojlôžkové, štvorlôžkové a rodinné dvojspálňové izby.'], ['users', '39 lôžok + 4 prístelky', 'Spolu až 43 hostí priamo v hoteli.'], ['key', 'Celý objekt len pre vás', 'Žiadni cudzí hostia, rozdelenie izieb podľa vás.'], ['home', 'Väčšia skupina?', 'Spolupracujeme s Penziónom Eso (25 izieb, 50 lôžok).']],
    ],
    'spolocenska-miestnost' => [
        'name' => 'Spoločenská miestnosť', 'icon' => 'presentation', 'img' => 'spolocenska', 'count' => 2, 'hero' => 1,
        'short' => 'Priestranná sála na svadby, oslavy, prednášky a firemné prezentácie.',
        'title' => 'Spoločenská miestnosť pre svadby a akcie | Hotel Hrádok',
        'desc' => 'Priestranná spoločenská miestnosť v Hoteli Hrádok na svadby, oslavy, prednášky a firemné prezentácie. Svetlá sála v Malej Fatre, k dispozícii len vašej skupine.',
        'lead' => 'Priestranná spoločenská miestnosť vhodná na svadby, oslavy, prednášky či firemné prezentácie.',
        'text' => [
            'Svetlá spoločenská miestnosť je srdcom väčších podujatí. Veľké okná prinášajú dovnútra prírodné svetlo a priestor sa dá jednoducho usporiadať podľa typu akcie – dlhá svadobná tabuľa, kolektívne stoly na oslavu alebo divadelné usporiadanie na prednášku.',
            'Miestnosť využijete na obrad aj hostinu, na firemnú prezentáciu, workshop alebo večerný program. V kombinácii s jedálňou, vináreňou a barom tak máte k dispozícii celý okruh priestorov bez toho, aby ste museli opustiť objekt.',
        ],
        'features' => [['heart', 'Svadby a oslavy', 'Tabuľa pre celú skupinu v jednom priestore.'], ['presentation', 'Prezentácie a prednášky', 'Ideálne na firemné workshopy a školenia.'], ['wifi', 'Wi-Fi v celom objekte', 'Pripojenie pre firemné akcie a prezentácie.'], ['sun', 'Veľa denného svetla', 'Veľké okná do okolitej prírody.']],
    ],
    'jedalen' => [
        'name' => 'Jedáleň', 'icon' => 'utensils', 'img' => 'jedalen', 'count' => 11, 'hero' => 2,
        'short' => 'Útulná drevená jedáleň na raňajky, obedy a spoločné večere pre väčšie skupiny.',
        'title' => 'Jedáleň pre väčšie skupiny a rodiny | Hotel Hrádok',
        'desc' => 'Priestranná jedáleň v Hoteli Hrádok na spoločné stolovanie, raňajky a večere. Drevený interiér s kachľovou pecou, ideálna pre väčšie skupiny a rodiny.',
        'lead' => 'Priestranná jedáleň na spoločné stolovanie, raňajky a večere. Ideálne miesto pre väčšie skupiny aj rodiny.',
        'text' => [
            'Jedáleň s tradičným drevením obložením a kachľovou pecou je miestom, kde sa skupina stretáva pri jedle. Dlhé stoly sa dajú prispôsobiť počtu hostí a atmosféra je rodinná a pohodová – presne taká, aká patrí k pobytu v horách.',
            'Raňajky, obedy aj slávnostné večere sa tu podávajú vo vašom súkromí. Catering vieme zabezpečiť na mieru, prípadne môžete využiť plne vybavenú kuchyňu a pripraviť jedlo vlastnými silami.',
        ],
        'features' => [['utensils', 'Raňajky, obedy, večere', 'Jedáleň pripravená pre celú skupinu naraz.'], ['users', 'Veľké skupiny', 'Stoly sa prispôsobia počtu hostí.'], ['flame', 'Kachľová pec', 'Útulná horská atmosféra v každom ročnom období.'], ['cup', 'Coffee breaky', 'Ideálne pre firemné akcie a školenia.']],
    ],
    'kuchyna' => [
        'name' => 'Kuchyňa', 'icon' => 'cup', 'img' => 'kuchyna', 'count' => 3, 'hero' => 1,
        'short' => 'Plne vybavená kuchyňa pre vlastný catering alebo prípravu jedál na akcii.',
        'title' => 'Plne vybavená kuchyňa pre catering | Hotel Hrádok',
        'desc' => 'Plne vybavená kuchyňa v Hoteli Hrádok na prípravu vlastných jedál alebo cateringu. Všetky potrebné spotrebiče a riad pre svadby, oslavy aj tábory.',
        'lead' => 'Plne vybavená kuchyňa na prípravu vlastných jedál alebo cateringu. K dispozícii sú všetky potrebné spotrebiče a riad.',
        'text' => [
            'Profesionálne zariadená kuchyňa umožňuje pripraviť jedlo pre celú skupinu. Využiť ju môže váš kuchár, catering alebo organizátor tábora, ktorý varí pre deti vo vlastnej réžii.',
            'Ak chcete mať starosti s jedlom vyriešené za vás, radi s vami prejdeme možnosti cateringu na mieru. Spolupracujeme s lokálnymi dodávateľmi, takže na stole môžu byť chute Turca.',
        ],
        'features' => [['cup', 'Spotrebiče aj riad', 'Všetko potrebné na prípravu jedla pre skupinu.'], ['utensils', 'Vlastný catering', 'Prineste si vlastného kuchára alebo cateringovú firmu.'], ['heart', 'Catering na mieru', 'Možnosť objednať kompletné stravovanie.'], ['shield', 'Súkromie', 'Kuchyňu využívate len vy a vaši dodávatelia.']],
    ],
    'vinaren' => [
        'name' => 'Vináreň', 'icon' => 'wine', 'img' => 'vinaren', 'count' => 1, 'hero' => 1,
        'short' => 'Štýlová vináreň na ochutnávky vín, večerné posedenia a neformálne rozhovory.',
        'title' => 'Vináreň pre degustácie a večerné posedenia | Hotel Hrádok',
        'desc' => 'Atmosférická vináreň v Hoteli Hrádok: degustácie vín, večerné posedenia, teambuildingové večery a súkromné oslavy v Malej Fatre.',
        'lead' => 'Atmosférická vináreň vhodná na večerné posedenia alebo ochutnávky vín – miesto na neformálne rozhovory a zážitky.',
        'text' => [
            'Ponorte sa do sveta podmanivých chutí v našej štýlovej vinárni, kde sa komorná atmosféra stretáva s eleganciou. Priestor je ako stvorený na večerné posedenia pri pohári kvalitného vína, profesionálne ochutnávky s výkladom alebo neformálne rozhovory v úzkom kruhu priateľov či obchodných partnerov.',
            'Intímne osvetlenie a výnimočný interiér dotvárajú kulisu pre zážitky, ktoré v bežnom zhone nenájdete. Je to ideálne útočisko pre všetkých, ktorí hľadajú kľud, kvalitu a autentickú atmosféru pre súkromné eventy alebo teambuildingové večery.',
        ],
        'features' => [['wine', 'Degustácie vín', 'Ochutnávky s výkladom pre vašu skupinu.'], ['flame', 'Komorná atmosféra', 'Intímne osvetlenie a výnimočný interiér.'], ['users', 'Teambuildingové večery', 'Neformálny program po pracovnom dni.'], ['heart', 'Súkromné oslavy', 'Vináreň len pre vašu spoločnosť.']],
    ],
    'bar' => [
        'name' => 'Bar', 'icon' => 'wine', 'img' => 'bar', 'count' => 4, 'hero' => 1,
        'short' => 'Štýlový drevený bar s možnosťou vlastného občerstvenia alebo obsluhy.',
        'title' => 'Bar s možnosťou obsluhy pre oslavy | Hotel Hrádok',
        'desc' => 'Štýlový bar v Hoteli Hrádok s možnosťou vlastného občerstvenia alebo obsluhy. Ideálne na večerné posedenia, svadby a oslavy v Malej Fatre.',
        'lead' => 'Štýlový bar s možnosťou vlastného občerstvenia alebo obsluhy. Ideálne miesto na večerné posedenia a oslavy.',
        'text' => [
            'Drevený bar s barovými stoličkami je prirodzeným stredobodom večerného programu. Môžete si pripraviť vlastné občerstvenie a nápoje, alebo využiť obsluhu.',
            'Bar skvele dopĺňa spoločenskú miestnosť, vináreň aj herňu, takže hostia sa počas večera môžu pohodlne presúvať medzi priestormi a program nikdy nestojí.',
        ],
        'features' => [['wine', 'Vlastné občerstvenie', 'Prineste si, čo uznáte za vhodné.'], ['users', 'Možnosť obsluhy', 'Obsluhu vieme zabezpečiť podľa dohody.'], ['music', 'Večerné oslavy', 'Neformálne centrum večerného programu.'], ['flame', 'Teplá atmosféra', 'Masívne drevo a útulné osvetlenie.']],
    ],
    'herna' => [
        'name' => 'Herňa', 'icon' => 'gamepad', 'img' => 'herna', 'count' => 12, 'hero' => 2,
        'short' => 'Biliard, šípky a stolný tenis pre zábavu všetkých vekových kategórií.',
        'title' => 'Herňa – biliard, šípky a stolný tenis | Hotel Hrádok',
        'desc' => 'Herňa v Hoteli Hrádok s biliardom, šípkami a stolným tenisom. Zábava pre všetky vekové kategórie, večerné posedenia a turnaje pri firemných akciách aj oslavách.',
        'lead' => 'Spoločenská miestnosť s biliardom, šípkami a stolným tenisom pre zábavu všetkých vekových kategórií.',
        'text' => [
            'V herni nájdete biliardový stôl, terč na šípky a stolnotenisový stôl. Je to ideálne miesto pre večerné posedenia, krátke turnaje medzi oddeleniami aj spoločné hry počas rodinnej oslavy.',
            'Hry spájajú generácie – deti si zahrajú ping-pong, dospelí biliard a všetci spolu šípky. Pre firemné akcie je herňa skvelým doplnkom teambuildingového programu.',
        ],
        'features' => [['target', 'Biliard', 'Plnohodnotný biliardový stôl.'], ['target', 'Šípky', 'Terč a pohodlné sedenie pre divákov.'], ['gamepad', 'Stolný tenis', 'Ping-pong pre všetky vekové kategórie.'], ['users', 'Turnaje', 'Priestor na večerné súťaže a turnaje.']],
    ],
    'detsky-kutik' => [
        'name' => 'Detský kútik', 'icon' => 'smile', 'img' => 'detsky-kutik', 'count' => 8, 'hero' => 1,
        'short' => 'Bezpečný a hravý priestor pre najmenších s hračkami, šmykľavkou a kreatívnymi aktivitami.',
        'title' => 'Detský kútik pre rodiny a oslavy | Hotel Hrádok',
        'desc' => 'Detský kútik v Hoteli Hrádok: bezpečný a hravý priestor s hračkami, hrami a kreatívnymi aktivitami pre deti na svadbách, oslavách a firemných akciách.',
        'lead' => 'Bezpečný a hravý priestor pre najmenších hostí s množstvom hračiek, hier a kreatívnych aktivít.',
        'text' => [
            'Pestrofarebne vymaľovaný detský kútik s drevenou lezeckou zostavou, šmykľavkou, tabuľou a množstvom hračiek zabaví deti, kým si dospelí užívajú program. Vďaka nemu môžu rodičia pokojne tancovať, rokovať alebo sa rozprávať.',
            'Priestor je vhodný na rodinné oslavy, svadby aj firemné akcie s deťmi a samozrejme aj na detské tábory a sústredenia, kde slúži ako rozptýlenie pri nepriaznivom počasí.',
        ],
        'features' => [['smile', 'Bezpečný priestor', 'Mäkká podlaha a hravé prostredie.'], ['gamepad', 'Hračky a hry', 'Množstvo hračiek pre rôzne vekové skupiny.'], ['heart', 'Pre rodičov pokoj', 'Deti sa zabavia, dospelí si užijú akciu.'], ['tent', 'Aj pre tábory', 'Program pre deti za každého počasia.']],
    ],
    'wellness' => [
        'name' => 'Wellness', 'icon' => 'flame', 'img' => 'wellness', 'count' => 15, 'hero' => 3,
        'short' => 'Fínska, infra a parná sauna, vírivka, oddychová zóna a malá fitness miestnosť.',
        'title' => 'Wellness so saunou a vírivkou | Hotel Hrádok',
        'desc' => 'Súkromné wellness v Hoteli Hrádok: fínska, infra a parná sauna, vírivka, oddychová zóna a fitness. Relax po turistike len pre vašu skupinu v Malej Fatre.',
        'lead' => 'Doprajte si dokonalý relax v našom wellness centre – len pre vašu skupinu.',
        'text' => [
            'Čaká na vás fínska, infra a parná sauna, vírivka, oddychová zóna s ležadlami a malá fitness miestnosť. Wellness je ideálny na regeneráciu po turistike alebo športových aktivitách, ako aj ako súčasť súkromnej oslavy.',
            'Vychutnajte si súkromie a pokoj len pre vašu skupinu. Žiadne čakanie, žiadni cudzí ľudia – iba vy, vaši blízki a teplo sauny po dni stráveného v horách.',
        ],
        'features' => [['flame', 'Tri druhy sáun', 'Fínska, infra a parná sauna.'], ['droplets', 'Vírivka', 'Teplá vírivka na uvoľnenie po turistike.'], ['sun', 'Oddychová zóna', 'Ležadlá a pokoj na načerpanie síl.'], ['dumbbell', 'Fitness miestnosť', 'Malá posilňovňa pre aktívnych.']],
    ],
    'zahrada-gril' => [
        'name' => 'Záhrada a ohnisko', 'icon' => 'tree', 'img' => 'zahrada', 'count' => 6, 'hero' => 4,
        'short' => 'Rozľahlá záhrada s grilom, ohniskom, posedením a priestorom na hry a oddych.',
        'title' => 'Záhrada s ohniskom a grilom | Hotel Hrádok',
        'desc' => 'Rozľahlá záhrada pri Hoteli Hrádok s grilom, ohniskom a posedením. Ideálna na letné večery, rodinné oslavy, grilovačky a firemné teambuildingy v Malej Fatre.',
        'lead' => 'Rozľahlá záhrada s grilom, posedením a priestorom na hry a oddych. Ideálne na letné večery, rodinné oslavy či firemné teambuildingy.',
        'text' => [
            'Okolo hotela sa rozprestiera lúka obklopená lesom. Nájdete tu zastrešené posedenie s krbom a grilom, priestor pre hry a miesto na večerné ohnisko, pri ktorom sa dobre rozpráva aj spieva.',
            'V záhrade sa konajú obrady v prírode, grilovačky, detské hry aj teambuildingové aktivity. Počas celého roka je to príjemné miesto na čerstvý vzduch.',
        ],
        'features' => [['flame', 'Ohnisko', 'Večerné posedenie pri ohni.'], ['utensils', 'Gril a posedenie', 'Zastrešená terasa s krbom.'], ['heart', 'Obrad v prírode', 'Romantické prostredie lúky pod lesom.'], ['users', 'Hry a teambuilding', 'Dosť miesta na športy a súťaže.']],
    ],
];
$AMENITY_ORDER = ['ubytovanie', 'wellness', 'vinaren', 'bar', 'spolocenska-miestnost', 'jedalen', 'kuchyna', 'herna', 'detsky-kutik', 'zahrada-gril'];

/* ---------- SLUŽBY ---------- */
$SERVICES = [
    'svadby' => [
        'name' => 'Svadby', 'icon' => 'heart', 'hero' => 'svadba-2', 'imgs' => ['svadba-1', 'svadba-2', 'svadba-3'],
        'title' => 'Svadba v prírode – prenájom celého hotela | Hotel Hrádok',
        'desc' => 'Svadba v Malej Fatre: exkluzívny prenájom celého Hotela Hrádok, obrad v prírode, ubytovanie pre svadobčanov a catering na mieru. Absolútne súkromie pre váš veľký deň.',
        'h1' => 'Svadba v absolútnom <em>súkromí</em>',
        'lead' => 'Kompletný prenájom priestorov pre váš veľký deň v súkromí hôr.',
        'short' => 'Kompletný prenájom priestorov pre váš veľký deň v súkromí hôr.',
        'chips' => ['Až 80 hostí', 'Ubytovanie pre 43 hostí', 'Obrad v prírode', 'Celoročne'],
        'text' => [
            'Váš svadobný deň si zaslúži výnimočné miesto. Ponúkame exkluzívny prenájom celého objektu, čo zaručuje absolútne súkromie pre vás a vašich hostí. Naše priestory sú ideálne pre romantické svadby a jubileá – od obradu na lúke pod lesom až po tanec do rána v spoločenskej miestnosti.',
            'Hostia nemusia nikam odchádzať: ubytovať sa môžu priamo v hoteli (39 lôžok a 4 prístelky) a pri väčšom počte spolupracujeme s Penziónom Eso. Obrad, hostina, večerný program aj raňajky na druhý deň sa odohrávajú na jednom mieste, v tichu Malej Fatry.',
            'Catering vieme zabezpečiť na mieru, prípadne môžete využiť plne vybavenú kuchyňu a priviesť vlastného dodávateľa. O obrade, usporiadaní sály aj programe sa radi vopred poradíme.',
        ],
        'features' => [['lock', 'Súkromie bez susedov', 'Celý hotel patrí len vašej svadbe.'], ['tree', 'Obrad v prírode', 'Zelená lúka pod lesom s výhľadom do hôr.'], ['bed', 'Ubytovanie pre svadobčanov', '12 izieb, 39 lôžok a 4 prístelky priamo v objekte.'], ['utensils', 'Catering na mieru', 'Kuchyňa aj lokálni dodávatelia.'], ['music', 'Tanec a večerný program', 'Sála, vináreň, bar aj herňa.'], ['flame', 'Wellness pre mladomanželov', 'Sauna a vírivka po slávnosti.']],
        'rel' => ['spolocenska-miestnost', 'zahrada-gril', 'ubytovanie', 'vinaren'],
        'faq' => [
            ['Môže sa obrad konať vonku?', 'Áno, ponúkame možnosť obradu v prírode – na lúke pri hoteli. Presné usporiadanie a variant pre nepriaznivé počasie si prejdeme pri plánovaní.'],
            ['Koľko hostí môže byť na svadbe?', 'Na svadbe vieme hostiť až 80 osôb. Ubytovať sa dá 39 hostí na lôžkach a 4 na prísteľkách, pre väčšiu skupinu spolupracujeme s Penziónom Eso (25 izieb, 50 lôžok).'],
            ['Zabezpečíte aj catering a nápoje?', 'Áno, catering vieme pripraviť na mieru. Môžete ho tiež riešiť vlastnými silami vo vybavenej kuchyni. Presný rozsah dohodneme individuálne.'],
        ],
    ],
    'firmy' => [
        'name' => 'Firemné akcie', 'icon' => 'briefcase', 'hero' => 'firma-3', 'imgs' => ['firma-1', 'firma-2', 'firma-3'],
        'title' => 'Firemné akcie a teambuilding v horách | Hotel Hrádok',
        'desc' => 'Firemné akcie, teambuildingy a strategické porady v Malej Fatre. Prenájom celého Hotela Hrádok s konferenčnou technikou, Wi-Fi, wellness, vináreňou a outdoorovými aktivitami.',
        'h1' => 'Firemné akcie a <em>teambuildingy</em> bez rušenia',
        'lead' => 'Vymeňte mestský ruch za inšpiratívne horské prostredie.',
        'short' => 'Teambuildingy a konferencie v nerušenom prostredí.',
        'chips' => ['Až 80 osôb', 'Konferenčná technika', 'Wi-Fi v celom objekte', 'Celoročne'],
        'text' => [
            'Hotel Hrádok je ideálnym miestom pre vaše firemné výjazdy, strategické plánovania alebo teambuildingové aktivity, ktoré posilnia váš tím. Keďže objekt patrí počas akcie len vám, môžete otvorene rokovať o interných témach a nemusíte sa obávať cudzích uší.',
            'Cez deň využijete spoločenskú miestnosť na prezentácie a workshopy, jedáleň na coffee breaky a obedy a vonkajšie priestory na outdoorové aktivity. Večer môže program pokračovať vo vinárni, pri grile alebo v wellness, kde sa tím uvoľní a lepšie spozná.',
            'Pri väčších tímoch vieme ubytovanie rozšíriť o partnerský Penzión Eso. Radi vám pomôžeme s organizáciou programu aj zabezpečením stravovania.',
        ],
        'features' => [['presentation', 'Konferenčná technika', 'Prezentácie, workshopy a porady.'], ['wifi', 'Wi-Fi v celom objekte', 'Stabilné pripojenie pre prácu.'], ['tree', 'Outdoorové aktivity', 'Lúka, les a turistické chodníky okolo.'], ['wine', 'Súkromná vináreň', 'Večerný program pre tím.'], ['cup', 'Coffee breaky', 'Občerstvenie počas celého dňa.'], ['flame', 'Wellness', 'Relax po pracovnom dni.']],
        'rel' => ['spolocenska-miestnost', 'vinaren', 'herna', 'wellness'],
        'faq' => [
            ['Je v objekte konferenčná technika a Wi-Fi?', 'Áno, k dispozícii je konferenčná technika a Wi-Fi v celom objekte. Konkrétne požiadavky na techniku s nami prekonzultujte vopred.'],
            ['Môžeme si zabezpečiť teambuildingový program?', 'Áno. Priestory a okolie sú vhodné na outdoorové aktivity a večerný program. Radi pomôžeme s organizáciou.'],
            ['Čo ak máme viac ľudí, než sa zmestí do hotela?', 'Pri väčšom počte ubytovaných spolupracujeme s Penziónom Eso (25 izieb, 50 pevných lôžok), ktorý je neďaleko.'],
        ],
    ],
    'oslavy' => [
        'name' => 'Oslavy', 'icon' => 'party', 'hero' => 'oslava-1', 'imgs' => ['oslava-1', 'oslava-2'],
        'title' => 'Oslavy a jubileá v horách – prenájom hotela | Hotel Hrádok',
        'desc' => 'Rodinné oslavy, jubileá, narodeniny a firemné večierky v Malej Fatre. Prenájom celého Hotela Hrádok s kompletným cateringom, vináreňou, wellness a exteriérom.',
        'h1' => 'Oslavy a jubileá v <em>súkromí</em> hôr',
        'lead' => 'Priestor pre rodinné a firemné oslavy v prírode.',
        'short' => 'Priestor pre rodinné a firemné oslavy v prírode.',
        'chips' => ['Ubytovanie pre 43 hostí', 'Kompletný catering', 'Oslava aj v exteriéri', 'Celoročne'],
        'text' => [
            'Hotel Hrádok je ideálnym miestom pre rodinné oslavy, jubileá, narodeniny, firemné večierky či stretnutia po rokoch. Ponúkame súkromie, komfort a kompletné zázemie pre nezabudnuteľné zážitky.',
            'Oslavu si môžete rozvrhnúť podľa seba – slávnostná večera v jedálni alebo spoločenskej miestnosti, tanec, pochutiny pri bare, neskôr ohnisko v záhrade a na záver relax vo wellness. Deti sa zabavia v detskom kútiku, takže si celú oslavu užijú všetky generácie.',
            'Hostia môžu priamo v hoteli prespať, takže sa nemusíte báť dopravy po osláve. Pomôžeme so zabezpečením cateringu aj s ďalšími detailami.',
        ],
        'features' => [['bed', 'Ubytovanie', 'Hostia prespia priamo v hoteli.'], ['utensils', 'Kompletný catering', 'Možnosť stravovania na mieru.'], ['tree', 'Oslava v exteriéri', 'Záhrada, gril a ohnisko.'], ['smile', 'Detský kútik', 'Deti sa zabavia, dospelí si užijú oslavu.'], ['wine', 'Vináreň a bar', 'Večerné posedenia v príjemnej atmosfére.'], ['flame', 'Wellness', 'Sauna a vírivka po oslave.']],
        'rel' => ['jedalen', 'bar', 'zahrada-gril', 'detsky-kutik'],
        'faq' => [
            ['Aké oslavy u vás môžeme usporiadať?', 'Rodinné oslavy, jubileá, narodeniny, firemné večierky aj stretnutia spolužiakov či priateľov. Celý objekt máte k dispozícii len vy.'],
            ['Dá sa osláviť aj vonku?', 'Áno, k dispozícii je záhrada s grilom, posedením a ohniskom, kde sa oslava môže odohrávať aj v exteriéri.'],
            ['Je pre deti na oslave priestor?', 'Áno, v hoteli je detský kútik s hračkami, hrami a lezeckou zostavou.'],
        ],
    ],
    'tabory' => [
        'name' => 'Detské tábory a sústredenia', 'icon' => 'tent', 'hero' => 'tabor-1', 'imgs' => ['tabor-1', 'tabor-2', 'tabor-3'],
        'title' => 'Detské tábory a športové sústredenia | Hotel Hrádok',
        'desc' => 'Detské tábory, školy v prírode a športové sústredenia v Malej Fatre. Bezpečný súkromný areál Hotela Hrádok, domáca strava, herňa, detský kútik a turistické chodníky v okolí.',
        'h1' => 'Detské tábory a športové <em>sústredenia</em>',
        'lead' => 'Bezpečné a podnetné prostredie pre deti, školy v prírode a športové kluby.',
        'short' => 'Ideálne priestory pre organizované detské podujatia.',
        'chips' => ['Bezpečný areál', 'Domáca strava', 'Turistické chodníky', 'Celoročne'],
        'text' => [
            'Bezpečné a podnetné prostredie pre detské tábory, školy v prírode alebo športové sústredenia. Naša poloha mimo hlavnej cesty zaručuje bezpečnosť a priamy kontakt s prírodou.',
            'Deti majú k dispozícii lúku, ohnisko, herňu so stolným tenisom aj detský kútik, ktorý poslúži pri nepriaznivom počasí. Plne vybavená kuchyňa umožňuje pripraviť stravu pre celú skupinu a vedúci tábora majú pre svoj program k dispozícii spoločenskú miestnosť.',
            'Turistické chodníky Malej Fatry sú hneď za domom, takže výlety môžu začať pred bránou hotela. Pre športové kluby ponúkame priestor na regeneráciu vo wellness po tréningu.',
        ],
        'features' => [['shield', 'Bezpečný areál', 'Mimo hlavnej cesty, v tichu prírody.'], ['utensils', 'Domáca strava', 'Jedáleň a vybavená kuchyňa pre skupinu.'], ['mountain', 'Blízkosť turistických chodníkov', 'Výlety priamo z hotela.'], ['gamepad', 'Spoločenské hry a vybavenie', 'Herňa, stolný tenis, biliard, šípky.'], ['smile', 'Detský kútik', 'Program aj pri daždi.'], ['flame', 'Wellness pre športovcov', 'Regenerácia po tréningu.']],
        'rel' => ['detsky-kutik', 'herna', 'jedalen', 'zahrada-gril'],
        'faq' => [
            ['Je areál vhodný pre deti?', 'Áno, hotel leží mimo hlavnej cesty v tichom prostredí, objekt je počas pobytu len pre vašu skupinu a okolo je lúka s ohniskom.'],
            ['Môžeme variť pre deti sami?', 'Áno, k dispozícii je plne vybavená kuchyňa s riadom. Stravovanie vieme zabezpečiť aj cez catering.'],
            ['Dá sa využiť aj pre športové kluby?', 'Áno, pre športové sústredenia ponúkame ubytovanie, jedáleň, spoločenskú miestnosť na teoretickú prípravu a wellness na regeneráciu.'],
        ],
    ],
];
$SERVICE_ORDER = ['svadby', 'firmy', 'oslavy', 'tabory'];

/* ---------- IZBY ---------- */
$ROOMS = [
    [1, 'Dvojlôžková', 'manželská posteľ', 2, 0],
    [2, 'Dvojlôžková', 'manželská posteľ', 2, 1],
    [3, 'Dvojlôžková', 'manželská posteľ', 2, 1],
    [4, 'Dvojlôžková', 'manželská posteľ', 2, 0],
    [5, 'Rodinná dvojspálňová', '1. spálňa: manželská posteľ · 2. spálňa: 2× manželská posteľ', 6, 0],
    [6, 'Rodinná dvojspálňová', '1. spálňa: manželská posteľ · 2. spálňa: 3× samostatná posteľ', 5, 0],
    [7, 'Rodinná dvojspálňová', '1. spálňa: manželská posteľ · 2. spálňa: 2× samostatná posteľ', 4, 1],
    [8, 'Rodinná dvojspálňová', '1. spálňa: manželská posteľ · 2. spálňa: 1× samostatná posteľ', 3, 0],
    [9, 'Štvorlôžková', 'manželská posteľ, 2× samostatná posteľ', 4, 0],
    [10, 'Trojlôžková', 'manželská posteľ, 1× samostatná posteľ', 3, 0],
    [11, 'Štvorlôžková', 'manželská posteľ, 2× samostatná posteľ', 4, 0],
    [12, 'Dvojlôžková', 'manželská posteľ', 2, 1],
];

/* ---------- OKOLIE ---------- */
$ATTRACTIONS = [
    ['mountain', 'Turistika a lyžovanie', 'Martinské hole', 'Obľúbený horský areál s výhľadmi, zjazdovkami a turistickými chodníkmi.'],
    ['tree', 'Príroda a cyklistika', 'Gaderská dolina', 'Malebná dolina vhodná na pešiu turistiku, cyklistiku a pikniky v prírode.'],
    ['landmark', 'Kultúra', 'Múzeum slovenskej dediny', 'Najväčší skanzen na Slovensku – ukážka tradičnej architektúry a života.'],
    ['droplets', 'Relax', 'Kúpele Turčianske Teplice', 'Moderné kúpeľné centrum s wellness, bazénmi a liečivými prameňmi.'],
    ['waves', 'Relax a príroda', 'Jazero Zelená voda', 'Pokojné jazero vhodné na oddych, rybolov a prechádzky.'],
    ['mountain', 'Turistika a výhľady', 'Veľká Fatra', 'Rozsiahle pohorie s množstvom trás, výhľadov a prírodných krás.'],
    ['landmark', 'História', 'Hrad Sklabiňa', 'Zrúcanina hradu s výhľadom na Turiec, ideálne miesto na výlet a fotenie.'],
    ['rope', 'Zábava a relax', 'Lanový park Turiec', 'Dobrodružný lanový park pre deti aj dospelých – prekážky, zipline a adrenalín v prírode.'],
    ['landmark', 'História a turistika', 'Blatnický hrad', 'Výstup na hrad s krásnym výhľadom, vhodné aj pre rodiny s deťmi.'],
];

/* ---------- FAQ (spoločné) ---------- */
$FAQ = [
    ['Čo znamená exkluzívny prenájom celého hotela?', 'Počas vášho pobytu patrí celý objekt, personál aj zázemie výhradne vám. Nebudú tu žiadni iní hostia, takže môžete slobodne oslavovať, rokovať alebo organizovať program bez vyrušovania.'],
    ['Koľko hostí viete ubytovať?', 'Hotel Hrádok má 12 izieb s kapacitou 39 lôžok a 4 prístelky. Pre väčšie skupiny spolupracujeme s neďalekým Penziónom Eso (25 izieb, 50 pevných lôžok).'],
    ['Pre koľko ľudí sa hodí hotel na akciu?', 'Priestory sú vhodné na podujatia až pre 80 osôb. Presné usporiadanie vždy prispôsobíme typu akcie – svadba, firemný event, oslava alebo tábor.'],
    ['Ako zistím cenu prenájmu?', 'Cena závisí od termínu, dĺžky pobytu, počtu hostí a rozsahu služieb (catering, wellness, program). Pošlite nám nezáväzný dopyt a pripravíme vám ponuku na mieru.'],
    ['Zabezpečíte catering?', 'Áno, vieme zabezpečiť catering na mieru v spolupráci s lokálnymi dodávateľmi. Môžete využiť aj plne vybavenú kuchyňu a pripraviť jedlo vlastnými silami.'],
    ['Je hotel v prevádzke celoročne?', 'Áno, ponúkame celoročnú prevádzku. Hotel je príjemný v lete, na jeseň aj v zime.'],
    ['Kde presne sa hotel nachádza?', 'V obci Bystrička v Malej Fatre, medzi Veľkou dolinou a dolinou Lázky. K hlavnej ceste je to len 10 minút a k mestu Martin tiež.'],
    ['Aké wellness služby sú k dispozícii?', 'Fínska, infra a parná sauna, vírivka, oddychová zóna s ležadlami a malá fitness miestnosť – počas pobytu len pre vašu skupinu.'],
];

/* ---------- RECENZIE (Google) ---------- */
$REVIEWS = [
    ['Super prostredie, neskutočné vybavenie, perfektný personál a chutné jedlo. Odporúčam v každom smere!', 'Adrian K.'],
    ['Skvelá lokalita, ústretová obsluha! Perfektné.', 'Karel K.'],
    ['Odporúčam.', 'Katarína Ch. H.'],
];
