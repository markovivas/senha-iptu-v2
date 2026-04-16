<div id="senha-tv-container" class="h-screen flex flex-col overflow-hidden font-sans bg-gradient-to-br from-gray-100 to-gray-300 relative">
    
    <!-- Botão de Full Screen -->
    <button id="btn-fullscreen-tv" class="absolute bottom-6 right-6 z-50 bg-blue-900 text-white hover:bg-blue-800 p-3 rounded-full shadow-lg transition-all opacity-30 hover:opacity-100 hover:scale-110">
        <svg viewBox="0 0 24 24" width="24" height="24" fill="currentColor">
            <path d="M7 14H5v5h5v-2H7v-3zm-2-4h2V7h3V5H5v5zm12 7h-3v2h5v-5h-2v3zM14 5v2h3v3h2V5h-5z"/>
        </svg>
    </button>

    <!-- Cabeçalho Principal (Remodelado para melhor visualização da Logo) -->
    <header class="h-[120px] bg-white text-blue-900 px-8 grid grid-cols-[minmax(220px,260px)_1fr_minmax(250px,320px)] items-center border-b-[3px] border-blue-900 gap-6 overflow-hidden">
        
        <!-- Bloco 1: Logo da Empresa/Órgão -->
        <div class="min-w-0 flex justify-start items-center">
            <?php 
            /**
             * Renderiza a logo do painel.
             * A logo já respeita o limite de 300x60px.
             */
            $custom_logo_id = get_theme_mod( 'custom_logo' );
            $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
            if ( has_custom_logo() ) {
                echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" class="object-contain" style="max-width: 220px; max-height: 48px;">';
            } else {
                $default_logo = plugin_dir_url( dirname( __FILE__ ) ) . 'img/logo.png';
                echo '<img src="' . esc_url( $default_logo ) . '" alt="Logo Padrão" class="object-contain" style="max-width: 300px; max-height: 60px;">';
            }
            ?>
        </div>

        <!-- Bloco 2: Informações Centrais -->
        <div class="min-w-0 flex flex-col justify-center items-center text-center">
            <h2 class="text-[4.25rem] font-black text-[#0b6ea8] leading-none tracking-tight">Painel</h2>
        </div>

        <!-- Bloco 3: Relógio -->
        <div class="min-w-0 flex justify-end items-center">
            <div class="text-right leading-none">
                <p id="relogio" class="text-[4.1rem] font-black text-[#0b6ea8] tracking-tight whitespace-nowrap"></p>
                <p id="data-atual" class="mt-1 text-sm font-bold uppercase tracking-[0.22em] text-slate-500"></p>
            </div>
        </div>
    </header>

    <main class="flex-1 flex flex-col justify-center items-center p-8 bg-transparent">
        <div id="card-senha" class="text-center w-full max-w-5xl bg-white border border-gray-100 rounded-[3rem] p-16 shadow-[0_20px_60px_rgba(30,58,138,0.15)] transition-all duration-300">
            <p class="text-3xl text-gray-400 font-bold mb-6 uppercase tracking-widest">Senha Chamada</p>
            
            <div class="flex justify-center items-baseline gap-4 mb-2">
                <span id="tipo-senha" class="text-5xl font-extrabold text-gray-400 uppercase tracking-wide">Aguardando...</span>
            </div>
            
            <div id="numero-senha" class="text-[14rem] leading-none font-black text-blue-900 mb-10 font-mono drop-shadow-md">
                --
            </div>

            <div class="bg-gradient-to-r from-blue-900 to-blue-800 text-yellow-400 rounded-2xl py-6 px-16 inline-block shadow-lg">
                <span class="text-6xl font-bold uppercase tracking-wider" id="guiche-chamada">Guichê --</span>
            </div>
        </div>
    </main>

    <footer class="bg-white/80 backdrop-blur-md p-6 border-t border-gray-200 shadow-[0_-10px_30px_rgba(0,0,0,0.05)]">
        <h3 class="text-lg font-bold text-gray-500 mb-4 uppercase text-center tracking-widest">Últimas Chamadas</h3>
        <div class="flex justify-center gap-10" id="historico-senhas">
        </div>
    </footer>
</div>

<style>
    .piscar { animation: pisca 1s infinite; }
    @keyframes pisca { 0%, 100% { opacity: 1; } 50% { opacity: 0.5; } }
</style>

<script src="<?php echo plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/tv.js'; ?>"></script>
