<?php

defined( 'ABSPATH' ) || exit;

class AdocaoPets_CPT {

    public static function init() {
        self::register_post_type();
        self::register_taxonomies();
    }

    public static function register_post_type() {
        $labels = array(
            'name'               => __( 'Pets', 'adocao-pets' ),
            'singular_name'      => __( 'Pet', 'adocao-pets' ),
            'add_new'            => __( 'Adicionar Novo', 'adocao-pets' ),
            'add_new_item'       => __( 'Adicionar Novo Pet', 'adocao-pets' ),
            'edit_item'          => __( 'Editar Pet', 'adocao-pets' ),
            'new_item'           => __( 'Novo Pet', 'adocao-pets' ),
            'view_item'          => __( 'Ver Pet', 'adocao-pets' ),
            'search_items'       => __( 'Pesquisar Pets', 'adocao-pets' ),
            'not_found'          => __( 'Nenhum pet encontrado.', 'adocao-pets' ),
            'not_found_in_trash' => __( 'Nenhum pet encontrado na lixeira.', 'adocao-pets' ),
            'menu_name'          => __( 'Adoção de Pets', 'adocao-pets' ),
        );

        $args = array(
            'labels'       => $labels,
            'public'       => true,
            'menu_icon'    => 'dashicons-pets',
            'supports'     => array( 'title', 'editor', 'thumbnail', 'excerpt' ),
            'rewrite'      => array( 'slug' => 'pet' ),
            'has_archive'  => false,
            'show_in_menu' => 'adocao-pets',
            'capability_type' => 'post',
            'map_meta_cap' => true,
            'publicly_queryable' => true,
            'show_in_rest' => true,
        );

        register_post_type( ADOCAO_PETS_PT_SLUG, $args );
    }

    public static function register_taxonomies() {
        $labels = array(
            'name'              => __( 'Espécies', 'adocao-pets' ),
            'singular_name'     => __( 'Espécie', 'adocao-pets' ),
            'search_items'      => __( 'Pesquisar Espécies', 'adocao-pets' ),
            'all_items'         => __( 'Todas as Espécies', 'adocao-pets' ),
            'parent_item'       => __( 'Espécie Pai', 'adocao-pets' ),
            'parent_item_colon' => __( 'Espécie Pai:', 'adocao-pets' ),
            'edit_item'         => __( 'Editar Espécie', 'adocao-pets' ),
            'update_item'       => __( 'Atualizar Espécie', 'adocao-pets' ),
            'add_new_item'      => __( 'Adicionar Nova Espécie', 'adocao-pets' ),
            'new_item_name'     => __( 'Nova Espécie', 'adocao-pets' ),
            'menu_name'         => __( 'Espécies', 'adocao-pets' ),
        );

        register_taxonomy( 'pet_especie', ADOCAO_PETS_PT_SLUG, array(
            'hierarchical' => true,
            'labels'       => $labels,
            'show_ui'      => true,
            'meta_box_cb'  => false,
            'query_var'    => true,
            'rewrite'      => array( 'slug' => 'especie' ),
            'show_in_menu' => 'adocao-pets',
            'show_in_rest' => true,
        ) );

        $labels_local = array(
            'name'              => __( 'Locais', 'adocao-pets' ),
            'singular_name'     => __( 'Local', 'adocao-pets' ),
            'search_items'      => __( 'Pesquisar Locais', 'adocao-pets' ),
            'all_items'         => __( 'Todos os Locais', 'adocao-pets' ),
            'parent_item'       => __( 'Local Pai', 'adocao-pets' ),
            'parent_item_colon' => __( 'Local Pai:', 'adocao-pets' ),
            'edit_item'         => __( 'Editar Local', 'adocao-pets' ),
            'update_item'       => __( 'Atualizar Local', 'adocao-pets' ),
            'add_new_item'      => __( 'Adicionar Novo Local', 'adocao-pets' ),
            'new_item_name'     => __( 'Novo Local', 'adocao-pets' ),
            'menu_name'         => __( 'Locais', 'adocao-pets' ),
        );

        register_taxonomy( 'pet_local', ADOCAO_PETS_PT_SLUG, array(
            'hierarchical' => true,
            'labels'       => $labels_local,
            'show_ui'      => true,
            'meta_box_cb'  => false,
            'query_var'    => true,
            'rewrite'      => array( 'slug' => 'local' ),
            'show_in_menu' => 'adocao-pets',
            'show_in_rest' => true,
        ) );
    }
}
