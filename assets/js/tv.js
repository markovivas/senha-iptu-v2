(function() {
    // Relógio
    function atualizarRelogio() {
        const agora = new Date();
        const relogio = document.getElementById('relogio');
        const dataAtual = document.getElementById('data-atual');

        if (relogio) {
            relogio.textContent = agora.toLocaleTimeString('pt-BR', {
                hour: '2-digit',
                minute: '2-digit',
                second: '2-digit'
            });
        }

        if (dataAtual) {
            dataAtual.textContent = agora.toLocaleDateString('pt-BR', {
                day: '2-digit',
                month: '2-digit'
            });
        }
    }
    setInterval(atualizarRelogio, 1000);
    atualizarRelogio();

    // Escutar atualizações do localStorage (para computadores na mesma aba/janela)
    window.addEventListener('storage', (e) => {
        if (e.key === 'chamadaAtual' && e.newValue) {
            const dados = JSON.parse(e.newValue);
            if (dados.timestamp > ultimaChamadaTimestamp) {
                ultimaChamadaTimestamp = dados.timestamp;
                atualizarPainel(dados);
                tocarAvisoSonoro(dados);
            }
        }
    });

    // Polling para sincronização remota (diferentes redes/computadores)
    let ultimaChamadaTimestamp = 0;
    
    function sincronizarComServidor() {
        if (typeof senha_iptu_api === 'undefined') return;

        fetch(senha_iptu_api.root + 'senha-iptu/v1/latest')
            .then(res => res.json())
            .then(data => {
                if (data.chamadaAtual && data.chamadaAtual.timestamp > ultimaChamadaTimestamp) {
                    ultimaChamadaTimestamp = data.chamadaAtual.timestamp;
                    
                    // Atualiza histórico no localStorage local também
                    if (data.historico) {
                        localStorage.setItem('historicoSenhas', JSON.stringify(data.historico));
                    }
                    localStorage.setItem('chamadaAtual', JSON.stringify(data.chamadaAtual));

                    atualizarPainel(data.chamadaAtual);
                    tocarAvisoSonoro(data.chamadaAtual);
                }
            })
            .catch(err => console.error('Erro ao sincronizar com servidor:', err));
    }

    // Inicia o polling a cada 3 segundos
    setInterval(sincronizarComServidor, 3000);
    sincronizarComServidor(); // Chamada inicial

    function atualizarPainel(dados) {
        const card = document.getElementById('card-senha');
        const numEl = document.getElementById('numero-senha');
        const tipoEl = document.getElementById('tipo-senha');
        const guicheEl = document.getElementById('guiche-chamada');

        if (numEl) numEl.textContent = dados.numero.toString().padStart(3, '0');
        if (tipoEl) tipoEl.textContent = dados.tipo;
        if (guicheEl) guicheEl.textContent = `Guichê ${dados.guiche}`;

        // Efeito visual de destaque dependendo do tipo
        if(dados.tipo === 'PREFERENCIAL') {
            if (tipoEl) tipoEl.className = "text-5xl font-extrabold text-red-600 uppercase tracking-wide";
            if (numEl) numEl.className = "text-[14rem] leading-none font-black text-red-600 mb-10 font-mono drop-shadow-md";
        } else {
            if (tipoEl) tipoEl.className = "text-5xl font-extrabold text-blue-700 uppercase tracking-wide";
            if (numEl) numEl.className = "text-[14rem] leading-none font-black text-blue-900 mb-10 font-mono drop-shadow-md";
        }

        // Animação de piscar
        if (card) {
            card.classList.add('piscar');
            setTimeout(() => card.classList.remove('piscar'), 4000);
        }

        atualizarHistorico();
    }

    function atualizarHistorico() {
        const historico = JSON.parse(localStorage.getItem('historicoSenhas') || '[]');
        const container = document.getElementById('historico-senhas');
        if (!container) return;
        
        container.innerHTML = '';
        
        // Pega as 4 últimas (ignorando a atual)
        historico.slice(1, 5).forEach(chamada => {
            const corTexto = chamada.tipo === 'PREFERENCIAL' ? 'text-red-600' : 'text-blue-900';
            const borda = chamada.tipo === 'PREFERENCIAL' ? 'border-red-500' : 'border-blue-500';
            container.innerHTML += `
                <div class="bg-white px-8 py-4 rounded-lg shadow-md text-center border-l-4 ${borda}">
                    <p class="text-sm text-gray-500 font-bold">${chamada.tipo}</p>
                    <p class="${corTexto} text-4xl font-black font-mono">${chamada.numero.toString().padStart(3, '0')}</p>
                    <p class="text-sm text-gray-600 mt-1 font-bold">Guichê ${chamada.guiche}</p>
                </div>
            `;
        });
    }

    /**
     * Toca o aviso sonoro da chamada.
     * Caso a senha seja do tipo NORMAL, a palavra "NORMAL" é omitida na fala.
     * @param {Object} dados Objeto contendo os dados da chamada (tipo, numero, guiche)
     */
    function tocarAvisoSonoro(dados) {
        // Prepara o texto da fala. Omite 'NORMAL' se for o caso.
        const tipoFala = (dados.tipo && dados.tipo.toUpperCase() === 'NORMAL') ? '' : ` ${dados.tipo}`;
        
        // Usa a síntese de voz do navegador
        const synth = window.speechSynthesis;
        const mensagem = new SpeechSynthesisUtterance(`Senha${tipoFala}, número ${dados.numero}, dirija-se ao Guichê ${dados.guiche}`);
        mensagem.lang = 'pt-BR';
        mensagem.rate = 0.9; // Velocidade da fala
        synth.speak(mensagem);
    }

    // Fullscreen Logic
    const btnFullscreen = document.getElementById('btn-fullscreen-tv');
    const container = document.getElementById('senha-tv-container');

    if (btnFullscreen && container) {
        btnFullscreen.addEventListener('click', function() {
            if (!document.fullscreenElement) {
                container.requestFullscreen().catch(err => {
                    console.error(`Erro ao ativar tela cheia: ${err.message}`);
                });
            } else {
                document.exitFullscreen();
            }
        });

        // Hide cursor and button after 3s of inactivity
        let mouseTimer;
        container.addEventListener('mousemove', function() {
            container.style.cursor = 'default';
            btnFullscreen.style.opacity = '1';
            clearTimeout(mouseTimer);
            mouseTimer = setTimeout(() => {
                if (document.fullscreenElement) {
                    container.style.cursor = 'none';
                    btnFullscreen.style.opacity = '0';
                }
            }, 3000);
        });
    }

    // Carrega estado inicial se houver
    const chamadaAtual = localStorage.getItem('chamadaAtual');
    if(chamadaAtual) {
        const dados = JSON.parse(chamadaAtual);
        ultimaChamadaTimestamp = dados.timestamp || 0;
        atualizarPainel(dados);
    } else {
        atualizarHistorico();
    }
})();
