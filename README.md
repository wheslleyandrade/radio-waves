# Radio Waves - Player de Rádio Web Profissional

Sistema completo de player de rádio web com integração Spotify, cache de metadados e interface dinâmica.

## 🎵 Características

- **Player de Áudio Profissional**
  - Play/Pause com transições suaves
  - Reconexão automática em caso de falha
  - Indicadores de status em tempo real
  - Tratamento robusto de erros

- **Integração Spotify**
  - Busca automática de metadados
  - Capas de álbum em alta resolução
  - Informações completas das músicas
  - Links diretos para o Spotify

- **Cache Inteligente**
  - Banco de dados SQLite para metadados
  - Cache de tokens do Spotify
  - Histórico de reprodução
  - Estatísticas de plays

- **Efeitos Visuais Dinâmicos**
  - Extração de cor dominante das capas
  - Gradientes harmônicos automáticos
  - Transições suaves entre músicas
  - Interface responsiva

- **Recent Tracks**
  - Últimas 6 músicas tocadas
  - Atualização automática
  - Links para Spotify
  - Informações de tempo relativo

## 📋 Requisitos

- PHP 7.4 ou superior
- Extensões PHP:
  - PDO SQLite
  - cURL
  - mbstring
- Apache com mod_rewrite
- Credenciais da API do Spotify

## 🚀 Instalação

### 1. Clonar/Copiar Arquivos

Copie todos os arquivos para o diretório do seu servidor web.

### 2. Configurar Permissões

```bash
chmod 755 database/
chmod 755 cache/
chmod 644 .env
```

### 3. Configurar Variáveis de Ambiente

Copie o arquivo `.env.example` para `.env` e configure:

```bash
cp .env.example .env
```

Edite o arquivo `.env` com suas configurações:

```env
# Informações da Rádio
RADIO_NAME="Sua Rádio"
RADIO_SLOGAN="Seu slogan"

# Streaming
STREAM_URL="http://seu-stream-url.com/live"

# Spotify API (obtenha em https://developer.spotify.com)
SPOTIFY_CLIENT_ID="seu_client_id"
SPOTIFY_CLIENT_SECRET="seu_client_secret"

# Contato
CONTACT_EMAIL="contato@suaradio.com"
CONTACT_PHONE="+5511999999999"
CONTACT_WHATSAPP="+5511999999999"
```

### 4. Obter Credenciais do Spotify

1. Acesse [Spotify for Developers](https://developer.spotify.com/dashboard)
2. Faça login com sua conta Spotify
3. Clique em "Create an App"
4. Preencha as informações do app
5. Copie o **Client ID** e **Client Secret**
6. Cole no arquivo `.env`

### 5. Verificar Instalação

Acesse seu site e verifique:
- ✅ A página inicial carrega corretamente
- ✅ O player aparece no hero
- ✅ As músicas recentes são exibidas
- ✅ O banco de dados é criado automaticamente

## 📁 Estrutura de Arquivos

```
radio-waves/
├── .env                      # Configurações (não versionar)
├── .env.example             # Template de configurações
├── .htaccess                # Configuração Apache
├── .gitignore               # Arquivos ignorados pelo Git
├── config.php               # Carregador de configurações
├── database.php             # Classe de banco de dados
├── spotify.php              # Integração Spotify API
├── api.php                  # API original do stream
├── player-api.php           # API do player com Spotify
├── index.php                # Página inicial
├── sobre-nos.php            # Página sobre
├── programacao.php          # Página de programação
├── contato.php              # Página de contato
├── database/
│   └── radio.db             # Banco SQLite (criado automaticamente)
├── cache/
│   └── spotify_token.json   # Cache de token (criado automaticamente)
├── assets/
│   ├── css/
│   │   └── styles.css       # Estilos principais
│   └── js/
│       ├── main.js          # Script principal
│       ├── player.js        # Lógica do player
│       ├── recent-tracks.js # Músicas recentes
│       └── color-thief.min.js # Extração de cores
└── components/
    ├── header.php           # Cabeçalho
    ├── footer.php           # Rodapé
    ├── hero.php             # Hero com player
    ├── recent-tracks.php    # Componente de tracks
    ├── banner.php           # Banner de publicidade
    ├── about-content.php    # Conteúdo sobre
    ├── contact-content.php  # Conteúdo contato
    └── schedule-content.php # Conteúdo programação
```

## 🔧 Configuração Avançada

### Cache

Ajuste os tempos de cache no `.env`:

```env
# Cache em segundos
CACHE_METADATA_TTL=86400    # 24 horas
CACHE_SPOTIFY_TTL=604800    # 7 dias
```

### Estilo

Personalize as cores do gradiente:

```env
# RGB values
HERO_GRADIENT_PRIMARY="30, 58, 138"
HERO_GRADIENT_SECONDARY="30, 64, 175"
```

### Banco de Dados

O banco SQLite é criado automaticamente em `database/radio.db`.

**Tabelas:**
- `tracks` - Metadados das músicas
- `play_history` - Histórico de reprodução

**Limpeza automática:**
Músicas não tocadas há mais de 30 dias com menos de 5 plays são removidas automaticamente.

## 🎨 Personalização

### Cores Dinâmicas

O sistema extrai automaticamente a cor dominante da capa do álbum e atualiza o gradiente do hero. Para desabilitar:

```javascript
// Em assets/js/player.js, comente a linha:
// this.updateDominantColor(data.data.cover_url);
```

### Intervalo de Atualização

Ajuste a frequência de atualização dos metadados:

```javascript
// Em assets/js/player.js, linha ~270
// Padrão: 10000ms (10 segundos)
this.updateInterval = setInterval(() => {
    this.updateMetadata();
}, 10000);
```

## 📡 API Endpoints

### Player API (`player-api.php`)

#### Now Playing
```
GET /player-api.php?endpoint=now-playing
```

Retorna informações da música tocando agora com dados do Spotify.

**Resposta:**
```json
{
  "success": true,
  "data": {
    "artist": "Nome do Artista",
    "title": "Título da Música",
    "album": "Nome do Álbum",
    "cover_url": "https://...",
    "duration": 243,
    "duration_formatted": "4:03",
    "year": 2024,
    "genre": "Pop",
    "spotify_url": "https://open.spotify.com/...",
    "spotify_id": "...",
    "dominant_color": "rgb(30, 58, 138)",
    "stream_online": true,
    "timestamp": 1699545600
  }
}
```

#### Recent Tracks
```
GET /player-api.php?endpoint=recent-tracks&limit=6
```

Retorna as últimas músicas tocadas.

#### Track Details
```
GET /player-api.php?endpoint=track-details&id={spotify_id}
```

Retorna detalhes de uma música específica.

#### Stats
```
GET /player-api.php?endpoint=stats
```

Retorna estatísticas gerais do banco de dados.

### Stream API (`api.php`)

API original para informações do stream (mantida para compatibilidade).

## 🐛 Troubleshooting

### Player não carrega

1. Verifique se o arquivo `.env` existe e está configurado
2. Verifique permissões das pastas `database/` e `cache/`
3. Verifique logs do PHP em `error_log`

### Metadados não aparecem

1. Verifique credenciais do Spotify no `.env`
2. Teste a autenticação: acesse `player-api.php?endpoint=now-playing`
3. Verifique se o stream está retornando metadados ICY

### Banco de dados não é criado

1. Verifique permissões da pasta `database/`
2. Verifique se a extensão PDO SQLite está habilitada no PHP
3. Execute: `php -m | grep pdo_sqlite`

### Erros de encoding (caracteres estranhos)

1. Verifique se o arquivo `.htaccess` está ativo
2. Verifique configuração do Apache: `AddDefaultCharset UTF-8`
3. Verifique se todos os arquivos estão salvos em UTF-8

## 🔒 Segurança

- ✅ Arquivo `.env` protegido pelo `.htaccess`
- ✅ Prepared statements no banco de dados
- ✅ Validação de inputs
- ✅ Headers de segurança configurados
- ✅ Rate limiting na API
- ✅ Sanitização de outputs

**Importante:** Nunca versione o arquivo `.env` com credenciais reais!

## 📊 Performance

- Cache agressivo de metadados
- Índices otimizados no banco de dados
- Compressão de assets habilitada
- Lazy loading de imagens
- Minificação de requisições

## 🆘 Suporte

Para problemas ou dúvidas:

1. Verifique a seção de Troubleshooting
2. Consulte os logs em `error_log`
3. Verifique a documentação da API do Spotify
4. Revise as configurações no `.env`

## 📝 Licença

Este projeto foi desenvolvido para uso em rádios web. Personalize conforme necessário.

## 🎯 Roadmap

Funcionalidades planejadas:
- [ ] Sistema de favoritos persistente
- [ ] Playlist de histórico
- [ ] Estatísticas de ouvintes
- [ ] Integração com redes sociais
- [ ] PWA (Progressive Web App)
- [ ] Notificações push
- [ ] Sistema de pedidos musicais

## 👨‍💻 Desenvolvimento

### Estrutura do Código

**PHP:**
- PSR-12 coding standards
- Comentários em português
- Type hints quando possível

**JavaScript:**
- ES6+ features
- Classes para organização
- Comentários JSDoc

**CSS:**
- Tailwind CSS utility-first
- Custom properties para temas
- Mobile-first approach

### Contribuindo

1. Mantenha o padrão de código existente
2. Teste todas as funcionalidades
3. Documente mudanças significativas
4. Não commite arquivos de configuração

---

**Desenvolvido com ❤️ para rádios web profissionais**
