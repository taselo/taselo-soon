<?php
/** A heading in shining foil whose colours turn as the light passes, on a card with a pearly edge. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Holographic', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A heading in shining foil, its colours turn as the light passes over it', 'taselo-soon' ),
	'looks'  => array( 'night', 'blush', 'neon' ), // its quick styles (Plugin::looks)
);
