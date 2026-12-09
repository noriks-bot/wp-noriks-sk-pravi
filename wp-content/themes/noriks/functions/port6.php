<?php
/**
 * 6 izdelkov, prenesenih s HR 3. 12. 2026 (SK): Comfort (tank), UtilityPants, PureTitan, ShapeBody (gordura), Leash, KneeSleeve.
 * Tabele velikosti (zavihek + modal) in cena tave po premeru. Samo barve in velikosti, ki so v dobavi.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

if ( ! function_exists( 'noriks_port6_tip' ) ) {
	function noriks_port6_tip( $product_id = null ) {
		if ( ! function_exists( 'noriks_is_type' ) ) { return ''; }
		foreach ( array( 'tank', 'utilitypants', 'puretitan', 'gordura', 'leash', 'kneesleeve', 'grandpa', 'straw' ) as $t ) {
			if ( noriks_is_type( $t, $product_id ) ) { return $t; }
		}
		return '';
	}

	function noriks_port6_tabela( $product_id = null ) {
		$t = array(
			'tank' => array(
				'uvod' => 'Veľkosť si vyberte podľa <strong>obvodu pŕs</strong> – merajte metrom cez najširšie miesto pŕs.',
				'glava' => array( 'Veľkosť', 'Obvod pŕs' ),
				'vrstice' => array( array( 'S', '84 – 89 cm' ), array( 'M', '89 – 97 cm' ), array( 'L', '97 – 104 cm' ), array( 'XL', '104 – 112 cm' ), array( '2XL', '112 – 119 cm' ), array( '3XL', '119 – 127 cm' ) ),
				'opomba' => 'Medzi dvoma veľkosťami? Pre voľnejší strih zvoľte väčšiu, pre pevnejšiu oporu menšiu.',
			),
			'kneesleeve' => array(
				'uvod' => 'Veľkosť si vyberte podľa <strong>obvodu stehna</strong> – zmerajte ho metrom v najširšom mieste stehna.',
				'glava' => array( 'Veľkosť', 'Obvod stehna' ),
				'vrstice' => array( array( 'S', '35 – 45 cm' ), array( 'M', '46 – 50 cm' ), array( 'L', '51 – 57 cm' ), array( 'XL', '58 – 63 cm' ), array( '2XL', '64 – 69 cm' ), array( '3XL', '70 – 75 cm' ) ),
				'opomba' => 'Medzi dvoma veľkosťami? Vezmite si menšiu.',
			),
			'gordura' => array(
				'uvod' => 'Body je dostupné v <strong>šiestich veľkostiach</strong>, od S do 3XL.',
				'glava' => array( 'Veľkosť', 'Konfekčná veľkosť (EU)' ),
				'vrstice' => array( array( 'S', '36 – 38' ), array( 'M', '38 – 40' ), array( 'L', '40 – 42' ), array( 'XL', '42 – 44' ), array( '2XL', '44 – 46' ), array( '3XL', '46 – 48' ) ),
				'opomba' => 'Vyberte si veľkosť, ktorú bežne nosíte.',
			),
			'puretitan' => array(
				'uvod' => 'Panvica je dostupná v troch priemeroch – vyberte si podľa <strong>počtu osôb, pre ktoré varíte</strong>.',
				'glava' => array( 'Priemer', 'Pre koho' ),
				'vrstice' => array( array( '26 cm', '3 vajcia · 1–2 porcie – na rýchle každodenné varenie' ), array( '28 cm', '5 vajec · 2–3 porcie – najčastejšia voľba na každý deň' ), array( '30 cm', '8 vajec · 3–4 porcie – pre rodinu a väčšie porcie' ) ),
				'opomba' => '',
			),
			'utilitypants' => array(
				'uvod' => '<strong>Strih: normálny až úzky.</strong> Ak ste medzi dvoma veľkosťami, <strong>odporúčame väčšiu veľkosť</strong>. Všetky miery sú v cm.',
				'glava' => array( 'Veľkosť', 'Pás', 'Boky', 'Výška', 'Dĺžka', 'Vnútorná dĺžka nohavíc' ),
				'vrstice' => array( array( 'S', '78–82', '94–98', '170–175', '102', '76,2' ), array( 'M', '82–86', '98–102', '175–180', '104', '77' ), array( 'L', '86–91', '102–107', '180–185', '106', '77,8' ), array( 'XL', '91–96', '107–112', '185–190', '108', '78,6' ), array( '2XL', '96–102', '112–118', '185–190', '110', '79,4' ), array( '3XL', '102–107', '119–125', '190–195', '111', '80,2' ) ),
				'opomba' => '<strong>Pás:</strong> obvod v polovici vzdialenosti medzi horným okrajom panvovej kosti a spodkom rebier. <strong>Boky:</strong> cez najširšie miesto, približne 4 cm pod zipsom. <strong>Vnútorná dĺžka nohavíc:</strong> od rozkroku po členok (miera nohavíc, nie tela).',
			),
		);
		$k = noriks_port6_tip( $product_id );
		return isset( $t[ $k ] ) ? $t[ $k ] : array();
	}

	/** PureTitan: cena na kos po premeru => array( redna, array( 1 kos, 2 kosa, 3 kosi ) ). Paket = vsota cen na kos izbranih premerov. */
	function noriks_puretitan_cene() {
		return array(
			'26 cm' => array( 119.99, array( 59.99, 47.99, 41.99 ) ),
			'28 cm' => array( 129.99, array( 64.99, 51.99, 45.99 ) ),
			'30 cm' => array( 139.99, array( 69.99, 55.99, 48.99 ) ),
		);
	}
}
