(function() {
    let proximaNormal = 1;
    let proximaPreferencial = 1;
    let historicoLocal = [];
    let isConfigUnlocked = false;

    // Elementos UI
    const displayNormal = document.getElementById('display-normal');
    const displayPref = document.getElementById('display-pref');
    const inputInicioNormal = document.getElementById('inicio-normal');
    const inputInicioPref = document.getElementById('inicio-pref');
    const btnSalvar = document.getElementById('btn-salvar-config');
    const btnChamarNormal = document.getElementById('btn-chamar-normal');
    const btnChamarPref = document.getElementById('btn-chamar-pref');
    const btnChamarNovamente = document.getElementById('btn-chamar-novamente');
    const btnChamarManual = document.getElementById('btn-chamar-manual');
    const meuGuicheDisplay = document.getElementById('meu-guiche-display');
    const msgSucesso = document.getElementById('msg-sucesso');

    // Inicializa Guichê vindo do WordPress
    const meuGuiche = (typeof senha_iptu_api !== 'undefined') ? senha_iptu_api.user_booth : '1';
    if (meuGuicheDisplay) meuGuicheDisplay.textContent = `Guichê ${meuGuiche}`;

    // Elementos Bloqueio
    const lockOverlay = document.getElementById('lock-overlay');
    const inputLockPassword = document.getElementById('input-lock-password');
    const btnUnlock = document.getElementById('btn-unlock');
    const btnRelock = document.getElementById('btn-relock');

    // Elementos Manual
    const manualNumero = document.getElementById('manual-numero');
    const manualTipo = document.getElementById('manual-tipo');

    // Elemento Histórico
    const clerkHistoryList = document.getElementById('clerk-history-list');

    function atualizarDisplays() {
        if (displayNormal) displayNormal.textContent = proximaNormal.toString().padStart(3, '0');
        if (displayPref) displayPref.textContent = proximaPreferencial.toString().padStart(3, '0');
        if (inputInicioNormal && isConfigUnlocked) inputInicioNormal.value = proximaNormal;
        if (inputInicioPref && isConfigUnlocked) inputInicioPref.value = proximaPreferencial;
    }

    function sincronizarContadores() {
        if (typeof senha_iptu_api === 'undefined') return;

        fetch(senha_iptu_api.root + 'senha-iptu/v1/latest')
            .then(res => res.json())
            .then(data => {
                proximaNormal = data.proximaNormal || 1;
                proximaPreferencial = data.proximaPreferencial || 1;
                historicoLocal = data.historico || [];
                atualizarDisplays();
                atualizarHistoricoUI();
            })
            .catch(err => console.error('Erro ao sincronizar contadores:', err));
    }

    function atualizarHistoricoUI() {
        if (!clerkHistoryList) return;
        if (historicoLocal.length === 0) {
            clerkHistoryList.innerHTML = '<div class="text-center py-10 text-gray-400 italic">Nenhuma senha chamada hoje</div>';
            return;
        }

        clerkHistoryList.innerHTML = historicoLocal.map(item => `
            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg border border-gray-100">
                <div class="flex items-center gap-3">
                    <span class="w-2 h-2 rounded-full ${item.tipo === 'PREFERENCIAL' ? 'bg-red-500' : 'bg-blue-500'}"></span>
                    <span class="font-mono font-bold text-lg ${item.tipo === 'PREFERENCIAL' ? 'text-red-600' : 'text-blue-900'}">${item.senha}</span>
                </div>
                <div class="text-right">
                    <div class="text-[10px] font-bold text-gray-400 uppercase">Guichê ${item.guiche}</div>
                    <div class="text-[9px] text-gray-300">${new Date(item.timestamp).toLocaleTimeString('pt-BR')}</div>
                </div>
            </div>
        `).join('');
    }

    function salvarConfiguracao() {
        const pNormal = parseInt(inputInicioNormal.value);
        const pPref = parseInt(inputInicioPref.value);
        
        fetch(senha_iptu_api.root + 'senha-iptu/v1/update-counters', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': senha_iptu_api.nonce },
            body: JSON.stringify({ proximaNormal: pNormal, proximaPreferencial: pPref })
        })
        .then(() => {
            sincronizarContadores();
            if (msgSucesso) {
                msgSucesso.classList.remove('hidden');
                setTimeout(() => msgSucesso.classList.add('hidden'), 3000);
            }
            bloquearConfig();
        });
    }

    function emitirChamada(tipo, numero, isManual = false) {
        const guiche = meuGuiche;
        const senhaFormatada = (tipo === 'PREFERENCIAL' ? 'P' : 'N') + numero.toString().padStart(3, '0');
        
        const chamada = {
            tipo: tipo,
            numero: numero,
            senha: senhaFormatada,
            guiche: guiche,
            is_manual: isManual,
            timestamp: new Date().getTime()
        };

        // Envia para o servidor
        fetch(senha_iptu_api.root + 'senha-iptu/v1/call', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': senha_iptu_api.nonce },
            body: JSON.stringify(chamada)
        })
        .then(() => {
            sincronizarContadores();
            localStorage.setItem('chamadaAtual', JSON.stringify(chamada));
        })
        .catch(err => console.error('Erro ao emitir chamada:', err));
    }

    function chamarProxima(tipo) {
        const numero = (tipo === 'NORMAL') ? proximaNormal : proximaPreferencial;
        emitirChamada(tipo, numero);
    }

    function chamarManual() {
        const num = parseInt(manualNumero.value);
        const tipo = manualTipo.value;
        if (!num) return alert('Informe o número da senha');
        emitirChamada(tipo, num, true);
        manualNumero.value = '';
    }

    function chamarNovamente() {
        const ultimaChamadaStr = localStorage.getItem('chamadaAtual');
        if(ultimaChamadaStr) {
            const ultimaChamada = JSON.parse(ultimaChamadaStr);
            ultimaChamada.timestamp = new Date().getTime();
            localStorage.setItem('chamadaAtual', JSON.stringify(ultimaChamada));
            
            // Re-envia ao servidor para a TV remota ouvir
            fetch(senha_iptu_api.root + 'senha-iptu/v1/call', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': senha_iptu_api.nonce },
                body: JSON.stringify(ultimaChamada)
            });
        }
    }

    // Lógica de Bloqueio
    function desbloquearConfig() {
        if (inputLockPassword.value === senha_iptu_api.edit_password) {
            isConfigUnlocked = true;
            lockOverlay.style.display = 'none';
            inputInicioNormal.value = proximaNormal;
            inputInicioPref.value = proximaPreferencial;
            inputLockPassword.value = '';
        } else {
            alert('Senha incorreta!');
        }
    }

    function bloquearConfig() {
        isConfigUnlocked = false;
        lockOverlay.style.display = 'flex';
    }

    // Listeners
    if (btnSalvar) btnSalvar.addEventListener('click', salvarConfiguracao);
    if (btnChamarNormal) btnChamarNormal.addEventListener('click', () => chamarProxima('NORMAL'));
    if (btnChamarPref) btnChamarPref.addEventListener('click', () => chamarProxima('PREFERENCIAL'));
    if (btnChamarNovamente) btnChamarNovamente.addEventListener('click', chamarNovamente);
    if (btnChamarManual) btnChamarManual.addEventListener('click', chamarManual);
    if (btnUnlock) btnUnlock.addEventListener('click', desbloquearConfig);
    if (btnRelock) btnRelock.addEventListener('click', bloquearConfig);

    // Enter para desbloquear
    inputLockPassword.addEventListener('keypress', (e) => {
        if (e.key === 'Enter') desbloquearConfig();
    });

    // Polling de contadores (5 segundos)
    setInterval(sincronizarContadores, 5000);
    sincronizarContadores();
})();
