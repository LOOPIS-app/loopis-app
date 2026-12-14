<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<?php $admin_url = home_url('/admin/'); ?>

<h1>📊 Statistik</h1>
<hr>
<p class="small">💡 Välj vilken statistik du vill se.</p>

<p>I nuläget finns vår statistik mestadels i enskilda områden.</p>
<p>Här ska liknande övergripande statistik läggas till (baserad på ledger).</p> 

<h3>Användare</h3>
<hr>
<div class="span-list">
<span class="mega-link"><a href="<?php echo esc_url( add_query_arg(array('view' => 'pages/stats/pages/members'), $admin_url) ); ?>">📊 Demografi</a></span><br>
</div>