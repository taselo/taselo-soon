<?php
/** A fine bottle label with cut corners, a foil band and old-style lettering, on dark glass. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Wine label', 'taselo-soon' ),
	'family' => __( 'Food and drink', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A fine bottle label with cut corners and a foil band, on dark glass', 'taselo-soon' ),
	'looks'  => array( 'gold', 'cafe', 'night' ), // its quick styles (Plugin::looks)
);
