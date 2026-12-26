# 📚 **Indice Documentazione Modulo User**

**Status**: ✅ PHPStan Level 10 Compliant
**Module Version**: 2.5.0

## 🎯 **Lettura Essenziale**
1. [README.md](./README.md) - Panoramica completa del sistema di identità.
2. [roadmap.md](./roadmap.md) - Evoluzione 2026: Biometric Auth & AI Moderation.
3. [philosophy.md](wiki/reference/raccolta-conoscenza.md#philosophy-7b0270b522) - "Essere Unici": la gestione dell'identità digitale.

## 🏗️ **Architettura & Auth**
- 🔐 **[Authentication Flow](wiki/reference/raccolta-strumenti.md#authentication-f89a2e8f1e)** - Dettagli sul ciclo di vita della sessione.
- 📜 **[Permissions System](wiki/reference/raccolta-strumenti.md#permissions-59c6881f3f)** - Gestione ruoli e permessi con Spatie.
- 🎫 **[Passport & SSO](wiki/reference/raccolta-funzionalita.md#passport-integration-6554360c03)** - Integrazione OAuth2 e Single Sign-On.
- 🧷 **[Passport Model Wrappers](wiki/reference/raccolta-strumenti.md#passport-model-wrappers-1a20b77b41)** - Mappa obbligatoria tra model vendor Passport e wrapper `Oauth*` locali.
- 🛡️ **[2FA Guide](wiki/reference/raccolta-conoscenza.md#2fa-guide-af4c4a9a83)** - Implementazione dell'autenticazione a due fattori.

## 🪮 **Ponytail audit**
- 📋 **[Over-engineering audit](./ponytail-audit-over-engineering.md)** - Policy stub e contracts inutilizzati.
- 🗄️ **[Archiviazione Contracts orfani e backup lang](./wiki/decisions/contracts-and-lang-backup-archival-2026-06-30.md)** - `ModelContract`, `PassportHasApiTokensContract` archiviati (`.bak`); 281 backup lang → `lang/{locale}/*.php.bak` in-place ([regola no-Legacy](../../../../docs/wiki/concepts/no-legacy-folders-code.md)).

## 👤 **Profilo & Moderazione**
- 🧑‍🎨 **[Profile Management](./profile-management.md)** - Gestione estesa dei dati utente (EAV).
- ⚖️ **[Moderation Strategy](wiki/reference/raccolta-funzionalita.md#user-moderation-strategy-116eb0ca35)** - Workflow per approvazione e ban (dentisti, cliniche, utenti).
- 🧬 **[BaseUser Architecture](./baseuser.md)** - La classe base che unifica l'identità nel sistema.

## ⚙️ **Integrazioni Filament**
- 🏗️ **[Filament Resources](wiki/reference/raccolta-interfaccia.md#filament-resources-updated-9eb1e5d6e9)** - Gestione utenti, ruoli e permessi in v5.
- 🔑 **[Passport Cluster](wiki/reference/raccolta-funzionalita.md#passport-cluster-summary-43b7091ca2)** - Gestione centralizzata delle chiavi API.
- ⚡ **[Auth Widgets](wiki/reference/raccolta-interfaccia.md#login-widget-fix-ff948771b0)** - Componenti di login/registrazione riutilizzabili.
- 🔐 **[Socialite + Microsoft OAuth](wiki/reference/raccolta-funzionalita.md#socialite-microsoft-integration-2ff3b001b3)** - Integrazione autenticazione Microsoft (NEW)

## 🧪 **Qualità e Sviluppo**
- ✅ **[PHPStan Analysis](./phpstan-level10-user-fixes.md)** - Report di conformità Level 10.
- 🚨 **[PHPStan Syntax Blockers 2026-03-10](./phpstan-syntax-blockers-2026-03-10.md)** - Severe syntax errors e merge marker da eliminare prima dell'analisi completa.
- 🧭 **[IDE Helper Models Wave 2026-03-10](./ide-helper-models-wave-2026-03-10.md)** - Distinzione tra errori sandbox e reali durante `php artisan ide-helper:models -W`.
- 🔬 **[Testing Identity](wiki/reference/raccolta-verifiche.md#testing-c7f6993de0)** - Test di autenticazione e autorizzazione (Pest).
- 🧬 **[Model Inheritance](wiki/reference/raccolta-strumenti.md#model-inheritance-rules-d0b6f34963)** - Regole per estendere il modello User.
- 🧪 **PSR-4 Test Helpers** - Nei test trait/helper preferire anonymous classes o fixture dedicate sotto `tests/` con percorso coerente PSR-4.

## 🧹 **Manutenzione**
- 🗑️ **[Cleanup Plan](wiki/reference/raccolta-funzionalita.md#todo-13432f2375)** - Strategia per gestire i 550+ documenti accumulati.

## 📦 **Pacchetti Composer**
- [Riferimento completo](../../../../docs/composer-packages-reference.md) | [Inventario 312 pacchetti](../../../../docs/architecture/composer-packages-full-inventory.md)
- `laravel/passport` - OAuth2 API
- `socialiteproviders/microsoft`, `socialiteproviders/auth0` - OAuth
- `flowframe/laravel-trend` - Statistiche
- `jenssegers/agent` - User-Agent
- `spatie/laravel-personal-data-export` - Export GDPR

## 🔗 **Moduli Correlati**
- [Xot](../../Xot/docs/README.md) - Core per la gestione dei trait `HasTeams`.
- [Tenant](../../Tenant/docs/README.md) - Risoluzione del Tenant corrente per l'utente.

---
*Documentazione conforme agli standard Laraxot - DRY + KISS + SOLID*

## Dependency Intelligence

- [Dependency intelligence](wiki/reference/raccolta-funzionalita.md#dependency-intelligence-535a24e29f)
