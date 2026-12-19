<?php
/** The page is an email window with an automatic reply: away until the day you choose, who to call. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Out of office', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'An email window with your automatic reply: away until the day you choose', 'taselo-soon' ),
	'looks'  => array( 'paper', 'steel', 'night' ), // its quick styles (Plugin::looks)
);
