<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Shortcode {

    public static function init() {
        add_shortcode( 'adocao_pets', array( __CLASS__, 'render' ) );
    }

    public static function render( $atts ) {
        $atts = shortcode_atts( array(
            'per_page' => (int) AdocaoPets_Settings::get( 'pets_per_page', 12 ),
        ), $atts );

        ob_start();
        echo '<div id="adocao-pets-container" data-per-page="' . esc_attr( $atts['per_page'] ) . '">';
        self::render_filters();
        echo '<div class="adocao-grid-wrap">';
        self::render_list( $atts['per_page'], 1 );
        echo '</div>';
        echo '</div>';
        return ob_get_clean();
    }

    public static function render_filters() {
        $especies = get_terms( array( 'taxonomy' => 'pet_especie', 'hide_empty' => true ) );
        $locais   = get_terms( array( 'taxonomy' => 'pet_local', 'hide_empty' => true ) );
        ?>
        <div class="adocao-filters">
            <div class="adocao-filters__row">
                <div class="adocao-filters__group">
                    <input type="text" class="adocao-filters__search" placeholder="<?php esc_attr_e( 'Pesquisar por nome...', 'adocao-pets' ); ?>" data-filter="search" />
                </div>

                <div class="adocao-filters__group">
                    <select class="adocao-filters__select" data-filter="especie">
                        <option value=""><?php esc_html_e( 'Todas as Espécies', 'adocao-pets' ); ?></option>
                        <?php foreach ( $especies as $especie ) : ?>
                            <option value="<?php echo esc_attr( $especie->slug ); ?>"><?php echo esc_html( $especie->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="adocao-filters__group">
                    <select class="adocao-filters__select" data-filter="sexo">
                        <option value=""><?php esc_html_e( 'Todos os Sexos', 'adocao-pets' ); ?></option>
                        <option value="macho"><?php esc_html_e( 'Macho', 'adocao-pets' ); ?></option>
                        <option value="femea"><?php esc_html_e( 'Fêmea', 'adocao-pets' ); ?></option>
                    </select>
                </div>

                <div class="adocao-filters__group">
                    <select class="adocao-filters__select" data-filter="porte">
                        <option value=""><?php esc_html_e( 'Todos os Portes', 'adocao-pets' ); ?></option>
                        <option value="pequeno"><?php esc_html_e( 'Pequeno', 'adocao-pets' ); ?></option>
                        <option value="medio"><?php esc_html_e( 'Médio', 'adocao-pets' ); ?></option>
                        <option value="grande"><?php esc_html_e( 'Grande', 'adocao-pets' ); ?></option>
                    </select>
                </div>

                <div class="adocao-filters__group">
                    <select class="adocao-filters__select" data-filter="status">
                        <option value=""><?php esc_html_e( 'Todos os Status', 'adocao-pets' ); ?></option>
                        <option value="disponivel"><?php esc_html_e( 'Disponível', 'adocao-pets' ); ?></option>
                        <option value="em_processo"><?php esc_html_e( 'Em processo de adoção', 'adocao-pets' ); ?></option>
                        <option value="adotado"><?php esc_html_e( 'Adotado', 'adocao-pets' ); ?></option>
                    </select>
                </div>

                <div class="adocao-filters__group">
                    <select class="adocao-filters__select" data-filter="local">
                        <option value=""><?php esc_html_e( 'Todos os Locais', 'adocao-pets' ); ?></option>
                        <?php foreach ( $locais as $local ) : ?>
                            <option value="<?php echo esc_attr( $local->slug ); ?>"><?php echo esc_html( $local->name ); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
        </div>
        <?php
    }

    public static function render_list( $per_page, $paged ) {
        $paged = max( 1, $paged );

        $args = array(
            'post_type'      => ADOCAO_PETS_PT_SLUG,
            'posts_per_page' => $per_page,
            'paged'          => $paged,
            'post_status'    => 'publish',
            'meta_key'       => '_pet_status',
            'meta_value'     => 'adotado',
            'meta_compare'   => '!=',
        );

        $query = new WP_Query( $args );

        if ( $query->have_posts() ) :
            echo '<div class="adocao-grid" id="adocao-grid">';
            while ( $query->have_posts() ) :
                $query->the_post();
                self::render_card( get_the_ID() );
            endwhile;
            echo '</div>';

            self::render_pagination( $query );
        else :
            echo '<p class="adocao-no-results">' . esc_html__( 'Nenhum pet encontrado.', 'adocao-pets' ) . '</p>';
        endif;

        wp_reset_postdata();
    }

    public static function render_card( $post_id ) {
        $sexo        = get_post_meta( $post_id, '_pet_sexo', true );
        $peso        = get_post_meta( $post_id, '_pet_peso', true );
        $idade       = get_post_meta( $post_id, '_pet_idade', true );
        $porte       = get_post_meta( $post_id, '_pet_porte', true );
        $status      = get_post_meta( $post_id, '_pet_status', true );
        $especie     = wp_get_object_terms( $post_id, 'pet_especie', array( 'fields' => 'names' ) );
        $local       = wp_get_object_terms( $post_id, 'pet_local', array( 'fields' => 'names' ) );
        $show_weight = AdocaoPets_Settings::get( 'show_weight', 1 );

        $status_labels = array(
            'disponivel'  => __( 'Disponível', 'adocao-pets' ),
            'em_processo' => __( 'Em processo', 'adocao-pets' ),
            'adotado'     => __( 'Adotado', 'adocao-pets' ),
        );

        $status_icons = array(
            'disponivel'  => 'fa-check-circle',
            'em_processo' => 'fa-hourglass-half',
            'adotado'     => 'fa-heart',
        );
        ?>
        <div class="adocao-card">
            <div class="adocao-card__image">
                <?php if ( has_post_thumbnail() ) : ?>
                    <?php the_post_thumbnail( 'medium', array( 'loading' => 'lazy' ) ); ?>
                <?php else : ?>
                    <img src="<?php echo esc_url( ADOCAO_PETS_URL . 'public/images/placeholder.svg' ); ?>" alt="" loading="lazy" />
                <?php endif; ?>
                <div class="adocao-card__badges">
                    <?php if ( $status && isset( $status_labels[ $status ] ) ) : ?>
                        <span class="adocao-card__badge adocao-card__badge--<?php echo esc_attr( $status ); ?>">
                            <i class="fas <?php echo esc_attr( $status_icons[ $status ] ); ?>"></i>
                            <?php echo esc_html( $status_labels[ $status ] ); ?>
                        </span>
                    <?php endif; ?>
                </div>
                <?php if ( $sexo ) : ?>
                    <span class="adocao-card__sexo adocao-card__sexo--<?php echo esc_attr( $sexo ); ?>">
                        <i class="fas <?php echo 'macho' === $sexo ? 'fa-mars' : 'fa-venus'; ?>"></i>
                    </span>
                <?php endif; ?>
            </div>
            <div class="adocao-card__body">
                <h3 class="adocao-card__title"><?php the_title(); ?></h3>
                <ul class="adocao-card__info">
                    <?php if ( ! empty( $especie ) ) : ?>
                        <li><i class="fas fa-paw"></i> <?php echo esc_html( $especie[0] ); ?></li>
                    <?php endif; ?>
                    <?php if ( $idade ) : ?>
                        <li><i class="fas fa-calendar-alt"></i> <?php echo esc_html( $idade ); ?></li>
                    <?php endif; ?>
                    <?php if ( $porte ) : ?>
                        <li><i class="fas fa-ruler"></i> <?php echo esc_html( ucfirst( $porte ) ); ?></li>
                    <?php endif; ?>
                    <?php if ( $show_weight && $peso ) : ?>
                        <li><i class="fas fa-weight"></i> <?php echo esc_html( $peso ); ?> kg</li>
                    <?php endif; ?>
                    <?php if ( ! empty( $local ) ) : ?>
                        <li><i class="fas fa-map-marker-alt"></i> <?php echo esc_html( $local[0] ); ?></li>
                    <?php endif; ?>
                </ul>
                <a href="<?php the_permalink(); ?>" class="adocao-card__btn">
                    <span><?php esc_html_e( 'Conheça o Pet', 'adocao-pets' ); ?></span>
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
        <?php
    }

    public static function render_pagination( $query ) {
        $total   = $query->max_num_pages;
        $current = max( 1, get_query_var( 'paged' ) );

        if ( $total <= 1 ) {
            return;
        }
        ?>
        <div class="adocao-pagination" data-total="<?php echo esc_attr( $total ); ?>">
            <?php
            echo paginate_links( array(
                'total'   => $total,
                'current' => $current,
                'type'    => 'list',
                'prev_text' => '<i class="fas fa-chevron-left"></i>',
                'next_text' => '<i class="fas fa-chevron-right"></i>',
            ) );
            ?>
        </div>
        <?php
    }
}
