<?php

    // WordPress is three folders above this file (wp-content/plugins/conveythis-translate).
    // DOCUMENT_ROOT alone is wrong when WordPress lives in a subfolder and on hosts
    // that report a different root, so it is only the fallback.
    $conveythis_wp_load = dirname(__DIR__, 3) . '/wp-load.php';
    if (!file_exists($conveythis_wp_load) && isset($_SERVER['DOCUMENT_ROOT'])) {
        $conveythis_wp_load = $_SERVER['DOCUMENT_ROOT'] . '/wp-load.php'; //phpcs:ignore
    }
    if (!file_exists($conveythis_wp_load)) {
        echo json_encode(["action" => "error"]);
        exit;
    }
    require_once($conveythis_wp_load);

    require_once("index.php");

    $ConveyThis = new ConveyThis();
    $variables = new Variables();
    $ConveyThisCache = new ConveyThisCache();

    // Called by the ConveyThis dashboard to clear the cache after an edit. The key must
    // be set on this site and match exactly: comparing against an unset key let an
    // empty api_key through on sites that were installed but never connected.
    $posted_key = isset($_POST['api_key']) ? sanitize_text_field(wp_unslash($_POST['api_key'])) : ''; //phpcs:ignore
    $site_key = is_string($variables->api_key) ? $variables->api_key : '';

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && $site_key !== '' && $posted_key !== '' && hash_equals($site_key, $posted_key)) {

        // The api_key is public (it is printed in the page source on every translated
        // site), so the request body stays untrusted even after the key matches. The
        // url is treated as a page path only, and source/target must be languages
        // configured on THIS site. This keeps path separators out of the cache file
        // paths and stops attacker-controlled values reaching the page lookup.
        $posted_url = isset($_POST['url']) ? wp_unslash($_POST['url']) : ''; //phpcs:ignore
        $source_in  = isset($_POST['source']) ? sanitize_text_field(wp_unslash($_POST['source'])) : ''; //phpcs:ignore
        $target_in  = isset($_POST['target']) ? sanitize_text_field(wp_unslash($_POST['target'])) : ''; //phpcs:ignore

        $path = wp_parse_url((string) $posted_url, PHP_URL_PATH);
        if (!is_string($path) || strpos($path, '..') !== false) {
            $path = '';
        }
        if ($path !== '') {
            $path = '/' . ltrim($path, '/');
        }

        $allowed_languages = is_array($variables->target_languages) ? $variables->target_languages : array();
        if (is_string($variables->source_language) && $variables->source_language !== '') {
            $allowed_languages[] = $variables->source_language;
        }
        $source = in_array($source_in, $allowed_languages, true) ? $source_in : '';
        $target = in_array($target_in, $allowed_languages, true) ? $target_in : '';

        if ($path !== '' && $target !== '') {
            $url = '//' . $_SERVER['HTTP_HOST'] . $path;
            $url_plugin = '/' . $target . $path;

            // Resolve the page by its path. get_posts() must never receive a string:
            // get_posts(string) runs it through wp_parse_args(), which would let the
            // caller inject arbitrary WP_Query arguments (e.g. date_query) that reach
            // SQL unsanitized.
            $page_id = url_to_postid($path);
            $page_id = $page_id ? (int) $page_id : null;

            $ConveyThisCache::clearPageCache($url_plugin, $page_id);

            $result = $ConveyThisCache->clear_cached_translations(false, $url, $source, $target);

            // The edit also changed the translations version: refresh the page cache
            // now (other pages share the edited text) instead of waiting for WP-Cron.
            if (method_exists($ConveyThis, 'refreshPageCacheOnTranslationsChange')) {
                $ConveyThis->refreshPageCacheOnTranslationsChange(true);
            }

            echo json_encode(["action" => "success"]);
        }
        else
        {
            echo json_encode(["action" => "error"]);
        }
    }
    else
    {
        echo json_encode(["action" => "error"]);
    }

?>