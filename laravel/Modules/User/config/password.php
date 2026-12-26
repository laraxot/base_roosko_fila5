<?php

declare(strict_types=1);

/*
 * QUESTO FILE NON E' LA POLICY CHE GIRA.
 *
 * `Modules\User\Datas\PasswordData::make()` non legge `config()`: carica
 * `config/<tenant>/password.php` (GetTenantConfigArrayAction) e, se manca, usa i default
 * del costruttore. Nel repo quel file di tenant non esiste, quindi vale quanto scritto qui
 * sotto, che e' una copia dei default di PasswordData (provata il 2026-12-01 con
 * `PasswordData::make()` a runtime). Per cambiare la policy di un gestore si crea il file
 * di tenant; se si cambia un default nel costruttore, si aggiorna anche questo elenco.
 *
 * Prima diceva min 6 e tutto spento, e chi lo leggeva (offerta di gara compresa) ne
 * concludeva una policy debole che in realta' non c'era.
 *
 * Rif: module_quaeris_fila5#76, REQ-33.
 */
return [
    'otp_expiration_minutes' => 5, // Durata in minuti della validità della password temporanea
    'otp_length' => 6, // Lunghezza del codice OTP
    'expires_in' => 60, // The number of days before the password expires.
    'min' => 8, // The minimum size of the password.
    'mixedCase' => true, // If the password requires at least one uppercase and one lowercase letter.
    'letters' => true, // If the password requires at least one letter.
    'numbers' => true, // If the password requires at least one number.
    'symbols' => true, // If the password requires at least one symbol.
    'uncompromised' => true, // If the password should not have been compromised in data leaks.
    'compromisedThreshold' => 0, // The number of times a password can appear in data leaks before being considered compromised.
];

/*
 * $inputs = [
 * 'email'    => 'foo',
 * 'password' => 'bar',
 * ];
 *
 * $rules = [
 * 'email'    => 'required|email',
 * 'password' => [
 * 'required',
 * 'string',
 * 'min:10',             // must be at least 10 characters in length
 * 'regex:/[a-z]/',      // must contain at least one lowercase letter
 * 'regex:/[A-Z]/',      // must contain at least one uppercase letter
 * 'regex:/[0-9]/',      // must contain at least one digit
 * 'regex:/[@$!%*#?&]/', // must contain a special character
 * ],
 * ];
 *
 * $validation = \Validator::make( $inputs, $rules );
 *
 * if ( $validation->fails() ) {
 * print_r( $validation->errors()->all() );
 * }
 */
