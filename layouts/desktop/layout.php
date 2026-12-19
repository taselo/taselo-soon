<?php
/** Old computer: a window of an old computer installing the new site, with a chunky bar. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Old computer', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An old computer window installing your new site', 'taselo-soon' ),
	'looks'  => array( 'ocean', 'steel', 'night' ), // its quick styles (Plugin::looks)
);
