<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Admin {

    public static function init() {
        add_action( 'admin_menu', array( __CLASS__, 'add_admin_menu' ) );
        add_filter( 'parent_file', array( __CLASS__, 'set_parent_menu' ) );
        add_filter( 'manage_edit-pet_columns', array( __CLASS__, 'custom_columns' ) );
        add_action( 'manage_pet_posts_custom_column', array( __CLASS__, 'custom_column_data' ), 10, 2 );
    }

    public static function set_parent_menu( $parent_file ) {
        global $submenu_file, $current_screen;

        if ( ! $current_screen ) {
            return $parent_file;
        }

        if ( ADOCAO_PETS_PT_SLUG === $current_screen->post_type ) {
            $parent_file = 'adocao-pets';
            if ( in_array( $current_screen->taxonomy, array( 'pet_especie', 'pet_local' ), true ) ) {
                $submenu_file = 'edit-tags.php?taxonomy=' . $current_screen->taxonomy . '&amp;post_type=' . ADOCAO_PETS_PT_SLUG;
            }
        }

        return $parent_file;
    }

    public static function add_admin_menu() {
        add_menu_page(
            __( 'Adoção de Pets', 'adocao-pets' ),
            __( 'Adoção de Pets', 'adocao-pets' ),
            'edit_posts',
            'adocao-pets',
            array( __CLASS__, 'render_dashboard' ),
            'dashicons-pets',
            25
        );

        add_submenu_page(
            'adocao-pets',
            __( 'Configurações', 'adocao-pets' ),
            __( 'Configurações', 'adocao-pets' ),
            'manage_options',
            'adocao-pets-config',
            array( __CLASS__, 'render_settings_page' )
        );
    }

    public static function render_dashboard() {
        $counts = self::get_counts();
        $recent = self::get_recent_pets( 5 );
        ?>
        <div class="wrap adocao-dashboard">
            <h1><?php esc_html_e( 'Adoção de Pets', 'adocao-pets' ); ?></h1>
            <p class="adocao-dashboard__subtitle"><?php esc_html_e( 'Gerencie e acompanhe os animais disponíveis para adoção.', 'adocao-pets' ); ?></p>

            <div class="adocao-stats-grid">
                <div class="adocao-stat-card adocao-stat-card--total">
                    <div class="adocao-stat-card__icon"><span class="dashicons dashicons-pets"></span></div>
                    <div class="adocao-stat-card__body">
                        <span class="adocao-stat-card__number"><?php echo esc_html( $counts['total'] ); ?></span>
                        <span class="adocao-stat-card__label"><?php esc_html_e( 'Total de Pets', 'adocao-pets' ); ?></span>
                    </div>
                </div>
                <div class="adocao-stat-card adocao-stat-card--disponivel">
                    <div class="adocao-stat-card__icon"><span class="dashicons dashicons-yes-alt"></span></div>
                    <div class="adocao-stat-card__body">
                        <span class="adocao-stat-card__number"><?php echo esc_html( $counts['disponivel'] ); ?></span>
                        <span class="adocao-stat-card__label"><?php esc_html_e( 'Disponíveis', 'adocao-pets' ); ?></span>
                    </div>
                </div>
                <div class="adocao-stat-card adocao-stat-card--processo">
                    <div class="adocao-stat-card__icon"><span class="dashicons dashicons-update"></span></div>
                    <div class="adocao-stat-card__body">
                        <span class="adocao-stat-card__number"><?php echo esc_html( $counts['em_processo'] ); ?></span>
                        <span class="adocao-stat-card__label"><?php esc_html_e( 'Em processo', 'adocao-pets' ); ?></span>
                    </div>
                </div>
                <div class="adocao-stat-card adocao-stat-card--adotado">
                    <div class="adocao-stat-card__icon"><span class="dashicons dashicons-heart"></span></div>
                    <div class="adocao-stat-card__body">
                        <span class="adocao-stat-card__number"><?php echo esc_html( $counts['adotado'] ); ?></span>
                        <span class="adocao-stat-card__label"><?php esc_html_e( 'Adotados', 'adocao-pets' ); ?></span>
                    </div>
                </div>
            </div>

            <div class="adocao-dashboard__bottom">
                <div class="adocao-dashboard__section">
                    <h2><?php esc_html_e( 'Últimos Pets Cadastrados', 'adocao-pets' ); ?></h2>
                    <?php if ( $recent->have_posts() ) : ?>
                        <table class="wp-list-table widefat fixed striped">
                            <thead>
                                <tr>
                                    <th><?php esc_html_e( 'Nome', 'adocao-pets' ); ?></th>
                                    <th><?php esc_html_e( 'Status', 'adocao-pets' ); ?></th>
                                    <th><?php esc_html_e( 'Espécie', 'adocao-pets' ); ?></th>
                                    <th><?php esc_html_e( 'Data', 'adocao-pets' ); ?></th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php while ( $recent->have_posts() ) : $recent->the_post(); ?>
                                    <tr>
                                        <td>
                                            <a href="<?php echo esc_url( get_edit_post_link() ); ?>">
                                                <?php echo esc_html( get_the_title() ); ?>
                                            </a>
                                        </td>
                                        <td>
                                            <?php
                                            $status = get_post_meta( get_the_ID(), '_pet_status', true );
                                            $labels = array(
                                                'disponivel'  => __( 'Disponível', 'adocao-pets' ),
                                                'em_processo' => __( 'Em processo', 'adocao-pets' ),
                                                'adotado'     => __( 'Adotado', 'adocao-pets' ),
                                            );
                                            $label = isset( $labels[ $status ] ) ? $labels[ $status ] : '—';
                                            ?>
                                            <span class="adocao-status adocao-status--<?php echo esc_attr( $status ); ?>">
                                                <?php echo esc_html( $label ); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <?php
                                            $terms = wp_get_object_terms( get_the_ID(), 'pet_especie', array( 'fields' => 'names' ) );
                                            echo ! empty( $terms ) ? esc_html( $terms[0] ) : '—';
                                            ?>
                                        </td>
                                        <td><?php echo esc_html( get_the_date() ); ?></td>
                                    </tr>
                                <?php endwhile; wp_reset_postdata(); ?>
                            </tbody>
                        </table>
                    <?php else : ?>
                        <p><?php esc_html_e( 'Nenhum pet cadastrado ainda.', 'adocao-pets' ); ?></p>
                    <?php endif; ?>
                    <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=pet' ) ); ?>" class="button button-primary">
                        <?php esc_html_e( 'Adicionar Novo Pet', 'adocao-pets' ); ?>
                    </a>
                </div>

                <div class="adocao-dashboard__section">
                    <h2><?php esc_html_e( 'Ações Rápidas', 'adocao-pets' ); ?></h2>
                    <ul class="adocao-quick-links">
                        <li>
                            <a href="<?php echo esc_url( admin_url( 'edit.php?post_type=pet' ) ); ?>" class="adocao-quick-link">
                                <span class="dashicons dashicons-list-view"></span>
                                <?php esc_html_e( 'Ver Todos os Pets', 'adocao-pets' ); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( admin_url( 'post-new.php?post_type=pet' ) ); ?>" class="adocao-quick-link">
                                <span class="dashicons dashicons-plus-alt"></span>
                                <?php esc_html_e( 'Cadastrar Novo Pet', 'adocao-pets' ); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( admin_url( 'admin.php?page=adocao-pets-config' ) ); ?>" class="adocao-quick-link">
                                <span class="dashicons dashicons-admin-generic"></span>
                                <?php esc_html_e( 'Configurações', 'adocao-pets' ); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=pet_especie&post_type=pet' ) ); ?>" class="adocao-quick-link">
                                <span class="dashicons dashicons-category"></span>
                                <?php esc_html_e( 'Gerenciar Espécies', 'adocao-pets' ); ?>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo esc_url( admin_url( 'edit-tags.php?taxonomy=pet_local&post_type=pet' ) ); ?>" class="adocao-quick-link">
                                <span class="dashicons dashicons-location"></span>
                                <?php esc_html_e( 'Gerenciar Locais', 'adocao-pets' ); ?>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <?php
    }

    private static function get_counts() {
        $counts = array( 'total' => 0, 'disponivel' => 0, 'em_processo' => 0, 'adotado' => 0 );

        $pets = get_posts( array(
            'post_type'      => ADOCAO_PETS_PT_SLUG,
            'post_status'    => 'publish',
            'posts_per_page' => -1,
            'meta_key'       => '_pet_status',
            'fields'         => 'ids',
        ) );

        $counts['total'] = count( $pets );

        foreach ( $pets as $id ) {
            $status = get_post_meta( $id, '_pet_status', true );
            if ( isset( $counts[ $status ] ) ) {
                $counts[ $status ]++;
            }
        }

        return $counts;
    }

    private static function get_recent_pets( $limit = 5 ) {
        return new WP_Query( array(
            'post_type'      => ADOCAO_PETS_PT_SLUG,
            'post_status'    => 'publish',
            'posts_per_page' => $limit,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ) );
    }

    public static function render_settings_page() {
        ?>
        <div class="wrap">
            <h1><?php esc_html_e( 'Configurações - Adoção de Pets', 'adocao-pets' ); ?></h1>
            <form action="options.php" method="post">
                <?php
                settings_fields( 'adocao_pets_settings' );
                do_settings_sections( 'adocao-pets-config' );
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public static function custom_columns( $columns ) {
        $columns = array(
            'cb'          => $columns['cb'],
            'photo'       => __( 'Foto', 'adocao-pets' ),
            'title'       => __( 'Nome', 'adocao-pets' ),
            'sexo'        => __( 'Sexo', 'adocao-pets' ),
            'especie'     => __( 'Espécie', 'adocao-pets' ),
            'porte'       => __( 'Porte', 'adocao-pets' ),
            'status'      => __( 'Status', 'adocao-pets' ),
            'date'        => __( 'Data', 'adocao-pets' ),
        );
        return $columns;
    }

    public static function custom_column_data( $column, $post_id ) {
        switch ( $column ) {
            case 'photo':
                if ( has_post_thumbnail( $post_id ) ) {
                    echo get_the_post_thumbnail( $post_id, array( 50, 50 ) );
                }
                break;
            case 'sexo':
                $sexo = get_post_meta( $post_id, '_pet_sexo', true );
                echo esc_html( ucfirst( $sexo ) );
                break;
            case 'especie':
                $terms = wp_get_object_terms( $post_id, 'pet_especie', array( 'fields' => 'names' ) );
                echo ! empty( $terms ) ? esc_html( $terms[0] ) : '—';
                break;
            case 'porte':
                $porte = get_post_meta( $post_id, '_pet_porte', true );
                echo esc_html( ucfirst( $porte ) );
                break;
            case 'status':
                $status = get_post_meta( $post_id, '_pet_status', true );
                $labels = array(
                    'disponivel'  => __( 'Disponível', 'adocao-pets' ),
                    'em_processo' => __( 'Em processo', 'adocao-pets' ),
                    'adotado'     => __( 'Adotado', 'adocao-pets' ),
                );
                $label = isset( $labels[ $status ] ) ? $labels[ $status ] : $status;
                echo '<span class="adocao-status adocao-status--' . esc_attr( $status ) . '">' . esc_html( $label ) . '</span>';
                break;
        }
    }
}
