<?php
/** Sewn patch: the words embroidered on a patch, over your picture. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Sewn patch', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Your words on an embroidered patch, over your picture', 'taselo-soon' ),
	'looks'  => array( 'ocean', 'cafe', 'blush' ), // its quick styles (Plugin::looks)
);
