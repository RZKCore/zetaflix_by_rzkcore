<h2><?php _e('PHP Limits', 'zetaflix'); ?></h2>
<p><?php _e('These adjustments will only be established for the functions of Omegadb', 'zetaflix'); ?></p>
<hr>
<table class="form-table omgdb">
    <tbody>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-phptimelimit"><?php _e('Set time limit', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('phptimelimit','300', __('Help extend the execution time', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-phpmemorylimit"><?php _e('Set memory limit', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('phpmemorylimit','256'); ?>
            </td>
        </tr>
    </tbody>
</table>
<hr>
<h2><?php _e('Import Limits', 'zetaflix'); ?></h2>
<p><?php _e('These adjustments will only be established for the functions of Omegadb', 'zetaflix'); ?></p>
<hr>
<table class="form-table omgdb">
    <tbody>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-castlimit"><?php _e('Cast Taxonomy', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('castlimit','10', __('Recommended maximum: 10 items', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-directorlimit"><?php _e('Director Taxonomy', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('directorlimit','5', __('Recommended maximum: 5 items', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-creatorlimit"><?php _e('Creator Taxonomy', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('creatorlimit','5', __('Recommended maximum: 5 items', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-studiolimit"><?php _e('Studio Taxonomy', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('studiolimit','5', __('Recommended maximum: 5 items', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-networklimit"><?php _e('Network Taxonomy', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('networklimit','5', __('Recommended maximum: 5 items', 'zetaflix')); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-backdroplimit"><?php _e('Backdrop Images', 'zetaflix'); ?></label>
            </th>
            <td>
                <?php $this->field_number('backdroplimit','10', __('Recommended maximum: 10 items', 'zetaflix')); ?>
            </td>
        </tr>
    </tbody>
</table>
<hr>
<h2><?php _e('Seasons and Episodes Order', 'zetaflix'); ?></h2>
<p><?php _e('Set order in which you want to display the lists of these contents', 'zetaflix'); ?></p>
<table class="form-table omgdb">
    <tbody>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('Order Seasons', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('orderseasons', self::PostOrder(),'ASC'); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('Order Episodes', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('orderepisodes', self::PostOrder(),'ASC'); ?>
            </td>
        </tr>
    </tbody>
</table>
<hr>
<h2><?php _e('Importers Post Status', 'zetaflix'); ?></h2>
<p><?php _e('Define Post Status after using the importers', 'zetaflix'); ?></p>
<table class="form-table omgdb">
    <tbody>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('Movies Importer', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('pstatusmovies', self::PostStatus(),'publish'); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('TVShows Importer', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('pstatustvshows', self::PostStatus(),'publish'); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('Seasons Importer', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('pstatusseasons', self::PostStatus(),'publish'); ?>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc"><?php _e('Episodes Importer', 'zetaflix'); ?></th>
            <td>
                <?php $this->field_radio('pstatusepisodes', self::PostStatus(),'publish'); ?>
            </td>
        </tr>
    </tbody>
</table>
