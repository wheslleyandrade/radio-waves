# Checklist de Testes - Radio Waves

Este documento contém todos os testes que devem ser realizados antes de colocar o sistema em produção.

## ✅ Testes Funcionais

### 1. Player de Áudio

#### 1.1 Reprodução Básica
- [ ] Botão Play inicia a reprodução do stream
- [ ] Botão Pause pausa a reprodução
- [ ] Indicador "Ao Vivo" aparece quando tocando
- [ ] Áudio é reproduzido sem interrupções
- [ ] Volume do sistema afeta o player

#### 1.2 Estados do Player
- [ ] Estado "loading" aparece ao carregar
- [ ] Estado "playing" aparece quando tocando
- [ ] Estado "paused" aparece quando pausado
- [ ] Estado "error" aparece em caso de erro
- [ ] Transições entre estados são suaves

#### 1.3 Reconexão Automática
- [ ] Player reconecta automaticamente após perda de conexão
- [ ] Retry com backoff exponencial funciona (2s, 4s, 8s)
- [ ] Máximo de 3 tentativas é respeitado
- [ ] Mensagem de erro aparece após max retries
- [ ] Contador de retry é resetado após sucesso

### 2. Metadados e Spotify

#### 2.1 Exibição de Metadados
- [ ] Nome do artista aparece corretamente
- [ ] Título da música aparece corretamente
- [ ] Capa do álbum carrega e exibe
- [ ] Ano da música é exibido
- [ ] Duração é exibida no formato correto (mm:ss)
- [ ] Gênero musical é exibido

#### 2.2 Integração Spotify
- [ ] API do Spotify autentica corretamente
- [ ] Busca de músicas retorna resultados
- [ ] Capas em alta resolução são carregadas
- [ ] Links para Spotify funcionam
- [ ] Token é cacheado corretamente
- [ ] Token expira e renova automaticamente

#### 2.3 Atualização de Metadados
- [ ] Metadados atualizam a cada 10 segundos
- [ ] Atualização não interrompe reprodução
- [ ] Transição entre músicas é suave
- [ ] Título da página atualiza com música atual

### 3. Cores Dinâmicas

#### 3.1 Extração de Cores
- [ ] ColorThief extrai cor dominante da capa
- [ ] Cor dominante atualiza o gradiente do hero
- [ ] Cor complementar é calculada corretamente
- [ ] Transição de cores é suave (sem flicker)
- [ ] Cores funcionam com diferentes tipos de capas

#### 3.2 Fallback
- [ ] Cores padrão são usadas quando não há capa
- [ ] Erro na extração não quebra o player
- [ ] CORS não bloqueia carregamento de imagens

### 4. Recent Tracks

#### 4.1 Exibição
- [ ] Últimas 6 músicas são exibidas
- [ ] Capas das músicas carregam corretamente
- [ ] Informações (artista, título, duração) aparecem
- [ ] Tempo relativo é exibido ("há X minutos")
- [ ] Grid é responsivo em diferentes telas

#### 4.2 Atualização
- [ ] Lista atualiza a cada 30 segundos
- [ ] Novas músicas aparecem no topo
- [ ] Atualização não causa flicker
- [ ] Scroll position é mantido após atualização

#### 4.3 Links Spotify
- [ ] Botão play overlay aparece ao hover
- [ ] Link abre Spotify em nova aba
- [ ] Link funciona em mobile (toque)

### 5. Funcionalidades Sociais

#### 5.1 Curtir Música
- [ ] Botão de curtir funciona
- [ ] Música é salva no localStorage
- [ ] Ícone muda quando curtida
- [ ] Notificação aparece ao curtir
- [ ] Não permite curtir duplicado

#### 5.2 Compartilhar
- [ ] Botão compartilhar funciona
- [ ] Web Share API funciona (mobile)
- [ ] Fallback copia link (desktop)
- [ ] Notificação confirma compartilhamento
- [ ] Link compartilhado é válido

### 6. Banco de Dados

#### 6.1 Criação e Estrutura
- [ ] Banco SQLite é criado automaticamente
- [ ] Tabela `tracks` existe com colunas corretas
- [ ] Tabela `play_history` existe com colunas corretas
- [ ] Índices são criados corretamente
- [ ] PRAGMA UTF-8 está configurado

#### 6.2 Operações CRUD
- [ ] Músicas são salvas corretamente
- [ ] Busca por artista/título funciona
- [ ] Play count é incrementado
- [ ] Histórico é registrado
- [ ] Limpeza automática funciona (30 dias)

#### 6.3 Performance
- [ ] Queries são rápidas (< 100ms)
- [ ] Índices melhoram performance
- [ ] Cache reduz queries repetidas

### 7. API Endpoints

#### 7.1 Now Playing
```bash
curl "http://localhost/player-api.php?endpoint=now-playing"
```
- [ ] Retorna JSON válido
- [ ] Estrutura de dados está correta
- [ ] UTF-8 encoding funciona
- [ ] Campos obrigatórios presentes
- [ ] Tempo de resposta < 2s

#### 7.2 Recent Tracks
```bash
curl "http://localhost/player-api.php?endpoint=recent-tracks&limit=6"
```
- [ ] Retorna array de tracks
- [ ] Limite é respeitado
- [ ] Ordenação por data está correta
- [ ] Tempo relativo está correto

#### 7.3 Track Details
```bash
curl "http://localhost/player-api.php?endpoint=track-details&id=SPOTIFY_ID"
```
- [ ] Retorna detalhes completos
- [ ] ID inválido retorna 404
- [ ] Busca no Spotify se não existir

#### 7.4 Stats
```bash
curl "http://localhost/player-api.php?endpoint=stats"
```
- [ ] Retorna estatísticas corretas
- [ ] Contadores estão precisos

### 8. Encoding UTF-8

#### 8.1 Backend (PHP)
- [ ] Todos os arquivos PHP têm `mb_internal_encoding('UTF-8')`
- [ ] Headers Content-Type incluem charset=utf-8
- [ ] JSON usa JSON_UNESCAPED_UNICODE
- [ ] Banco de dados usa UTF-8

#### 8.2 Frontend (HTML)
- [ ] Meta charset="UTF-8" em todas as páginas
- [ ] Caracteres especiais aparecem corretamente
- [ ] Acentos portugueses funcionam
- [ ] Emojis são exibidos corretamente

#### 8.3 Stream Metadata
- [ ] Metadados ICY são convertidos para UTF-8
- [ ] Caracteres especiais do stream aparecem
- [ ] Conversão ISO-8859-1 funciona

### 9. Responsividade

#### 9.1 Mobile (< 768px)
- [ ] Layout adapta para mobile
- [ ] Player é usável em tela pequena
- [ ] Botões têm tamanho adequado (44px+)
- [ ] Texto é legível
- [ ] Imagens não quebram layout

#### 9.2 Tablet (768px - 1024px)
- [ ] Layout intermediário funciona
- [ ] Grid de tracks adapta
- [ ] Navegação funciona

#### 9.3 Desktop (> 1024px)
- [ ] Layout completo é exibido
- [ ] Hover states funcionam
- [ ] Transições são suaves

### 10. Compatibilidade de Navegadores

#### 10.1 Chrome/Edge
- [ ] Player funciona
- [ ] Áudio reproduz
- [ ] Todas as features funcionam

#### 10.2 Firefox
- [ ] Player funciona
- [ ] Áudio reproduz
- [ ] Todas as features funcionam

#### 10.3 Safari
- [ ] Player funciona
- [ ] Áudio reproduz (requer interação do usuário)
- [ ] Todas as features funcionam

#### 10.4 Mobile Browsers
- [ ] Chrome Mobile funciona
- [ ] Safari iOS funciona
- [ ] Samsung Internet funciona

### 11. Performance

#### 11.1 Carregamento
- [ ] Página carrega em < 3s
- [ ] Assets são cacheados
- [ ] Imagens são otimizadas
- [ ] Scripts não bloqueiam renderização

#### 11.2 Runtime
- [ ] Player não causa lag
- [ ] Memória não vaza
- [ ] CPU usage é aceitável
- [ ] Atualizações não causam jank

#### 11.3 Cache
- [ ] Cache do navegador funciona
- [ ] Cache do servidor funciona
- [ ] ETags funcionam
- [ ] 304 Not Modified é retornado

### 12. Segurança

#### 12.1 Arquivos Sensíveis
- [ ] .env não é acessível via web
- [ ] database/ não é navegável
- [ ] cache/ não é navegável
- [ ] .htaccess está ativo

#### 12.2 Headers de Segurança
- [ ] X-Content-Type-Options está configurado
- [ ] X-Frame-Options está configurado
- [ ] X-XSS-Protection está configurado

#### 12.3 Validação
- [ ] Inputs são validados
- [ ] SQL injection é prevenido (prepared statements)
- [ ] XSS é prevenido (escaping)

### 13. Tratamento de Erros

#### 13.1 Erros de Rede
- [ ] Falha de conexão é tratada
- [ ] Timeout é tratado
- [ ] Mensagem de erro é exibida

#### 13.2 Erros de API
- [ ] 404 é tratado
- [ ] 500 é tratado
- [ ] Rate limit é tratado
- [ ] Mensagens são user-friendly

#### 13.3 Erros de Stream
- [ ] Stream offline é detectado
- [ ] Reconexão é tentada
- [ ] Usuário é informado

### 14. Logs e Debug

#### 14.1 Logs do Servidor
- [ ] Erros são logados
- [ ] Warnings são logados
- [ ] Logs não expõem dados sensíveis

#### 14.2 Console do Navegador
- [ ] Sem erros JavaScript
- [ ] Sem warnings desnecessários
- [ ] Logs de debug podem ser desabilitados

## 🔧 Testes de Configuração

### Variáveis de Ambiente
- [ ] .env existe e está configurado
- [ ] Todas as variáveis obrigatórias estão presentes
- [ ] Credenciais do Spotify são válidas
- [ ] URL do stream está correta

### Permissões
- [ ] database/ é gravável (755)
- [ ] cache/ é gravável (755)
- [ ] .env é legível (644)

### Dependências
- [ ] PHP 7.4+ está instalado
- [ ] PDO SQLite está habilitado
- [ ] cURL está habilitado
- [ ] mbstring está habilitado
- [ ] mod_rewrite está habilitado

## 📊 Testes de Carga

### Stress Test
- [ ] 10 usuários simultâneos
- [ ] 50 usuários simultâneos
- [ ] 100 usuários simultâneos
- [ ] Rate limiting funciona

### Longevidade
- [ ] Player funciona por 1 hora contínua
- [ ] Player funciona por 24 horas
- [ ] Memória não vaza
- [ ] Banco não cresce indefinidamente

## 🎯 Critérios de Aceitação

Para considerar o sistema pronto para produção, TODOS os itens críticos devem passar:

### Críticos (Obrigatórios)
- ✅ Player toca e pausa corretamente
- ✅ Reconexão automática funciona
- ✅ Metadados aparecem e atualizam
- ✅ UTF-8 funciona em todos os textos
- ✅ Mobile responsivo funciona
- ✅ Sem erros JavaScript no console
- ✅ Sem erros PHP nos logs
- ✅ .env está protegido
- ✅ Banco de dados funciona

### Importantes (Recomendados)
- ⚠️ Cores dinâmicas funcionam
- ⚠️ Recent tracks atualiza
- ⚠️ Links Spotify funcionam
- ⚠️ Compartilhamento funciona
- ⚠️ Performance é aceitável

### Opcionais (Nice to Have)
- 💡 Favoritos persistem
- 💡 PWA funciona
- 💡 Notificações funcionam

## 📝 Relatório de Testes

Após executar todos os testes, preencha:

**Data do Teste:** _______________

**Testador:** _______________

**Ambiente:** _______________

**Resultados:**
- Total de testes: _____
- Passou: _____
- Falhou: _____
- Bloqueado: _____

**Bugs Encontrados:**
1. 
2. 
3. 

**Observações:**


**Aprovado para Produção:** [ ] Sim [ ] Não

**Assinatura:** _______________

---

**Última atualização:** 2025-11-09
