<?php
/** Soft clouds of colour that drift for a few seconds and then rest, and a clear panel for the words. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Aurora', 'taselo-soon' ),
	'family' => __( 'With effects', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Soft clouds of your colour drift for a moment, then rest behind the words', 'taselo-soon' ),
	'looks'  => array( 'night', 'neon', 'ocean' ), // its quick styles (Plugin::looks)
);
