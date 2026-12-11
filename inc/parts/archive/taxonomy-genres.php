<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
*
* @since 1.0.0
*
*/
$terms = get_terms(array( 'taxonomy' => 'genres', 'hide_empty' => false,));
get_header(); ?>
<?php if (!empty($terms) && !is_wp_error($terms)) :?>
<main>
    <div class="display-page result">
        <div class="page-body terms">
            <?php foreach ($terms as $term) :
                    $link = get_term_link($term);
                    $name = $term->name;
                    $nume = $term->count;
                    $bgim = get_term_meta($term->term_id, 'bgimage', true);
                    $bgim = ($bgim) ? esc_attr($bgim) : ZETA_URI.'/assets/img/no/zt_taxdrop.png';
            ?>
            <div id="item-6122" class="display-item">
                <div class="item-box">
                    <a href="<?php echo get_term_link($term);?>" data-url="<?php echo get_term_link($term);?>" title="<?php echo $name;?>"></a>
                    <div class="item-info">
                        <div class="item-info-title"><h3><?php echo $name;?></h3></div>
                    </div>
                    <img data-original="<?php echo $bgim;?>" class="thumb mli-thumb" alt="<?php echo $name;?>" src="<?php echo $bgim;?>">
                </div>
            </div>
            <?php endforeach;?>
            <div class="clearfix"></div>
        </div>
    </div>
</main>
<?php endif;?>
<?php get_footer();?>