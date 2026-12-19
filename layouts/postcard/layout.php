<?php
/** A postcard, slightly turned, with its stamp and postmark: the words on the left, the day and the contacts on the right. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Postcard', 'taselo-soon' ),
	'family' => __( 'Closed for a while', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A postcard with a stamp: closed for the holidays, back on the day you choose', 'taselo-soon' ),
	'looks'  => array( 'sea', 'blush', 'cafe' ), // its quick styles (Plugin::looks)
);
