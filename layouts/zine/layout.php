<?php
/** Fanzine: a page of cut-out paper, tape and stickers. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Fanzine', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Cut-out paper, tape and a sticker, like a fanzine', 'taselo-soon' ),
	'looks'  => array( 'paper', 'kraft', 'blush' ), // its quick styles (Plugin::looks)
);
