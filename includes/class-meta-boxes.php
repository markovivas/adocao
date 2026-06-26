<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Meta_Boxes {

    public static function init() {
        add_action( 'add_meta_boxes', array( __CLASS__, 'add_meta_box' ) );
        add_action( 'save_post', array( __CLASS__, 'save_meta_box' ) );
        add_action( 'admin_head', array( __CLASS__, 'admin_head' ) );
    }

    public static function admin_head() {
        global $post_type;
        if ( ADOCAO_PETS_PT_SLUG !== $post_type ) {
            return;
        }
        remove_meta_box( 'pet_especiediv', ADOCAO_PETS_PT_SLUG, 'side' );
        remove_meta_box( 'pet_localdiv', ADOCAO_PETS_PT_SLUG, 'side' );
        remove_meta_box( 'tagsdiv-pet_especie', ADOCAO_PETS_PT_SLUG, 'side' );
        remove_meta_box( 'tagsdiv-pet_local', ADOCAO_PETS_PT_SLUG, 'side' );
    }

    public static function add_meta_box() {
        add_meta_box(
            'adocao_pets_detalhes',
            __( 'Detalhes do Pet', 'adocao-pets' ),
            array( __CLASS__, 'render_meta_box' ),
            ADOCAO_PETS_PT_SLUG,
            'normal',
            'high'
        );
    }

    public static function render_meta_box( $post ) {
        wp_nonce_field( 'adocao_pets_meta', 'adocao_pets_meta_nonce' );

        $sexo      = get_post_meta( $post->ID, '_pet_sexo', true );
        $peso      = get_post_meta( $post->ID, '_pet_peso', true );
        $idade     = get_post_meta( $post->ID, '_pet_idade', true );
        $microchip = get_post_meta( $post->ID, '_pet_microchip', true );
        $porte     = get_post_meta( $post->ID, '_pet_porte', true );
        $raca      = get_post_meta( $post->ID, '_pet_raca', true );
        $status    = get_post_meta( $post->ID, '_pet_status', true );

        $especie_terms = wp_get_object_terms( $post->ID, 'pet_especie', array( 'fields' => 'names' ) );
        $especie_name  = ! empty( $especie_terms ) ? $especie_terms[0] : '';

        $local_terms = wp_get_object_terms( $post->ID, 'pet_local', array( 'fields' => 'names' ) );
        $local_name  = ! empty( $local_terms ) ? $local_terms[0] : '';

        $especies = get_terms( array( 'taxonomy' => 'pet_especie', 'hide_empty' => false ) );
        $locais   = get_terms( array( 'taxonomy' => 'pet_local', 'hide_empty' => false ) );
        ?>
        <div class="adocao-meta-grid">
            <div class="adocao-meta-field">
                <label for="pet_sexo"><?php esc_html_e( 'Sexo', 'adocao-pets' ); ?></label>
                <select id="pet_sexo" name="pet_sexo">
                    <option value="">—</option>
                    <option value="macho" <?php selected( $sexo, 'macho' ); ?>><?php esc_html_e( 'Macho', 'adocao-pets' ); ?></option>
                    <option value="femea" <?php selected( $sexo, 'femea' ); ?>><?php esc_html_e( 'Fêmea', 'adocao-pets' ); ?></option>
                </select>
            </div>

            <div class="adocao-meta-field">
                <label for="pet_especie_input"><?php esc_html_e( 'Espécie', 'adocao-pets' ); ?></label>
                <div class="adocao-meta-input-group">
                    <input type="text" id="pet_especie_input" name="pet_especie_input" value="<?php echo esc_attr( $especie_name ); ?>" class="adocao-meta-autocomplete" list="especies_list" placeholder="<?php esc_attr_e( 'Digite ou selecione', 'adocao-pets' ); ?>" />
                    <datalist id="especies_list">
                        <?php foreach ( $especies as $term ) : ?>
                            <option value="<?php echo esc_attr( $term->name ); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>

            <div class="adocao-meta-field">
                <label for="pet_porte"><?php esc_html_e( 'Porte', 'adocao-pets' ); ?></label>
                <select id="pet_porte" name="pet_porte">
                    <option value="">—</option>
                    <option value="pequeno" <?php selected( $porte, 'pequeno' ); ?>><?php esc_html_e( 'Pequeno', 'adocao-pets' ); ?></option>
                    <option value="medio" <?php selected( $porte, 'medio' ); ?>><?php esc_html_e( 'Médio', 'adocao-pets' ); ?></option>
                    <option value="grande" <?php selected( $porte, 'grande' ); ?>><?php esc_html_e( 'Grande', 'adocao-pets' ); ?></option>
                </select>
            </div>

            <div class="adocao-meta-field">
                <label for="pet_raca"><?php esc_html_e( 'Raça', 'adocao-pets' ); ?></label>
                <input type="text" id="pet_raca" name="pet_raca" value="<?php echo esc_attr( $raca ); ?>" placeholder="Ex: Labrador, SRD..." />
            </div>

            <div class="adocao-meta-field">
                <label for="pet_idade"><?php esc_html_e( 'Idade Aproximada', 'adocao-pets' ); ?></label>
                <input type="text" id="pet_idade" name="pet_idade" value="<?php echo esc_attr( $idade ); ?>" placeholder="Ex: 2 anos e 3 meses" />
            </div>

            <div class="adocao-meta-field">
                <label for="pet_peso"><?php esc_html_e( 'Peso (kg)', 'adocao-pets' ); ?></label>
                <input type="number" step="0.1" min="0" id="pet_peso" name="pet_peso" value="<?php echo esc_attr( $peso ); ?>" placeholder="Ex: 15.5" />
            </div>

            <div class="adocao-meta-field">
                <label for="pet_microchip"><?php esc_html_e( 'Número do Microchip', 'adocao-pets' ); ?></label>
                <input type="text" id="pet_microchip" name="pet_microchip" value="<?php echo esc_attr( $microchip ); ?>" placeholder="Código do microchip" />
            </div>

            <div class="adocao-meta-field">
                <label for="pet_local_input"><?php esc_html_e( 'Local Onde Está', 'adocao-pets' ); ?></label>
                <div class="adocao-meta-input-group">
                    <input type="text" id="pet_local_input" name="pet_local_input" value="<?php echo esc_attr( $local_name ); ?>" class="adocao-meta-autocomplete" list="locais_list" placeholder="<?php esc_attr_e( 'Digite ou selecione', 'adocao-pets' ); ?>" />
                    <datalist id="locais_list">
                        <?php foreach ( $locais as $term ) : ?>
                            <option value="<?php echo esc_attr( $term->name ); ?>">
                        <?php endforeach; ?>
                    </datalist>
                </div>
            </div>

            <div class="adocao-meta-field adocao-meta-field--full">
                <label for="pet_status"><?php esc_html_e( 'Status da Adoção', 'adocao-pets' ); ?></label>
                <div class="adocao-meta-status-group">
                    <label class="adocao-meta-status-option adocao-meta-status-option--disponivel <?php echo 'disponivel' === $status ? 'is-selected' : ''; ?>">
                        <input type="radio" name="pet_status" value="disponivel" <?php checked( $status, 'disponivel' ); ?> />
                        <span class="adocao-meta-status-label">
                            <span class="dashicons dashicons-yes-alt"></span>
                            <?php esc_html_e( 'Disponível', 'adocao-pets' ); ?>
                        </span>
                    </label>
                    <label class="adocao-meta-status-option adocao-meta-status-option--processo <?php echo 'em_processo' === $status ? 'is-selected' : ''; ?>">
                        <input type="radio" name="pet_status" value="em_processo" <?php checked( $status, 'em_processo' ); ?> />
                        <span class="adocao-meta-status-label">
                            <span class="dashicons dashicons-update"></span>
                            <?php esc_html_e( 'Em processo', 'adocao-pets' ); ?>
                        </span>
                    </label>
                    <label class="adocao-meta-status-option adocao-meta-status-option--adotado <?php echo 'adotado' === $status ? 'is-selected' : ''; ?>">
                        <input type="radio" name="pet_status" value="adotado" <?php checked( $status, 'adotado' ); ?> />
                        <span class="adocao-meta-status-label">
                            <span class="dashicons dashicons-heart"></span>
                            <?php esc_html_e( 'Adotado', 'adocao-pets' ); ?>
                        </span>
                    </label>
                </div>
            </div>
        </div>
        <?php
    }

    public static function save_meta_box( $post_id ) {
        if ( ! isset( $_POST['adocao_pets_meta_nonce'] ) ) {
            return;
        }
        if ( ! wp_verify_nonce( $_POST['adocao_pets_meta_nonce'], 'adocao_pets_meta' ) ) {
            return;
        }
        if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
            return;
        }
        if ( ! current_user_can( 'edit_post', $post_id ) ) {
            return;
        }

        $fields = array(
            'pet_sexo'      => '_pet_sexo',
            'pet_peso'      => '_pet_peso',
            'pet_idade'     => '_pet_idade',
            'pet_microchip' => '_pet_microchip',
            'pet_porte'     => '_pet_porte',
            'pet_raca'      => '_pet_raca',
            'pet_status'    => '_pet_status',
        );

        foreach ( $fields as $field_name => $meta_key ) {
            if ( isset( $_POST[ $field_name ] ) ) {
                $value = sanitize_text_field( $_POST[ $field_name ] );
                update_post_meta( $post_id, $meta_key, $value );
            }
        }

        if ( isset( $_POST['pet_especie_input'] ) ) {
            $especie = sanitize_text_field( $_POST['pet_especie_input'] );
            if ( ! empty( $especie ) ) {
                $term = term_exists( $especie, 'pet_especie' );
                if ( ! $term ) {
                    $term = wp_insert_term( $especie, 'pet_especie' );
                }
                if ( ! is_wp_error( $term ) ) {
                    wp_set_object_terms( $post_id, (int) $term['term_id'], 'pet_especie' );
                }
            } else {
                wp_delete_object_term_relationships( $post_id, 'pet_especie' );
            }
        }

        if ( isset( $_POST['pet_local_input'] ) ) {
            $local = sanitize_text_field( $_POST['pet_local_input'] );
            if ( ! empty( $local ) ) {
                $term = term_exists( $local, 'pet_local' );
                if ( ! $term ) {
                    $term = wp_insert_term( $local, 'pet_local' );
                }
                if ( ! is_wp_error( $term ) ) {
                    wp_set_object_terms( $post_id, (int) $term['term_id'], 'pet_local' );
                }
            } else {
                wp_delete_object_term_relationships( $post_id, 'pet_local' );
            }
        }
    }
}
