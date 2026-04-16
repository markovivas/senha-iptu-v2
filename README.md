# Sistema de Senhas IPTU V2 - Plugin WordPress

Este plugin transforma o seu site WordPress em um sistema de chamadas de senhas completo, com controle de guichês e um painel para Televisão.

## 🚀 Funcionalidades

- **Logo Dinâmica**: O painel da TV e o controle de guichê utilizam automaticamente a logo configurada no seu tema WordPress.
- **Relógio em Tempo Real**: Exibição da hora local no painel da TV.
- **Histórico de Chamadas**: Mantém o registro das últimas 4 senhas chamadas no rodapé do painel.
- **Sincronização Remota**: Utiliza a API REST do WordPress para sincronizar as chamadas entre diferentes computadores, redes ou locais. Não fica mais limitado apenas ao mesmo computador.
- **Redundância Local**: Mantém o uso de `localStorage` para garantir que, se dois navegadores estiverem abertos no mesmo computador, a atualização seja instantânea.
- **Voz e Som**: Aviso sonoro e chamada de voz automática (Sintese de Voz do Navegador) em Português-BR.
- **Modo Tela Cheia**: Botão dedicado no painel da TV para ocultar barras do navegador e focar apenas na chamada.
- **Auto-Hide Cursor**: O cursor do mouse e o botão de tela cheia desaparecem após 3 segundos de inatividade para uma visualização limpa.

## 🛠️ Instalação

1. Compacte a pasta `senha-iptu-v2` em um arquivo `.zip`.
2. No seu painel WordPress, vá em **Plugins > Adicionar Novo > Fazer Upload do Plugin**.
3. Selecione o arquivo `.zip` e clique em **Instalar Agora**.
4. Ative o plugin.

## 📖 Como Usar (Shortcodes)

Crie páginas no seu WordPress e insira os seguintes shortcodes:

### 1. Painel da TV (Telão)
Crie uma página (ex: `/tv`) e adicione o shortcode:
`[senha_iptu_tv]`

### 2. Controle do Atendente (Guichê)
Crie uma página (ex: `/atendimento`) e adicione o shortcode:
`[senha_iptu_guiche]`

*Dica: Recomenda-se proteger a página de atendimento com senha ou restringir o acesso apenas a usuários logados.*

## ⚙️ Configurações de Guichê

No painel de atendimento, você pode:
- Selecionar o número do seu guichê (1 a 8).
- Definir o número inicial das senhas do dia (Normal e Preferencial).
- Chamar a próxima senha ou repetir a última chamada.

## 🎨 Personalização

O plugin utiliza **Tailwind CSS** para estilização. Para alterar cores ou layouts, você pode editar os arquivos dentro da pasta `templates/`.
A logo do sistema é a mesma definida em **Aparência > Personalizar > Identidade do Site > Logotipo**.

---
Desenvolvido para agilizar o atendimento de IPTU e serviços municipais.
