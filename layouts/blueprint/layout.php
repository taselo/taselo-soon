<?php
/** A drawing on squared paper, with measure lines and a title block, as the plans for your new place. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Blueprint', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A drawing on squared paper with measure lines, the plans of your new place', 'taselo-soon' ),
	'looks'  => array( 'ocean', 'night', 'steel' ), // its quick styles (Plugin::looks)
);
