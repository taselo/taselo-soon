<?php
/** A command window: the lines of your message appear one after the other, as if typed by the site. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Terminal', 'taselo-soon' ),
	'family' => __( 'Words first', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A command window where your message appears line by line', 'taselo-soon' ),
	'looks'  => array( 'night', 'lime', 'ocean' ), // its quick styles (Plugin::looks)
);
