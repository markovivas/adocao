<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_Settings {

    private static $options;

    public static function init() {
        self::$options = get_option( 'adocao_pets_options', array() );
        add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
    }

    public static function register_settings() {
        register_setting( 'adocao_pets_settings', 'adocao_pets_options', array( __CLASS__, 'sanitize' ) );

        add_settings_section(
            'adocao_pets_whatsapp',
            __( 'WhatsApp', 'adocao-pets' ),
            '__return_empty_string',
            'adocao-pets-config'
        );

        add_settings_field(
            'whatsapp_number',
            __( 'Número do WhatsApp', 'adocao-pets' ),
            array( __CLASS__, 'field_input' ),
            'adocao-pets-config',
            'adocao_pets_whatsapp',
            array(
                'name'        => 'whatsapp_number',
                'type'        => 'text',
                'placeholder' => '5535999999999',
                'description' => __( 'Número com código do país. Ex: 5535999999999', 'adocao-pets' ),
            )
        );

        add_settings_field(
            'whatsapp_message',
            __( 'Mensagem Padrão', 'adocao-pets' ),
            array( __CLASS__, 'field_textarea' ),
            'adocao-pets-config',
            'adocao_pets_whatsapp',
            array(
                'name'        => 'whatsapp_message',
                'description' => __( 'Use {name} para o nome do pet.', 'adocao-pets' ),
                'placeholder' => 'Tenho interesse em adotar o pet {name}',
            )
        );

        add_settings_section(
            'adocao_pets_aparencia',
            __( 'Aparência', 'adocao-pets' ),
            '__return_empty_string',
            'adocao-pets-config'
        );

        add_settings_field(
            'primary_color',
            __( 'Cor Principal', 'adocao-pets' ),
            array( __CLASS__, 'field_color' ),
            'adocao-pets-config',
            'adocao_pets_aparencia',
            array(
                'name'  => 'primary_color',
                'value' => '#4CAF50',
            )
        );

        add_settings_field(
            'secondary_color',
            __( 'Cor Secundária', 'adocao-pets' ),
            array( __CLASS__, 'field_color' ),
            'adocao-pets-config',
            'adocao_pets_aparencia',
            array(
                'name'  => 'secondary_color',
                'value' => '#2196F3',
            )
        );

        add_settings_section(
            'adocao_pets_listagem',
            __( 'Listagem', 'adocao-pets' ),
            '__return_empty_string',
            'adocao-pets-config'
        );

        add_settings_field(
            'pets_per_page',
            __( 'Pets por Página', 'adocao-pets' ),
            array( __CLASS__, 'field_number' ),
            'adocao-pets-config',
            'adocao_pets_listagem',
            array(
                'name' => 'pets_per_page',
                'min'  => 1,
                'max'  => 100,
                'step' => 1,
            )
        );

        add_settings_field(
            'show_microchip',
            __( 'Exibir Microchip', 'adocao-pets' ),
            array( __CLASS__, 'field_checkbox' ),
            'adocao-pets-config',
            'adocao_pets_listagem',
            array(
                'name' => 'show_microchip',
            )
        );

        add_settings_field(
            'show_weight',
            __( 'Exibir Peso', 'adocao-pets' ),
            array( __CLASS__, 'field_checkbox' ),
            'adocao-pets-config',
            'adocao_pets_listagem',
            array(
                'name' => 'show_weight',
            )
        );
    }

    public static function get( $key, $default = '' ) {
        if ( isset( self::$options[ $key ] ) && '' !== self::$options[ $key ] ) {
            return self::$options[ $key ];
        }
        return $default;
    }

    public static function sanitize( $input ) {
        $output = array();

        $output['whatsapp_number'] = isset( $input['whatsapp_number'] )
            ? sanitize_text_field( $input['whatsapp_number'] )
            : '';

        $output['whatsapp_message'] = isset( $input['whatsapp_message'] )
            ? sanitize_text_field( $input['whatsapp_message'] )
            : '';

        $output['primary_color'] = isset( $input['primary_color'] )
            ? sanitize_hex_color( $input['primary_color'] )
            : '#4CAF50';

        $output['secondary_color'] = isset( $input['secondary_color'] )
            ? sanitize_hex_color( $input['secondary_color'] )
            : '#2196F3';

        $output['pets_per_page'] = isset( $input['pets_per_page'] )
            ? absint( $input['pets_per_page'] )
            : 12;

        $output['show_microchip'] = isset( $input['show_microchip'] ) ? 1 : 0;
        $output['show_weight']    = isset( $input['show_weight'] ) ? 1 : 0;

        return $output;
    }

    public static function field_input( $args ) {
        $name  = $args['name'];
        $value = self::get( $name, isset( $args['value'] ) ? $args['value'] : '' );
        printf(
            '<input type="%s" id="%s" name="adocao_pets_options[%s]" value="%s" class="regular-text" placeholder="%s" />',
            esc_attr( $args['type'] ),
            esc_attr( $name ),
            esc_attr( $name ),
            esc_attr( $value ),
            esc_attr( isset( $args['placeholder'] ) ? $args['placeholder'] : '' )
        );
        if ( ! empty( $args['description'] ) ) {
            printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
        }
    }

    public static function field_textarea( $args ) {
        $name  = $args['name'];
        $value = self::get( $name, isset( $args['value'] ) ? $args['value'] : '' );
        printf(
            '<textarea id="%s" name="adocao_pets_options[%s]" class="large-text" rows="3" placeholder="%s">%s</textarea>',
            esc_attr( $name ),
            esc_attr( $name ),
            esc_attr( isset( $args['placeholder'] ) ? $args['placeholder'] : '' ),
            esc_textarea( $value )
        );
        if ( ! empty( $args['description'] ) ) {
            printf( '<p class="description">%s</p>', esc_html( $args['description'] ) );
        }
    }

    public static function field_color( $args ) {
        $name  = $args['name'];
        $value = self::get( $name, isset( $args['value'] ) ? $args['value'] : '#000000' );
        printf(
            '<input type="color" id="%s" name="adocao_pets_options[%s]" value="%s" />',
            esc_attr( $name ),
            esc_attr( $name ),
            esc_attr( $value )
        );
    }

    public static function field_number( $args ) {
        $name  = $args['name'];
        $value = self::get( $name, 12 );
        printf(
            '<input type="number" id="%s" name="adocao_pets_options[%s]" value="%s" min="%s" max="%s" step="%s" class="small-text" />',
            esc_attr( $name ),
            esc_attr( $name ),
            esc_attr( $value ),
            esc_attr( isset( $args['min'] ) ? $args['min'] : 0 ),
            esc_attr( isset( $args['max'] ) ? $args['max'] : 999 ),
            esc_attr( isset( $args['step'] ) ? $args['step'] : 1 )
        );
    }

    public static function field_checkbox( $args ) {
        $name  = $args['name'];
        $value = self::get( $name, 0 );
        printf(
            '<input type="checkbox" id="%s" name="adocao_pets_options[%s]" value="1" %s />',
            esc_attr( $name ),
            esc_attr( $name ),
            checked( 1, $value, false )
        );
    }
}
