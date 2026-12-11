<?php
/**
 * @since 1.0.0
 * @version 1.0
 */
CSF::createSection(ZETA_OPTIONS,
    array(
        'title'  => __z('Genres List'),
        'parent' => 'homepage',
        'icon'   => 'fa fa-minus',
        'fields' => array(
            array(
                'id'      => 'genresltitle',
                'type'    => 'text',
                'title'   => __z('Module Title'),
                'subtitle' => __z('Add title to show'),
            ),
            array(
                'id'      => 'genreslarch_show',
                'type'    => 'switcher',
                'title'   => __z('Display Archive Link'),
                'subtitle'    => __z('Check whether to activate or deactivate'),
				'text_on'	=> __z('Enable'),
				'text_off'	=> __z('Disable'),
				'text_width' => 80,
                'default' => true
            ),
            array(
                'id'      => 'genresl_rand',
                'type'    => 'switcher',
                'title'   => __z('Randomize Display'),
                'subtitle'    => __z('Check whether to activate or deactivate'),
				'text_on'	=> __z('Enable'),
				'text_off'	=> __z('Disable'),
				'text_width' => 80,
                'default' => false
            ),
            array(
                'id'    => 'genreslmdisplay',
                'type'  => 'radio',
                'title' => __z('Display As'),
                'subtitle' => __z('Select style of this module'),
                'options' => array(
                    'slider' => __z('Slider'),
                    'grid'  => __z('Grid')
                ),
                'default' => 'slider'
            ),			
        )
    )
);
