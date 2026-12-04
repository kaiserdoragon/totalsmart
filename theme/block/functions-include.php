<?php
/** @return void */
function add_my_assets_to_block_editor() {
    $dir = get_stylesheet_directory();
    $uri = get_stylesheet_directory_uri();

    // ファイルの更新時刻をバージョンに使用し、欠損時は従来のWordPressバージョンに戻す。
    $asset_version = static function (string $file) use ($dir): string|false {
        $path = $dir . $file;
        $mtime = is_file($path) && is_readable($path) ? filemtime($path) : false;
        return false === $mtime ? false : (string) $mtime;
    };

    wp_enqueue_style( 'block-style', $uri . '/block/block_style.css', array(), $asset_version('/block/block_style.css') );
    wp_enqueue_script( 'block-custom', $uri . '/block/block_custom.js', array(), $asset_version('/block/block_custom.js'), true );
}
add_action( 'enqueue_block_editor_assets', 'add_my_assets_to_block_editor' );
