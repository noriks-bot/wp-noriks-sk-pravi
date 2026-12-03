<?php
/**
 * NORIKS KneeSleeve — kompresijske navlake za koljena i noge: why sekcije po strukturi originala (reabtec.com/products/knitec-compression-supports-for-knees-and-legs).
 *
 * STRUKTURA ORIGINALA:
   1. trak logotipov medijev (Runner's World, Men's Health) - pri nas trak 4 prednosti z ikonami (tujih medijev in znamk ne kazemo)
   2. Our Athletes Trust: karusel fotografij sportnikov z imeni in opisi - pri nas mreza 3 fotografij sportnikov (3 v vrsti) z opisom sporta; imena tujih sportnikov, klubov in znamk izpuscena, logotipi na oblacilih odstranjeni
   3. video levo, besedilo desno: Regain control of your performance and mobility - pri nas video z originala (kader brez tuje znamke) + besedilo
   4. besedilo levo, animacija desno: Relieve pain and protect your knees - pri nas animacija z originala (mp4) + besedilo o oporu in stabilnosti (brez zdravstvenih trditev)
   5. promo trak BUY 2 GET 1 FREE - IZPUSCENO (tekoci promo trak, ponudbe ne nudimo)
   6. slika levo, besedilo desno: Reducing inflammation and swelling - pri nas slika z originala + besedilo o udobju kompresije (brez zdravstvenih trditev)
   7. besedilo levo, slika desno: One Solution. Multiple Conditions (seznam stanj) - pri nas slika z lokaliziranim seznamom aktivnosti (diagnoze zamenjane z aktivnostmi) + besedilo, nosenje v paru
   8. mnenja Trustpilot (kartice z mnenji) - pri nas 3 kartice mnenj z zvezdicami; Trustpilot in tuja ocena izpuscena, zdravstvene trditve izpuscene
   9. mreza 3 slik + besedilo: KniTec V2 is here - Lighter. Cooler. Stronger. - pri nas naslov + besedilo, pod tem mreza 3 slik (lokalizirane infografike)
   10. slika (tablica velikosti) + besedilo: New sizing - pri nas slika tablice (HR, samo EU cm) + tabela velikosti
   11. Beware of imitations + Over 46,000 athletes (samo besedilo) - IZPUSCENO: tuja znamka in tuje stevilo kupcev (nase stevilo v NORIKS pogojih)
   12. Customer Reviews s fotografijami - pri nas 3 kartice mnenj s fotografijami kupcev
   13. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
   14. Featured collections, blog, Need help - IZPUSCENO (drugi izdelki tuje trgovine)
   15. Instagram galerija: Real people. Real results. - pri nas karusel 5 fotografij (napisi na majicah lokalizirani v NORIKS)
 * BARVA ORIGINALA: #d8dc1e (neonsko rumena barva znamke na slikah in vodnih zigih originala, crni izdelki); svetel ton za --bg #f6f7dc, akcent #5c5e0c
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wsk_img = get_template_directory_uri() . '/img/kneesleeve/';
$wsk_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
?>
<div class="wsknee">

<section class="wsknee__s wsknee__s--bg wsknee__traka"><div class="wsknee__v wsknee__tmreza">
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><path d="M12 3c3 3.5 5 6.3 5 9a5 5 0 0 1-10 0c0-2.7 2-5.5 5-9z"/></svg></span><div class="wsknee__tt"><strong>Ľahké a priedušné</strong><span>Úplet, ktorý dýcha aj na dlhých tréningoch</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><rect x="4" y="5" width="16" height="5" rx="2.5"/><path d="M7 7.5h.01M10 7.5h.01M13 7.5h.01M16 7.5h.01"/><path d="M8 10v9M16 10v9"/></svg></span><div class="wsknee__tt"><strong>Protišmykový silikón</strong><span>Zostávajú na mieste aj na dlhých tratiach</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="12" cy="12" r="8.5"/><circle cx="12" cy="12" r="4.5"/><circle cx="12" cy="12" r="1"/></svg></span><div class="wsknee__tt"><strong>Cielená kompresia</strong><span>Obopína koleno, lýtko aj stehno</span></div></div>
  <div class="wsknee__tk"><span class="wsknee__ti"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><div class="wsknee__tt"><strong>Na každý šport</strong><span>Beh, posilňovňa, futbal, Hyrox</span></div></div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Nosia ich tí, ktorí trénujú</div>
  <h2 class="wsknee__h2 wsknee__c">Športovci im dôverujú – <em>na dráhe, ihrisku aj v posilňovni</em></h2>
  <p class="wsknee__p wsknee__c">Tréneri, bežci a súťažiaci ich nosia tam, kde kolená a nohy pracujú najviac: na atletickej dráhe, v posilňovni a na pretekoch. Kompresia sleduje každý pohyb a návleky zostávajú na mieste od prvého po posledné opakovanie.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-1.webp' ); ?>" alt="Športovec na atletickej dráhe s kompresnými návlekmi na nohách" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Atletika</span><strong>Tréner športového výkonu</strong><p>Každý deň na dráhe: rýchlosť, sila a správny pohyb – s kompresiou, ktorá neprekáža.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportasica-2.webp' ); ?>" alt="Športovkyňa oddychuje na atletickej dráhe v kompresných návlekoch" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Beh</span><strong>Bežkyňa na dlhé trate</strong><p>Kilometre na dráhe aj na ceste – návleky sa nezosúvajú a neodierajú ani na dlhých tréningoch.</p></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-sportas-3.webp' ); ?>" alt="Súťažiaci Hyrox s vrecom na pleciach a kompresným návlekom na kolene" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__oz">Hyrox</span><strong>Súťažiaci a tréner</strong><p>Výpady, drepy a nosenie bremien – stabilný pocit v kolene počas celých pretekov.</p></div></div>
  </div>
  <p class="wsknee__zak">Od prvého tréningu až po preteky – návleky, ktoré pracujú s vami.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-pokret-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video><span class="wsknee__znacka">Nová generácia</span></div>
  <div>
    <div class="wsknee__kicker">Pohyblivosť a výkon</div>
    <h2 class="wsknee__h2">Získajte späť kontrolu nad <em>svojím pohybom</em></h2>
    <p class="wsknee__p">Viac <em>pohodlia</em>, viac <em>opory</em> a lepší <em>pocit pri pohybe</em> – to je prísľub nového modelu. Keď vás kolená po dlhom dni alebo ťažkom tréningu trápia, každý krok môže byť výzvou.</p>
    <p class="wsknee__p">Preto majú návleky NORIKS KneeSleeve cielené spevnenie okolo kolena a pozdĺž celej nohy – aby ste sa hýbali voľnejšie, trénovali istejšie a žili bez obmedzení. Kompresný úplet obopína koleno, lýtko aj stehno a sleduje každý pohyb.</p>
    <ul class="wsknee__kv">
      <li><em>Cielená kompresia</em> – opora okolo kolena a pozdĺž nohy</li>
      <li><em>Úplet, ktorý sleduje pohyb</em> – bez obmedzovania</li>
      <li><em>Silikónový lem</em> – návlek zostáva na mieste</li>
    </ul>
    <p class="wsknee__zak">Hýbte sa voľnejšie – krok za krokom.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media"><video src="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.mp4' ); ?>" poster="<?php echo esc_url( get_template_directory_uri() . '/img/kneesleeve/noriks-kneesleeve-koljeno-video.jpg' ); ?>" autoplay muted loop playsinline webkit-playsinline preload="auto"></video></div>
  <div>
    <div class="wsknee__kicker">Opora pre koleno</div>
    <h2 class="wsknee__h2">Stabilita a ochrana <em>pre vaše kolená</em></h2>
    <p class="wsknee__p">Návleky obopínajú kolená ako druhá koža a poskytujú presnú, rovnomernú oporu okolo kĺbu. Nesťahujú na jednom mieste, ale rozkladajú tlak po celej ploche – takže ich takmer necítite.</p>
    <p class="wsknee__p">Sprevádzajú vás počas dlhej či intenzívnej námahy a dávajú <em>väčšiu stabilitu</em> a <em>trvalé pohodlie</em> – od rozcvičky po posledný kilometer. Mnohí ich nosia aj na dlhé prechádzky alebo keď sú celý deň na nohách.</p>
    <ul class="wsknee__kv">
      <li><em>Druhá koža</em> – tenký úplet, len 2 mm</li>
      <li><em>Rovnomerná opora</em> – bez tlakových bodov</li>
      <li><em>Na dlhú námahu</em> – pohodlné aj po niekoľkých hodinách</li>
    </ul>
    <p class="wsknee__zak">Viac istoty v každom kroku.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kompresija.webp' ); ?>" alt="Kompresné návleky obopínajú koleno aj lýtko" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Počas tréningu aj po ňom</div>
    <h2 class="wsknee__h2">Príjemná kompresia <em>a ľahšie nohy</em></h2>
    <p class="wsknee__p">Návleky sú určené na nosenie počas tréningu aj po ňom. Rovnomerná kompresia obopína svaly stehna a lýtka, takže nohy pri pohybe menej „plávajú“ a únava sa znáša ľahšie.</p>
    <p class="wsknee__p">Preto si ich mnohí nechávajú na nohách aj po športe – pre príjemnejší pocit pri oddychu, ceste domov alebo strečingu. Úplet dýcha, takže ani pri dlhšom nosení nie je horúci a lepkavý.</p>
    <ul class="wsknee__kv">
      <li><em>Počas tréningu</em> – pocit stability a kontroly</li>
      <li><em>Po tréningu</em> – príjemná kompresia, kým oddychujete</li>
      <li><em>Priedušný úplet</em> – sucho a príjemne</li>
    </ul>
    <p class="wsknee__zak">Od rozcvičky po strečing – v tom istom páre.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v wsknee__dva wsknee__dva--rev">
  <div class="wsknee__media wsknee__media--kv"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-za-sve-aktivnosti-sk.webp' ); ?>" alt="Kompresné návleky na beh, do posilňovne, na futbal, turistiku a dlhé státie" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Jeden produkt, veľa situácií</div>
    <h2 class="wsknee__h2">Jedno riešenie <em>na všetko, čo robíte</em></h2>
    <p class="wsknee__p">Od behu a posilňovne po futbal, turistiku či prácu, pri ktorej celý deň stojíte – kompresné návleky sa prispôsobia vašim potrebám a dajú vám spoľahlivé pohodlie, stabilitu a ochranu v každom kroku.</p>
    <p class="wsknee__p">Pre rovnomernú oporu odporúčame nosiť ich v <em>páre</em> – pretože keď sa jedno koleno trápi, druhé preberá záťaž. Preto sa návleky dodávajú ako pár, na ľavú aj pravú nohu.</p>
    <div class="wsknee__red3">
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><circle cx="14" cy="4.5" r="2"/><path d="M8 21l3-6 3 2v4M6 12l3-3 4 1 3 3 3 1"/></svg></span><strong>Beh</strong><span>cesty a chodníky</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M4 9v6M7 7v10M17 7v10M20 9v6M7 12h10"/></svg></span><strong>Posilňovňa</strong><span>drepy, výpady</span></div>
      <div><span class="wsknee__pi"><?php echo $wsk_svg; ?><path d="M3 20l6-10 4 6 3-4 5 8z"/></svg></span><strong>Hory</strong><span>výstup aj zostup</span></div>
    </div>
    <p class="wsknee__zak">Noste ich v páre – pre rovnováhu oboch nôh.</p>
  </div>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Skúsenosti zákazníkov</div>
  <h2 class="wsknee__h2 wsknee__c">Čo hovoria tí, ktorí <em>v nich trénujú</em></h2>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Opäť trénujem bez strachu</strong><p>Roky som sa trápil s kolenami a tieto návleky znamenali skutočný rozdiel. Opäť môžem trénovať bez neustáleho strachu z každého pohybu.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">D</i>Daniel K.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Veľký rozdiel na tréningu</strong><p>Len čo som ich začal nosiť na tréningy, všimol som si veľký rozdiel – viac stability a oveľa viac istoty pri pohybe.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">G</i>Gabriel P.</span></div></div>
    <div class="wsknee__k wsknee__k--tekst"><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><strong>Bez trenia a odierania</strong><p>Kúpil som ich pred ultramaratónom a prišli deň predtým. Prešiel som viac ako 100 000 krokov bez akéhokoľvek trenia a odierania. Odporúčam každému, kto behá dlhé trate.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">N</i>Norbert A.</span></div></div>
  </div>
  <p class="wsknee__zak">Stabilita, pohodlie a istota – na každom tréningu.</p>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Nová generácia</div>
  <h2 class="wsknee__h2 wsknee__c">Ľahšie. Priedušnejšie. <em>Silnejšie.</em></h2>
  <div class="wsknee__dvastolpca">
    <p class="wsknee__p">Nová generácia kompresných návlekov je navrhnutá tak, aby poskytla optimálnu oporu a dlhodobo podporovala váš výkon. Vďaka pružnosti a <em>cielenej kompresii</em> sa prispôsobia vašim pohybom – pre plynulú pohyblivosť a maximálne pohodlie.</p>
    <p class="wsknee__p">Ich <em>ľahký a odolný</em> dizajn zodpovedá nárokom športovcov a športovkýň a zároveň zachováva <em>voľnosť pohybu</em> pri cvičení. V porovnaní so starším modelom je úplet tenší, hladší a bez hrubých švov.</p>
  </div>
  <div class="wsknee__grid wsknee__g3 wsknee__galerija3">
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-trcanje-park.webp' ); ?>" alt="Bežec v kompresných návlekoch na moste" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-v2-detalji-sk.webp' ); ?>" alt="Detaily návlekov: protišmykový silikón, opora kĺbu, kompresia lýtka" loading="eager" decoding="async"></div>
    <div class="wsknee__gm"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-usporedba-sk.webp' ); ?>" alt="Porovnanie novej a starej verzie návlekov" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Tenší úplet, rovnaká opora – a úplná voľnosť pohybu.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v wsknee__dva">
  <div class="wsknee__media wsknee__media--cela"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-tablica-velicina-sk.webp' ); ?>" alt="Tabuľka veľkostí podľa obvodu stehna" loading="eager" decoding="async"></div>
  <div>
    <div class="wsknee__kicker">Veľkosti</div>
    <h2 class="wsknee__h2">Nové veľkosti, ktoré <em>sadnú ešte lepšie</em></h2>
    <p class="wsknee__p">Tabuľka veľkostí je prispôsobená širšej škále postáv – aby návleky sedeli pevne, a pritom nesťahovali. Správnu veľkosť zistíte tak, že si zmeriate obvod stehna v najširšom mieste a pozriete sa do tabuľky.</p>
    <div class="wsknee__tw"><table class="wsknee__tab"><thead><tr><th>Veľkosť</th><th>Obvod stehna</th></tr></thead><tbody>
      <tr><td>S: 35 – 45 cm</td><td>35 – 45 cm</td></tr>
      <tr><td>M: 46 – 50 cm</td><td>46 – 50 cm</td></tr>
      <tr><td>L: 51 – 57 cm</td><td>51 – 57 cm</td></tr>
      <tr><td>XL: 58 – 63 cm</td><td>58 – 63 cm</td></tr>
      <tr><td>2XL: 64 – 69 cm</td><td>64 – 69 cm</td></tr>
      <tr><td>3XL: 70 – 75 cm</td><td>70 – 75 cm</td></tr>
    </tbody></table></div>
    <p class="wsknee__zak">Medzi dvoma veľkosťami? Vezmite si menšiu.</p>
  </div>
</div></section>

<section class="wsknee__s"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Recenzie zákazníkov</div>
  <h2 class="wsknee__h2 wsknee__c">Fotografie zákazníkov – <em>na skutočnom tréningu</em></h2>
  <p class="wsknee__p wsknee__c">Zákazníci ich nosia na tráve, na podložke na cvičenie aj na ceste – takto na nich vyzerajú.</p>
  <div class="wsknee__grid wsknee__g3">
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-1.webp' ); ?>" alt="Zákazník s čiernym kompresným návlekom na tráve" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Zatiaľ výborné – sú veľmi pohodlné a môžem ich nosiť celý deň.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">S</i>Soňa D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-2.webp' ); ?>" alt="Zákazník v kompresných návlekoch na podložke na cvičenie" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Veľmi sa mi páči opora, ktorú dávajú – behám s väčšou istotou. Navliekajú sa ľahšie než kompresné legíny.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">J</i>Jana D.</span></div></div>
    <div class="wsknee__k"><div class="wsknee__km"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-kupac-3.webp' ); ?>" alt="Zákazník v kompresných návlekoch a teniskách na ceste" loading="eager" decoding="async"></div><div class="wsknee__kt"><span class="wsknee__zv">★★★★★</span><p>Výborná kvalita! Nosil som ich na dlhých behoch aj v posilňovni – výborná opora pre kolená. Vrelo odporúčam.</p><span class="wsknee__ime"><i class="wsknee__av" aria-hidden="true">M</i>Michal L.</span></div></div>
  </div>
  <p class="wsknee__zak">Sedia, zostávajú na mieste a vyzerajú dobre.</p>
</div></section>

<section class="wsknee__s wsknee__s--bg"><div class="wsknee__v">
  <div class="wsknee__kicker wsknee__c">Skutoční ľudia, skutočné tréningy</div>
  <h2 class="wsknee__h2 wsknee__c">Pozrite si ich <em>v pohybe</em></h2>
  <p class="wsknee__p wsknee__c">Beh, strečing, skoky a dlhé prechádzky – návleky, ktoré menia spôsob, akým sa hýbete, krok za krokom.</p>
  <div class="wsknee__kar">
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-1.webp' ); ?>" alt="Bežec v kompresných návlekoch na moste" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-2.webp' ); ?>" alt="Športovec si navlieka kompresný návlek" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-3.webp' ); ?>" alt="Beh v parku s kompresnými návlekmi" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-4.webp' ); ?>" alt="Skok na dráhe v kompresných návlekoch" loading="eager" decoding="async"></div>
    <div class="wsknee__km2"><img src="<?php echo esc_url( $wsk_img . 'noriks-kneesleeve-ugc-5.webp' ); ?>" alt="Športovec v kompresných návlekoch pri západe slnka" loading="eager" decoding="async"></div>
  </div>
  <p class="wsknee__zak">Vyskúšajte ich a pocíťte rozdiel v pohybe.</p>
</div></section>

<section class="wsknee__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS KneeSleeve', 'barva' => '#d8dc1e' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wsknee{color:#1c1c1c;font-family:inherit}
.wsknee__s{padding:72px 0;background:#fff}.wsknee__s.wsknee__s--bg{background:#f6f7dc}
.wsknee__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wsknee__c{text-align:center}
.wsknee__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#5c5e0c;margin:0 0 8px;font-weight:700}
.wsknee__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#d8dc1e;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px;box-shadow:0 0 0 1px rgba(92,94,12,.25)}
.wsknee__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wsknee__h2 em{font-style:italic;color:#5c5e0c}
.wsknee__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}.wsknee__p em{font-style:normal;font-weight:700;color:#1c1c1c}
.wsknee__zak{font-size:16px;font-weight:800;line-height:1.5;margin:18px 0 0}
.wsknee__v>.wsknee__zak{text-align:center}
.wsknee__dva .wsknee__zak{border-left:3px solid #d8dc1e;padding-left:14px}
/* trak */
.wsknee__s.wsknee__traka{padding:40px 0}
.wsknee__tmreza{display:grid;grid-template-columns:repeat(4,1fr);gap:18px}
.wsknee__tk{display:flex;align-items:center;gap:14px;background:#fff;border-radius:16px;padding:22px 18px;box-shadow:0 8px 24px rgba(92,94,12,.12)}
.wsknee__ti{flex:0 0 52px;width:52px;height:52px;border-radius:50%;background:linear-gradient(135deg,#1c1c1c,#3a3a3a);color:#d8dc1e;display:flex;align-items:center;justify-content:center;box-shadow:0 6px 14px rgba(0,0,0,.22)}
.wsknee__tt strong{display:block;font-size:16.5px;font-weight:800;line-height:1.25}.wsknee__tt span{display:block;font-size:13.5px;line-height:1.4;color:#5a5f6b;margin-top:3px}
/* slika + besedilo */
.wsknee__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wsknee__dva--rev>div:first-child{order:2}
.wsknee__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(0,0,0,.14);aspect-ratio:4/5;background:#e9e9e9}
.wsknee__media img,.wsknee__media video{width:100%;height:100%;object-fit:cover;display:block}
.wsknee__media--kv{aspect-ratio:1/1;background:#fff}.wsknee__media--kv img{object-fit:contain}
.wsknee__media--cela{aspect-ratio:auto;background:#fff}.wsknee__media--cela img{height:auto;object-fit:contain}
.wsknee__znacka{position:absolute;left:16px;top:16px;background:#d8dc1e;color:#1c1c1c;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wsknee__kv{list-style:none;margin:4px 0 6px;padding:0}.wsknee__kv li{position:relative;padding-left:32px;margin:0 0 12px;font-size:15.5px;line-height:1.55;list-style:none}
.wsknee__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:21px;height:21px;border-radius:50%;background:#1c1c1c;color:#d8dc1e;font-size:12px;display:flex;align-items:center;justify-content:center}
.wsknee__kv em{font-style:normal;font-weight:800}
.wsknee__red3{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin:8px 0 6px}
.wsknee__red3>div{background:#fff;border-radius:14px;padding:16px 10px;text-align:center;box-shadow:0 6px 18px rgba(0,0,0,.06)}
.wsknee__red3 strong{display:block;font-size:15px}.wsknee__red3>div>span:not(.wsknee__pi){font-size:13px;color:#555}
.wsknee__pi{width:44px;height:44px;border-radius:50%;background:#eef0b4;color:#5c5e0c;display:flex;align-items:center;justify-content:center;margin:0 auto 8px}.wsknee__pi svg{width:22px;height:22px}
/* kartice */
.wsknee__grid{display:grid;gap:22px;margin-top:24px;align-items:stretch}.wsknee__g3{grid-template-columns:repeat(3,1fr)}
.wsknee__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 22px rgba(0,0,0,.08);transition:transform .2s,box-shadow .2s}
.wsknee__k:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(92,94,12,.18)}
.wsknee__km img{width:100%;aspect-ratio:4/5;object-fit:cover;display:block}
.wsknee__kt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}.wsknee__kt strong{display:block;font-size:17px;margin:0 0 6px}.wsknee__kt p{margin:0 0 12px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wsknee__k--tekst .wsknee__kt{padding:28px 26px}
.wsknee__oz{display:inline-block;align-self:flex-start;background:#d8dc1e;color:#1c1c1c;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:5px 10px;border-radius:20px;margin-bottom:10px}
.wsknee__zv{color:#e0a33c;letter-spacing:2px;display:block;margin-bottom:8px}
.wsknee__ime{display:flex;align-items:center;gap:10px;font-weight:700;font-size:14px}
.wsknee__av{flex:0 0 34px;width:34px;height:34px;border-radius:50%;background:#eef0b4;color:#5c5e0c;font-style:normal;font-weight:800;font-size:14px;display:inline-flex;align-items:center;justify-content:center}
/* nova generacija */
.wsknee__dvastolpca{display:grid;grid-template-columns:1fr 1fr;gap:32px;margin-top:6px}
.wsknee__gm{border-radius:16px;overflow:hidden;box-shadow:0 10px 28px rgba(0,0,0,.10)}.wsknee__gm img{width:100%;aspect-ratio:1/1;object-fit:cover;display:block}
/* tabela */
.wsknee__tw{overflow-x:auto;margin:6px 0 4px}.wsknee__tab{width:100%;border-collapse:collapse;background:#fff;border-radius:14px;overflow:hidden;font-size:15px}
.wsknee__tab th,.wsknee__tab td{padding:11px 14px;border-bottom:1px solid #eee;text-align:left}.wsknee__tab th{background:#111!important;color:#fff!important;font-weight:700}
.wsknee__tab tr:nth-child(even) td{background:#fafaf0}
/* karusel */
.wsknee__kar{display:grid;grid-auto-flow:column;grid-auto-columns:calc((100% - 66px)/4);gap:22px;margin-top:24px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:thin;padding-bottom:8px}
.wsknee__kar>*{scroll-snap-align:start}
.wsknee__km2{border-radius:16px;overflow:hidden;box-shadow:0 10px 26px rgba(0,0,0,.12)}.wsknee__km2 img{width:100%;aspect-ratio:3/4;object-fit:cover;display:block}
@media (max-width:860px){.wsknee__s{padding:46px 0}.wsknee__s.wsknee__traka{padding:30px 0}
.wsknee__dva{grid-template-columns:1fr;gap:24px}.wsknee__dva--rev>div:first-child{order:0}
.wsknee__tmreza{grid-template-columns:1fr 1fr;gap:12px}.wsknee__tk{flex-direction:column;text-align:center;padding:18px 12px;gap:10px}.wsknee__tt strong{font-size:15px}
.wsknee__g3{grid-auto-flow:column;grid-auto-columns:82%;grid-template-columns:none;overflow-x:auto;scroll-snap-type:x mandatory;padding-bottom:6px}.wsknee__g3>*{scroll-snap-align:start}
.wsknee__dvastolpca{grid-template-columns:1fr;gap:0}.wsknee__kar{grid-auto-columns:72%}}
@media (max-width:767px){.wsknee__v{padding:0 16px}}
@media (max-width:420px){.wsknee__red3{grid-template-columns:1fr 1fr 1fr;gap:8px}.wsknee__red3>div{padding:12px 4px}.wsknee__red3 strong{font-size:13.5px}}
</style>
