# BlingBoost Landing Page

Landing page completa para solução de e-commerce integrada (WordPress + WooCommerce + Bling) convertida de React/TypeScript para HTML, CSS e JavaScript puro.

## 🚀 Características

- **Design Responsivo**: Adaptável a todos os dispositivos
- **Performance Otimizada**: CSS e JavaScript otimizados
- **Formulários Funcionais**: Processamento via PHP
- **Analytics Integrado**: Tracking de conversões
- **SEO Otimizado**: Meta tags e structured data
- **Acessibilidade**: Código semântico e acessível

## 📁 Estrutura do Projeto

```
bling-boost-landing/
├── index.html              # Página principal
├── styles.css              # Estilos CSS
├── script.js               # JavaScript funcional
├── api/
│   └── index.php           # Backend PHP para formulários
├── database/
│   └── schema.sql          # Schema do banco de dados
├── assets/
│   └── hero-ecommerce.jpg  # Imagem do hero
├── favicon.ico             # Ícone do site
└── README.md               # Este arquivo
```

## 🛠️ Instalação

### 1. Configuração do Servidor

**Opção A: Servidor Local (XAMPP/WAMP)**
1. Instale XAMPP ou WAMP
2. Copie os arquivos para a pasta `htdocs` ou `www`
3. Acesse `http://localhost/bling-boost-landing`

**Opção B: Servidor de Produção**
1. Faça upload dos arquivos via FTP
2. Configure o servidor web (Apache/Nginx)
3. Configure PHP 7.4+ com extensões necessárias

### 2. Configuração do Banco de Dados (Opcional)

```sql
-- Execute o arquivo database/schema.sql
mysql -u root -p < database/schema.sql
```

### 3. Configuração de Email

Edite o arquivo `api/index.php` e configure:

```php
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'seu-email@gmail.com');
define('SMTP_PASSWORD', 'sua-senha-app');
define('FROM_EMAIL', 'contato@blingboost.com');
define('FROM_NAME', 'BlingBoost');
```

### 4. Configuração de Analytics

Adicione seus códigos de tracking no `index.html`:

```html
<!-- Google Analytics -->
<script async src="https://www.googletagmanager.com/gtag/js?id=GA_TRACKING_ID"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
  gtag('config', 'GA_TRACKING_ID');
</script>

<!-- Facebook Pixel -->
<script>
  !function(f,b,e,v,n,t,s)
  {if(f.fbq)return;n=f.fbq=function(){n.callMethod?
  n.callMethod.apply(n,arguments):n.queue.push(arguments)};
  if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';
  n.queue=[];t=b.createElement(e);t.async=!0;
  t.src=v;s=b.getElementsByTagName(e)[0];
  s.parentNode.insertBefore(t,s)}(window, document,'script',
  'https://connect.facebook.net/en_US/fbevents.js');
  fbq('init', 'PIXEL_ID');
  fbq('track', 'PageView');
</script>
```

## 🎨 Personalização

### Cores e Tema

Edite as variáveis CSS no arquivo `styles.css`:

```css
:root {
    --primary: 14 100% 65%;        /* Cor principal (laranja) */
    --success: 142 76% 36%;        /* Verde de sucesso */
    --destructive: 0 84% 60%;      /* Vermelho de destaque */
    /* ... outras variáveis */
}
```

### Conteúdo

1. **Textos**: Edite diretamente no `index.html`
2. **Imagens**: Substitua as imagens na pasta `assets/`
3. **Preços**: Atualize os valores nos planos
4. **Contatos**: Altere telefones e emails

### Funcionalidades

- **FAQ**: Adicione/remova perguntas no HTML
- **Testemunhos**: Modifique os depoimentos
- **Planos**: Ajuste recursos e preços
- **Formulários**: Personalize campos via PHP

## 📊 Analytics e Tracking

O sistema inclui tracking automático para:

- Visualizações de página
- Cliques em botões
- Envios de formulários
- Scroll depth
- Tempo na página
- Conversões por seção

### Eventos Rastreados

```javascript
// Exemplos de eventos
Utils.trackEvent('plan_button_clicked', { plan: 'business' });
Utils.trackEvent('form_submitted', { type: 'demo' });
Utils.trackEvent('section_viewed', { section: 'plans' });
```

## 🔧 Manutenção

### Backup

```bash
# Backup do banco de dados
mysqldump -u root -p blingboost_landing > backup.sql

# Backup dos arquivos
tar -czf backup.tar.gz bling-boost-landing/
```

### Logs

- Logs de erro do PHP: `/var/log/apache2/error.log`
- Logs de acesso: `/var/log/apache2/access.log`
- Logs customizados: `api/index.php` (função `error_log()`)

### Monitoramento

- Verifique formulários funcionando
- Monitore taxa de conversão
- Acompanhe performance do site
- Revise logs de erro

## 🚀 Otimizações

### Performance

1. **Minificação**: Use ferramentas como UglifyJS e CSSNano
2. **Compressão**: Configure gzip no servidor
3. **CDN**: Use CDN para assets estáticos
4. **Cache**: Configure cache de headers

### SEO

1. **Meta Tags**: Atualize título e descrição
2. **Schema Markup**: Ajuste structured data
3. **Sitemap**: Gere sitemap.xml
4. **Robots.txt**: Configure robots.txt

### Segurança

1. **HTTPS**: Configure SSL/TLS
2. **Validação**: Mantenha validações de formulário
3. **Sanitização**: Dados sempre sanitizados
4. **Headers**: Configure security headers

## 📱 Funcionalidades Mobile

- Design totalmente responsivo
- Touch-friendly buttons
- Otimizado para conversão mobile
- PWA ready (adicione manifest.json)

## 🐛 Troubleshooting

### Problemas Comuns

**Formulários não funcionam:**
- Verifique configuração de email
- Confirme permissões de pasta
- Teste conectividade SMTP

**Estilos não carregam:**
- Verifique caminho do CSS
- Confirme servidor web ativo
- Limpe cache do navegador

**JavaScript não funciona:**
- Abra console do navegador
- Verifique erros de sintaxe
- Confirme carregamento do script

### Debug

Ative o modo debug no JavaScript:

```javascript
const CONFIG = {
    debugMode: true  // Altere para true
};
```

## 📞 Suporte

Para dúvidas ou problemas:

1. Verifique a documentação
2. Consulte os logs de erro
3. Teste em ambiente local
4. Entre em contato com o desenvolvedor

## 📄 Licença

Este projeto é de uso comercial. Todos os direitos reservados.

---

**BlingBoost** - Sua loja online completa em 1 clique!
WordPress + WooCommerce + Bling integrados.
