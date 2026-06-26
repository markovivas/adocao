<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Single {

    public static function init() {
        add_filter( 'single_template', array( __CLASS__, 'load_template' ), 99 );
    }

    public static function load_template( $template ) {
        global $post;

        if ( ADOCAO_PETS_PT_SLUG === $post->post_type ) {
            $plugin_template = ADOCAO_PETS_PATH . 'public/templates/single-pet.php';
            if ( file_exists( $plugin_template ) ) {
                return $plugin_template;
            }
        }

        return $template;
    }

    public static function render() {
        $post_id = get_the_ID();

        $sexo        = get_post_meta( $post_id, '_pet_sexo', true );
        $peso        = get_post_meta( $post_id, '_pet_peso', true );
        $idade       = get_post_meta( $post_id, '_pet_idade', true );
        $microchip   = get_post_meta( $post_id, '_pet_microchip', true );
        $porte       = get_post_meta( $post_id, '_pet_porte', true );
        $raca        = get_post_meta( $post_id, '_pet_raca', true );
        $status      = get_post_meta( $post_id, '_pet_status', true );
        $especie     = wp_get_object_terms( $post_id, 'pet_especie', array( 'fields' => 'names' ) );
        $local       = wp_get_object_terms( $post_id, 'pet_local', array( 'fields' => 'names' ) );

        $whatsapp_number = AdocaoPets_Settings::get( 'whatsapp_number', '' );
        $whatsapp_msg    = AdocaoPets_Settings::get( 'whatsapp_message', 'Tenho interesse em adotar o pet {name}' );
        $whatsapp_msg    = str_replace( '{name}', get_the_title(), $whatsapp_msg );
        $whatsapp_url    = 'https://wa.me/' . preg_replace( '/[^0-9]/', '', $whatsapp_number ) . '?text=' . rawurlencode( $whatsapp_msg );

        $show_microchip = AdocaoPets_Settings::get( 'show_microchip', 0 );
        $show_weight    = AdocaoPets_Settings::get( 'show_weight', 1 );
        ?>
        <article id="pet-<?php the_ID(); ?>" <?php post_class( 'adocao-single' ); ?>>
            <div class="adocao-single__container">
                <div class="adocao-single__gallery">
                    <?php if ( has_post_thumbnail() ) : ?>
                        <div class="adocao-single__featured">
                            <?php the_post_thumbnail( 'large', array( 'loading' => 'lazy' ) ); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <div class="adocao-single__content">
                    <h1 class="adocao-single__title"><?php the_title(); ?></h1>

                    <?php if ( $status ) : ?>
                        <span class="adocao-single__status adocao-single__status--<?php echo esc_attr( $status ); ?>">
                            <?php
                            $status_labels = array(
                                'disponivel'  => __( 'Disponível', 'adocao-pets' ),
                                'em_processo' => __( 'Em processo de adoção', 'adocao-pets' ),
                                'adotado'     => __( 'Adotado', 'adocao-pets' ),
                            );
                            echo esc_html( isset( $status_labels[ $status ] ) ? $status_labels[ $status ] : $status );
                            ?>
                        </span>
                    <?php endif; ?>

                    <table class="adocao-single__details">
                        <?php if ( $sexo ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Sexo', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( 'macho' === $sexo ? __( 'Macho', 'adocao-pets' ) : __( 'Fêmea', 'adocao-pets' ) ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( $show_weight && $peso ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Peso', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $peso ); ?> kg</td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( $idade ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Idade', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $idade ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( $show_microchip && $microchip ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Microchip', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $microchip ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( ! empty( $especie ) ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Espécie', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $especie[0] ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( $porte ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Porte', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( ucfirst( $porte ) ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( $raca ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Raça', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $raca ); ?></td>
                            </tr>
                        <?php endif; ?>
                        <?php if ( ! empty( $local ) ) : ?>
                            <tr>
                                <th><?php esc_html_e( 'Local', 'adocao-pets' ); ?></th>
                                <td><?php echo esc_html( $local[0] ); ?></td>
                            </tr>
                        <?php endif; ?>
                    </table>

                    <?php if ( has_excerpt() ) : ?>
                        <div class="adocao-single__excerpt">
                            <?php the_excerpt(); ?>
                        </div>
                    <?php endif; ?>

                    <div class="adocao-single__description">
                        <?php the_content(); ?>
                    </div>

                    <?php if ( 'disponivel' === $status && $whatsapp_number ) : ?>
                        <a href="<?php echo esc_url( $whatsapp_url ); ?>" target="_blank" rel="noopener noreferrer" class="adocao-single__whatsapp">
                            <i class="fab fa-whatsapp"></i>
                            <?php esc_html_e( 'Tenho interesse em adotar', 'adocao-pets' ); ?>
                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </article>
        <?php
    }
}
