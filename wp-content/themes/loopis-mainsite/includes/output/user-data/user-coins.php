<?php
/**
 * Output summary of user coins
 * 
 * Variables are passed from context!
 */

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="wrapped">
<h1><img src="<?php echo LOOPIS_SUBSITE_URI; ?>/assets/img/coin.png" alt="Mynt:" class="symbol"> <?php echo $coins; ?></h1>
<p class="small">Du kan just nu paxa och hämta <?php echo $coins; ?> saker.</p>
<hr>
<p class="small">💚 <?php echo $count_given; ?> saker lämnade</p>
<p class="small">❤ <?php echo ($count_booked-$count_cancelled); ?> saker hämtade (inkl. paxade)</p>
<p class="small">🍀 <?php echo $clovers; ?> fyrklöver</p>
<p class="small">🌟 <?php echo $stars; ?> guldstjärnor</p>
</div><!-- wrapped -->