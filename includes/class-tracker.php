<?php

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class WPCI_Tracker {

    /**
     * Initialize hooks
     */
    public static function init() {
        add_action( 'post_updated', [ __CLASS__, 'track_post_update' ], 10, 3 );
    }

    /**
     * Track meaningful post updates
     */
    public static function track_post_update( $post_ID, $post_after, $post_before ) {

        // Only track posts & pages
        if ( ! in_array( $post_after->post_type, [ 'post', 'page' ], true ) ) {
            return;
        }

        // Ignore autosaves & revisions
        if ( wp_is_post_autosave( $post_ID ) || wp_is_post_revision( $post_ID ) ) {
            return;
        }

        // Compare content
        $old_content = trim( wp_strip_all_tags( $post_before->post_content ) );
        $new_content = trim( wp_strip_all_tags( $post_after->post_content ) );

        // Ignore tiny changes
        if ( abs( strlen( $new_content ) - strlen( $old_content ) ) < 20 ) {
            return;
        }

        $summary = sprintf(
            'Content updated (%d → %d characters)',
            strlen( $old_content ),
            strlen( $new_content )
        );

        self::save_revision( $post_ID, get_current_user_id(), $summary );
    }

    /**
     * Save revision metadata
     */
    private static function save_revision( $post_id, $user_id, $summary ) {
        global $wpdb;

        $table = $wpdb->prefix . 'wpci_revisions';

        $wpdb->insert(
            $table,
            [
                'post_id'        => $post_id,
                'user_id'        => $user_id,
                'change_summary' => sanitize_text_field( $summary ),
            ],
            [ '%d', '%d', '%s' ]
        );
    }
}
