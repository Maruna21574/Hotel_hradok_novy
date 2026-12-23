#!/bin/sh
# Prvé nasadenie / aktualizácia na hostingu:  sh tools/setup.sh [heslo-do-adminu]
# Vytvorí potrebné priečinky, nastaví práva a (ak ešte chýba) založí data/admin.json.
cd "$(dirname "$0")/.." || exit 1
mkdir -p data storage/rl storage/sessions assets/img
chmod 775 data storage storage/rl storage/sessions assets/img 2>/dev/null
touch storage/inquiries.log && chmod 664 storage/inquiries.log 2>/dev/null
if [ ! -f data/admin.json ]; then
  if [ -z "$1" ]; then echo "! data/admin.json chýba. Spusti znova s heslom:  sh tools/setup.sh 'NoveHeslo'"; else
    php -r 'file_put_contents("data/admin.json", json_encode(["user"=>"HotelHradok","hash"=>password_hash($argv[1],PASSWORD_DEFAULT)]));' "$1" && chmod 664 data/admin.json && echo "OK: admin účet vytvorený (používateľ HotelHradok)"
  fi
else echo "OK: data/admin.json už existuje – nemením"; fi
echo "Hotovo. PHP: $(php -v | head -1)"
