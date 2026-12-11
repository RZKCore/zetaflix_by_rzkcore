<?php
/**
 * @since 1.0.0
 * @version 1.0
 */
CSF::createSection(ZETA_OPTIONS,
    array(
        'id'    => 'homepage',
        'icon'  => 'fa fa-th-large',
        'title' => __z('Home & Modules')
    )
); 

CSF::createSection(ZETA_OPTIONS,
    array(
        'title'  => __z('Settings'),
        'parent' => 'homepage',
        'icon'   => 'fa fa-minus',
        'fields' => array(
            array(
                'id'      => 'homepage_search',
                'type'    => 'switcher',
                'title'   => __z('Homepage Live Search'),
                'label'   => __z('Enable live search as your homepage')
            ),
            array(
                'id'      => 'mainpage',
                'type'    => 'select',
                'title'   => __z('Main Page'),
                'subtitle'    => __z('Set homepage replacement'),
				'placeholder' => 'Select a page',
				'options'     => 'pages',
				'query_args'  => array(
				'posts_per_page' => -1 
                ),
                'dependency' => array('homepage_search', '==', true)
            ),
            array(
                'id'    => 'homepage_settings',
                'type'  => 'checkbox',
                'title' => __z('Settings'),
                'options' => array(
                    'nohdr' 	 => __z('Hide Header'),
                    'shrbtns' => __z('Share Buttons'),
                    'slhtbg' => __z('Silhouette Background'),
                ),
				'default' => array('shrbtns', 'slhtbg'),
                'dependency' => array('homepage_search', '==', true)
            ),
            array(
                'id'           => 'homepage_bg',
                'type'         => 'upload',
                'title'        => 'Background Image',
                'library'      => 'image',
                'placeholder'  => 'Not selected',
                'button_title' => 'Upload',
                'remove_title' => 'Remove',
                'dependency' => array('homepage_search', '==', true)
              ),
            array(
                'id'      => 'homepage_titl',
                'type'  => 'text',
                'title' => 'Heading Title',
                'placeholder' => get_bloginfo('name').(($desc = get_bloginfo('description')) ? ' - '.$desc : ''),
                'dependency' => array('homepage_search', '==', true)
            ),
            array(
                'id'      => 'homepage_desc',
                'type'  => 'wp_editor',
                'title'   => 'Description',
                'placeholder' => 'Lorem ipsum dollar.',
                'dependency' => array('homepage_search', '==', true)
              ),
			array(
				'type' => 'subheading',
				'content' => __z('Modules')
			),
            array(
                'id'    => 'homepage',
                'type'  => 'sorter',
                'default' => array(
                    'enabled' => array(                      
                        'movies'        => __z('Movies'),
						'tvshows'        => __z('TV Shows'),
						'top-imdb'        => __z('TOP IMDb'),
						'featured'        => __z('Featured'), 
						
                    ),
                    'disabled' => array(
							'genreswidget' => __z('Genres Widget'),
							'seasons'        => __z('TV Shows > Seasons'),
							'episodes'        => __z('TV Shows > Episodes'),
							'ads'           => __z('Advertisement 1'),
							'ads-2'           => __z('Advertisement 2'),
							'ads-3'           => __z('Advertisement 3'),
                            'genreslist'    => __z('Genres List'),
                            'trending'      => __z('Trending'),
                    ),
                ),
                'enabled_title'  => __z('Modules enabled'),
                'disabled_title' => __z('Modules disabled'),
            ),

        ),
    ),
);