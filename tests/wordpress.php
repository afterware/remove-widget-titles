<?php
// Require after wp-load.php with the plugin active.
if (!has_filter('widget_title', 'remove_widget_title')) throw new Exception('widget_title filter missing');
if (apply_filters('widget_title', '!Private label') !== null) throw new Exception('prefixed title not removed');
if (apply_filters('widget_title', 'Visible label') !== 'Visible label') throw new Exception('ordinary title changed');
echo "remove-widget-titles WP hooks OK\n";
