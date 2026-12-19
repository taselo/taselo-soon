<?php
/** Papered window: the glass covered in paper while the shop is made, with a spot wiped clean to look in. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Papered window', 'taselo-soon' ),
	'family' => __( 'With a picture', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'The window covered in paper, and a wiped spot where your shop shows through', 'taselo-soon' ),
	'looks'  => array( 'kraft', 'paper', 'cafe' ), // its quick styles (Plugin::looks)
);
