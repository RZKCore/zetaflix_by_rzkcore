<?php
/*
* ----------------------------------------------------
* @author: Zetathemes
* @author URI: https://zetathemes.com/
* @copyright: (c) 2023 Zetathemes. All rights reserved
* ----------------------------------------------------
* @since 1.3.4
*/

class OmegadbFields extends OmegadbHelpers{

    public $term;

    /**
     * @since 1.3.4
     * @version 1.0
     */
    public function __construct(){
        add_action('genres_add_form_fields', array(&$this,'genres_add_field_backimage'));
        add_action('genres_edit_form_fields', array(&$this,'genres_edit_field_backimage'));
        add_action('created_genres', array(&$this,'save_genres_meta'));
        add_action('edited_genres', array(&$this,'save_genres_meta'));
    }


    public function genres_add_field_backimage() {    
        echo '<div class="form-field">';
        echo '<label for="bgimage">'.__z('Background Image').'</label>';
        echo '<input type="text" name="bgimage" id="bgimage" value=""><a href="#" class="zt_upload_image_button button button-secondary" data-id="bgimage" style="margin-top: 7px;" placeholder="'.__z('Enter full image url').'">Upload Image</a>';
        echo '</div>';
    }
    
    public function genres_edit_field_backimage($term) {
        $bgimage = get_term_meta($term->term_id, 'bgimage', true);
        echo '<tr class="form-field">';
        echo '<th scope="row"><label for="genres">Background Image</label></th>';
        echo '<td>';
        echo '<input type="text" name="bgimage" id="bgimage" value="'.esc_attr($bgimage).'" placeholder="'.__z('Enter full image url').'"><a href="#" class="zt_upload_image_button button button-secondary" data-id="bgimage" style="margin-top: 7px;" placeholder="'.__z('Enter full image url').'">Upload Image</a>';
        echo '</td>';
        echo '</tr>';
    }

    public function save_genres_meta($term_id) {
        if (isset($_POST['bgimage'])) {
            update_term_meta($term_id, 'bgimage', sanitize_text_field($_POST['bgimage']));
        }
    }

}
new OmegadbFields;