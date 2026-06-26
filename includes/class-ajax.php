<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Ajax {

    public static function init() {
        add_action( 'wp_ajax_adocao_pets_filter', array( __CLASS__, 'handle_filter' ) );
        add_action( 'wp_ajax_nopriv_adocao_pets_filter', array( __CLASS__, 'handle_filter' ) );
    }

    public static function handle_filter() {
        if ( ! isset( $_POST['nonce'] ) || ! wp_verify_nonce( $_POST['nonce'], 'adocao_pets_nonce' ) ) {
            wp_send_json_error( array( 'message' => __( 'Nonce inválido.', 'adocao-pets' ) ) );
        }

        $search   = isset( $_POST['search'] ) ? sanitize_text_field( $_POST['search'] ) : '';
        $especie  = isset( $_POST['especie'] ) ? sanitize_text_field( $_POST['especie'] ) : '';
        $sexo     = isset( $_POST['sexo'] ) ? sanitize_text_field( $_POST['sexo'] ) : '';
        $porte    = isset( $_POST['porte'] ) ? sanitize_text_field( $_POST['porte'] ) : '';
        $status   = isset( $_POST['status'] ) ? sanitize_text_field( $_POST['status'] ) : '';
        $local    = isset( $_POST['local'] ) ? sanitize_text_field( $_POST['local'] ) : '';
        $paged    = isset( $_POST['paged'] ) ? absint( $_POST['paged'] ) : 1;
        $per_page = isset( $_POST['per_page'] ) ? absint( $_POST['per_page'] ) : (int) AdocaoPets_Settings::get( 'pets_per_page', 12 );

        $meta_query = array();
        $tax_query  = array();
        $args       = array(
            'post_type'      => ADOCAO_PETS_PT_SLUG,
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'post_status'    => 'publish',
            's'              => $search,
        );

        if ( $sexo ) {
            $meta_query[] = array(
                'key'   => '_pet_sexo',
                'value' => $sexo,
            );
        }

        if ( $porte ) {
            $meta_query[] = array(
                'key'   => '_pet_porte',
                'value' => $porte,
            );
        }

        if ( $status ) {
            $meta_query[] = array(
                'key'   => '_pet_status',
                'value' => $status,
            );
        } else {
            $meta_query[] = array(
                'key'     => '_pet_status',
                'value'   => 'adotado',
                'compare' => '!=',
            );
        }

        if ( $especie ) {
            $tax_query[] = array(
                'taxonomy' => 'pet_especie',
                'field'    => 'slug',
                'terms'    => $especie,
            );
        }

        if ( $local ) {
            $tax_query[] = array(
                'taxonomy' => 'pet_local',
                'field'    => 'slug',
                'terms'    => $local,
            );
        }

        if ( ! empty( $meta_query ) ) {
            $args['meta_query'] = $meta_query;
        }

        if ( ! empty( $tax_query ) ) {
            $args['tax_query'] = $tax_query;
        }

        $query = new WP_Query( $args );
        $html  = '';
        $pagination = '';

        if ( $query->have_posts() ) {
            ob_start();
            while ( $query->have_posts() ) {
                $query->the_post();
                AdocaoPets_Shortcode::render_card( get_the_ID() );
            }
            $html = ob_get_clean();

            $total   = $query->max_num_pages;
            $current = $paged;
            ob_start();
            echo '<div class="adocao-pagination" data-total="' . esc_attr( $total ) . '">';
            if ( $total > 1 ) {
                echo paginate_links( array(
                    'total'     => $total,
                    'current'   => $current,
                    'type'      => 'list',
                    'prev_text' => '<i class="fas fa-chevron-left"></i>',
                    'next_text' => '<i class="fas fa-chevron-right"></i>',
                ) );
            }
            echo '</div>';
            $pagination = ob_get_clean();
        } else {
            $html = '<p class="adocao-no-results">' . esc_html__( 'Nenhum pet encontrado.', 'adocao-pets' ) . '</p>';
        }

        wp_reset_postdata();

        wp_send_json_success( array(
            'html'       => $html,
            'pagination' => $pagination,
            'total'      => $query->max_num_pages,
            'found'      => $query->found_posts,
        ) );
    }
}
