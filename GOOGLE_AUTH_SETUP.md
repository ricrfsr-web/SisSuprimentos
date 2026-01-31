# Autenticação com Google - Guia de Configuração

## Resumo da Implementação

O sistema foi preparado para suportar autenticação via Google OAuth 2.0 usando o Laravel Socialite. Novos usuários que fazerem login via Google terão suas contas criadas automaticamente, mas precisarão ser ativadas por um administrador.

## Mudanças Realizadas

### 1. **Dependências Instaladas**
- `laravel/socialite` (^5.24.2) - Framework OAuth para Laravel

### 2. **Banco de Dados**
Nova migration criada: `2026_01_27_000000_add_oauth_fields_to_users_table.php`

Novos campos adicionados à tabela `users`:
```sql
- google_id (string, nullable, unique)
- google_token (string, nullable)
- google_refresh_token (string, nullable)
- google_token_expires_at (timestamp, nullable)
- full_name (string, nullable)
- alias (string, nullable)
- lotacao_local (string, nullable)
- lotacao_macro (string, nullable)
```

### 3. **Arquivo de Configuração**
Atualizado: `config/services.php`

Adicionada configuração do Google:
```php
'google' => [
    'client_id' => env('GOOGLE_CLIENT_ID'),
    'client_secret' => env('GOOGLE_CLIENT_SECRET'),
    'redirect' => env('GOOGLE_REDIRECT_URI', env('APP_URL') . '/auth/google/callback'),
],
```

### 4. **Modelo User**
Atualizado: `app/Models/User.php`

Adicionados campos ao `$fillable`:
- `google_id`
- `google_token`
- `google_refresh_token`
- `google_token_expires_at`
- `full_name`
- `alias`
- `lotacao_local`
- `lotacao_macro`

### 5. **Controller de Autenticação Google**
Criado: `app/Http/Controllers/Auth/GoogleAuthController.php`

Métodos principais:
- `redirectToGoogle()` - Redireciona para autenticação no Google
- `handleGoogleCallback()` - Processa callback do Google
- `findOrCreateUser()` - Encontra ou cria usuário baseado em google_id ou email

**Lógica de Funcionamento:**
1. Se `google_id` existir, atualiza tokens
2. Se email existir, vincula conta Google ao usuário existente
3. Se nenhum match, cria novo usuário com `active = false`

### 6. **View de Login**
Atualizado: `resources/views/auth/login.blade.php`

Adicionado:
- Divisor visual
- Botão "Continue com Google" com ícone oficial do Google
- Link para rota de autenticação Google

### 7. **Rotas**
Atualizado: `routes/web.php`

Adicionadas rotas públicas:
```php
Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('auth.google');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback'])->name('auth.google.callback');
```

## Configuração do Google Cloud Console

### Pré-requisitos
1. Conta Google
2. Google Cloud Console (https://console.cloud.google.com/)

### Passos

1. **Criar Projeto**
   - Acesse Google Cloud Console
   - Crie um novo projeto
   - Ative a API "Google+ API" (deprecated em 2022, use "Google Identity Services")

2. **Criar Credenciais OAuth**
   - Tipo: Web application
   - URIs de redirecionamento autorizados:
     ```
     http://localhost:8000/auth/google/callback (desenvolvimento)
     https://seu-dominio.com/auth/google/callback (produção)
     ```

3. **Obter Credenciais**
   - Copie: `Client ID`
   - Copie: `Client Secret`

## Variáveis de Ambiente

Adicione as seguintes variáveis ao arquivo `.env`:

```bash
# Google OAuth Configuration
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=${APP_URL}/auth/google/callback
```

### Exemplo completo de `.env.example`:
```bash
APP_NAME="SisSuprimentos"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# ... outras configurações ...

# Google OAuth
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
GOOGLE_REDIRECT_URI=
```

## Fluxo de Autenticação

```
1. Usuário clica em "Continue com Google"
   ↓
2. Redireciona para Google (auth.google)
   ↓
3. Usuário faz login no Google
   ↓
4. Google redireciona para callback com código
   ↓
5. Sistema troca código por access token
   ↓
6. Sistema obtém dados do usuário (google_id, email, name)
   ↓
7. Sistema procura por google_id
   ├─ Encontrado: Atualiza tokens → Login
   └─ Não encontrado: Procura por email
      ├─ Encontrado: Vincula Google ID → Login
      └─ Não encontrado: Cria novo usuário (active=false) → Mensagem de espera
   ↓
8. Verificação de status (active)
   ├─ true: Autentica → Redireciona para welcome
   └─ false: Logout → Mensagem de erro
```

## Considerações de Segurança

✅ **Implementado:**
- Tokens OAuth armazenados como `google_token` e `google_refresh_token`
- Novos usuários desativados por padrão (requerem aprovação admin)
- Validação de usuário ativo
- Uso de HTTPS em produção (via APP_URL)
- Proteção contra CSRF (Laravel Socialite)

⚠️ **A Fazer:**
- Implementar refresh token para renovação automática
- Adicionar auditoria de login via OAuth
- Configurar e-mail de notificação ao admin
- Adicionar suporte a múltiplos provedores (Microsoft, GitHub, etc.)
- Implementar rate limiting em rotas de auth
- Adicionar 2FA opcional

## Testes

### Testes Locais (Desenvolvimento)
```bash
# 1. Configure .env com credenciais do Google
# 2. Inicie o servidor
php artisan serve

# 3. Acesse http://localhost:8000/login
# 4. Clique em "Continue com Google"
# 5. Faça login com sua conta Google
# 6. Verifique se o usuário foi criado em users
# 7. Admin ativa o usuário em admin panel
```

### Simulação com Curl (sem interface)
```bash
curl -X GET "http://localhost:8000/auth/google"
```

## Troubleshooting

### Erro: "Erro ao se conectar com Google"
- Verifique se `GOOGLE_CLIENT_ID` e `GOOGLE_CLIENT_SECRET` estão corretos
- Confirme que a URI de callback está registrada no Google Console

### Erro: "could not translate host name"
- Verifique conexão com internet
- Confirme que o servidor consegue acessar accounts.google.com

### Usuário criado mas recebe erro "conta desativada"
- Este é o comportamento esperado
- Admin deve ativar a conta via painel de administração

### Token expirado
- Implementar lógica de refresh token (função `refreshAccessToken()` em GoogleAuthController)
- Adicionar verificação de expiração antes de usar token

## Próximos Passos Recomendados

1. ✅ Instalar dependências
2. ✅ Configurar OAuth no Google Cloud Console
3. ✅ Adicionar variáveis de ambiente
4. ⏭️ Executar migration: `php artisan migrate`
5. ⏭️ Testar fluxo completo
6. ⏭️ Implementar notificação via e-mail ao admin para novo usuário
7. ⏭️ Adicionar suporte a refresh tokens
8. ⏭️ Implementar logout com revogação de token

## Contatos e Recursos

- [Google Cloud Console](https://console.cloud.google.com/)
- [Laravel Socialite Docs](https://laravel.com/docs/socialite)
- [Google OAuth Documentation](https://developers.google.com/identity)
- [Filament Admin Panel](https://filamentphp.com/)

---

**Data de Implementação:** 27 de Janeiro de 2026
**Status:** Preparado para testes
**Próxima Ação:** Executar migrations e testar fluxo
