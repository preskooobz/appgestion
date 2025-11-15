# 🔒 Guide de Sécurité - CV Builder Pro

## Protection CSRF (Cross-Site Request Forgery)

### ✅ Formulaires protégés

Tous les formulaires du projet incluent la directive `@csrf` :

```blade
<form method="POST" action="...">
    @csrf
    <!-- Champs du formulaire -->
</form>
```

### 📋 Liste des formulaires sécurisés

1. **Authentification**
   - Login (`/login`) ✅
   - Register (`/register`) ✅
   - Logout (`/logout`) ✅

2. **Gestion CV**
   - Créer CV (`/cv/create`) ✅
   - Modifier CV (`/cv/{id}/edit`) ✅
   - Supprimer CV (`/cv/{id}`) ✅

### 🛡️ Protections automatiques Laravel

- ✅ Middleware `VerifyCsrfToken` actif sur toutes les routes web
- ✅ Token CSRF unique par session
- ✅ Validation automatique sur POST/PUT/PATCH/DELETE
- ✅ Cookie sécurisé avec `SameSite=Strict`
- ✅ Cookie HTTP-Only activé

### 🔧 Configuration

**.env**
```env
SESSION_SAME_SITE=strict
SESSION_HTTP_ONLY=true
SESSION_SECURE_COOKIE=true
CSRF_COOKIE_HTTP_ONLY=true
```

### 🚫 Routes exclues (si nécessaire)

Pour exclure des routes de la protection CSRF (API, webhooks) :

```php
// app/Http/Middleware/VerifyCsrfToken.php
protected $except = [
    // 'api/*',
];
```

### ✅ Bonnes pratiques

1. **Toujours utiliser `@csrf`** dans les formulaires
2. **Ne jamais désactiver CSRF** en production
3. **Utiliser HTTPS** pour sécuriser les cookies
4. **Configurer `SameSite=Strict`** pour les cookies

### 🧪 Test de sécurité

Pour tester la protection CSRF :

```bash
# Tenter une requête POST sans token
curl -X POST http://localhost:8000/cv \
  -d "first_name=Test&last_name=Test"

# Résultat attendu : 419 Page Expired (Token CSRF manquant)
```

## Autres protections de sécurité

### 🛡️ XSS (Cross-Site Scripting)
- ✅ Blade auto-escape : `{{ $variable }}`
- ✅ Validation des entrées
- ✅ `strip_tags()` sur les données textuelles
- ✅ Header `X-XSS-Protection`

### 🔒 SQL Injection
- ✅ Eloquent ORM avec requêtes préparées
- ✅ Validation des données
- ✅ Pas de requêtes SQL brutes

### 🚪 Clickjacking
- ✅ Header `X-Frame-Options: SAMEORIGIN`
- ✅ CSP (Content Security Policy)

### 🔐 Session Security
- ✅ Session stockée en base de données
- ✅ Cookies sécurisés (Secure, HttpOnly, SameSite)
- ✅ Régénération de session à la connexion

### 📁 Upload sécurisé
- ✅ Validation du type MIME
- ✅ Limite de taille (2MB)
- ✅ Nom de fichier sécurisé
- ✅ Extensions autorisées : jpeg, png, jpg, gif

### 🚦 Rate Limiting
- ✅ Limite de connexion : 5 tentatives/minute
- ✅ Limite de création CV : 60 requêtes/minute
- ✅ Protection contre force brute

### 📝 Logging
- ✅ Log des connexions
- ✅ Log des erreurs
- ✅ Log des actions sensibles
- ✅ Niveau : debug en dev, warning en prod

### 🔑 Authentification
- ✅ Hachage bcrypt (12 rounds)
- ✅ Validation email stricte
- ✅ Mot de passe minimum 8 caractères
- ✅ Remember token sécurisé

## 📞 Rapporter une vulnérabilité

Si vous découvrez une faille de sécurité, contactez :
- Email : security@cvbuilder.com
- Ne publiez PAS publiquement la vulnérabilité

## 📚 Ressources

- [OWASP Top 10](https://owasp.org/www-project-top-ten/)
- [Laravel Security](https://laravel.com/docs/security)
- [CSRF Protection](https://laravel.com/docs/csrf)
