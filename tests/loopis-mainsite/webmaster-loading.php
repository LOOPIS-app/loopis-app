<?php

if ( isset( $argv[1], $argv[2], $argv[3] ) ) {
    $theme = $argv[1];
    $GLOBALS['webmaster_test_allowed'] = '1' === $argv[2];
    $GLOBALS['webmaster_test_logged_in'] = '1' === $argv[3];
    $GLOBALS['webmaster_test_actions'] = array();

    function add_action( $hook, $callback, $priority = 10 ) {
        $GLOBALS['webmaster_test_actions'][ $hook ][] = $callback;
    }
    function current_user_can( $capability ) {
        return 'manage_options' === $capability && $GLOBALS['webmaster_test_allowed'];
    }
    function is_user_logged_in() { return $GLOBALS['webmaster_test_logged_in']; }
    function loopis_log_level1( $message ) { throw new RuntimeException( $message ); }

    $root = sys_get_temp_dir() . '/loopis-webmaster-' . bin2hex( random_bytes( 8 ) );
    $directories = array(
        $root,
        $root . '/subsite',
        $root . '/subsite/includes',
        $root . '/subsite/includes/filters',
        $root . '/subsite/includes/shortcodes',
        $root . '/subsite/includes/functions',
        $root . '/subsite/includes/functions/everyone',
        $root . '/subsite/includes/functions/user',
        $root . '/subsite/includes/functions/visitor',
        $root . '/subsite/includes/webmaster',
        $root . '/mainsite',
        $root . '/mainsite/includes',
        $root . '/mainsite/includes/filters',
        $root . '/mainsite/includes/functions',
        $root . '/mainsite/includes/functions/payment',
    );
    $handler = $root . '/subsite/includes/webmaster/primary-blog-edit.php';
    try {
        foreach ( $directories as $directory ) {
            if ( ! mkdir( $directory ) ) {
                throw new RuntimeException( 'Could not create fixture directory.' );
            }
        }
        $repository = dirname( __DIR__, 2 );
        if ( ! copy( $repository . '/wp-content/themes/loopis-subsite/includes/webmaster/primary-blog-edit.php', $handler ) ) {
            throw new RuntimeException( 'Could not copy the webmaster handler.' );
        }
        define( 'ABSPATH', $root . '/' );
        define( 'LOOPIS_SUBSITE_DIR', $root . '/subsite' );
        define( 'LOOPIS_MAINSITE_DIR', $root . '/mainsite' );
        require $repository . '/wp-content/themes/loopis-' . $theme . '/functions.php';
        call_user_func( 'loopis_' . $theme . '_load_files' );

        $registered = isset( $GLOBALS['webmaster_test_actions']['admin_post_loopis_primary_blog_edit'] )
            && in_array( 'loopis_handle_primary_blog_edit', $GLOBALS['webmaster_test_actions']['admin_post_loopis_primary_blog_edit'], true );
        if ( $registered !== $GLOBALS['webmaster_test_allowed'] ) {
            throw new RuntimeException( 'The webmaster handler was loaded for the wrong capability.' );
        }
    } finally {
        if ( is_file( $handler ) ) {
            unlink( $handler );
        }
        foreach ( array_reverse( $directories ) as $directory ) {
            if ( is_dir( $directory ) ) {
                rmdir( $directory );
            }
        }
    }
    exit;
}

foreach ( array( 'mainsite', 'subsite' ) as $theme ) {
    foreach ( array( array( '1', '1' ), array( '0', '1' ), array( '0', '0' ) ) as $case ) {
        $process = proc_open(
            array( PHP_BINARY, __FILE__, $theme, $case[0], $case[1] ),
            array( 1 => array( 'pipe', 'w' ), 2 => array( 'pipe', 'w' ) ),
            $pipes
        );
        if ( ! is_resource( $process ) ) {
            throw new RuntimeException( 'Could not start the loader test.' );
        }
        $output = stream_get_contents( $pipes[1] ) . stream_get_contents( $pipes[2] );
        fclose( $pipes[1] );
        fclose( $pipes[2] );
        if ( 0 !== proc_close( $process ) ) {
            throw new RuntimeException( $theme . ' loader test failed: ' . $output );
        }
    }
}

echo "Webmaster loader tests passed.\n";
