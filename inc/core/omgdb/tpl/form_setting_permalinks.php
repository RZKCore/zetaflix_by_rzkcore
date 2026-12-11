<h2><?php _z('Permalink Names'); ?></h2>
<p><?php _z('Customize the permalinks that are generated in importers'); ?>.</p>
<hr>
<table class="form-table omgdb">
    <tbody>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-permalinkmovies"><?php _z('Movies'); ?></label>
                <p>Customize how permalinks for movies will be imported.</p>
            </th>
            <td>
                <?php $this->field_text('permalinkmovies', '', '', '{name}'); ?>
                <p>Use plain text without special characters, do not leave spaces only separate tags with single dashes "-" </p>
                <hr>
                <p><strong><?php _z('Usable tags'); ?>:</strong> You can use the following labels in this text field.</p>
                <p><code>{name}</code> - Title of the movie in the set import language</p>
                <p><code>{year}</code> - Year of release of the film.</p>
                <p><code>{post_id}</code> - ID of the post in the database.</p>
                <p><code>{imdb_id}</code> - ID of the content in <a href="https://imdb.com" rel="nofollow noreferrer noopener">imdb.com</a>.</p>
                <p><code>{tmdb_id}</code> - ID of the content in <a href="https://themoviedb.org" rel="nofollow noreferrer noopener">themoviedb.org</a>.</p>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-permalinktvshows"><?php _z('TVShows'); ?></label>
                <p>Customize how permalinks for tvshows will be imported.</p>
            </th>
            <td>
                <?php $this->field_text('permalinktvshows', '', '', '{name}'); ?>
                <p>Use plain text without special characters, do not leave spaces only separate tags with single dashes "-" </p>
                <hr>
                <p><strong><?php _z('Usable tags'); ?>:</strong> You can use the following labels in this text field.</p>
                <p><code>{name}</code> - Title of the series in the set import language</p>
                <p><code>{year}</code> - Year of release of the film.</p>
                <p><code>{post_id}</code> - ID of the post in the database.</p>
                <p><code>{tmdb_id}</code> - ID of the content in <a href="https://themoviedb.org" rel="nofollow noreferrer noopener">themoviedb.org</a>.</p>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-permalinkseasons"><?php _z('Seasons'); ?></label>
                <p>Customize how permalinks for the tvshow seasons will be imported.</p>
            </th>
            <td>
                <?php $this->field_text('permalinkseasons', '', '', '{tvshow_name}-Season-{season_number}'); ?>
                <p>Use plain text without special characters, do not leave spaces only separate tags with single dashes "-" </p>
                <hr>
                <p><strong><?php _z('Usable tags'); ?>:</strong> You can use the following labels in this text field.</p>
                <p><code>{tvshow_name}</code> - Gets the series title.</p>
                <p><code>{season_number}</code> - Season number.</p>
                <p><code>{post_id}</code> - ID of the post in the database.</p>
                <p><code>{tmdb_id}</code> - ID of the content in <a href="https://themoviedb.org" rel="nofollow noreferrer noopener">themoviedb.org</a>.</p>
            </td>
        </tr>
        <tr valign="top">
            <th scope="row" class="titledesc">
                <label for="omgdb-input-permalinkepisodes"><?php _z('Episodes'); ?></label>
                <p>Customize how permalinks for the tvshow episodes will be imported.</p>
            </th>
            <td>
                <?php $this->field_text('permalinkepisodes', '', '', '{tvshow_name}-Season-{season_number}-Episode-{episode_number}'); ?>
                <p>Use plain text without special characters, do not leave spaces only separate tags with single dashes "-" </p>
                <hr>
                <p><strong><?php _z('Usable tags'); ?>:</strong> You can use the following labels in this text field.</p>
                <p><code>{tvshow_name}</code> - Gets the series title.</p>
                <p><code>{season_number}</code> - Season number.</p>
                <p><code>{episode_number}</code> - Episode number.</p>
                <p><code>{post_id}</code> - ID of the post in the database.</p>
                <p><code>{tmdb_id}</code> - ID of the content in <a href="https://themoviedb.org" rel="nofollow noreferrer noopener">themoviedb.org</a>.</p>
            </td>
        </tr>
    </tbody>
</table>