<?php
/*
* -------------------------------------------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* -------------------------------------------------------------------------------------
*
* @since 1.0.0
*
*/
class ZT_Widget_country extends WP_Widget {

	public function __construct() {
		$widget_ops = array('classname' => 'zetathemes_widget', 'description' => __z('Full list of country') );
		$control_ops = array('width' => 300, 'height' => 350, 'id_base' => 'ztw_mcountry');
		parent::__construct('ztw_mcountry', __z('ZetaFlix - Stream Country List'), $widget_ops, $control_ops );
	}

	public function widget( $args, $instance ) {
		extract( $args );
		$title = apply_filters('widget_title',  zeta_isset($instance,'title')  );
		$scroll = (zeta_isset($instance,'zt_scroll')) ? 'scrolling' : 'falsescroll';
		$totalc = zeta_isset($instance,'hide_count');
		// Widget
		$countries = zeta_li_countrys();
		$home = home_url();
		$arch = get_option('zt_country_slug', 'country');
		echo $before_widget;

		if($title)
		echo $before_title . $title . $after_title;
		echo '<div class="sidebar-content">';
        echo '<div class="genre-listing">';
        echo '<ul class="genre-list '.$scroll.'">';
		foreach ($countries as $country) {
			$url = $home.'/'.$arch.'/'.$country->slug.'/';
			$name = $country->name;
			$nume = $country->count;
			$total = (!$totalc) ? '<span class="g-total">'.$nume.'</span>' : '';
			echo '<li>';
			echo '<a href="'.$url.'"><span class="g-name">'.$name.'</span>'.$total.'</a>';
			echo '</li>';
		}
        echo '</ul>';
        echo '</div>';
		echo '</div>';
		
		echo $after_widget;

	}

	public function update( $new_instance, $old_instance ) {
		$instance = $old_instance;
		//Strip tags from title and name to remove HTML
		$instance['title']     = strip_tags(zeta_isset($new_instance,'title'));
		$instance['zt_scroll'] = strip_tags(zeta_isset($new_instance,'zt_scroll'));
		$instance['hide_count'] = strip_tags(zeta_isset($new_instance,'hide_count'));
		return $instance;
	}

	public function form($instance){
		//Set up some default widget settings.
		$defaults = array('title' => __z('Country'), 'zt_scroll' => 'scrolling');
		$instance = wp_parse_args( (array) $instance, $defaults ); ?>
		<p>
			<label for="<?php echo $this->get_field_id('title'); ?>"><?php _z('Title:'); ?></label>
			<input id="<?php echo $this->get_field_id('title'); ?>" name="<?php echo $this->get_field_name('title'); ?>" value="<?php echo $instance['title']; ?>" style="width:100%;" />
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $instance[ 'zt_scroll' ], 'on'); ?> id="<?php echo $this->get_field_id('zt_scroll'); ?>" name="<?php echo $this->get_field_name('zt_scroll'); ?>" />
			<label for="<?php echo $this->get_field_id('zt_scroll'); ?>"> <?php _z('Enable scrolling'); ?></label>
		</p>
		<p>
			<input class="checkbox" type="checkbox" <?php checked( $instance[ 'hide_count' ], 'on'); ?> id="<?php echo $this->get_field_id('hide_count'); ?>" name="<?php echo $this->get_field_name('hide_count'); ?>" />
			<label for="<?php echo $this->get_field_id('hide_count'); ?>"> <?php _z('Hide total count'); ?></label>
		</p>
	<?php
	}

}
