<?php
/**
 * [SK] prevod HR datoteke (port 9. 12. 2026), besedila v jeziku trga.
 * NORIKS AquaStraw — filtar-slamka za vodu za hitne slucajeve: why sekcije po strukturi originala
 * (shoppureflow.net/products/pureflow-emergency-water-filter-straw-system).
 *
 * (opis pod gumbom, od vrha navzdol)
 * STRUKTURA ORIGINALA:
   1. "Trusted By Families" - naslov + karusel 5 UGC videov - pri nas naslov + 5 videov v vrsti/karusel (napisi prevedeni v HR, overlay)
   2. "Built To Work When It Matters Most" - 4 kartice faz filtracije + video razstavljanja + trak 4 stevilk (99,99 % / 0,01 µ / 1.800 gal / bez roka) - pri nas video levo (brez angleskih oznak), 4 kartice faz desno, trak stevilk spodaj (galoni v litre)
   3. ponovljen naslov + CTA gumb - pri nas izpusceno (brez CTA blokov)
   4. "Every Straw Inspected" - uvod + 4 kartice z ikonami (materiali, 99,99 % laboratorij, pod tlakom, nikad ne istjece) + slika - pri nas uvod, 4 kartice z ikonami in slika (NORIKS na slamkah)
   5. "Real Survival Gear VS Drawer Filler" - primerjalna tabela 9 vrstic (naš / drugi) - pri nas <table> z istimi vrsticami
   6. "See Why Families Are Switching" + CTA - pri nas izpusceno (brez CTA blokov)
   7. "What Our Customers Say" (widget z mnenji) - pri nas ocena + 3 kartice mnenj (prevedena z originala)
   8. "Our 30-Day Guarantee" - ikona + besedilo - pri nas ikona + besedilo o 30 dneh za povrat
   9. "Real Families. Real Peace of Mind." + CTA - pri nas izpusceno (brez CTA blokov)
  10. FAQ - pri nas v FAQ spodaj (auto_reviews/FAQ_HR_straw.php)
  11. 3 mnenja s fotografijo (Robert T, Lori N, Karen A) - pri nas 3 kartice s fotografijo, hrvaska imena
  12. "One Less Thing to Worry About" + CTA - pri nas zakljucni stavek v pogojih
  13. pogoji trgovine - pri nas skupna sekcija NORIKS pogoji
 * BARVA ORIGINALA: #bf4101 (oranzna slamke in gumbov originala); svetel ton za --bg #fbf1ea
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
$wst_t   = get_template_directory_uri() . '/img/straw/';
$wst_i   = function ( $f ) use ( $wst_t ) { return esc_url( $wst_t . $f . '?v=p0912sk' ); };
$wst_vid = function ( $pot, $alt ) {
	$u = get_template_directory_uri();
	return '<video src="' . esc_url( $u . $pot . '?v=p0912sk' ) . '" poster="' . esc_url( $u . preg_replace( '/\.mp4$/', '.jpg', $pot ) . '?v=p0912sk' ) . '" autoplay muted loop playsinline webkit-playsinline preload="metadata" aria-label="' . esc_attr( $alt ) . '"></video>';
};
$wst_svg = '<svg viewBox="0 0 24 24" width="26" height="26" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">';
$wst_da  = '<span class="wst__da" aria-label="áno"><svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><polyline points="4 12 9.5 17.5 20 7"/></svg></span>';
$wst_ne  = '<span class="wst__ne" aria-label="nie"><svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6.5 6.5l11 11M17.5 6.5l-11 11"/></svg></span>';
$wst_tab = array(
	array( 'Čo je v balení', 'Slamka + filtračná súprava', 'vak, hadička a preplachovacia striekačka', 'Len slamka', 'väčšina nemá nič na naplnenie hrnca' ),
	array( 'Presnosť filtrácie', '0,01 mikrónu', 'zachytí 99,99 % baktérií a prvokov', '0,2 mikrónu', '20× väčšie póry' ),
	array( 'Kapacita filtra', 'až 6 800 litrov', 'päť rokov pitnej vody na každý deň', 'okolo 3 800 litrov', 'približne polovičná životnosť' ),
	array( 'Trvanlivosť', 'bez dátumu exspirácie', 'uložte ju suchú a pustite z hlavy', '3 až 5 rokov', 'väčšina exspiruje v zásuvke' ),
	array( 'Bezpečnosť materiálov', 'materiály vhodné na styk s potravinami, bez BPA', '', 'materiály často nie sú uvedené', 'nevedno, čo je v plaste' ),
	array( 'Ako funguje', 'čisto mechanicky', 'bez batérií, chemikálií a pohyblivých častí', 'často chemicky alebo s aktívnym uhlím', 'časom sa vyčerpá' ),
	array( 'Keď spomalí', 'preplachovacia striekačka v balení', 'vytlačíte nečistoty a pokračujete', 'často sa nedá vyčistiť', 'prietok len slabne' ),
	array( 'Kontrola kvality', 'testované v nezávislom laboratóriu', 'aj pod tlakom: membrána, tesnenia a tesnosť', 'testovanie závisí od výrobcu', 'nie každý zverejňuje postup' ),
	array( 'Určené na', 'núdzové situácie', 'pripravenosť rodiny, skutočné katastrofy', 'víkendové výlety', 'na turistiku, nie do búrky' ),
);
?>
<div class="wst">

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Skúsenosti zákazníkov</div>
  <h2 class="wst__h2 wst__c">Rodiny jej dôverujú – <em>presvedčte sa sami</em></h2>
  <p class="wst__p wst__c">Kalná mláka, potok, hrnček vody z dvora – zákazníci ju vyskúšali na vode, ktorú by ste inak nikdy nepili. Pozrite sa, čo sa stalo.</p>
  <div class="wst__ugc">
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-potok.mp4', 'Zákazník pije vodu z potoka cez NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-blato.mp4', 'Zákazníčka pije z hrnčeka s kalnou vodou cez NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-rijeka.mp4', 'Zákazníčka pije z rieky cez NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-salica.mp4', 'Muž pije špinavú vodu z dvora cez NORIKS AquaStraw' ); ?></div>
    <div class="wst__uk"><?php echo $wst_vid( '/img/straw/noriks-straw-video-lokva.mp4', 'Zákazník pije z mláky cez NORIKS AquaStraw' ); ?></div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__dva">
    <div class="wst__media wst__media--kv"><?php echo $wst_vid( '/img/straw/noriks-straw-video-filtar.mp4', 'Vnútro filtra NORIKS AquaStraw – štyri fázy filtrácie' ); ?><span class="wst__znacka">4 fázy</span></div>
    <div>
      <div class="wst__kicker">Ako funguje</div>
      <h2 class="wst__h2">Vyrobená, aby fungovala, <em>keď na tom záleží najviac</em></h2>
      <p class="wst__p"><strong>Štyri fázy mechanickej filtrácie</strong>, až 6 800 litrov vody a filtračná súprava v každej škatuli.</p>
      <div class="wst__faze">
        <div class="wst__fk"><span class="wst__fn">1</span><div><strong>Hrubé sitko</strong><p>Zachytí piesok, blato a nečistoty skôr, než sa dostanú k membráne.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">2</span><div><strong>Vrstva na stabilizáciu prietoku</strong><p>Vyrovnáva tlak na membráne, takže sa pije ľahko a rovnomerne.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">3</span><div><strong>Medicínska PP bavlna</strong><p>Tu sa zachytia jemné usadeniny a mikročastice.</p></div></div>
        <div class="wst__fk"><span class="wst__fn">4</span><div><strong>Duté vlákna 0,01 mikrónu</strong><p>Tisíce drobných vlákien fyzicky blokujú baktérie, prvoky a mikroplasty.</p></div></div>
      </div>
    </div>
  </div>
  <div class="wst__brojke">
    <div><strong>99,99 %</strong><span>odstránených baktérií</span></div>
    <div><strong>0,01 µ</strong><span>presnosť membrány</span></div>
    <div><strong>6.800 l</strong><span>na jednu slamku</span></div>
    <div><strong>∞</strong><span>bez dátumu exspirácie</span></div>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__dva wst__dva--rev">
    <div class="wst__media"><img src="<?php echo $wst_i( 'noriks-straw-provjereno-u-laboratoriju.webp' ); ?>" alt="Dve filtračné slamky NORIKS AquaStraw" loading="eager" decoding="async"><span class="wst__znacka">Overené</span></div>
    <div>
      <div class="wst__kicker">Žiadna lacná kópia</div>
      <h2 class="wst__h2">Každá slamka skontrolovaná. <em>Každé tvrdenie overené.</em></h2>
      <p class="wst__p">Väčšina „slamiek na prežitie“ sú netestované továrenské diely, ktoré idú zo skladu rovno k vám. Naše prechádzajú <strong>kontrolou v štyroch krokoch</strong> predtým, než sa dostanú k vode vašej rodiny.</p>
      <div class="wst__kar">
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M8 3h8l-1 4v3l3 9a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2l3-9V7z"/><path d="M7.5 14h9"/></svg></span><strong>Materiály, cez ktoré môžete piť</strong><p>Polypropylén bez BPA, vhodný na styk s potravinami – rovnaký štandard ako pri IV filtroch a pomôckach na kŕmenie bábätiek. Žiadny neznámy plast.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M9 3v6L4 19a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2l-5-10V3"/><path d="M8 3h8"/><path d="M7 15h10"/></svg></span><strong>99,99 % – overené nezávisle</strong><p>Nezávislé laboratóriá potvrdzujú, že každá šarža odstraňuje 99,99 % baktérií, prvokov a mikroplastov.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><circle cx="12" cy="13" r="7"/><path d="M12 13l3-3"/><path d="M9 3h6"/></svg></span><strong>Testované pod tlakom</strong><p>Nezávislá skúška celistvosti membrány, pevnosti tesnení a tesnosti.</p></div>
        <div class="wst__kk"><span class="wst__ik"><?php echo $wst_svg; ?><path d="M18.2 8.5a5 5 0 1 1 0 7c-2.3-2.3-4-7-6.2-7s-3.9 4.7-6.2 7a5 5 0 1 1 0-7"/></svg></span><strong>Nikdy neexspiruje</strong><p>Mnohé filtre exspirujú o 3 až 5 rokov. Ten náš nemá dátum exspirácie, ak je uložený suchý a chránený pred mrazom.</p></div>
      </div>
    </div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__kicker wst__c">Porovnanie</div>
  <h2 class="wst__h2 wst__c">Skutočná výbava do núdzových situácií <em>alebo len ďalšia vec v zásuvke</em></h2>
  <p class="wst__p wst__c">Väčšina slamiek na prežitie je turistická výbava, vyrobená na sobotné popoludnie na chodníku – nie na deň, keď z kohútika prestane tiecť voda.</p>
  <div class="wst__tw">
    <table class="wst__tab">
      <thead><tr><th></th><th class="wst__mi">NORIKS AquaStraw</th><th>Iné slamky</th></tr></thead>
      <tbody>
      <?php foreach ( $wst_tab as $r ) : ?>
        <tr><td><?php echo esc_html( $r[0] ); ?></td>
          <td class="wst__mi"><div class="wst__cel"><?php echo $wst_da; ?><span><strong><?php echo esc_html( $r[1] ); ?></strong><?php echo $r[2] ? '<small>' . esc_html( $r[2] ) . '</small>' : ''; ?></span></div></td>
          <td><div class="wst__cel"><?php echo $wst_ne; ?><span><strong><?php echo esc_html( $r[3] ); ?></strong><small><?php echo esc_html( $r[4] ); ?></small></span></div></td></tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Z recenzií</div>
  <h2 class="wst__h2 wst__c">Čo hovoria <em>naši zákazníci</em></h2>
  <p class="wst__c"><span class="wst__ocj"><strong>4,8</strong> <span class="wst__zv">★★★★★</span> 1 081 recenzií od rodín, ktoré nečakajú na ďalšiu krízu</span></p>
  <div class="wst__mn">
    <div class="wst__mk"><span class="wst__nav">“</span><p>Toto je moja druhá objednávka, teraz ich mám desať. Dosť na to, aby som sa podelil s rodinou a priateľmi, ak by to niekedy bolo treba.</p><div class="wst__mh"><span class="wst__av">T</span><div><strong>Tomáš P.</strong><span>overený zákazník</span></div><span class="wst__zv">★★★★★</span></div></div>
    <div class="wst__mk"><span class="wst__nav">“</span><p>Vyskúšal som prvú várku a funguje výborne. Pre istotu som si objednal druhú.</p><div class="wst__mh"><span class="wst__av">G</span><div><strong>Juraj B.</strong><span>overený zákazník</span></div><span class="wst__zv">★★★★★</span></div></div>
    <div class="wst__mk"><span class="wst__nav">“</span><p>Prišlo to rýchlo a výrobok pôsobí kvalitne. Zatiaľ som ho nemusel použiť – a dúfam, že ani nebudem.</p><div class="wst__mh"><span class="wst__av">J</span><div><strong>Jozef R.</strong><span>overený zákazník</span></div><span class="wst__zv">★★★★★</span></div></div>
  </div>
</div></section>

<section class="wst__s"><div class="wst__v">
  <div class="wst__jam">
    <div class="wst__jz"><span>30</span><small>DNÍ</small></div>
    <div>
      <div class="wst__kicker">Naša záruka</div>
      <h2 class="wst__h2">30 dní <em>bez rizika</em></h2>
      <p class="wst__p">Ak NORIKS AquaStraw príde poškodený, nefiltruje tak, ako tvrdíme, alebo dostanete nesprávny výrobok – do 30 dní od doručenia ho opravíme, vymeníme alebo vám vrátime peniaze.</p>
      <ul class="wst__kv"><li>30 dní na vrátenie peňazí</li><li>Platba na dobierku – zaplatíte, až keď balík príde</li><li>Doprava zadarmo nad 70 €</li></ul>
    </div>
  </div>
</div></section>

<section class="wst__s wst__s--bg"><div class="wst__v">
  <div class="wst__kicker wst__c">Skutočné rodiny</div>
  <h2 class="wst__h2 wst__c">Skutočný pokoj <em>pre celú rodinu</em></h2>
  <div class="wst__fm">
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-robert-v2.webp' ); ?>" alt="Zákazník Róbert drží NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>Fungujú perfektne</strong><p>Slamky sú presne také, ako sú opísané. Veľmi jednoducho sa používajú. Teraz sa cítim pripravený na núdzové situácie, lebo viem, že môžem piť čistú vodu.</p><span class="wst__ime">Róbert T., Košice</span></div></div>
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-lorena-v2.webp' ); ?>" alt="Zákazníčka pije vodu z rieky cez NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>Kúpila som pre celú rodinu</strong><p>Prišli v poriadku, dobre zabalené. Niekoľko som dala sestre, niekoľko dcére pre ňu a pre otca, o ktorého sa stará, a mám aj pre syna, keď príde na návštevu.</p><span class="wst__ime">Lucia N., Žilina</span></div></div>
    <div class="wst__fk2"><div class="wst__ff"><img src="<?php echo $wst_i( 'noriks-straw-kupac-karmen.webp' ); ?>" alt="Muž pije z potoka cez NORIKS AquaStraw" loading="eager" decoding="async"></div><div class="wst__ft"><span class="wst__zv">★★★★★</span><strong>Syn ju vyskúšal</strong><p>Práve pršalo, tak syn zašiel k mláke, nabral vodu a vypil ju – vraj funguje výborne! Mám 75 rokov, tak mu budem veriť na slovo.</p><span class="wst__ime">Helena A., Nitra</span></div></div>
  </div>
</div></section>

<section class="wst__s npg-s"><?php $npg = array( 'izdelek' => 'NORIKS AquaStraw', 'barva' => '#bf4101' ); include __DIR__ . '/noriks-pogoji.php'; ?></section>
</div>
<style>
.wst{color:#231a14;font-family:inherit}
.wst__s{padding:72px 0;background:#fff}.wst__s.wst__s--bg{background:#fbf1ea}
.wst__v{width:100%;max-width:1240px;margin:0 auto;padding:0 24px;box-sizing:border-box}
.wst__c{text-align:center}
.wst__kicker{font-size:13px;letter-spacing:1.8px;text-transform:uppercase;color:#a63a03;margin:0 0 8px;font-weight:700}
.wst__kicker::before{content:"";display:inline-block;width:22px;height:2px;background:#bf4101;vertical-align:middle;margin:-2px 10px 0 0;border-radius:2px}
.wst__h2{font-size:clamp(24px,3vw,34px);font-weight:800;line-height:1.2;margin:0 0 16px;color:#231a14}.wst__h2 em{font-style:italic;color:#bf4101}
.wst__p{font-size:15.5px;line-height:1.65;color:#4a3d34;margin:0 0 14px}
.wst__ik{width:50px;height:50px;border-radius:50%;background:#f8dfcf;color:#a63a03;display:flex;align-items:center;justify-content:center;flex:0 0 50px}
.wst__ugc{display:grid;grid-template-columns:repeat(5,1fr);gap:16px;margin-top:24px}
.wst__uk{border-radius:16px;overflow:hidden;aspect-ratio:9/16;background:#2a201a;box-shadow:0 10px 26px rgba(90,40,10,.16)}
.wst__uk video,.wst__media video{width:100%;height:100%;object-fit:cover;display:block}
.wst__dva{display:grid;grid-template-columns:1fr 1fr;gap:56px;align-items:center}.wst__dva--rev>div:first-child{order:2}
.wst__media{position:relative;border-radius:16px;overflow:hidden;box-shadow:0 14px 34px rgba(60,30,10,.16);aspect-ratio:4/5;background:#f3e6dc}
.wst__media--kv{aspect-ratio:1/1;background:#fff}
.wst__media img{width:100%;height:100%;object-fit:cover;display:block}
.wst__znacka{position:absolute;left:16px;top:16px;background:#bf4101;color:#fff;font-size:13px;font-weight:800;letter-spacing:1px;text-transform:uppercase;padding:7px 12px;border-radius:20px;box-shadow:0 4px 12px rgba(0,0,0,.15)}
.wst__faze{display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-top:6px}
.wst__fk{display:flex;gap:12px;background:#fbf1ea;border-radius:14px;padding:16px}
.wst__fk strong{display:block;font-size:15px;margin-bottom:4px}.wst__fk p{margin:0;font-size:14px;line-height:1.5;color:#55473d}
.wst__fn{width:32px;height:32px;border-radius:50%;background:#bf4101;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 32px}
.wst__brojke{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:40px}
.wst__brojke>div{background:#fff;border-radius:16px;padding:22px 12px;text-align:center;box-shadow:0 8px 22px rgba(90,40,10,.10)}
.wst__brojke strong{display:block;font-size:34px;font-weight:800;color:#bf4101;line-height:1.1}.wst__brojke span{font-size:14px;color:#55473d}
.wst__kar{display:grid;grid-template-columns:1fr 1fr;gap:14px;margin-top:8px}
.wst__kk{background:#fff;border-radius:16px;padding:20px;box-shadow:0 8px 22px rgba(90,40,10,.09);transition:transform .2s,box-shadow .2s}
.wst__kk:hover,.wst__mk:hover,.wst__fk2:hover{transform:translateY(-3px);box-shadow:0 14px 30px rgba(90,40,10,.15)}
.wst__kk strong{display:block;font-size:15.5px;margin:12px 0 6px}.wst__kk p{margin:0;font-size:14px;line-height:1.55;color:#55473d}
.wst__tw{overflow-x:auto;-webkit-overflow-scrolling:touch;margin-top:20px;border-radius:16px;box-shadow:0 8px 24px rgba(90,40,10,.10)}
.wst__tab{width:100%;border-collapse:collapse;background:#fff;min-width:620px}
.wst__tab th,.wst__tab td{padding:14px 16px;text-align:left;font-size:14.5px;border-bottom:1px solid #f1e3d8;vertical-align:middle}
.wst__tab th{font-weight:800;background:#fdf7f2}.wst__tab th.wst__mi{background:#bf4101;color:#fff}
.wst__tab td:first-child{font-weight:800;width:22%}
.wst__tab td.wst__mi{background:#fdf0e7}
.wst__tab tr:last-child td{border-bottom:0}
.wst__cel{display:flex;gap:10px;align-items:flex-start}.wst__cel strong{display:block;font-size:14.5px}.wst__cel small{display:block;font-size:13px;color:#6b5d53;margin-top:2px}
.wst__da,.wst__ne{display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;border-radius:50%;flex:0 0 24px}
.wst__da{background:#bf4101;color:#fff}.wst__ne{background:#ece4de;color:#8a7b70}
.wst__ocj{display:inline-flex;align-items:center;gap:8px;background:#fff;border-radius:30px;padding:8px 18px;font-size:14.5px;box-shadow:0 4px 14px rgba(90,40,10,.08)}
.wst__ocj strong{font-size:22px}.wst__zv{color:#e0a33c;letter-spacing:2px;font-size:15px}
.wst__mn,.wst__fm{display:grid;grid-template-columns:repeat(3,1fr);gap:24px;margin-top:26px;align-items:stretch}
.wst__mk{background:#fff;border-radius:16px;padding:30px 26px 22px;box-shadow:0 8px 24px rgba(90,40,10,.10);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wst__nav{font-size:56px;line-height:.6;color:#e8c3aa;font-weight:800;font-family:Georgia,serif}
.wst__mk p{margin:10px 0 18px;font-size:16px;line-height:1.6;color:#2f251e;flex:1}
.wst__mh{display:flex;align-items:center;gap:12px}
.wst__av{width:44px;height:44px;border-radius:50%;background:#bf4101;color:#fff;font-weight:800;display:flex;align-items:center;justify-content:center;flex:0 0 44px}
.wst__mh strong{display:block;font-size:15px}.wst__mh span{font-size:13px;color:#6b5d53}.wst__mh .wst__av{color:#fff;font-size:17px}.wst__mh .wst__zv{margin-left:auto;font-size:13px;color:#e0a33c}
.wst__jam{display:grid;grid-template-columns:320px 1fr;gap:56px;align-items:center}
.wst__jz{width:280px;height:280px;border-radius:50%;background:radial-gradient(circle at 35% 30%,#e0651f,#a63a03);color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;box-shadow:0 18px 40px rgba(166,58,3,.30),inset 0 0 0 10px rgba(255,255,255,.18);margin:0 auto}
.wst__jz span{font-size:110px;font-weight:800;line-height:1}.wst__jz small{font-size:24px;font-weight:800;letter-spacing:6px}
.wst__kv{list-style:none;margin:4px 0 0;padding:0}.wst__kv li{position:relative;padding-left:30px;margin:0 0 10px;font-size:15px;line-height:1.5;list-style:none}
.wst__kv li::before{content:"\2713";position:absolute;left:0;top:1px;width:20px;height:20px;border-radius:50%;background:#bf4101;color:#fff;font-size:12px;display:flex;align-items:center;justify-content:center}
.wst__fk2{background:#fff;border-radius:16px;overflow:hidden;box-shadow:0 8px 24px rgba(90,40,10,.10);display:flex;flex-direction:column;transition:transform .2s,box-shadow .2s}
.wst__ff{aspect-ratio:4/3;overflow:hidden}.wst__ff img{width:100%;height:100%;object-fit:cover;display:block}
.wst__ft{padding:20px 22px 22px;display:flex;flex-direction:column;flex:1}
.wst__ft strong{font-size:17px;margin:6px 0 6px}.wst__ft p{margin:0 0 14px;font-size:15px;line-height:1.55;color:#3d3129;flex:1}
.wst__ime{font-size:13.5px;font-weight:700;color:#7a685b}
@media (max-width:1024px){.wst__ugc{grid-template-columns:repeat(3,1fr)}}
@media (max-width:767px){
  .wst__s{padding:48px 0}.wst__v{padding:0 16px}
  .wst__ugc{display:flex;overflow-x:auto;scroll-snap-type:x mandatory;gap:12px;padding-bottom:8px;-webkit-overflow-scrolling:touch}
  .wst__uk{flex:0 0 62%;scroll-snap-align:start}
  .wst__dva,.wst__jam{grid-template-columns:1fr;gap:26px}.wst__dva--rev>div:first-child{order:0}
  .wst__faze,.wst__kar{grid-template-columns:1fr}
  .wst__brojke{grid-template-columns:repeat(2,1fr);gap:10px;margin-top:28px}.wst__brojke strong{font-size:28px}
  .wst__mn,.wst__fm{grid-template-columns:1fr;gap:14px}
  .wst__jz{width:200px;height:200px}.wst__jz span{font-size:78px}.wst__jz small{font-size:18px}
}
</style>
