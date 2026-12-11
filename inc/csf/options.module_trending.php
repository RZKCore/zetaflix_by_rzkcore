<?php
/**
 * @since 1.0.0
 * @version 1.0
 */
CSF::createSection(ZETA_OPTIONS,
    array(
        'title'  => __z('Trending'),
        'parent' => 'homepage',
        'icon'   => 'fa fa-minus',
        'fields' => array(
            array(
                'id'      => 'trendingtitle',
                'type'    => 'text',
                'title'   => __z('Module Title'),
                'default' => __z('Top 20'),
                'subtitle' => __z('Add title to show')
            ),
            array(
                'id'    => 'trendingoptions',
                'type'  => 'checkbox',
                'title' => __z('Options'),
                'options' => array(
                    'qlty' 	 => __z('Display Qualiy'),
                ),
				'default' => array('qlty'),
            ),
            array(
                'id'      => 'trendingcontents',
                'type'    => 'select',
                'title'   => __z('Contents'),
                'subtitle' => __z('Type of contents for this module'),
                'default' => 'all',
                'options' => array(
                    'movies'     => __z('Movies'),
                    'tvshows'    => __z('TVShows'),
                    'all' => __z('Movies & TV Shows'),
                )
            ),
            array(
                'id'      => 'trendingfilterby',
                'type'    => 'select',
                'title'   => __z('Filter by'),
                'subtitle' => __z('Filter items for this module'),
                'default' => 'views',
                'options' => array(
                    'imdb'     => __z('Imdb Rating'),
                    'views'    => __z('Site Views'),
                    'ratings' => __z('Site Ratings'),
                )
            ),
            array(
                'id'      => 'trendingrangt',
                'type'    => 'text',
                'title'   => __z('Last months'),
                'subtitle'    => __z('Verify content in the following time range in months'),
                'default' => '12',
                'attributes' => array(
                    'type' => 'number',
                    'style' => 'width:100px'
                ),
                'dependency' => array('trendingfilterby','==', 'imdb')
            ),
            array(
                'id'      => 'trendingminvt',
                'type'    => 'text',
                'title'   => __z('Minimum votes'),
                'subtitle'    => __z('Set the minimum number of imdb votes required to be on the list'),
                'default' => '100',
                'attributes' => array(
                    'type' => 'number',
                    'style' => 'width:100px'
                ),
                'dependency' => array('trendingfilterby','==', 'imdb')
            ),
            array(
                'id'      => 'trendingitems',
                'type'    => 'text',
                'title'   => __z('Items Number'),
                'subtitle' => __z('Number of items to show'),
                'default' => '20',
                'attributes' => array(
                    'type' => 'number',
                    'style' => 'width:100px'
                )
            ),
        )
    )
);
