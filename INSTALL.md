# Guia de Instalação - Radio Waves

Este guia fornece instruções passo a passo para instalar e configurar o sistema Radio Waves.

## 📋 Pré-requisitos

Antes de começar, certifique-se de ter:

### Servidor
- Apache 2.4 ou superior
- PHP 7.4 ou superior
- Acesso SSH ou FTP ao servidor

### Extensões PHP Necessárias
```bash
# Verificar extensões instaladas
php -m

# Extensões obrigatórias:
- pdo_sqlite
- curl
- mbstring
- json
```

### Credenciais
- Conta no Spotify for Developers
- URL do stream de rádio

## 🚀 Instalação Passo a Passo

### Passo 1: Upload dos Arquivos

#### Via FTP/SFTP
1. Conecte-se ao seu servidor via FTP
2. Navegue até a pasta `public_html` ou `www`
3. Faça upload de todos os arquivos do projeto
4. Mantenha a estrutura de pastas intacta

#### Via SSH
```bash
# Conectar ao servidor
ssh usuario@seu-servidor.com

# Navegar para o diretório web
cd /var/www/html

# Clonar ou fazer upload dos arquivos
# (use scp, rsync, ou git clone)
```

### Passo 2: Configurar Permissões

```bash
# Permissões para pastas
chmod 755 database/
chmod 755 cache/
chmod 755 assets/
chmod 755 components/

# Permissões para arquivos
chmod 644 .env
chmod 644 *.php
chmod 644 assets/css/*.css
chmod 644 assets/js/*.js

# Garantir que Apache pode escrever
chown -R www-data:www-data database/
chown -R www-data:www-data cache/
```

### Passo 3: Configurar Variáveis de Ambiente

```bash
# Copiar template
cp .env.example .env

# Editar configurações
nano .env
# ou
vi .env
```

**Configurações obrigatórias:**

```env
# Nome e slogan da rádio
RADIO_NAME="Sua Rádio"
RADIO_SLOGAN="Seu slogan aqui"

# URL do stream (OBRIGATÓRIO)
STREAM_URL="http://seu-stream.com:8000/live"

# Credenciais Spotify (OBRIGATÓRIO)
SPOTIFY_CLIENT_ID="seu_client_id_aqui"
SPOTIFY_CLIENT_SECRET="seu_client_secret_aqui"

# Informações de contato
CONTACT_EMAIL="contato@suaradio.com"
CONTACT_PHONE="+5511999999999"
CONTACT_WHATSAPP="+5511999999999"
```

### Passo 4: Obter Credenciais do Spotify

1. **Acessar Dashboard**
   - Vá para: https://developer.spotify.com/dashboard
   - Faça login com sua conta Spotify

2. **Criar Aplicação**
   - Clique em "Create an App"
   - Nome: "Radio Waves - [Sua Rádio]"
   - Descrição: "Player web para rádio online"
   - Aceite os termos

3. **Copiar Credenciais**
   - Na página do app, clique em "Settings"
   - Copie o **Client ID**
   - Clique em "View client secret"
   - Copie o **Client Secret**

4. **Configurar no .env**
   ```env
   SPOTIFY_CLIENT_ID="cole_aqui_o_client_id"
   SPOTIFY_CLIENT_SECRET="cole_aqui_o_client_secret"
   ```

### Passo 5: Configurar Apache

#### Verificar mod_rewrite

```bash
# Verificar se mod_rewrite está habilitado
apache2ctl -M | grep rewrite

# Se não estiver, habilitar:
sudo a2enmod rewrite
sudo systemctl restart apache2
```

#### Configurar VirtualHost (Opcional)

```apache
<VirtualHost *:80>
    ServerName suaradio.com
    ServerAlias www.suaradio.com
    
    DocumentRoot /var/www/html/radio-waves
    
    <Directory /var/www/html/radio-waves>
        Options -Indexes +FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>
    
    ErrorLog ${APACHE_LOG_DIR}/radio-error.log
    CustomLog ${APACHE_LOG_DIR}/radio-access.log combined
</VirtualHost>
```

### Passo 6: Verificar Instalação

#### Teste 1: Página Inicial
```
http://seu-dominio.com
```
✅ Deve carregar a página com o player

#### Teste 2: API do Player
```
http://seu-dominio.com/player-api.php?endpoint=now-playing
```
✅ Deve retornar JSON com dados da música

#### Teste 3: Banco de Dados
```bash
ls -la database/
```
✅ Deve existir o arquivo `radio.db`

#### Teste 4: Cache do Spotify
```bash
ls -la cache/
```
✅ Após primeira requisição, deve existir `spotify_token.json`

### Passo 7: Testar Funcionalidades

1. **Player de Áudio**
   - Clique no botão Play
   - Deve começar a tocar o stream
   - Metadados devem aparecer

2. **Integração Spotify**
   - Aguarde uma música tocar
   - Capa do álbum deve aparecer
   - Informações devem ser preenchidas

3. **Recent Tracks**
   - Role até a seção "Tocadas Recentemente"
   - Deve mostrar as últimas músicas
   - Atualiza automaticamente

4. **Cores Dinâmicas**
   - Observe o gradiente do hero
   - Deve mudar conforme a capa da música

## 🔧 Configurações Avançadas

### Ajustar Cache

Edite o `.env`:

```env
# Tempo de cache em segundos
CACHE_METADATA_TTL=86400    # 24 horas (padrão)
CACHE_SPOTIFY_TTL=604800    # 7 dias (padrão)
```

### Personalizar Cores

Edite `assets/css/styles.css`:

```css
:root {
    --hero-primary: 30, 58, 138;
    --hero-secondary: 30, 64, 175;
}
```

### Ajustar Intervalos de Atualização

Edite `assets/js/player.js`:

```javascript
// Linha ~270 - Atualização de metadados
this.updateInterval = setInterval(() => {
    this.updateMetadata();
}, 10000); // 10 segundos (padrão)
```

Edite `assets/js/recent-tracks.js`:

```javascript
// Linha ~18 - Atualização de recent tracks
this.updateInterval = setInterval(() => {
    this.loadTracks();
}, 30000); // 30 segundos (padrão)
```

## 🐛 Solução de Problemas

### Erro: "Failed to open stream"

**Causa:** Permissões incorretas

**Solução:**
```bash
chmod 755 database/ cache/
chown -R www-data:www-data database/ cache/
```

### Erro: "PDO driver not found"

**Causa:** Extensão SQLite não instalada

**Solução:**
```bash
# Ubuntu/Debian
sudo apt-get install php-sqlite3
sudo systemctl restart apache2

# CentOS/RHEL
sudo yum install php-pdo
sudo systemctl restart httpd
```

### Erro: "cURL error"

**Causa:** Extensão cURL não instalada

**Solução:**
```bash
# Ubuntu/Debian
sudo apt-get install php-curl
sudo systemctl restart apache2
```

### Metadados não aparecem

**Possíveis causas:**

1. **Credenciais Spotify inválidas**
   - Verifique Client ID e Secret no `.env`
   - Teste: `player-api.php?endpoint=now-playing`

2. **Stream não retorna metadados ICY**
   - Verifique com o provedor do stream
   - Teste manualmente: `curl -I URL_DO_STREAM`

3. **Firewall bloqueando**
   - Libere porta 443 (HTTPS) para api.spotify.com
   - Libere porta do stream

### Player não toca

**Possíveis causas:**

1. **URL do stream incorreta**
   - Verifique `STREAM_URL` no `.env`
   - Teste no navegador diretamente

2. **CORS bloqueando**
   - Configure CORS no servidor do stream
   - Ou use proxy reverso

3. **HTTPS vs HTTP**
   - Se seu site é HTTPS, o stream deve ser HTTPS também
   - Ou configure mixed content

### Caracteres estranhos (encoding)

**Solução:**
```bash
# Verificar se .htaccess está ativo
cat .htaccess | grep UTF-8

# Verificar configuração do Apache
grep -r "AddDefaultCharset" /etc/apache2/

# Forçar UTF-8 no PHP
# Adicione em config.php:
ini_set('default_charset', 'UTF-8');
```

## 📊 Monitoramento

### Logs do Apache

```bash
# Erros
tail -f /var/log/apache2/error.log

# Acessos
tail -f /var/log/apache2/access.log
```

### Logs do PHP

```bash
# Verificar localização
php -i | grep error_log

# Visualizar
tail -f /var/log/php_errors.log
```

### Banco de Dados

```bash
# Acessar banco
sqlite3 database/radio.db

# Comandos úteis:
.tables                    # Listar tabelas
.schema tracks            # Ver estrutura
SELECT COUNT(*) FROM tracks;  # Contar músicas
SELECT * FROM tracks ORDER BY last_played DESC LIMIT 10;  # Últimas 10
```

## 🔒 Segurança

### Checklist de Segurança

- [ ] Arquivo `.env` não é acessível via web
- [ ] Pasta `database/` não é navegável
- [ ] Pasta `cache/` não é navegável
- [ ] `.htaccess` está ativo e funcionando
- [ ] Headers de segurança configurados
- [ ] Backups automáticos configurados

### Backup

```bash
# Backup do banco de dados
cp database/radio.db database/radio.db.backup-$(date +%Y%m%d)

# Backup completo
tar -czf radio-waves-backup-$(date +%Y%m%d).tar.gz \
    --exclude='cache/*' \
    --exclude='*.log' \
    .
```

## 🚀 Otimização

### Performance

1. **Habilitar OPcache**
   ```ini
   ; php.ini
   opcache.enable=1
   opcache.memory_consumption=128
   opcache.max_accelerated_files=10000
   ```

2. **Habilitar Compressão**
   ```bash
   sudo a2enmod deflate
   sudo systemctl restart apache2
   ```

3. **CDN para Assets**
   - Considere usar CDN para CSS/JS
   - Cloudflare, BunnyCDN, etc.

### SEO

1. **Sitemap**
   - Crie sitemap.xml
   - Submeta ao Google Search Console

2. **Meta Tags**
   - Personalize em cada página
   - Open Graph para redes sociais

## 📞 Suporte

Se precisar de ajuda:

1. Consulte o README.md
2. Verifique os logs de erro
3. Teste cada componente individualmente
4. Verifique a documentação do Spotify

## ✅ Checklist Final

Antes de colocar em produção:

- [ ] Todas as configurações do `.env` estão corretas
- [ ] Credenciais do Spotify funcionando
- [ ] Player toca o stream corretamente
- [ ] Metadados aparecem e atualizam
- [ ] Recent tracks funciona
- [ ] Cores dinâmicas funcionam
- [ ] Todas as páginas carregam
- [ ] Mobile responsivo funciona
- [ ] Erros são tratados adequadamente
- [ ] Logs não mostram erros críticos
- [ ] Backup configurado
- [ ] SSL/HTTPS configurado (recomendado)

---

**Instalação concluída! 🎉**

Sua rádio web está pronta para uso. Aproveite!
