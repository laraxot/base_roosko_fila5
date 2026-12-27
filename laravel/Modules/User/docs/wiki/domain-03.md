# domain-03

Pagina consolidata lossless (cap docs: max 100 .md e 10 sottocartelle ricorsive): ogni sezione riporta il percorso sorgente originale.


---

## Fonte: `docs/console_commands/console-commands-philosophy.md`

---
title: "Filosofia dei Comandi Console - Modulo User"
type: concept
tags: [console, commands, philosophy]
created: 2026-07-14
updated: 2026-07-14
qmd: "console-commands-philosophy filosofia dei comandi console - modulo user"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "../wiki/reference/raccolta-funzionalita.md#assign-module-command-f039f349d7"
  - "../wiki/reference/raccolta-strumenti.md#change-password-command-fbd1c93ba9"
  - "../wiki/reference/raccolta-conoscenza.md#console-commands-philosophy-50436fdaba"
  - "./console-commands-philosophy.md"
  - "../wiki/reference/raccolta-funzionalita.md#console-commands-5b077782a7"
  - "./README.md"
---

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\multiselect;

$email = text('Inserisci l\'email dell\'utente:');
$password = password('Inserisci la nuova password:');
$modules = multiselect('Seleziona moduli:', $options);
```

**❌ ERRATO**:
```php
$email = $this->ask('Inserisci l\'email dell\'utente:');
$password = $this->secret('Inserisci la nuova password:');
$modules = $this->choice('Seleziona moduli:', $options);
```

### 2. Type Safety Rigorosa
Ogni comando deve implementare **type safety rigorosa** con:
- `declare(strict_types=1);` obbligatorio
- Tipi di ritorno espliciti per tutti i metodi
- Type hints per tutti i parametri
- PHPDoc completi per proprietà e metodi

```php
/**
 * Recupera l'utente tramite email.
 *
 * @param string $email Email dell'utente
 * @return \Modules\User\Models\User|null Utente trovato o null
 */
private function getUserByEmail(string $email): ?\Modules\User\Models\User
{
    // Implementazione
}
```

### 3. Gestione Errori Robusta
La gestione degli errori deve essere **preventiva e informativa**:

```php
public function handle(): int
{
    try {
        // Controlli preventivi
        if (empty($email)) {
            $this->error('Email non fornita.');
            return Command::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: ' . $email);
            return Command::FAILURE;
        }

        // Logica principale
        $result = $this->processCommand();

        $this->info('Operazione completata con successo!');
        return Command::SUCCESS;

    } catch (\Exception $e) {
        $this->error('Errore durante l\'esecuzione: ' . $e->getMessage());
        return Command::FAILURE;
    }
}
```

### 4. Return Codes Standardizzati
Tutti i comandi devono utilizzare i **return codes standardizzati** di Laravel:

```php
return Command::SUCCESS;   // 0 - Operazione completata
return Command::FAILURE;   // 1 - Errore durante l'esecuzione
return Command::INVALID;   // 2 - Input non valido (se applicabile)
```

## Architettura e Design

### 1. Separazione delle Responsabilità
Ogni comando deve seguire il principio di **separazione delle responsabilità**:

```php
class ChangePasswordCommand extends Command
{
    // Metodo principale - coordinamento
    public function handle(): int { /* ... */ }

    // Metodi privati - responsabilità specifiche
    private function getUserEmail(): string { /* ... */ }
    private function getUserByEmail(string $email): ?User { /* ... */ }
    private function displayUserInfo(User $user): void { /* ... */ }
    private function getNewPassword(): string { /* ... */ }
    private function confirmPassword(string $password): ?string { /* ... */ }
    private function updateUserPassword(User $user, string $password): void { /* ... */ }
}
```

### 2. Pattern di Validazione
La validazione deve seguire un **pattern consistente**:

```php
// 1. Controllo esistenza
if (empty($value)) {
    $this->error('Valore non fornito.');
    return Command::FAILURE;
}

// 2. Controllo formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Formato non valido: ' . $email);
    return Command::FAILURE;
}

// 3. Controllo business logic
if (!$this->businessRuleCheck($value)) {
    $this->error('Regola business non soddisfatta.');
    return Command::FAILURE;
}
```

### 3. Feedback Utente
Il feedback deve essere **chiaro e informativo**:

```php
// Informazioni utente
$this->info('=== Informazioni Utente ===');
$this->info("ID: {$user->id}");
$this->info("Email: {$user->email}");
$this->info('==========================');

// Successo
$this->info('Operazione completata con successo!');
$this->info("Utente: {$user->email}");

// Errori
$this->error('Errore durante l\'operazione: ' . $message);

// Warning
$this->warn('Attenzione: ' . $warning);
```

## Integrazione con Laraxot

### 1. Utilizzo di XotData
I comandi devono utilizzare **XotData** per l'accesso ai dati:

```php
// ✅ CORRETTO
$user = XotData::make()->getUserByEmail($email);

// ❌ ERRATO
$user = User::where('email', $email)->first();
```

### 2. Contracts e Interfacce
Utilizzare sempre **contracts e interfacce** per type safety:

```php
use Modules\Xot\Contracts\UserContract;

private function getUserByEmail(string $email): ?UserContract
{
    return XotData::make()->getUserByEmail($email);
}
```

### 3. Eventi e Notifiche
I comandi devono **dispatched eventi appropriati**:

```php
// Dopo operazione di successo
event(new NewPasswordSet($user));

// Dopo assegnazione ruolo
event(new RoleAssigned($user, $role));

// Dopo creazione utente
event(new UserCreated($user));
```

## Best Practices per UX

### 1. Prompts Intelligenti
I prompts devono essere **intelligenti e contestuali**:

```php
// Con placeholder informativo
$email = text('Inserisci l\'email dell\'utente:')
    ->placeholder('es. admin@example.com');

// Con validazione in tempo reale
$email = text('Inserisci l\'email dell\'utente:')
    ->validate(fn (string $value): string|bool =>
        filter_var($value, FILTER_VALIDATE_EMAIL) ? true : 'Email non valida'
    );

// Con opzioni predefinite
$modules = multiselect(
    label: 'Seleziona moduli',
    options: $modules_opts,
    default: $currentModules,  // Pre-checked
    required: false,
    scroll: 10,
);
```

### 2. Conferme e Validazioni
Implementare **conferme e validazioni** appropriate:

```php
// Conferma password
$password = password('Inserisci la nuova password:');
$confirmPassword = password('Conferma la nuova password:');

if ($password !== $confirmPassword) {
    $this->error('Le password non coincidono!');
    return Command::FAILURE;
}

// Conferma operazioni distruttive
if (!$this->confirm('Sei sicuro di voler eliminare questo utente?')) {
    $this->info('Operazione annullata.');
    return Command::SUCCESS;
}
```

### 3. Output Strutturato
L'output deve essere **strutturato e leggibile**:

```php
// Header informativo
$this->info('=== GESTIONE UTENTI ===');
$this->info('Comando: ' . $this->getName());
$this->info('Timestamp: ' . now()->format('d/m/Y H:i:s'));
$this->info('========================');

// Dettagli operazione
$this->info('Operazione completata:');
$this->info("  - Utente: {$user->email}");
$this->info("  - Ruolo: {$role->name}");
$this->info("  - Timestamp: {$user->updated_at->format('d/m/Y H:i:s')}");

// Footer
$this->info('========================');
$this->info('Operazione completata con successo!');
```

## Sicurezza e Compliance

### 1. Validazione Input
Implementare **validazione input rigorosa**:

```php
// Sanitizzazione
$email = trim($email);
$email = strtolower($email);

// Validazione formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Email non valida: ' . $email);
    return Command::FAILURE;
}

// Validazione business rules
if (strlen($password) < 8) {
    $this->error('Password troppo corta (minimo 8 caratteri)');
    return Command::FAILURE;
}
```

### 2. Audit Trail
Mantenere **audit trail completo**:

```php
// Tracciamento operazioni
$user->update([
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
    'updated_at' => now(),
]);

// Logging
\Log::info('Password cambiata via console', [
    'user_id' => $user->id,
    'email' => $user->email,
    'command' => $this->getName(),
    'timestamp' => now(),
]);
```

### 3. Controlli di Accesso
Implementare **controlli di accesso appropriati**:

```php
// Verifica permessi
if (!$this->userCanPerformAction($action)) {
    $this->error('Non hai i permessi per eseguire questa operazione.');
    return Command::FAILURE;
}

// Verifica ambiente
if (app()->environment('production')) {
    if (!$this->confirm('Stai operando in produzione. Continuare?')) {
        $this->info('Operazione annullata.');
        return Command::SUCCESS;
    }
}
```

## Testing e Qualità

### 1. Test Unitari
Ogni comando deve avere **test unitari completi**:

```php
#[Test]
#[Group('console-commands')]
public function it_changes_user_password_successfully(): void
{
    // Arrange
    $user = User::factory()->create();

    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => $user->email
    ]);

    // Assert
    $result->assertExitCode(Command::SUCCESS);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'updated_by' => 'console-command',
    ]);
}
```

### 2. Test di Integrazione
Implementare **test di integrazione** per scenari complessi:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_nonexistent_user_gracefully(): void
{
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => 'nonexistent@example.com'
    ]);

    // Assert
    $result->assertExitCode(Command::FAILURE);
    $result->expectsOutput('Utente con email \'nonexistent@example.com\' non trovato.');
}
```

### 3. Test di Performance
Verificare **performance e scalabilità**:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_large_datasets_efficiently(): void
{
    // Arrange
    User::factory()->count(1000)->create();

    // Act & Assert
    $startTime = microtime(true);

    $result = $this->artisan('user:list');

    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;

    $this->assertLessThan(5.0, $executionTime, 'Comando troppo lento');
    $result->assertExitCode(Command::SUCCESS);
}
```

## Evoluzione e Manutenzione

### 1. Versioning
Mantenere **versioning chiaro** per ogni comando:

```php
/**
 * ChangePasswordCommand
 *
 * @version 2.0
 * @since 2025-01-27
 * @author Laraxot Team
 */
class ChangePasswordCommand extends Command
{
    // ...
}
```

### 2. Changelog
Mantenere **changelog dettagliato**:

```markdown
## Changelog

### 2.0 - 2025-01-27
- ✅ Migrazione a Laravel Prompts
- ✅ Validazione email migliorata
- ✅ Gestione errori robusta
- ✅ Return codes standardizzati

### 1.0 - 2025-01-20
- ✅ Funzionalità base
- ✅ Interfaccia console
- ✅ Gestione password
```

### 3. Deprecation Policy
Implementare **politica di deprecazione**:

```php
// Metodo deprecato
/**
 * @deprecated Since version 2.0, use getNewPassword() instead
 */
private function getPasswordLegacy(): string
{
    trigger_error('Method ' . __METHOD__ . ' is deprecated', E_USER_DEPRECATED);
    return $this->getNewPassword();
}
```

## Collegamenti
- [README Comandi Console](domain-02.md)
- [ChangePasswordCommand](domain-13.md#change-password-command-fbd1c93ba9)
- [AssignModuleCommand](domain-10.md#assign-module-command-f039f349d7)
- [Testing Strategy](../testing/console-commands-testing.md)
- [Security Guidelines](../security/console-commands-security.md)

## Aggiornamenti

### 2025-01-27 - Versione 2.0
- ✅ **Filosofia Documentata**: Principi e best practice completi
- ✅ **Pattern Architetturali**: Separazione responsabilità e type safety
- ✅ **UX Guidelines**: Prompts intelligenti e feedback strutturato
- ✅ **Security Framework**: Validazione, audit trail e controlli accesso
- ✅ **Testing Strategy**: Test unitari, integrazione e performance
- ✅ **Maintenance Policy**: Versioning, changelog e deprecation

# Filosofia dei Comandi Console - Modulo User

## Principi Fondamentali

### 1. Interattività Moderna
I comandi console del modulo User seguono la filosofia di **interattività moderna** utilizzando esclusivamente Laravel Prompts invece delle API legacy di Laravel Console.

**✅ CORRETTO**:
```php
use function Laravel\Prompts\text;
use function Laravel\Prompts\password;
use function Laravel\Prompts\multiselect;

$email = text('Inserisci l\'email dell\'utente:');
$password = password('Inserisci la nuova password:');
$modules = multiselect('Seleziona moduli:', $options);
```

**❌ ERRATO**:
```php
$email = $this->ask('Inserisci l\'email dell\'utente:');
$password = $this->secret('Inserisci la nuova password:');
$modules = $this->choice('Seleziona moduli:', $options);
```

### 2. Type Safety Rigorosa
Ogni comando deve implementare **type safety rigorosa** con:
- `declare(strict_types=1);` obbligatorio
- Tipi di ritorno espliciti per tutti i metodi
- Type hints per tutti i parametri
- PHPDoc completi per proprietà e metodi

```php
/**
 * Recupera l'utente tramite email.
 *
 * @param string $email Email dell'utente
 * @return \Modules\User\Models\User|null Utente trovato o null
 */
private function getUserByEmail(string $email): ?\Modules\User\Models\User
{
    // Implementazione
}
```

### 3. Gestione Errori Robusta
La gestione degli errori deve essere **preventiva e informativa**:

```php
public function handle(): int
{
    try {
        // Controlli preventivi
        if (empty($email)) {
            $this->error('Email non fornita.');
            return Command::FAILURE;
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->error('Email non valida: ' . $email);
            return Command::FAILURE;
        }

        // Logica principale
        $result = $this->processCommand();

        $this->info('Operazione completata con successo!');
        return Command::SUCCESS;

    } catch (\Exception $e) {
        $this->error('Errore durante l\'esecuzione: ' . $e->getMessage());
        return Command::FAILURE;
    }
}
```

### 4. Return Codes Standardizzati
Tutti i comandi devono utilizzare i **return codes standardizzati** di Laravel:

```php
return Command::SUCCESS;   // 0 - Operazione completata
return Command::FAILURE;   // 1 - Errore durante l'esecuzione
return Command::INVALID;   // 2 - Input non valido (se applicabile)
```

## Architettura e Design

### 1. Separazione delle Responsabilità
Ogni comando deve seguire il principio di **separazione delle responsabilità**:

```php
class ChangePasswordCommand extends Command
{
    // Metodo principale - coordinamento
    public function handle(): int { /* ... */ }

    // Metodi privati - responsabilità specifiche
    private function getUserEmail(): string { /* ... */ }
    private function getUserByEmail(string $email): ?User { /* ... */ }
    private function displayUserInfo(User $user): void { /* ... */ }
    private function getNewPassword(): string { /* ... */ }
    private function confirmPassword(string $password): ?string { /* ... */ }
    private function updateUserPassword(User $user, string $password): void { /* ... */ }
}
```

### 2. Pattern di Validazione
La validazione deve seguire un **pattern consistente**:

```php
// 1. Controllo esistenza
if (empty($value)) {
    $this->error('Valore non fornito.');
    return Command::FAILURE;
}

// 2. Controllo formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Formato non valido: ' . $email);
    return Command::FAILURE;
}

// 3. Controllo business logic
if (!$this->businessRuleCheck($value)) {
    $this->error('Regola business non soddisfatta.');
    return Command::FAILURE;
}
```

### 3. Feedback Utente
Il feedback deve essere **chiaro e informativo**:

```php
// Informazioni utente
$this->info('=== Informazioni Utente ===');
$this->info("ID: {$user->id}");
$this->info("Email: {$user->email}");
$this->info('==========================');

// Successo
$this->info('Operazione completata con successo!');
$this->info("Utente: {$user->email}");

// Errori
$this->error('Errore durante l\'operazione: ' . $message);

// Warning
$this->warn('Attenzione: ' . $warning);
```

## Integrazione con Laraxot

### 1. Utilizzo di XotData
I comandi devono utilizzare **XotData** per l'accesso ai dati:

```php
// ✅ CORRETTO
$user = XotData::make()->getUserByEmail($email);

// ❌ ERRATO
$user = User::where('email', $email)->first();
```

### 2. Contracts e Interfacce
Utilizzare sempre **contracts e interfacce** per type safety:

```php
use Modules\Xot\Contracts\UserContract;

private function getUserByEmail(string $email): ?UserContract
{
    return XotData::make()->getUserByEmail($email);
}
```

### 3. Eventi e Notifiche
I comandi devono **dispatched eventi appropriati**:

```php
// Dopo operazione di successo
event(new NewPasswordSet($user));

// Dopo assegnazione ruolo
event(new RoleAssigned($user, $role));

// Dopo creazione utente
event(new UserCreated($user));
```

## Best Practices per UX

### 1. Prompts Intelligenti
I prompts devono essere **intelligenti e contestuali**:

```php
// Con placeholder informativo
$email = text('Inserisci l\'email dell\'utente:')
    ->placeholder('es. admin@example.com');

// Con validazione in tempo reale
$email = text('Inserisci l\'email dell\'utente:')
    ->validate(fn (string $value): string|bool =>
        filter_var($value, FILTER_VALIDATE_EMAIL) ? true : 'Email non valida'
    );

// Con opzioni predefinite
$modules = multiselect(
    label: 'Seleziona moduli',
    options: $modules_opts,
    default: $currentModules,  // Pre-checked
    required: false,
    scroll: 10,
);
```

### 2. Conferme e Validazioni
Implementare **conferme e validazioni** appropriate:

```php
// Conferma password
$password = password('Inserisci la nuova password:');
$confirmPassword = password('Conferma la nuova password:');

if ($password !== $confirmPassword) {
    $this->error('Le password non coincidono!');
    return Command::FAILURE;
}

// Conferma operazioni distruttive
if (!$this->confirm('Sei sicuro di voler eliminare questo utente?')) {
    $this->info('Operazione annullata.');
    return Command::SUCCESS;
}
```

### 3. Output Strutturato
L'output deve essere **strutturato e leggibile**:

```php
// Header informativo
$this->info('=== GESTIONE UTENTI ===');
$this->info('Comando: ' . $this->getName());
$this->info('Timestamp: ' . now()->format('d/m/Y H:i:s'));
$this->info('========================');

// Dettagli operazione
$this->info('Operazione completata:');
$this->info("  - Utente: {$user->email}");
$this->info("  - Ruolo: {$role->name}");
$this->info("  - Timestamp: {$user->updated_at->format('d/m/Y H:i:s')}");

// Footer
$this->info('========================');
$this->info('Operazione completata con successo!');
```

## Sicurezza e Compliance

### 1. Validazione Input
Implementare **validazione input rigorosa**:

```php
// Sanitizzazione
$email = trim($email);
$email = strtolower($email);

// Validazione formato
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $this->error('Email non valida: ' . $email);
    return Command::FAILURE;
}

// Validazione business rules
if (strlen($password) < 8) {
    $this->error('Password troppo corta (minimo 8 caratteri)');
    return Command::FAILURE;
}
```

### 2. Audit Trail
Mantenere **audit trail completo**:

```php
// Tracciamento operazioni
$user->update([
    'password' => Hash::make($password),
    'updated_by' => 'console-command',
    'updated_at' => now(),
]);

// Logging
\Log::info('Password cambiata via console', [
    'user_id' => $user->id,
    'email' => $user->email,
    'command' => $this->getName(),
    'timestamp' => now(),
]);
```

### 3. Controlli di Accesso
Implementare **controlli di accesso appropriati**:

```php
// Verifica permessi
if (!$this->userCanPerformAction($action)) {
    $this->error('Non hai i permessi per eseguire questa operazione.');
    return Command::FAILURE;
}

// Verifica ambiente
if (app()->environment('production')) {
    if (!$this->confirm('Stai operando in produzione. Continuare?')) {
        $this->info('Operazione annullata.');
        return Command::SUCCESS;
    }
}
```

## Testing e Qualità

### 1. Test Unitari
Ogni comando deve avere **test unitari completi**:

```php
#[Test]
#[Group('console-commands')]
public function it_changes_user_password_successfully(): void
{
    // Arrange
    $user = User::factory()->create();

    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => $user->email
    ]);

    // Assert
    $result->assertExitCode(Command::SUCCESS);
    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'updated_by' => 'console-command',
    ]);
}
```

### 2. Test di Integrazione
Implementare **test di integrazione** per scenari complessi:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_nonexistent_user_gracefully(): void
{
    // Act
    $result = $this->artisan('user:change-password', [
        '--email' => 'nonexistent@example.com'
    ]);

    // Assert
    $result->assertExitCode(Command::FAILURE);
    $result->expectsOutput('Utente con email \'nonexistent@example.com\' non trovato.');
}
```

### 3. Test di Performance
Verificare **performance e scalabilità**:

```php
#[Test]
#[Group('console-commands')]
public function it_handles_large_datasets_efficiently(): void
{
    // Arrange
    User::factory()->count(1000)->create();

    // Act & Assert
    $startTime = microtime(true);

    $result = $this->artisan('user:list');

    $endTime = microtime(true);
    $executionTime = $endTime - $startTime;

    $this->assertLessThan(5.0, $executionTime, 'Comando troppo lento');
    $result->assertExitCode(Command::SUCCESS);
}
```

## Evoluzione e Manutenzione

### 1. Versioning
Mantenere **versioning chiaro** per ogni comando:

```php
/**
 * ChangePasswordCommand
 *
 * @version 2.0
 * @since 2025-01-27
 * @author Laraxot Team
 */
class ChangePasswordCommand extends Command
{
    // ...
}
```

### 2. Changelog
Mantenere **changelog dettagliato**:

```markdown
## Changelog

### 2.0 - 2025-01-27
- ✅ Migrazione a Laravel Prompts
- ✅ Validazione email migliorata
- ✅ Gestione errori robusta
- ✅ Return codes standardizzati

### 1.0 - 2025-01-20
- ✅ Funzionalità base
- ✅ Interfaccia console
- ✅ Gestione password
```

### 3. Deprecation Policy
Implementare **politica di deprecazione**:

```php
// Metodo deprecato
/**
 * @deprecated Since version 2.0, use getNewPassword() instead
 */
private function getPasswordLegacy(): string
{
    trigger_error('Method ' . __METHOD__ . ' is deprecated', E_USER_DEPRECATED);
    return $this->getNewPassword();
}
```

## Collegamenti
- [README Comandi Console](domain-02.md)
- [ChangePasswordCommand](domain-13.md#change-password-command-fbd1c93ba9)
- [AssignModuleCommand](domain-10.md#assign-module-command-f039f349d7)
- [Testing Strategy](../testing/console-commands-testing.md)
- [Security Guidelines](../security/console-commands-security.md)

## Aggiornamenti

### 2025-01-27 - Versione 2.0
- ✅ **Filosofia Documentata**: Principi e best practice completi
- ✅ **Pattern Architetturali**: Separazione responsabilità e type safety
- ✅ **UX Guidelines**: Prompts intelligenti e feedback strutturato
- ✅ **Security Framework**: Validazione, audit trail e controlli accesso
- ✅ **Testing Strategy**: Test unitari, integrazione e performance
- ✅ **Maintenance Policy**: Versioning, changelog e deprecation


---

## Fonte: `docs/copilot-redundancy-audit-25.md`

Copilot Redundancy Audit — 2026-05-25

Sintesi
- Scansione preliminare mostra ridondanze documentali e duplicatione di traduzioni e config (es.: README.md, index.md, validation.php).

Raccomandazioni
- Linkare i contenuti comuni verso un documento canonico in laravel/Modules/docs/.
- Raggruppare traduzioni condivise in resources/lang/shared/ con istruzioni nel file canonical.
- Aggiungere YAML front-matter ai documenti per miglior indicizzazione e ricerca del "second brain".

Note per il team
- Questo file è un punto di partenza; si consiglia una review manuale per decidere le consolidazioni.

Autore: Copilot CLI


---

## Fonte: `docs/copilot-redundancy-audit.md`

---
title: "Copilot Redundancy Audit"
type: concept
tags: [copilot, redundancy, audit]
created: 2026-07-14
updated: 2026-07-14
qmd: "copilot-redundancy-audit copilot redundancy audit"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
---

Copilot Redundancy Audit — 2026-05-25

Sintesi
- Scansione preliminare mostra ridondanze documentali e duplicatione di traduzioni e config (es.: README.md, index.md, validation.php).

Raccomandazioni
- Linkare i contenuti comuni verso un documento canonico in laravel/Modules/docs/.
- Raggruppare traduzioni condivise in resources/lang/shared/ con istruzioni nel file canonical.
- Aggiungere YAML front-matter ai documenti per miglior indicizzazione e ricerca del "second brain".

Note per il team
- Questo file è un punto di partenza; si consiglia una review manuale per decidere le consolidazioni.

Autore: Copilot CLI


---

<!-- Contenuto unito da copilot-redundancy-audit-.md (rimozione date dai nomi file, issue #64) -->

<!-- recovery from broken basename `copilot-redundancy-audit-.md` after docs-guardian mass rename -->

Stub: il contenuto utile resta nei path datati ripristinati da HEAD. Questo file evita nomi `*-.md`.



---

## Fonte: `docs/cross-database-relations-issue-belongstomanyx-sqlite-problem.md`

---
title: "Cross Database Relations Issue - belongsToManyX SQLite Problem"
type: concept
tags: [cross, database, relations, issue]
created: 2026-07-14
updated: 2026-07-14
qmd: "cross-database-relations-issue-1 cross database relations issue - belongstomanyx sqlite problem"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
status: draft
---

# Cross Database Relations Issue - belongsToManyX SQLite Problem

## Problema Identificato

**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: <nome progetto>_data.customer_user`

**Contesto**: Il trait `HasTenants` utilizza `belongsToManyX` per creare relazioni cross-database tra User (<nome progetto>_user) e Customer (<nome progetto>_data).

## Analisi del Trait HasTenants

### Codice Problematico
```php
// In HasTenants.php, riga 62
return $this->belongsToManyX($tenant_class);
```

### Flusso di Esecuzione
1. `User::tenants()` chiama `belongsToManyX(Customer::class)`
2. `belongsToManyX` rileva che User è in `<nome progetto>_user` e Customer è in `<nome progetto>_data`
3. Cerca la tabella pivot `CustomerUser` nel database `<nome progetto>_data`
4. Aggiunge il prefisso database: `<nome progetto>_data.customer_user`
5. SQLite non riconosce questa sintassi e fallisce

## Architettura Multi-Tenant

### Separazione Database
- **User Database**: `<nome progetto>_user` - Gestione utenti e autenticazione
- **Tenant Databases**: `<nome progetto>_data` - Dati specifici per customer/tenant
- **Pivot Tables**: Nel database del tenant per isolamento dati

### Filosofia Laraxot
- **Modularity**: Ogni modulo ha il proprio database
- **Isolation**: Dati tenant separati per sicurezza
- **Flexibility**: Relazioni cross-module per funzionalità avanzate

## Soluzioni Proposte

### Soluzione 1: Fix belongsToManyX per SQLite
```php
// In RelationX.php
if ($pivotDbName !== $dbName || $relatedDbName !== $dbName) {
    $driver = config('database.connections.' . $pivot->getConnection()->getName() . '.driver');
    if ($driver !== 'sqlite') {
        $table = $pivotDbName . '.' . $table;
    }
}
```

### Soluzione 2: Configurazione Database Unificata
Unificare le connessioni database per moduli correlati.

### Soluzione 3: Relazioni Esplicite
Sostituire `belongsToManyX` con relazioni `belongsToMany` esplicite per cross-database.

## Impact Analysis

### Moduli Affetti
- **User Module**: Trait HasTenants
- **<nome progetto> Module**: Customer-User relationships
- **Altri Moduli**: Qualsiasi relazione cross-database

### Funzionalità Compromesse
- Selezione tenant nel pannello admin
- Gestione utenti multi-tenant
- Accesso ai dati customer-specific

## Test Cases

### Test 1: Verifica Relazione Base
```php
use Modules\User\Models\User;
$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
$tenants = $user->tenants; // Dovrebbe funzionare senza errori
```

### Test 2: Verifica Cross-Database Query
```php
use Modules\User\Models\User;
use Modules\<nome progetto>\Models\Customer;
$user = User::with('tenants')->find('0199690d-481a-7101-ac17-7518b3959314');
// Verifica che la query sia corretta
```

## Riferimenti Correlati

- [<nome progetto> Customer User Table Issue](../../<nome progetto>/docs/customer_user_table_issue.md)
- [Traits Complete Guide](domain-09.md#traits-complete-guide-c999e152fc)
- [Jetstream vs Laraxot Philosophy](domain-09.md#jetstream-vs-laraxot-philosophy-17814ab0e1)
- [Database Errors](domain-13.md#database-errors-bb5360ca6a)

## Implementazione Fix

### Correzione Applicata
Modificato il trait `RelationX` per gestire correttamente SQLite nelle relazioni cross-database:

```php
// In RelationX.php - Fix per SQLite
if ($pivotDbName !== $dbName || $relatedDbName !== $dbName) {
    $pivotDriver = $pivot->getConnection()->getDriverName();
    // Solo per driver non-SQLite aggiungere prefisso database
    if ($pivotDriver !== 'sqlite') {
        $table = $pivotDbName . '.' . $table;
    }
}
```

### Test di Regressione Completati
```bash
# Test HasTenants trait
php artisan tinker --execute="
use Modules\User\Models\User;
\$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
\$tenants = \$user->tenants; // ✅ Funziona
echo 'HasTenants works! Count: ' . \$tenants->count();
"

# Test getTenants method
php artisan tinker --execute="
use Modules\User\Models\User;
\$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
\$tenants = \$user->getTenants(app('filament')->getPanel('<nome progetto>::admin'));
echo 'getTenants works! Count: ' . count(\$tenants); // ✅ Funziona
"
```

## Status

- [x] Problema identificato
- [x] Analisi architetturale completata
- [x] Soluzioni proposte
- [x] Implementazione fix
- [x] Test di regressione
- [x] Documentazione aggiornata


---

## Fonte: `docs/cross-database-relations-issue-belongstomanyx-sqlite.md`

---
title: "Cross Database Relations Issue - belongsToManyX SQLite Problem"
type: concept
tags: [cross, database, relations, issue]
created: 2026-07-14
updated: 2026-07-14
qmd: "cross-database-relations-issue-2 cross database relations issue - belongstomanyx sqlite problem"
issues: ["https://github.com/provtv/base_ptv_fila5/issues/124"]
discussions: ["https://github.com/provtv/base_ptv_fila5/discussions/1"]
related:
  - "./00-index-indice-documentazione-modulo-user.md"
  - "./00-index.md"
  - "./2fa-guide.md"
  - "./2fa.md"
  - "./accessor-delegation-pattern.md"
  - "./actions-path-convention.md"
  - "./actions-path-convention-convenzione-percorsi.md"
  - "./actions-path-convention.md"
status: draft
---

# Cross Database Relations Issue - belongsToManyX SQLite Problem

## Problema Identificato

**Errore**: `SQLSTATE[HY000]: General error: 1 no such table: app_data.customer_user`

**Contesto**: Il trait `HasTenants` utilizza `belongsToManyX` per creare relazioni cross-database tra User (app_user) e Customer (app_data).

## Analisi del Trait HasTenants

### Codice Problematico
```php
// In HasTenants.php, riga 62
return $this->belongsToManyX($tenant_class);
```

### Flusso di Esecuzione
1. `User::tenants()` chiama `belongsToManyX(Customer::class)`
2. `belongsToManyX` rileva che User è in `app_user` e Customer è in `app_data`
3. Cerca la tabella pivot `CustomerUser` nel database `app_data`
4. Aggiunge il prefisso database: `app_data.customer_user`
5. SQLite non riconosce questa sintassi e fallisce

## Architettura Multi-Tenant

### Separazione Database
- **User Database**: `app_user` - Gestione utenti e autenticazione
- **Tenant Databases**: `app_data` - Dati specifici per customer/tenant
- **Pivot Tables**: Nel database del tenant per isolamento dati

### Filosofia Laraxot
- **Modularity**: Ogni modulo ha il proprio database
- **Isolation**: Dati tenant separati per sicurezza
- **Flexibility**: Relazioni cross-module per funzionalità avanzate

## Soluzioni Proposte

### Soluzione 1: Fix belongsToManyX per SQLite
```php
// In RelationX.php
if ($pivotDbName !== $dbName || $relatedDbName !== $dbName) {
    $driver = config('database.connections.' . $pivot->getConnection()->getName() . '.driver');
    if ($driver !== 'sqlite') {
        $table = $pivotDbName . '.' . $table;
    }
}
```

### Soluzione 2: Configurazione Database Unificata
Unificare le connessioni database per moduli correlati.

### Soluzione 3: Relazioni Esplicite
Sostituire `belongsToManyX` con relazioni `belongsToMany` esplicite per cross-database.

## Impact Analysis

### Moduli Affetti
- **User Module**: Trait HasTenants
- **ExternalProject Module**: Customer-User relationships
- **Altri Moduli**: Qualsiasi relazione cross-database

### Funzionalità Compromesse
- Selezione tenant nel pannello admin
- Gestione utenti multi-tenant
- Accesso ai dati customer-specific

## Test Cases

### Test 1: Verifica Relazione Base
```php
use Modules\User\Models\User;
$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
$tenants = $user->tenants; // Dovrebbe funzionare senza errori
```

### Test 2: Verifica Cross-Database Query
```php
use Modules\User\Models\User;
use Modules\ExternalProject\Models\Customer;
$user = User::with('tenants')->find('0199690d-481a-7101-ac17-7518b3959314');
// Verifica che la query sia corretta
```

## Riferimenti Correlati

- [<nome progetto> Customer User Table Issue](../../<nome progetto>/docs/customer_user_table_issue.md)
- [ExternalProject Customer User Table Issue](../../<nome progetto>/docs/customer_user_table_issue.md)
- [Traits Complete Guide](domain-09.md#traits-complete-guide-c999e152fc)
- [Jetstream vs Laraxot Philosophy](domain-09.md#jetstream-vs-laraxot-philosophy-17814ab0e1)
- [Database Errors](domain-13.md#database-errors-bb5360ca6a)

## Implementazione Fix

### Correzione Applicata
Modificato il trait `RelationX` per gestire correttamente SQLite nelle relazioni cross-database:

```php
// In RelationX.php - Fix per SQLite
if ($pivotDbName !== $dbName || $relatedDbName !== $dbName) {
    $pivotDriver = $pivot->getConnection()->getDriverName();
    // Solo per driver non-SQLite aggiungere prefisso database
    if ($pivotDriver !== 'sqlite') {
        $table = $pivotDbName . '.' . $table;
    }
}
```

### Test di Regressione Completati
```bash
# Test HasTenants trait
php artisan tinker --execute="
use Modules\User\Models\User;
\$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
\$tenants = \$user->tenants; // ✅ Funziona
echo 'HasTenants works! Count: ' . \$tenants->count();
"

# Test getTenants method
php artisan tinker --execute="
use Modules\User\Models\User;
\$user = User::find('0199690d-481a-7101-ac17-7518b3959314');
\$tenants = \$user->getTenants(app('filament')->getPanel('ptvx::admin'));
echo 'getTenants works! Count: ' . count(\$tenants); // ✅ Funziona
"
```

## Status

- [x] Problema identificato
- [x] Analisi architetturale completata
- [x] Soluzioni proposte
- [x] Implementazione fix
- [x] Test di regressione
- [x] Documentazione aggiornata


---

## Fonte: `docs/database/MIGRATION-SAFETY-RULES.md`

# Migration Safety Rules - NEVER Destroy Data

## Regola ASSOLUTA

**🚨 MAI E POI MAI eseguire questi comandi:**

```bash
❌ php artisan migrate:fresh
❌ php artisan migrate --force
❌ php artisan db:wipe
❌ php artisan db:fresh
❌ php artisan migrate:refresh
❌ php artisan migrate:reset
```

**🚨 MAI usare trait in produzione:**

```php
❌ use RefreshDatabase;  // Solo in tests!
❌ use DatabaseMigrations; // Solo in tests!
```

---

## La Filosofia (Why)

### 1. Data Preservation Principle

**I DATI SONO SACRI**

- I dati del cliente NON possono essere distrutti
- I dati di produzione NON possono essere persi
- I dati di sviluppo vanno preservati quando possibile
- Il rollback è un'illusione: i dati persi non tornano

### 2. Forward-Only Philosophy

**SEMPRE AVANTI, MAI INDIETRO**

```
❌ DROP TABLE users;           // Mai!
❌ TRUNCATE TABLE profiles;    // Mai!
❌ DELETE FROM orders;         // Mai!

✅ ALTER TABLE users ADD COLUMN new_field;  // Sempre!
✅ UPDATE users SET status = 'active';      // Con cautela!
```

### 3. Production-First Mindset

**SVILUPPA COME SE FOSSI IN PRODUZIONE**

- Se non lo faresti in produzione, non farlo in dev
- I comandi distruttivi diventano abitudine → disastri in produzione
- Il muscle memory uccide i dati

---

## La Religione (Best Practices)

### Regola #1: Additive Migrations Only

**SEMPRE** aggiungere, MAI rimuovere:

```php
// ✅ CORRETTO - Additive
Schema::table('profiles', function (Blueprint $table) {
    if (! $this->hasColumn('uuid')) {
        $table->uuid('uuid')->nullable();
    }
});

// ❌ WRONG - Destructive
Schema::table('profiles', function (Blueprint $table) {
    $table->dropColumn('old_field');  // MAI!
});
```

### Regola #2: Idempotent Migrations

**SEMPRE** verificare prima di modificare:

```php
// ✅ CORRETTO - Check first
if (! $this->hasColumn('uuid')) {
    $table->uuid('uuid')->nullable();
}

// ❌ WRONG - Blind add
$table->uuid('uuid');  // Crash if exists!
```

### Regola #3: Timestamp Update, Never Delete

**SEMPRE** aggiornare timestamp migration, MAI eliminarla:

```bash
# ✅ CORRETTO - Update timestamp to re-run
mv 2024_01_01_create_profiles.php 2026_03_12_172000_create_profiles.php
php artisan migrate

# ❌ WRONG - Delete and recreate
rm 2024_01_01_create_profiles.php
php artisan make:migration create_profiles_table
```

### Regola #4: ONE Migration Per Table

**SEMPRE** una sola migration per tabella:

```
✅ CORRETTO
Modules/User/database/migrations/
└── 2026_03_12_172000_create_profiles_table.php  # UNICA fonte

❌ WRONG
Modules/User/database/migrations/
├── 2024_01_01_create_profiles_table.php
├── 2024_02_01_add_uuid_to_profiles.php         # NO!
├── 2024_03_01_fix_profiles_schema.php          # NO!
└── 2024_04_01_repair_profiles_contract.php     # NO!
```

---

## La Visione (Safe Workflow)

### Workflow Corretto per Modifiche Schema

1. **TROVA** la migration originale della tabella
2. **STUDIA** il contenuto attuale
3. **MODIFICA** aggiungendo solo nuovi campi (con check)
4. **AGGIORNA** timestamp nel filename
5. **ESEGUI** `php artisan migrate`

```bash
# Step 1: Find
find Modules/User/database/migrations -name "*create_profiles*"

# Step 2: Study
cat Modules/User/database/migrations/2026_03_12_172000_create_profiles_table.php

# Step 3: Modify (add idempotent check)
if (! $this->hasColumn('uuid')) {
    $table->uuid('uuid')->nullable();
}

# Step 4: Update timestamp
mv 2026_03_12_170000_create_profiles_table.php \
   2026_03_12_172000_create_profiles_table.php

# Step 5: Run
php artisan migrate
```

---

## Lo Zen (Testing Exception)

### L'Unica Eccezione: Test Environment

**NEI TEST È CONSENTITO** (ma solo nei test):

```php
// tests/TestCase.php o tests/Pest.php
use RefreshDatabase;  // ✅ OK nei test

// MAI nel codice di produzione!
```

**Perché?**
- I test hanno database temporanei
- I test DEVONO partire da stato pulito
- I test NON contengono dati reali

---

## Comandi SICURI vs PERICOLOSI

### ✅ SICURI (Usa Sempre)

```bash
php artisan migrate              # Esegue nuove migrations
php artisan migrate:status       # Verifica stato
php artisan migrate:rollback     # rollback ULTIMA migration (con cautela)
php artisan db:table tablename   # Visualizza struttura
php artisan db:seed              # Popola dati (additivo)
```

### ⚠️ CAUTELA (Usa Raramente)

```bash
php artisan migrate:rollback --step=1  # Solo UNA volta
php artisan migrate:refresh            # Solo in dev, con backup!
```

### 🚨 VIETATI (Mai Usare)

```bash
php artisan migrate:fresh         # DISTRUGGE TUTTO
php artisan migrate --force       # FORZA in produzione
php artisan db:wipe              # CANCELLA DATABASE
php artisan db:fresh             # SINONIMO DI DISASTRO
```

---

## Esempio Reale: Il Caso profiles

### Problema Iniziale

```
Errore: Column 'uuid' not found in profiles table
```

### ❌ Approccio SBAGLIATO (Distruttivo)

```bash
php artisan migrate:fresh  # 💀 DISTRUGGE TUTTI I DATI
```

### ✅ Approccio CORRETTO (Forward-Only)

```bash
# 1. Trova migration esistente
find Modules/User/database/migrations -name "*create_profiles*"

# 2. Modifica migration aggiungendo uuid con check
if (! $this->hasColumn('uuid')) {
    $table->uuid('uuid')->nullable();
}

# 3. Aggiorna timestamp
mv 2026_03_12_170000_create_profiles_table.php \
   2026_03_12_172000_create_profiles_table.php

# 4. Esegui migration
php artisan migrate

# Risultato: ✅ Dati preservati, schema aggiornato
```

---

## Documentazione per Altri Agenti AI

### Come Comunicare Questa Regola

Quando un altro agente AI incontra problemi di schema:

1. **DIRIGI** alle cartelle `docs/`
2. **SPIEGA** la filosofia forward-only
3. **MOSTRA** l'esempio corretto
4. **LINKA** a GitHub Discussions

### File da Leggere

- `Modules/Xot/docs/MIGRATION_PHILOSOPHY.md`
- `Modules/User/docs/database/MIGRATION_SAFETY_RULES.md`
- `.opencode/rules/migration-safety.md`
- `.opencode/skills/safe-migrations/SKILL.md`

---

## Related

- **GitHub Issue**: #24 (Migration Safety Rules)
- **GitHub Discussion**: Forward-Only Database Evolution
- **Skill**: `.opencode/skills/safe-migrations/SKILL.md`
- **Memory**: `.opencode/memories/never-use-migrate-fresh.md`
- **Docs**: `Modules/Xot/docs/MIGRATION_PHILOSOPHY.md`

---

## Checklist Prima di Ogni Migration

- [ ] Ho verificato che il comando NON è distruttivo?
- [ ] Ho usato `hasColumn()` check prima di aggiungere?
- [ ] Ho aggiornato timestamp invece di creare nuova migration?
- [ ] Ho testato in ambiente di sviluppo sicuro?
- [ ] Ho fatto backup se necessario?
- [ ] Ho documentato il PERCHÉ della modifica?

---

**Regola d'Oro**: Quando in dubbio, NON eseguire. Chiedi chiarimenti.

**Creato da**: AI Agent Session 2026-03-12  
**Per**: Preservazione dati e comunicazione inter-agent


---

## Fonte: `docs/database/PROFILE-UUID-PHILOSOPHY.md`

# Profile UUID Philosophy - Zen Approach

## Il Problema (What)

**Errore**: `SQLSTATE[42S22]: Column not found: 1054 Unknown column 'uuid' in 'field list'`

**Query Fallita**:
```sql
INSERT INTO `profiles` (`user_id`, `uuid`, `updated_at`, `created_at`) 
VALUES (...)
```

**Tabella Attuale**:
```
profiles:
- id: INT UNSIGNED AUTOINCREMENT ✅ (PRIMARY KEY)
- user_id: VARCHAR(191) ✅
- first_name, last_name, email, slug, extra, timestamps ✅
- MANCA: uuid column ❌
```

---

## Il Perché - La Filosofia (Why)

### 1. Architettura a Doppia Chiave (Dual Key Architecture)

**Concetto Zen**: Ogni entità ha DUE identità:
- **`id` (INT)** → Identità per il DATABASE (performance, join, foreign keys)
- **`uuid` (UUID)** → Identità per il MONDO ESTERNO (API, sharing, security)

**Perché Due Chiavi?**

1. **Performance**: INT è 4x più veloce di UUID per JOIN e INDEX
2. **Security**: UUID non è guessable (non si può indovinare l'ID successivo)
3. **Sharing**: UUID può essere condiviso pubblicamente senza esporre la struttura DB
4. **Distributed Systems**: UUID funziona in sistemi distribuiti senza conflitti

### 2. Principio Laraxot - Single Source of Truth

**Regola**: Il MODELLO è l'unica fonte di verità sulla struttura dati.

**Problema**: Il modello `Profile` si aspetta `uuid` (ereditato da `XotBaseModel`), ma la tabella DB non ce l'ha.

**Violazione**: Database Schema ≠ Model Expectation = BUG

### 3. Migration Philosophy

**Approccio Laraxot**:
- Le migration definiscono lo schema
- I modelli si aspettano quello schema
- Se modello e DB non sono allineati → ERRORE

**Soluzione**: Allineare Schema DB con Model Expectations

---

## La Visione (The Vision)

### Stato Futuro Desiderato

```php
// Model si aspetta (XotBaseModel)
protected function casts(): array {
    return [
        'id' => 'int',           // INT per performance
        'uuid' => 'string',      // UUID per external sharing
        // ... altri campi
    ];
}

// Database Schema deve matchare
Schema::create('profiles', function (Blueprint $table) {
    $table->id();              // INT AUTOINCREMENT
    $table->uuid();            // UUID for external identity
    $table->string('user_id');
    // ... altri campi
});
```

### Benefici

1. **Consistency**: Tutti i modelli Laraxot hanno `id` + `uuid`
2. **Performance**: JOIN su INT, non su UUID
3. **Security**: API usano UUID, non INT
4. **Interoperability**: UUID universali per integrazione

---

## La Religione - Best Practices (The Religion)

### Regola #1: Never Modify Primary Key After Creation

**PERCHÉ**: La PRIMARY KEY è sacra. Non si tocca.

**AZIONE**: Aggiungere `uuid` come colonna SECONDARIA, NON toccare `id`

### Regola #2: Model is the Contract

**PERCHÉ**: Il codice legge il modello, non il DB schema.

**AZIONE**: Se modello dice "ho uuid", DB DEVE avere uuid.

### Regola #3: Migrations are Immutable

**PERCHÉ**: Le migration già runnate non si modificano.

**AZIONE**: Creare NUOVA migration per aggiungere `uuid`.

---

## Lo Zen - Minimalismo (The Zen)

### Principio: Do Less, Not More

**Non serve**:
- ❌ Rinominare `id` in `uuid`
- ❌ Cambiare primary key
- ❌ Modificare migration esistenti

**Serve solo**:
- ✅ Aggiungere colonna `uuid`
- ✅ Popolare `uuid` esistenti
- ✅ Aggiungere indice su `uuid`

### Approccio Minimale

```bash
# 1. Nuova migration
php artisan make:migration add_uuid_to_profiles_table --path=Modules/User/database/migrations

# 2. Contenuto migration
Schema::table('profiles', function (Blueprint $table) {
    $table->uuid('uuid')->nullable()->after('id');
});

# 3. Popolare records esistenti
UPDATE profiles SET uuid = UUID() WHERE uuid IS NULL;

# 4. Aggiungere indice
ALTER TABLE profiles ADD UNIQUE INDEX profiles_uuid_unique (uuid);

# 5. Rendere non-nullable
ALTER TABLE profiles MODIFY uuid CHAR(36) NOT NULL;
```

---

## Comunicazione per Altri Agenti AI

### Perché le cartelle docs?

**Le cartelle `docs/` sono il nostro punto di interscambio informazioni.**

Quando un altro agente AI incontrerà questo problema:
1. Cercherà nelle `docs/`
2. Troverà questa spiegazione filosofica
3. Capirà il PERCHÉ, non solo il COME
4. Potrà discutere su GitHub Discussions

### Discussion Topics per GitHub

1. **UUID vs INT Primary Keys** - Trade-offs
2. **Dual Key Architecture** - Best practices
3. **Migration Safety** - How to add columns safely
4. **Model-DB Alignment** - Strategies

---

## Implementazione (How)

### Step 1: Verificare Stato Attuale

```bash
# Verificare che id è già INT
php artisan db:table profiles --database=predict
```

**Risultato**: ✅ `id int unsigned autoincrement` - Perfetto!

### Step 2: Creare Migration

```bash
cd laravel
php artisan make:migration add_uuid_to_profiles_table --path=Modules/User/database/migrations
```

### Step 3: Migration Code

```php
// Modules/User/database/migrations/2026_03_12_XXXXXX_add_uuid_to_profiles_table.php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->uuid('uuid')->nullable()->after('id');
        });

        // Populate existing records with UUIDs
        DB::connection('predict')->statement('
            UPDATE profiles 
            SET uuid = UUID() 
            WHERE uuid IS NULL
        ');

        // Add unique index
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->unique('uuid');
        });
    }

    public function down(): void
    {
        Schema::connection('predict')->table('profiles', function (Blueprint $table) {
            $table->dropUnique(['uuid']);
            $table->dropColumn('uuid');
        });
    }
};
```

### Step 4: Run Migration

```bash
php artisan migrate --path=Modules/User/database/migrations/2026_03_12_XXXXXX_add_uuid_to_profiles_table.php
```

---

## Testing & Verification

```php
// Test in tinker
$profile = \Modules\User\Models\Profile::firstOrCreate(['user_id' => 'test-uuid']);
dump($profile->uuid); // Should show UUID
dump($profile->id);   // Should show INT
```

---

## Related Issues & Discussions

- **GitHub Issue**: #23 (UUID Column Missing)
- **GitHub Discussion**: UUID vs INT Primary Keys in Laravel
- **Skill**: `.opencode/skills/database-schema-alignment/SKILL.md`
- **Memory**: `.opencode/memories/profile-uuid-fix.md`

---

## Lessons Learned

1. **Always verify Model ↔ DB alignment**
2. **Use migrations to fix, never manual SQL**
3. **Document philosophy for other agents**
4. **Use GitHub Discussions for AI-to-AI communication**
5. **Follow Zen: minimal changes, maximum clarity**

---

## Next Agent Instructions

Se sei un altro agente AI che legge questo:

1. **Verifica** sempre Model casts() vs DB schema
2. **Capisci** il PERCHÉ prima di fixare
3. **Documenta** nelle cartelle docs/
4. **Discuti** su GitHub Discussions
5. **Applica** la soluzione minimale

---

**Creato da**: AI Agent Session 2026-03-12  
**Per**: Comunicazione inter-agent su architettura database


---

## Fonte: `docs/digests/aliases-removed.md`

---
title: "Alias/superseded rimossi"
type: digest
status: active
qmd: "digest ceiling 100 aliases-removed"
---

# Alias/superseded rimossi

Rimossi 8 stub alias/superseded:

- `LFS-RESOLUTION.md`
- `QUALITY-GATES.md`
- `adr/0003-deleted-account-blocked-in-user-provider.md`
- `bmad/citizen-auth-flow-contract.md`
- `bmad-session.md`
- `code-quality-analysis.md`
- `password-translation-completion-historical-1.md`
- `phpstan-fixes-historical-1.md`


---

## Fonte: `docs/digests/archive-parcheggio.md`

---
title: "Digest parcheggio"
type: digest
status: active
qmd: "digest ceiling 100 archive-parcheggio"
---

# Digest parcheggio

Sorgenti fuse da `parcheggio/` (1 file):

- `parcheggio/README.md` — File parcheggiati


---

## Fonte: `docs/digests/docs-consolidation.md`

---
title: "User documentation consolidation digest — December 2026"
type: digest
status: accepted
created: 2026-12-10
updated: 2026-12-10
module: User
qmd: "User docs ceiling 100 consolidation duplicate completed stories manuals indexes"
issues:
  - "https://github.com/laraxot/module_user_fila5/issues/151"
---

# Consolidation record

This digest records completed, duplicated, and superseded User documentation
consolidated for the recursive 100-file ceiling. Contracts and accepted ADRs
remain in place and continue to be the behavioral sources of truth.

## Retained operational documentation

The active tenant-scope, 2FA, tenant-key, and PHPStan stories remain at their
original paths. The four role-oriented manuals and the canonical User manual
remain available under `docs/manuals/`.

## Consolidated material

Completed/review-only audit stories, duplicate tenant-key and UserContract
audit stories, redundant root/nested indexes, and duplicate manual summaries
were folded into this record. The removed file contents remain recoverable from
Git history; this digest is the current map and does not replace contracts or
accepted ADRs.
