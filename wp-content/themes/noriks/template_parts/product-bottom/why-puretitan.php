<?php
/**
 * NORIKS PureTitan — tava od 100 % cistog titana bez premaza: why sekcije po strukturi originala
 * (titanoxufficiale.com/products/padella-100-titanio-puro-titanox-it).
 *
 * STRUKTURA ORIGINALA:
   1. "IN AZIONE": naslov + vodoravni karusel 5 pokoncnih videov kuhanja - pri nas enako (5 videov originala, karusel s puscicami)
   2. "Hanno ritrovato il piacere di cucinare" + ocena + karusel kartic kupcev (fotografija ali video zgoraj, citat, ime, preverjen kupec) - pri nas enako, 6 kartic (videi in fotografije originala; znamka na etiketi in vrecki zamenjana z NORIKS, fotografije z vidno tujo znamko izpuscene); tuja ocena/stevilo mnenj zamenjana z nasim (4,8 / 1.081)
   3. trak logotipov medijev (ticker) - IZPUSCENO: tuje znamke medijev
   4. "7 MOTIVI": naslov + 7 ostevilcenih vrstic slika/video ob besedilu - pri nas 7 vrstic cik-cak z mediji originala (4 videi, 3 slike); "dozivljenjsko jamstvo" zamenjano z izdrzljivostjo, zdravstvene trditve izpuscene
   5. gumb CTA - IZPUSCENO (brez CTA blokov)
   6. "IL PROBLEMA": naslov + 3 kartice s sliko v vrsti (lijepljenje, premaz v hrani, nova tava vsake 2 godine) - pri nas enako, 3 kartice z ikonami in slikami originala
   7. slideshow brez vsebine - IZPUSCENO
   8. "RECENSIONI DEI CLIENTI": karusel tekstnih mnenj z zvezdicami, naslovom in imenom - pri nas mreza 6 kartic mnenj (3 v vrsti) + nasa ocena
   9. promo slika ustanovitelja s tujo znamko in akcijo - IZPUSCENO (tuja znamka, akcija)
  10. ponovljena nakupna skatla - IZPUSCENO (je ze zgoraj)
  11. FAQ - pri nas FAQ v sekciji mnenj (Informacije o proizvodu)
  12. "OFFERTA LIMITATA" z odstevalnikom - IZPUSCENO (promo)
  13. 4 ikone (brezplacna dostava, podpora, 30 dni, varno placilo) - pri nas skupna sekcija NORIKS pogoji na koncu
 * BARVA ORIGINALA: #273b84 (temno modre oznake in gumbi na infografikah originala); svetel ton za --bg #eef1f8, akcent #273b84
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wspt_tema = get_template_directory_uri();
$wspt_img = $wspt_tema . '/img/puretitan/';
$wspt_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wspt_vid = function ( $pot ) use ( $wspt_tema ) {
	return '<video src="' . esc_url( $wspt_tema . $pot ) . '" poster="' . esc_url( $wspt_tema . str_replace( '.mp4', '.jpg', $pot ) ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata"></video>';
};
$wspt_razlogi = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-1.mp4', 'znacka' => 'Bez povlaku', 'naslov' => 'Povrch, na ktorom sa <em>nič neprilepí</em>',
		'p' => array( 'K čistému titánu jedlo prirodzene slabo priľne a kovaný povrch panvice vytvára tisíce drobných výstupkov, ktoré zmenšujú kontakt jedla s dnom. Práve vďaka tejto kombinácii sa vajcia, ryby aj mäso uvoľnia samy – bez akéhokoľvek povlaku.',
			'Nepotrebujete žiadne špeciálne triky ani dlhé predhrievanie ako pri bežnej antikorovej panvici. Varíte normálne, jedlo otočíte obracačkou a ono sa kĺže.' ),
		'zak' => 'Vajce sa z panvice skĺzne – aj bez povlaku.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-2.webp', 'alt' => 'Klasická panvica s poškodeným povlakom a panvica z čistého titánu na plynovom sporáku', 'znacka' => 'Bez PFAS', 'naslov' => 'Bez povlaku – <em>bez PFAS, PTFE a PFOA</em>',
		'p' => array( 'Povlak klasickej panvice sa časom opotrebuje a jeho drobné kúsky končia v jedle. NORIKS PureTitan nemá povlak, ktorý by sa mohol olupovať – varíte priamo na povrchu z čistého titánu.',
			'Žiadna chemická vrstva, žiadna impregnácia a žiadne skryté prísady. V panvici je len to, čo ste do nej dali: vaše jedlo.' ),
		'zak' => 'Len titán a vaše jedlo – nič medzi tým.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-3.webp', 'alt' => 'Losos s cestovinami v panvici z čistého titánu', 'znacka' => 'Rovnomerne', 'naslov' => 'Titán pre <em>plnšiu chuť</em>',
		'p' => array( 'Panvica sa rýchlo zohreje a teplo sa rovnomerne rozloží po celom dne – bez studených okrajov a pripáleného stredu. Mäso získa peknú kôrku, zelenina sa opečie a šťavy zostanú v jedle.',
			'Rovnomerné pečenie znamená menej miešania a menej hádania: jedlo je od okraja po stred prepečené rovnako a má plnšiu chuť.' ),
		'zak' => 'Rovnako prepečené od okraja po stred.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-razlog-4-sk.webp?v=2', 'alt' => 'Vajce pripravené na klasickej panvici s množstvom oleja a na titánovej panvici s trochou oleja', 'znacka' => '', 'naslov' => '<em>3-krát menej</em> oleja',
		'p' => array( 'Jedlo už nemusíte topiť v oleji, aby sa vám podarilo. Kovanému povrchu stačí na rovnaký výsledok kvapka tuku – vajce, palacinka ani steak sa neprilepia ani s trochou oleja.',
			'Menej oleja v panvici znamená ľahšie jedlo na tanieri a menej mastných škvŕn na sporáku.' ),
		'zak' => 'Stačí kvapka oleja.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-5.mp4', 'znacka' => 'Všetky dosky', 'naslov' => 'Na <em>všetky typy varných dosiek</em>',
		'p' => array( 'Indukcia, plyn, elektrická platňa, sklokeramika alebo rúra – panvica funguje na všetkých typoch varných dosiek a bez problémov zapadne do vašej kuchyne.',
			'Dno panvice je prispôsobené indukcii a v rúre znesie teplotu až do 260 °C. Mäso opečiete na sporáku a dokončíte v rúre – v tej istej panvici.' ),
		'zak' => 'Jedna panvica na sporák aj do rúry.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-6.mp4', 'znacka' => 'Umývačka riadu', 'naslov' => 'Čistá <em>za pár sekúnd</em>',
		'p' => array( 'Teplá voda, trochu saponátu a jeden ťah špongiou – a panvica je ako nová. Keďže sa jedlo neprilepí ani nepripáli, odpadá drhnutie aj namáčanie cez noc.',
			'Panvicu môžete dať aj do umývačky riadu, ale pravdepodobne to ani nebudete potrebovať.' ),
		'zak' => 'Špongia, voda – a hotovo.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-razlog-7.mp4?v=2', 'znacka' => 'Z kovu', 'naslov' => 'Vyrobená z kovu, <em>stvorená, aby vydržala</em>',
		'p' => array( 'Toto nie je panvica na jedno použitie s povlakom, ktorý len vyzerá ako titán. Je vyrobená z kovu, odolná a navrhnutá tak, aby vo vašej kuchyni zostala celé roky.',
			'Kovové obracačky, metličky a kliešte môžete používať bez obáv – nie je tu povlak, ktorý by sa poškriabal alebo olúpal.' ),
		'zak' => 'Kúpte raz – varte roky.' ),
);
$wspt_kupci = array(
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-1.mp4?v=2', 'ime' => 'Viera S.', 't' => 'Natočila som svoj prvý recept na tejto panvici. Mala som už dosť varenia na panvici, z ktorej sa lúpe povlak. Teraz varím v pohode a nič sa neprilepí. Odporúčam na 100 %!' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-2-sk.webp', 'alt' => 'Pečené kura so zemiakmi v panvici z čistého titánu', 'ime' => 'Katarína M.', 't' => 'Prvé kura v novej panvici. Trochu som sa bála, že sa bez povlaku prilepí, ale vôbec nie. A umytie mi zabralo len dve minúty. S nákupom som spokojná.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-3.mp4', 'ime' => 'Petra V.', 't' => 'Kúpila som ju, aby som sa zbavila starej panvice s povlakom, a nakoniec ma najviac nadchla kvalita pečenia. Jedlá sa mi vždy podaria bez veľkej námahy.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-4.webp?v=2', 'alt' => 'Zákazník drží panvicu z čistého titánu na záhradnom grile', 'ime' => 'Andrej D.', 't' => 'Varím takmer každý deň a na panvici ešte nie je ani škrabanec. Jednoznačne najlepšia investícia, akú som mohol do svojej kuchyne urobiť.' ),
	array( 'video' => '/img/puretitan/noriks-puretitan-kupac-5.mp4', 'ime' => 'Elena R.', 't' => 'Mojou špecialitou sú fašírky. Na starej panvici sa lepili, rozpadávali a stále som musela škrabať. Teraz sa kĺžu samy a prepečenie je oveľa rovnomernejšie.' ),
	array( 'slika' => '/img/puretitan/noriks-puretitan-kupac-6.webp', 'alt' => 'Mama s deťmi v kuchyni drží panvicu z čistého titánu', 'ime' => 'Alžbeta B.', 't' => 'Chcela som panvicu bez povlaku, na ktorej pokojne varím pre celú rodinu. Deti jedia svoje obľúbené jedlá a ja nerozmýšľam nad tým, čo sa z panvice lúpe.' ),
);
$wspt_recenzije = array(
	array( 'Varím uvoľnenejšie', 'Predtým som nerozmýšľala nad povrchom, na ktorom varím… teraz si naň dávam pozor. Stalo sa to automatické a úprimne, zmenilo to celý môj pohľad na varenie. Ďakujem!', 'Natália P.' ),
	array( 'Jediná panvica, ktorá plní sľuby', 'Vyskúšal som všetko – liatinu, antikor, keramiku. Nič nevydržalo dlho. Túto mám 8 mesiacov: nula škrabancov, nič sa nelepí. Losos sa uvoľní sám.', 'Marek B.' ),
	array( 'Menej starostí', 'Varím narýchlo, keď prídem z práce, a prekážalo mi, keď sa jedlo prilepilo alebo pripálilo. Teraz je všetko čistejšie, rýchlejšie a jednoduchšie. Ušetrila som čas.', 'Sára T.' ),
	array( 'Jednoducho, rýchlo, bez stresu', 'Úprimne, vrátila mi radosť z varenia. Ľahko sa používa, takmer nič sa neprilepí a nemusím premýšľať nad každým pohybom.', 'Kamila F.' ),
	array( 'Rozdiel je cítiť', 'Vyskúšala som už dosť panvíc a táto je naozaj iná. Pečenie je rovnomernejšie, čistejšie a mám ho viac pod kontrolou. S panvicami s povlakom sa to nedá porovnať.', 'Eliška G.' ),
	array( 'Bez komplikácií', 'Nie som kuchárka, chcem len variť bez komplikácií. Táto panvica robí presne to. A už žiadny povlak, ktorý sa lúpe do jedla. To je všetko, čo som potrebovala.', 'Amália L.' ),
);
?>
<div class="wspt">

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">V akcii</div>
  <h2 class="wspt__h2 wspt__c">NORIKS PureTitan <em>v skutočnej kuchyni</em></h2>
  <p class="wspt__p wspt__c">Vajcia, steaky, ryby a zelenina – pozrite sa, ako sa jedlo na kovanom povrchu z čistého titánu pečie a uvoľňuje bez povlaku a bez množstva oleja.</p>
  <div class="wspt__kar wspt__kar--vid" data-wspt-kar>
    <?php foreach ( array( '/img/puretitan/noriks-puretitan-na-djelu-1.mp4', '/img/puretitan/noriks-puretitan-na-djelu-2.mp4', '/img/puretitan/noriks-puretitan-na-djelu-3.mp4', '/img/puretitan/noriks-puretitan-na-djelu-4.mp4?v=2', '/img/puretitan/noriks-puretitan-na-djelu-5.mp4' ) as $wspt_v ) : ?>
    <div class="wspt__vk"><?php echo $wspt_vid( $wspt_v ); ?></div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Varíte ako zvyčajne – a jedlo sa uvoľní samo.</p>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Zákazníci varia</div>
  <h2 class="wspt__h2 wspt__c">Opäť si užívajú varenie <em>bez povlaku</em></h2>
  <div class="wspt__ocena"><span class="wspt__zv">★★★★★</span><strong>Výborné 4,8 / 5</strong><span>na základe 1 081 recenzií</span></div>
  <div class="wspt__kar wspt__kar--kup" data-wspt-kar>
    <?php foreach ( $wspt_kupci as $k ) : ?>
    <div class="wspt__kk">
      <div class="wspt__kkm"><?php echo isset( $k['video'] ) ? $wspt_vid( $k['video'] ) : '<img src="' . esc_url( $wspt_tema . $k['slika'] ) . '" alt="' . esc_attr( $k['alt'] ) . '" loading="eager" decoding="async">'; ?></div>
      <div class="wspt__kkt">
        <span class="wspt__prov"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="9"/><path d="M7.8 12.3l2.8 2.8 5.6-5.8"/></svg>Overený zákazník</span>
        <p>„<?php echo esc_html( $k['t'] ); ?>“</p>
        <strong><?php echo esc_html( $k['ime'] ); ?></strong>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak">Od prvého vajíčka po nedeľný obed – panvica, po ktorej siahajú každý deň.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">7 dôvodov</div>
  <h2 class="wspt__h2 wspt__c">Prečo bude NORIKS PureTitan <em>poslednou panvicou, ktorú si kúpite</em></h2>
  <p class="wspt__p wspt__c">Panvica z čistého titánu, ktorá nahradí všetky ostatné.</p>
  <div class="wspt__razlogi">
    <?php foreach ( $wspt_razlogi as $n => $r ) : ?>
    <div class="wspt__dva<?php echo $n % 2 ? ' wspt__dva--rev' : ''; ?>">
      <div class="wspt__media"><?php echo isset( $r['video'] ) ? $wspt_vid( $r['video'] ) : '<img src="' . esc_url( $wspt_tema . $r['slika'] ) . '" alt="' . esc_attr( $r['alt'] ) . '" loading="eager" decoding="async">'; ?><?php if ( $r['znacka'] ) : ?><span class="wspt__znacka"><?php echo esc_html( $r['znacka'] ); ?></span><?php endif; ?></div>
      <div>
        <span class="wspt__st"><?php echo (int) $n + 1; ?></span>
        <h3 class="wspt__h3"><?php echo wp_kses( $r['naslov'], array( 'em' => array() ) ); ?></h3>
        <?php foreach ( $r['p'] as $p ) : ?><p class="wspt__p"><?php echo esc_html( $p ); ?></p><?php endforeach; ?>
        <p class="wspt__zak"><?php echo esc_html( $r['zak'] ); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</div></section>

<section class="wspt__s"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Problém</div>
  <h2 class="wspt__h2 wspt__c">Klasické panvice <em>neplnia sľuby</em></h2>
  <p class="wspt__p wspt__c">Za peknými sľubmi sa skrýva panvica, ktorá sa opotrebuje, lúpe a ktorú musíte každých pár rokov kupovať znova.</p>
  <div class="wspt__grid">
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-1.webp' ); ?>" alt="Vajce prilepené na poškodenej panvici s povlakom" loading="eager" decoding="async"><span class="wspt__kst">1</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><circle cx="12" cy="12" r="8.5"/><path d="M8 15c1-1.2 2.4-1.8 4-1.8s3 .6 4 1.8"/><path d="M9 9.5h.01M15 9.5h.01"/></svg></span><strong>Nakoniec sa všetko prilepí</strong><p>Povlak sa opotrebúva pri každom varení. Jedlo sa lepí, treba čoraz viac tuku, a aj tak sa nepodarí.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-2.webp' ); ?>" alt="Steak a fazuľové struky na tanieri s výstražnou značkou" loading="eager" decoding="async"><span class="wspt__kst">2</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M12 3l9 16H3z"/><path d="M12 10v4M12 17h.01"/></svg></span><strong>Povlak končí na tanieri</strong><p>Pri každom varení sa povlak opotrebúva a lúpe. Jeho drobné kúsky končia v jedle celej rodiny.</p></div></div>
    <div class="wspt__k"><div class="wspt__km"><img src="<?php echo esc_url( $wspt_img . 'noriks-puretitan-problem-3.webp' ); ?>" alt="Staré poškodené panvice v odpadkovom koši" loading="eager" decoding="async"><span class="wspt__kst">3</span></div><div class="wspt__kt"><span class="wspt__ik"><?php echo $wspt_svg; ?><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13"/><path d="M10 11v6M14 11v6"/></svg></span><strong>Nová panvica každé 2 roky</strong><p>Povlak sa opotrebuje a panvica skončí v koši. Pri kúpe lacné, no za 10 rokov vás vyjdú takmer na 150 €.</p></div></div>
  </div>
  <p class="wspt__zak">Preto sme vyrobili panvicu bez povlaku – z čistého titánu.</p>
</div></section>

<section class="wspt__s wspt__s--bg"><div class="wspt__v">
  <div class="wspt__kicker wspt__c">Recenzie zákazníkov</div>
  <h2 class="wspt__h2 wspt__c">Čo hovoria tí, ktorí na nej <em>už varia</em></h2>
  <div class="wspt__grid wspt__grid--rec">
    <?php foreach ( $wspt_recenzije as $r ) : ?>
    <div class="wspt__rk">
      <span class="wspt__zv">★★★★★</span>
      <strong class="wspt__rn"><?php echo esc_html( $r[0] ); ?></strong>
      <p><?php echo esc_html( $r[1] ); ?></p>
      <div class="wspt__ri"><span class="wspt__av"><?php echo esc_html( mb_substr( $r[2], 0, 1 ) ); ?></span><span><strong><?php echo esc_html( $r[2] ); ?></strong> · Overená recenzia</span></div>
    </div>
    <?php endforeach; ?>
  </div>
  <p class="wspt__zak"><span class="wspt__vel">4,8 / 5</span> na základe 1 081 recenzií a viac ako 120 000 zákazníkov.</p>
</div></section>

<section class="wspt__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS PureTitan', 'barva' => '#273b84' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wspt{color:#1c1c1c;font-family:inherit}
.wspt__s{padding:72px 0;background:#fff}.wspt__s.wspt__s--bg{background:#eef1f8}
.wspt__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wspt__c{text-align:center}
.wspt__kicker{font-size:12.5px;letter-spacing:1.8px;text-transform:uppercase;color:#273b84;margin:0 0 8px;font-weight:700}
.wspt__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#273b84;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wspt__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 18px;color:#1c1c1c}.wspt__h2 em,.wspt__h3 em{font-style:italic;color:#273b84}
.wspt__h3{font-size:clamp(21px,2.4vw,27px);font-weight:800;line-height:1.25;margin:0 0 14px;color:#1c1c1c}
.wspt__p{font-size:15.5px;line-height:1.65;color:#333;margin:0 0 14px}
.wspt__zak{font-size:16px;font-weight:800;line-height:1.5;margin:22px 0 0}
.wspt__v>.wspt__zak{text-align:center}
.wspt__dva .wspt__zak{border-left:3px solid #273b84;padding-left:14px;margin-top:16px}
/* karusel */
.wspt__karw{position:relative;margin-top:26px}
.wspt__kar{display:grid;grid-auto-flow:column;gap:20px;overflow-x:auto;scroll-snap-type:x mandatory;scrollbar-width:none;padding:4px 2px 14px}
.wspt__kar::-webkit-scrollbar{display:none}
.wspt__kar>*{scroll-snap-align:start}
.wspt__kar--vid{grid-auto-columns:calc((100% - 80px) / 5)}
.wspt__kar--kup{grid-auto-columns:calc((100% - 40px) / 3)}
.wspt__pus{position:absolute;top:50%;transform:translateY(-50%);width:44px;height:44px;border-radius:50%;border:0;background:#fff;box-shadow:0 4px 14px rgba(39,59,132,.25);font-size:24px;line-height:44px;cursor:pointer;z-index:2;color:#273b84;padding:0}
.wspt__pus--l{left:-16px}.wspt__pus--d{right:-16px}
.wspt__vk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#1c1c1c;box-shadow:0 10px 26px rgba(39,59,132,.18)}
.wspt__vk video{width:100%;height:100%;object-fit:cover;display:block}
/* kupci */
.wspt__ocena{display:flex;align-items:center;justify-content:center;gap:10px;flex-wrap:wrap;font-size:15px;color:#444;margin:-4px 0 0}
.wspt__ocena strong{font-size:17px;color:#1c1c1c}
.wspt__zv{color:#e0a33c;letter-spacing:2px;font-size:17px}
.wspt__kk{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12)}
.wspt__kkm{aspect-ratio:1/1;background:#1c1c1c}.wspt__kkm img,.wspt__kkm video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__kkt{padding:20px 22px 22px;flex:1;display:flex;flex-direction:column}
.wspt__kkt p{margin:10px 0 14px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__kkt strong{font-size:15px}
.wspt__prov{display:inline-flex;align-items:center;gap:6px;font-size:12.5px;font-weight:700;letter-spacing:.6px;text-transform:uppercase;color:#1f8a4c}
.wspt__prov svg{width:18px;height:18px}
/* 7 razloga */
.wspt__razlogi{display:flex;flex-direction:column;gap:56px;margin-top:34px}
.wspt__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wspt__dva--rev>div:first-child{order:2}
.wspt__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(39,59,132,.20);aspect-ratio:4/5;background:#1c1c1c}
.wspt__media img,.wspt__media video{width:100%;height:100%;object-fit:cover;display:block}
.wspt__razlogi .wspt__media{aspect-ratio:1/1}
.wspt__znacka{position:absolute;left:16px;top:16px;background:#fff;color:#273b84;font-size:12px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wspt__st{display:inline-flex;align-items:center;justify-content:center;width:46px;height:46px;border-radius:50%;background:#273b84;color:#fff;font-size:20px;font-weight:800;margin:0 0 14px;box-shadow:0 6px 14px rgba(39,59,132,.30)}
/* problem */
.wspt__grid{display:grid;grid-template-columns:repeat(3,1fr);gap:22px;margin-top:26px;align-items:stretch}
.wspt__k{background:#fff;border-radius:16px;overflow:hidden;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.12);transition:transform .2s,box-shadow .2s}
.wspt__k:hover,.wspt__rk:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(39,59,132,.20)}
.wspt__km{position:relative}.wspt__km img{width:100%;aspect-ratio:4/3;object-fit:cover;display:block}
.wspt__kst{position:absolute;left:14px;top:14px;width:36px;height:36px;border-radius:50%;background:#c62828;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center}
.wspt__kt{padding:22px 24px 24px;text-align:center;flex:1}
.wspt__kt strong{display:block;font-size:18px;font-weight:800;margin:0 0 8px}.wspt__kt p{margin:0;font-size:15px;line-height:1.6;color:#444}
.wspt__ik{width:54px;height:54px;border-radius:50%;background:#dfe5f3;color:#273b84;border:1px solid #273b84;display:flex;align-items:center;justify-content:center;margin:-50px auto 12px;position:relative;box-shadow:0 0 0 5px #fff}
/* recenzije */
.wspt__rk{background:#fff;border-radius:16px;padding:26px 24px;display:flex;flex-direction:column;box-shadow:0 8px 24px rgba(39,59,132,.10);transition:transform .2s,box-shadow .2s}
.wspt__rn{display:block;font-size:17px;font-weight:800;margin:8px 0 8px}
.wspt__rk p{margin:0 0 16px;font-size:15.5px;line-height:1.55;color:#333;flex:1}
.wspt__ri{display:flex;align-items:center;gap:10px;font-size:14px;color:#555}
.wspt__av{width:38px;height:38px;border-radius:50%;background:#dfe5f3;color:#273b84;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 38px}
.wspt__vel{font-size:22px;color:#273b84}
@media (max-width:860px){
  .wspt__s{padding:48px 0}
  .wspt__v{padding:0 16px}
  .wspt__dva{grid-template-columns:1fr;gap:22px}.wspt__dva--rev>div:first-child{order:0}
  .wspt__razlogi{gap:44px}
  .wspt__kar--vid{grid-auto-columns:46%}
  .wspt__kar--kup{grid-auto-columns:84%}
  .wspt__pus--l{left:4px}.wspt__pus--d{right:4px}
  .wspt__grid{grid-template-columns:1fr;gap:30px}
}
@media (min-width:561px) and (max-width:860px){.wspt__grid--rec{grid-template-columns:1fr 1fr;gap:20px}}
</style>
<script>
(function(){document.querySelectorAll('[data-wspt-kar]').forEach(function(k){
  var w=document.createElement('div');w.className='wspt__karw';k.parentNode.insertBefore(w,k);w.appendChild(k);
  ['l','d'].forEach(function(s){var b=document.createElement('button');b.type='button';b.className='wspt__pus wspt__pus--'+s;b.setAttribute('aria-label',s==='l'?'Prethodno':'Sljedeće');b.innerHTML=s==='l'?'&#8249;':'&#8250;';
    b.addEventListener('click',function(){var x=k.firstElementChild;var d=x?x.getBoundingClientRect().width+20:300;k.scrollBy({left:s==='l'?-d:d,behavior:'smooth'});});w.appendChild(b);});
});})();
</script>
