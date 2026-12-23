# Hotel Hrádok – web

PHP + SCSS + vanilla JS (bez frameworku), určený pre Apache hosting (Websupport).

## Nasadenie
1. Nahrajte celý obsah priečinka do koreňa webu (`www/`) cez FTP/SFTP. Skompilované `assets/css/main.css` je súčasťou.
2. Skontrolujte `inc/bootstrap.php`: telefón, e-mail, adresa (`street`, `zip`), `ico` a **zmeňte `secret`**.
3. Odosielateľ formulárov je `info@hotelhradok.eu` (`mail_from` v `inc/bootstrap.php`); schránka musí existovať kvôli SPF.
4. Priečinok `storage/` musí byť zapisovateľný (log dopytov + limit odosielania).

## Úpravy
- Texty: `inc/data.php` (vybavenie, služby, izby, FAQ, okolie), ostatné priamo v `*.php`.
- Štýly: `scss/` → `sass scss/main.scss assets/css/main.css --style=compressed --no-source-map`
- Obrázky: originály dajte do `pics/`, potom `node tools/images.cjs` (vyžaduje ffmpeg).
- Lokálne bez Apache: `php -S localhost:8080 -t . tools/router.php`

## Administrácia (`/admin`)
- Prihlásenie: používateľ `HotelHradok` (heslo je uložené len ako hash v `data/admin.json`). Po prvom prihlásení ho zmeňte v sekcii Účet.
- Všetko sa ukladá do `data/*.json` (reviews, gallery, content, heroes, offers, faq, settings) – bez databázy. Priečinky `data/`, `storage/` a `assets/img/` musia byť zapisovateľné.
- Reset hesla: vymažte `data/admin.json` a vytvorte nový: `php -r "file_put_contents('data/admin.json', json_encode(['user'=>'HotelHradok','hash'=>password_hash('NOVE_HESLO',PASSWORD_DEFAULT)]));"`
- Recenzie od hostí (`/recenzie`) sa zobrazia až po schválení v administrácii.

## Nasadenie z gitu (SSH)
```sh
cd ~/<koreň-webu>            # priečinok, ktorý je document root domény
git clone https://github.com/Maruna21574/Hotel_hradok_novy.git .   # prvýkrát (priečinok musí byť prázdny)
sh tools/setup.sh 'NoveHeslo'                                       # priečinky, práva, admin účet
# aktualizácia neskôr:
git pull && sh tools/setup.sh
```
Živé dáta (`data/*.json`, `storage/*`) sú v `.gitignore`, takže `git pull` ich neprepíše. Pred zmenou DNS nezabudnite zapnúť SSL certifikát (Let's Encrypt).
