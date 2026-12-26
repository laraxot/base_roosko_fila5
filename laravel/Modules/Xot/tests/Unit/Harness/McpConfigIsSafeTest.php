<?php

declare(strict_types=1);

use PHPUnit\Framework\Assert;

use function Safe\file_get_contents;
use function Safe\json_decode;
use function Safe\parse_url;
use function Safe\preg_match;

/*
 * `.mcp.json` della radice e' versionato e le sessioni degli agenti girano con i permessi saltati: nessun prompt ferma
 * un tool che muove soldi. La sicurezza sta quindi nel file: niente segreti, versioni fisse, host remoti solo ufficiali,
 * Kraken solo nei gruppi simulati. Source-level (niente app): legge solo il JSON.
 */

const MCP_ALLOWED_COMMANDS = ['qmd', 'npx', 'php', 'kraken-mcp'];

/** Solo gli endpoint ufficiali dei vendor degli exchange (OAuth; mai chiavi nel file). */
const MCP_ALLOWED_REMOTE_HOSTS = [
    'mcp.public-api.etoro.com',
    'agent.binance.com',
    'agents.coinbase.com',
];

/** Gruppi di `kraken-mcp -s`: `market` e' pubblico, `paper` e' il simulatore. Tutto il resto puo' toccare un conto vero. */
const MCP_KRAKEN_SAFE_GROUPS = ['market', 'paper'];

function mcpConfigPath(): string
{
    return dirname(__DIR__, 6).'/.mcp.json';
}

/** @return array<string, array<mixed>> */
function mcpConfiguredServers(): array
{
    $decoded = json_decode(file_get_contents(mcpConfigPath()), true);
    $declared = is_array($decoded) && is_array($decoded['mcpServers'] ?? null) ? $decoded['mcpServers'] : [];
    $servers = [];

    foreach ($declared as $name => $server) {
        if (is_string($name) && is_array($server)) {
            $servers[$name] = $server;
        }
    }

    return $servers;
}

/** Parte di un URL ('host' o 'scheme'); stringa vuota se manca. */
function mcpUrlPart(mixed $url, string $part): string
{
    $parts = is_string($url) ? parse_url($url) : null;
    $value = is_array($parts) ? ($parts[$part] ?? null) : null;

    return is_string($value) ? $value : '';
}

it('has no secrets and no machine-specific absolute paths in .mcp.json', function (): void {
    $raw = file_get_contents(mcpConfigPath());
    $problems = [];

    foreach (['/-----BEGIN [A-Z ]*PRIVATE KEY-----/', '/eyJ[A-Za-z0-9_-]{10,}\./', '/\b[A-Fa-f0-9]{32,}\b/'] as $pattern) {
        if (preg_match($pattern, $raw) === 1) {
            $problems[] = 'valore che sembra un segreto ('.$pattern.')';
        }
    }

    foreach (mcpConfiguredServers() as $name => $server) {
        foreach (['env', 'headers'] as $block) {
            $values = is_array($server[$block] ?? null) ? $server[$block] : [];
            foreach ($values as $key => $value) {
                $reference = is_string($value) && preg_match('/^\$\{[A-Z0-9_]+(:-[^}]*)?\}$/', $value) === 1;
                if (! $reference && ! ($block === 'env' && $key === 'APP_ENV')) {
                    $problems[] = $name.'.'.$block.'.'.$key.' deve essere un riferimento ${VAR}, non un valore';
                }
            }
        }

        // `cwd` non e' un campo documentato di .mcp.json: il percorso si ricava da ${CLAUDE_PROJECT_DIR:-.}.
        if (array_key_exists('cwd', $server)) {
            $problems[] = $name.': `cwd` non e\' documentato in .mcp.json, usa ${CLAUDE_PROJECT_DIR:-.} negli argomenti';
        }

        foreach (is_array($server['args'] ?? null) ? $server['args'] : [] as $arg) {
            if (is_string($arg) && str_starts_with($arg, '/')) {
                $problems[] = $name.': percorso assoluto "'.$arg.'" (il file e\' versionato)';
            }
        }
    }

    Assert::assertSame([], $problems);
})->skip(fn (): bool => ! is_file(mcpConfigPath()), '.mcp.json assente in questo checkout');

it('runs only known commands and pins every npx package to an exact version', function (): void {
    $problems = [];

    foreach (mcpConfiguredServers() as $name => $server) {
        if (isset($server['url'])) {
            continue;
        }

        $command = is_string($server['command'] ?? null) ? $server['command'] : '';
        if (! in_array($command, MCP_ALLOWED_COMMANDS, true)) {
            $problems[] = $name.': comando "'.$command.'" non in lista';

            continue;
        }

        if ($command !== 'npx') {
            continue;
        }

        $args = array_values(array_filter(is_array($server['args'] ?? null) ? $server['args'] : [], is_string(...)));
        $package = collect($args)->first(fn (string $arg): bool => ! str_starts_with($arg, '-'));
        if (! is_string($package) || preg_match('/^(@[^\/@]+\/)?[^@\/]+@\d+\.\d+\.\d+$/', $package) !== 1) {
            $problems[] = $name.': il pacchetto npx deve avere versione esatta (@x.y.z), trovato "'.(is_string($package) ? $package : '').'"';
        }
    }

    Assert::assertSame([], $problems);
})->skip(fn (): bool => ! is_file(mcpConfigPath()), '.mcp.json assente in questo checkout');

it('allows remote servers only on the official exchange hosts, over https and typed http', function (): void {
    $problems = [];

    foreach (mcpConfiguredServers() as $name => $server) {
        if (! isset($server['url'])) {
            continue;
        }

        $host = mcpUrlPart($server['url'], 'host');
        $scheme = mcpUrlPart($server['url'], 'scheme');

        if ($scheme !== 'https' || ! in_array($host, MCP_ALLOWED_REMOTE_HOSTS, true)) {
            $problems[] = $name.': host remoto non ufficiale o non https ('.(is_string($server['url']) ? $server['url'] : '').')';
        }

        if (($server['type'] ?? null) !== 'http') {
            $problems[] = $name.': serve `"type": "http"`';
        }
    }

    Assert::assertSame([], $problems);
})->skip(fn (): bool => ! is_file(mcpConfigPath()), '.mcp.json assente in questo checkout');

it('starts kraken-mcp only with the public and simulated groups', function (): void {
    $kraken = mcpConfiguredServers()['kraken'] ?? null;
    Assert::assertIsArray($kraken, 'manca il server `kraken`');

    $args = array_values(array_filter(is_array($kraken['args'] ?? null) ? $kraken['args'] : [], is_string(...)));
    $position = array_search('-s', $args, true);

    // Senza `-s` kraken-mcp parte con account e workspace: la selezione deve essere esplicita.
    Assert::assertNotFalse($position, '`-s` obbligatorio: il default include account e workspace');
    Assert::assertNotContains('--allow-dangerous', $args);

    $groups = explode(',', $args[$position + 1] ?? '');
    Assert::assertSame([], array_values(array_diff($groups, MCP_KRAKEN_SAFE_GROUPS)), 'gruppi non ammessi: solo market e paper');
})->skip(fn (): bool => ! is_file(mcpConfigPath()), '.mcp.json assente in questo checkout');

it('covers the four exchanges and the in-repo read-only trade server', function (): void {
    $servers = mcpConfiguredServers();
    $hosts = array_values(array_map(fn (array $server): string => mcpUrlPart($server['url'] ?? null, 'host'), $servers));

    Assert::assertArrayHasKey('trade', $servers, 'manca il server `trade` (laravel/mcp, sola lettura)');
    Assert::assertArrayHasKey('kraken', $servers);
    Assert::assertContains('mcp.public-api.etoro.com', $hosts, 'manca eToro');
    Assert::assertContains('agent.binance.com', $hosts, 'manca Binance');
    Assert::assertContains('agents.coinbase.com', $hosts, 'manca Coinbase');
})->skip(fn (): bool => ! is_file(mcpConfigPath()), '.mcp.json assente in questo checkout');
