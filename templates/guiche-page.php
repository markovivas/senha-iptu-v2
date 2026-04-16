<div class="senha-iptu-v2-guiche p-8 font-sans bg-slate-50 min-h-screen">
    <div class="max-w-6xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center gap-4">
                <?php 
                $custom_logo_id = get_theme_mod( 'custom_logo' );
                $logo = wp_get_attachment_image_src( $custom_logo_id , 'full' );
                if ( has_custom_logo() ) {
                    // Limita a logo a aproximadamente 300px de largura e 60px de altura
                    echo '<img src="' . esc_url( $logo[0] ) . '" alt="' . get_bloginfo( 'name' ) . '" class="object-contain" style="max-width: 300px; max-height: 60px;">';
                } else {
                    echo '<h1 class="text-3xl font-bold text-gray-800">' . get_bloginfo( 'name' ) . '</h1>';
                }
                ?>
                <h1 class="text-3xl font-bold text-gray-800 ml-2">Controle de Atendimento</h1>
            </div>
            <div id="status-conexao" class="text-xs font-bold text-green-600 bg-green-50 px-3 py-1 rounded-full border border-green-200">
                ● SISTEMA ONLINE
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <!-- Coluna 1: Configuração e Senha Manual -->
            <div class="space-y-8">
                <!-- 1. Configuração do Dia (Protegida) -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 relative overflow-hidden">
                    <div id="lock-overlay" class="absolute inset-0 bg-white/90 z-10 flex flex-col items-center justify-center p-6 text-center">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-gray-400 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                        </svg>
                        <h3 class="font-bold text-gray-800 mb-2">Configuração Bloqueada</h3>
                        <p class="text-xs text-gray-500 mb-4">Insira a senha de administrador para editar os contadores.</p>
                        <input type="password" id="input-lock-password" placeholder="Senha" class="border rounded-lg p-2 w-full mb-2 text-center">
                        <button id="btn-unlock" class="bg-gray-800 text-white px-4 py-2 rounded-lg text-sm font-bold w-full">Desbloquear</button>
                    </div>

                    <h2 class="text-xl font-bold text-blue-900 mb-4 border-b pb-2">1. Configuração do Dia</h2>
                    <div class="space-y-4">
                        <div class="bg-blue-50 p-3 rounded-lg border border-blue-100 flex items-center justify-between">
                            <span class="text-sm font-bold text-blue-800 uppercase">Seu Guichê:</span>
                            <span id="meu-guiche-display" class="bg-blue-600 text-white px-3 py-1 rounded-md font-black">--</span>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Normal:</label>
                                <input type="number" id="inicio-normal" min="1" class="w-full border border-gray-300 rounded-lg p-3 bg-gray-50">
                            </div>
                            <div>
                                <label class="block text-sm font-bold text-gray-700 mb-1">Preferencial:</label>
                                <input type="number" id="inicio-pref" min="1" class="w-full border border-gray-300 rounded-lg p-3 bg-gray-50">
                            </div>
                        </div>
                        <button id="btn-salvar-config" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-lg transition">Salvar Alterações</button>
                        <button id="btn-relock" class="w-full text-xs text-gray-400 hover:text-gray-600 mt-2">Bloquear novamente</button>
                    </div>
                </div>

                <!-- 3. Senha Manual -->
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100">
                    <h2 class="text-xl font-bold text-purple-900 mb-4 border-b pb-2">3. Chamada Manual</h2>
                    <p class="text-xs text-gray-500 mb-4">Chame uma senha específica (ex: senha que já passou).</p>
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" id="manual-numero" placeholder="Nº" class="border border-gray-300 rounded-lg p-3 bg-gray-50">
                            <select id="manual-tipo" class="border border-gray-300 rounded-lg p-3 bg-gray-50 text-sm font-bold">
                                <option value="NORMAL">NORMAL</option>
                                <option value="PREFERENCIAL">PREF.</option>
                            </select>
                        </div>
                        <button id="btn-chamar-manual" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-bold py-3 rounded-lg transition">Chamar Esta Senha</button>
                    </div>
                </div>
            </div>

            <!-- Coluna 2: Ações de Chamada -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 h-full">
                    <h2 class="text-xl font-bold text-blue-900 mb-4 border-b pb-2">2. Ações de Chamada</h2>
                    <div class="space-y-6 mt-6">
                        <button id="btn-chamar-normal" class="w-full group flex flex-col items-center bg-blue-50 hover:bg-blue-100 text-blue-900 font-bold py-8 px-6 rounded-2xl border-2 border-blue-200 transition-all transform hover:scale-[1.02]">
                            <span class="text-sm uppercase tracking-widest mb-2 opacity-70">Próxima Normal</span>
                            <span id="display-normal" class="text-6xl font-black font-mono bg-blue-900 text-white px-6 py-2 rounded-xl shadow-lg">001</span>
                            <span class="mt-4 text-xs font-normal">Clique para chamar</span>
                        </button>

                        <button id="btn-chamar-pref" class="w-full group flex flex-col items-center bg-red-50 hover:bg-red-100 text-red-900 font-bold py-8 px-6 rounded-2xl border-2 border-red-200 transition-all transform hover:scale-[1.02]">
                            <span class="text-sm uppercase tracking-widest mb-2 opacity-70">Próxima Preferencial</span>
                            <span id="display-pref" class="text-6xl font-black font-mono bg-red-600 text-white px-6 py-2 rounded-xl shadow-lg">001</span>
                            <span class="mt-4 text-xs font-normal">Clique para chamar</span>
                        </button>

                        <div class="pt-6 border-t border-gray-100">
                            <button id="btn-chamar-novamente" class="w-full bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-4 rounded-xl transition flex justify-center items-center gap-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                                </svg>
                                Repetir Chamada
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Coluna 3: Histórico -->
            <div class="lg:col-span-1">
                <div class="bg-white p-6 rounded-xl shadow-md border border-gray-100 h-full">
                    <h2 class="text-xl font-bold text-gray-800 mb-4 border-b pb-2">Últimas Senhas</h2>
                    <div id="clerk-history-list" class="space-y-3 max-h-[600px] overflow-y-auto pr-2">
                        <!-- Itens do histórico -->
                        <div class="text-center py-10 text-gray-400 italic">Nenhuma senha chamada hoje</div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="<?php echo plugin_dir_url( dirname( __FILE__ ) ) . 'assets/js/guiche.js'; ?>"></script>
