<?php
/** A broad stroke of paint rolled across the page, with the heading on it, and a wet paint sign. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Fresh paint', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A broad stroke of fresh paint across the page, the heading on it', 'taselo-soon' ),
	'looks'  => array( 'steel', 'lime', 'paper' ), // its quick styles (Plugin::looks)
);
