<?php

declare(strict_types=1);

namespace Modules\Notify\Actions;

use Exception;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Notifications\Messages\MailMessage;
use Modules\Notify\Actions\NotifyTheme\Get;
use Modules\Notify\Datas\AttachmentData;
use Modules\Notify\Datas\NotifyThemeData;
use Spatie\QueueableAction\QueueableAction;

use function Safe\mb_convert_encoding;

/**
 * @see docs/contracts/build-mail-message-action.md
 *
 * @contract docs/contracts/build-mail-message-action.md
 */
class BuildMailMessageAction
{
    use QueueableAction;

    /**
     * @param  array<string, mixed>  $view_params
     * @param  array<int, AttachmentData>|null  $attachments
     */
    public function execute(
        string $name,
        Model $model,
        array $view_params = [],
        ?array $attachments = null,
    ): MailMessage {
        /** @var array<string, mixed> $view_params */
        $view_params = array_merge($model->toArray(), $view_params);

        $type = 'email';

        /** @var NotifyThemeData $theme */
        $theme = app(Get::class)->execute($name, $type, $view_params);
        $view_html = 'notify::email';
        // Senza questo fallback il mittente puo' essere null (NotifyThemeData::$from_email e'
        // ?string e view_params puo' non avere la chiave), e MailMessage::from() vuole una string:
        // l'annotazione @var string che c'era prima nascondeva il caso a PHPStan, lasciando
        // passare un TypeError a runtime. Se manca anche mail.from.address e' un errore di
        // configurazione, e va detto qui invece di arrivare rotto a Symfony Mailer.
        $fromAddressCandidate = $theme->view_params['from_email'] ?? $theme->from_email ?? config('mail.from.address');
        if (! is_string($fromAddressCandidate) || $fromAddressCandidate === '') {
            throw new Exception('Mittente email assente: valorizzare from_email sul tema "'.$name.'" oppure mail.from.address');
        }
        $fromAddress = $fromAddressCandidate;
        /** @var string|null $fromName */
        $fromName = $theme->view_params['from'] ?? $theme->from;
        /** @var string $subject */
        $subject = $view_params['subject'] ?? $theme->subject;

        $bodyHtml = $this->decodeRichText($theme->body_html);
        $subject = $this->decodeRichText($subject);
        $viewParams = $theme->view_params;
        $viewParams['body_html'] = $bodyHtml;
        $viewParams['subject'] = $subject;

        $email = (new MailMessage)
            ->from($fromAddress, $fromName)
            ->subject($subject)
            ->view($view_html, $viewParams);

        if (is_array($attachments)) {
            foreach ($attachments as $attachment) {
                $email = $email->attach($attachment->path, ['as' => $attachment->as, 'mime' => $attachment->mime]);
            }
        }

        return $email;
    }

    private function decodeRichText(?string $content): string
    {
        if ($content === null) {
            return '';
        }

        $decoded = (string) html_entity_decode($content, ENT_QUOTES | ENT_HTML5, 'UTF-8');

        if (! mb_check_encoding($decoded, 'UTF-8') || str_contains($decoded, 'Ã') || str_contains($decoded, 'Â')) {
            $converted = mb_convert_encoding($decoded, 'UTF-8', 'ISO-8859-1');
            $decoded = is_string($converted) ? $converted : '';
        }

        return $decoded;
    }
}
