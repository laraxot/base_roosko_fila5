<?php

declare(strict_types=1);
?>
<x-filament-panels::page>
    <x-filament::section>
        <x-slot name="heading">
            {{ __('notify::send_email.sections.page.title') }}
        </x-slot>

        <x-slot name="description">
            {{ __('notify::send_email.sections.page.description') }}
        </x-slot>

        <form wire:submit="sendEmail">
            {{ $this->emailForm }}
            {{-- Nessun $error_message qui: nessuna delle sei pagine che usano questa vista
                 (SendEmail, SendEmailPage, TestSmtpPage, SendAwsEmailPage, SendSpatieEmailPage,
                 SendTelegram) definisce quella proprieta', quindi la riga stampava sempre il
                 letterale '--'. L'esito dell'invio passa da FilamentNotification. --}}
            <x-filament::actions :actions="$this->getEmailFormActions()" />

            <x-filament::loading-indicator class="h-5 w-5" wire:loading wire:target="sendEmail" />
        </form>
    </x-filament::section>
</x-filament-panels::page>
