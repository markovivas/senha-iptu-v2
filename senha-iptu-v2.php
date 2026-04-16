<?php
/**
 * Plugin Name: Sistema de Senhas IPTU V2
 * Description: Sistema de senhas com controle de guichê e painel de TV, baseado em Guiche.html e TV.html.
 * Version: 2.1
 * Author: Marco
 * License: GPL2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Registra os scripts e estilos.
 */
function senha_iptu_v2_enqueue_assets() {
    // Tailwind CDN for simplicity as per original files
    wp_enqueue_script( 'tailwind-cdn', 'https://cdn.tailwindcss.com', array(), null, false );
    
    // Custom assets
    wp_enqueue_style( 'senha-iptu-v2-style', plugin_dir_url( __FILE__ ) . 'assets/css/style.css', array(), '2.0' );

    // Localize script to provide API URL and Nonce to JS
    $current_user_id = get_current_user_id();
    // Pega o guichê direto do metadado do usuário
    $current_user_booth = get_user_meta( $current_user_id, 'senha_iptu_booth', true );
    if ( empty( $current_user_booth ) ) {
        $current_user_booth = '1'; // Valor padrão
    }

    wp_localize_script( 'tailwind-cdn', 'senha_iptu_api', array(
        'root' => esc_url_raw( rest_url() ),
        'nonce' => wp_create_nonce( 'wp_rest' ),
        'ajax_url' => admin_url( 'admin-ajax.php' ),
        'edit_password' => get_option( 'senha_iptu_edit_password', '1234' ),
        'user_booth' => $current_user_booth
    ) );
}
add_action( 'wp_enqueue_scripts', 'senha_iptu_v2_enqueue_assets' );

/**
 * Adiciona campo de Guichê no perfil do Usuário (wp-admin/user-edit.php)
 */
add_action( 'show_user_profile', 'senha_iptu_user_booth_field' );
add_action( 'edit_user_profile', 'senha_iptu_user_booth_field' );

function senha_iptu_user_booth_field( $user ) {
    $current_booth = get_user_meta( $user->ID, 'senha_iptu_booth', true );
    ?>
    <h3>Sistema de Senhas</h3>
    <table class="form-table">
        <tr>
            <th><label for="senha_iptu_booth">Número do Guichê</label></th>
            <td>
                <select name="senha_iptu_booth" id="senha_iptu_booth">
                    <option value="">-- Selecione um Guichê --</option>
                    <?php for ( $i = 1; $i <= 10; $i++ ) : ?>
                        <option value="<?php echo $i; ?>" <?php selected( $current_booth, $i ); ?>>
                            Guichê <?php echo $i; ?>
                        </option>
                    <?php endfor; ?>
                </select>
                <p class="description">Defina qual guichê este usuário irá operar no sistema de senhas.</p>
            </td>
        </tr>
    </table>
    <?php
}

/**
 * Salva o campo de Guichê no perfil do Usuário
 */
add_action( 'personal_options_update', 'senha_iptu_save_user_booth_field' );
add_action( 'edit_user_profile_update', 'senha_iptu_save_user_booth_field' );

function senha_iptu_save_user_booth_field( $user_id ) {
    if ( ! current_user_can( 'edit_user', $user_id ) ) {
        return false;
    }
    if ( isset( $_POST['senha_iptu_booth'] ) ) {
        update_user_meta( $user_id, 'senha_iptu_booth', sanitize_text_field( $_POST['senha_iptu_booth'] ) );
    }
}

/**
 * Shortcode para o Controle de Atendimento (Guichê).
 * [senha_iptu_guiche]
 */
function senha_iptu_guiche_shortcode() {
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'templates/guiche-page.php';
    return ob_get_clean();
}
add_shortcode( 'senha_iptu_guiche', 'senha_iptu_guiche_shortcode' );

/**
 * Shortcode para o Painel de TV.
 * [senha_iptu_tv]
 */
function senha_iptu_tv_shortcode() {
    ob_start();
    include plugin_dir_path( __FILE__ ) . 'templates/tv-page.php';
    return ob_get_clean();
}
add_shortcode( 'senha_iptu_tv', 'senha_iptu_tv_shortcode' );

/**
 * Menu de Configurações no Admin
 */
add_action( 'admin_menu', function() {
    add_menu_page(
        'Sistema de Senhas',
        'Sistema de Senhas',
        'manage_options',
        'senha-iptu-settings',
        'senha_iptu_settings_page',
        'dashicons-tickets-alt'
    );
} );

function senha_iptu_settings_page() {
    if ( isset( $_POST['senha_iptu_save_settings'] ) ) {
        if ( check_admin_referer( 'senha_iptu_action', 'senha_iptu_nonce' ) ) {
            update_option( 'senha_iptu_edit_password', sanitize_text_field( $_POST['edit_password'] ) );
            echo '<div class="updated"><p>Configurações salvas!</p></div>';
        }
    }
    
    $password = get_option( 'senha_iptu_edit_password', '1234' );
    ?>
    <div class="wrap">
        <h1>Configurações do Sistema de Senhas</h1>
        <form method="post">
            <?php wp_nonce_field( 'senha_iptu_action', 'senha_iptu_nonce' ); ?>
            <div class="card" style="max-width: 800px; padding: 20px; margin-top: 20px;">
                <h2 class="title">Segurança</h2>
                <table class="form-table">
                    <tr>
                        <th scope="row">Senha de Edição (Guichê)</th>
                        <td>
                            <input type="text" name="edit_password" value="<?php echo esc_attr( $password ); ?>" class="regular-text">
                            <p class="description">Senha solicitada para liberar a "Configuração do Dia" no painel do atendente.</p>
                        </td>
                    </tr>
                </table>
            </div>
            <p class="submit">
                <input type="submit" name="senha_iptu_save_settings" class="button button-primary" value="Salvar Alterações">
            </p>
        </form>
    </div>
    <?php
}

/**
 * REST API Endpoints para Sincronização Remota.
 */
add_action( 'rest_api_init', function () {
    register_rest_route( 'senha-iptu/v1', '/latest', array(
        'methods' => 'GET',
        'callback' => 'senha_iptu_get_latest_call',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'senha-iptu/v1', '/call', array(
        'methods' => 'POST',
        'callback' => 'senha_iptu_save_new_call',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'senha-iptu/v1', '/counters', array(
        'methods' => 'GET',
        'callback' => 'senha_iptu_get_counters',
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'senha-iptu/v1', '/update-counters', array(
        'methods' => 'POST',
        'callback' => 'senha_iptu_update_counters',
        'permission_callback' => '__return_true',
    ) );
} );

function senha_iptu_get_counters() {
    return array(
        'proximaNormal' => (int) get_option( 'senha_iptu_next_normal', 1 ),
        'proximaPreferencial' => (int) get_option( 'senha_iptu_next_pref', 1 ),
    );
}

function senha_iptu_update_counters( $request ) {
    $params = $request->get_json_params();
    if ( isset( $params['proximaNormal'] ) ) update_option( 'senha_iptu_next_normal', (int) $params['proximaNormal'] );
    if ( isset( $params['proximaPreferencial'] ) ) update_option( 'senha_iptu_next_pref', (int) $params['proximaPreferencial'] );
    return array( 'success' => true );
}

function senha_iptu_get_latest_call() {
    return array(
        'chamadaAtual' => get_option( 'senha_iptu_last_call', array() ),
        'historico' => get_option( 'senha_iptu_history', array() ),
        'proximaNormal' => (int) get_option( 'senha_iptu_next_normal', 1 ),
        'proximaPreferencial' => (int) get_option( 'senha_iptu_next_pref', 1 ),
    );
}

function senha_iptu_save_new_call( $request ) {
    $params = $request->get_json_params();
    if ( ! $params ) return new WP_Error( 'no_data', 'Dados inválidos', array( 'status' => 400 ) );

    update_option( 'senha_iptu_last_call', $params );

    if ( empty( $params['is_manual'] ) ) {
        if ( $params['tipo'] === 'NORMAL' ) {
            update_option( 'senha_iptu_next_normal', (int) $params['numero'] + 1 );
        } else {
            update_option( 'senha_iptu_next_pref', (int) $params['numero'] + 1 );
        }
    }

    $historico = get_option( 'senha_iptu_history', array() );
    array_unshift( $historico, $params );
    $historico = array_slice( $historico, 0, 10 );
    update_option( 'senha_iptu_history', $historico );

    return array( 'success' => true );
}
