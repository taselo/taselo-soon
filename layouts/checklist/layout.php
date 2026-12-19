<?php
/** Checklist: each line of the text is a job done, ticked in pen; the opening day is the last box, still empty. @package Taselo\Soon */

defined( 'ABSPATH' ) || exit;

return array(
	'label'  => __( 'Checklist', 'taselo-soon' ),
	'family' => __( 'Work in progress', 'taselo-soon' ), // its group in the list of layouts
	'text'   => __( 'A notepad with the jobs done ticked, one per line', 'taselo-soon' ),
	'looks'  => array( 'paper', 'kraft', 'steel' ), // its quick styles (Plugin::looks)
);
