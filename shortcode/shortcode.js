jQuery(document).ready(function (jQuery) {
    tinymce.create('tinymce.plugins.radiostation_plugin', {
        init: function (ed, url) {
            // Register command for when button is clicked
            ed.addCommand('radio_schedule_insert_shortcode', function () {
                selected = tinyMCE.activeEditor.selection.getContent();

                if (selected) {
                    //If text is selected when button is clicked
                    //Wrap shortcode around it.
                    content = '[radio-schedule-shows:all]' + selected + '[/radio-schedule-shows:all]';
                } else {
                    content = '[radio-schedule-shows:all]';
                }

                tinymce.execCommand('mceInsertContent', false, content);
            });
            // Register buttons - trigger above command when clicked
            ed.addButton('radio_schedule_button', {
                title: 'Radio Schedule',
                cmd: 'radio_schedule_insert_shortcode',
                image: url + '/microphone.png'
            });

            // Register command for when button is clicked
            ed.addCommand('now_playing_insert_shortcode', function () {
                selected = tinyMCE.activeEditor.selection.getContent();

                if (selected) {
                    //If text is selected when button is clicked
                    //Wrap shortcode around it.
                    content = '[radio-schedule-now-playing]' + selected + '[/radio-schedule-now-playing]';
                } else {
                    content = '[radio-schedule-now-playing]';
                }

                tinymce.execCommand('mceInsertContent', false, content);
            });
            // Register buttons - trigger above command when clicked
            ed.addButton('now_playing_button', {
                title: 'Now Playing',
                cmd: 'now_playing_insert_shortcode',
                image: url + '/browser.png'
            });

            // Register command for when button is clicked
            ed.addCommand('listen_back_insert_shortcode', function () {
                selected = tinyMCE.activeEditor.selection.getContent();

                if (selected) {
                    //If text is selected when button is clicked
                    //Wrap shortcode around it.
                    content = '[radio-schedule-listen-back]' + selected + '[/radio-schedule-listen-back]';
                } else {
                    content = '[radio-schedule-listen-back]';
                }

                tinymce.execCommand('mceInsertContent', false, content);
            });
            // Register buttons - trigger above command when clicked
            ed.addButton('listen_back_button', {
                title: 'Listen Back',
                cmd: 'listen_back_insert_shortcode',
                image: url + '/listen_back.png'
            });
            // Register command for when button is clicked
            ed.addCommand('schedule_by_day_insert_shortcode', function () {
                selected = tinyMCE.activeEditor.selection.getContent();

                if (selected) {
                    //If text is selected when button is clicked
                    //Wrap shortcode around it.
                    content = '[radio-schedule-by-day]' + selected + '[/radio-schedule-by-day]';
                } else {
                    content = '[radio-schedule-by-day]';
                }

                tinymce.execCommand('mceInsertContent', false, content);
            });
            // Register buttons - trigger above command when clicked
            ed.addButton('scedule_by_day_button', {
                title: 'Radio Schedule by Day',
                cmd: 'schedule_by_day_insert_shortcode',
                image: url + '/schedule_day.png'
            });

            // Register command for when button is clicked
            ed.addCommand('recent_played_song_insert_shortcode', function () {
                selected = tinyMCE.activeEditor.selection.getContent();

                if (selected) {
                    //If text is selected when button is clicked
                    //Wrap shortcode around it.
                    content = '[radio-schedule-recent-played-song]' + selected + '[/radio-schedule-recent-played-song]';
                } else {
                    content = '[radio-schedule-recent-played-song]';
                }

                tinymce.execCommand('mceInsertContent', false, content);
            });
            // Register buttons - trigger above command when clicked
            ed.addButton('recent_played_song_button', {
                title: 'Recent Song Playlist',
                cmd: 'recent_played_song_insert_shortcode',
                image: url + '/recent_played_song.png'
            });
        },
    });

    // Register our TinyMCE plugin
    // first parameter is the button ID1
    // second parameter must match the first parameter of the tinymce.create() function above
    tinymce.PluginManager.add('radio_station_button', tinymce.plugins.radiostation_plugin);
});