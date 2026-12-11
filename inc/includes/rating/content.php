<?php
$post_rating = zeta_get_option('post_rating');

?>
<div>
<?php if(zeta_is_true('post_rating_option', 'sch') != true){?>
	<meta itemprop="name" content="<?php echo esc_attr( starstruck_get_microdata_name() ); ?>">
	<?php do_action('starstruck_microdata'); ?>
	<?php }?>
	<div <?php echo (zeta_is_true('post_rating_option', 'sch') != true) ? 'itemscope class="starstruck-wrap" itemprop="aggregateRating" itemtype="http://schema.org/AggregateRating"' : '';?>>
	<?php if(zeta_is_true('post_rating_option', 'sch') != true){?>
		<meta itemprop="bestRating" content="10"/>
		<meta itemprop="worstRating" content="1"/>
	<?php }?>
		<div class="zt_rating_data">
          <div class="ratings">
			  <div class="ratings-hint">
				<span class="rate1" data-tip="<?php _z('Bored');?>"></span>
				<span class="rate2" data-tip="<?php _z('Fine');?>"></span>
				<span class="rate3" data-tip="<?php _z('Good');?>"></span>
				<span class="rate4" data-tip="<?php _z('Amazing');?>"></span>
				<span class="rate5" data-tip="<?php _z('Excellent');?>"></span>
			  </div>
            <div class="rating-average"><span class="zt_rating_vgs" <?php echo (zeta_is_true('post_rating_option', 'sch') != true) ? 'itemprop="ratingValue"' : '';?>><?php echo $rating; ?></span></div>
           <?php echo starstruck_return_content_span( $id, $rating, $type ); ?>
            <div class="rating-data">
			<?php if(zeta_is_true('post_rating_option', 'cnt') != true){?>
              <div class="data-total">
                <span class="total-txt" <?php echo (zeta_is_true('post_rating_option', 'sch') != true) ? 'itemprop="ratingCount"' : '';?>><?php echo number_format( $votes ); ?> <?php echo ($votes > 1) ? _z('votes') : _z('vote');?></span>
              </div>
			<?php }?>
            <?php if(zeta_is_true('post_rating_option', 'lbl') != true){?><div class="data-hover"><span>Awesome!</span></div><?php }?>
            </div>
          </div>			
			

		</div>
	</div>
</div>
