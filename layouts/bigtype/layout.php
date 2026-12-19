<?php
/** Big word: one huge word that fills the page, the picture inside its letters. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Big word', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'One huge word, your picture inside the letters', 'taselo-soon' ),
	'looks'  => array( 'night', 'paper', 'blush' ), // its quick styles (Plugin::looks)
);
