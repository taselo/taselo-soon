<?php
/** Works in progress: striped tape across two corners, a heavy heading, and the bar of how far the work is. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Building', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'Works in progress: tape across the corners, and how far the work is', 'taselo-soon' ),
	'looks'  => array( 'steel', 'lime', 'night' ), // its quick styles (Plugin::looks)
);
