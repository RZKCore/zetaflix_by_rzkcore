<?php
/**
 * @since 1.0.0
 * @version 1.0
 */
CSF::createSection(ZETA_OPTIONS,
    array(
        'title'  => __z('Featured'),
        'parent' => 'homepage',
        'icon'   => 'fa fa-minus',
        'fields' => array(
            array(
                'id'      => 'featuredtitle',
                'type'    => 'text',
                'title'   => __z('Module Title'),
                'default' => __z('Featured'),
                'subtitle' => __z('Add title to show')
            ),

            array(
                'id'    => 'featuredmarch',
                'type'  => 'switcher',
                'title' => __z('Show on Archive'),
                'subtitle' => __z('Display the module on archive pages'),
                'default' => true,
            ),
            
            array(
                'id'    => 'featuredico',
                'type'  => 'switcher',
                'title' => __z('Featured Icon'),
                'subtitle' => __z('Display icon on all featured posters'),
                'default' => true,
            ),	

            array(
                'id'    => 'featuredmodules',
                'type'  => 'checkbox',
                'title' => __z('Modules Display'),
                'subtitle'  => __z('Check to enable selected modules.'),
                'options' => array(
                    'movies' 	 => __z('Movies'),
                    'tvshows' => __z('TV Shows'),
                    'seasons' => __z('Seasons'),
					'episodes'  => __z('Episodes')
                ),
				'default' => array('movies','tvshows')
            ),
            array(
                'id'    => 'featuredmdefault',
                'type'  => 'radio',
                'title' => __z('Default Tab'),
                'subtitle' => __z('Select the default active tab'),
                'options' => array(
                    'movies' => __z('Movies'),
                    'tvshows'  => __z('TV Shows')
                ),
                'default' => 'movies'
            ),	
            array(
                'id'    => 'featuredmdisplay',
                'type'  => 'radio',
                'title' => __z('Display As'),
                'subtitle' => __z('Select style of this module'),
                'options' => array(
                    'slider' => __z('Slider'),
                    'grid'  => __z('Grid')
                ),
                'default' => 'slider'
            ),			
            array(
                'id'      => 'featureditems',
                'type'    => 'text',
                'title'   => __z('Slide Items'),
                'subtitle' => __z('Number of items to show'),
                'default' => '18',
                'attributes' => array(
                    'type' => 'number',
                    'style' => 'width:100px'
                ),
                'dependency' => array('featuredmdisplay','==','slider'),
            ),
            array(
                'id'      => 'featuredgitems',
                'type'    => 'text',
                'title'   => __z('Grid Items'),
                'subtitle' => __z('Number of items to show'),
                'default' => '18',
                'attributes' => array(
                    'type' => 'number',
                    'style' => 'width:100px'
                ),
                'dependency' => array('featuredmdisplay','==','grid'),
            ),
            array(
                'id'      => 'featuredmodorderby',
                'type'    => 'select',
                'title'   => __z('Order by'),
                'subtitle' => __z('Order items for this module'),
                'default' => 'date',
                'options' => array(
                    'date'     => __z('Post date'),
                    'title'    => __z('Post title'),
                    'modified' => __z('Last modified'),
                    'rand'     => __z('Random entry'),
                )
            ),
            array(
                'id'    => 'featuredmodorder',
                'type'  => 'radio',
                'title' => __z('Order'),
                'options' => array(
                    'DESC' => __z('Descending'),
                    'ASC'  => __z('Ascending')
                ),
                'dependency' => array('featuredmodorderby','!=','rand'),
                'default' => 'DESC'
            )
        )
    )
);
