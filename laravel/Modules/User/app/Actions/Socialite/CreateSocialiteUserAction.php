<?php

declare(strict_types=1);
/**
 * @see https://github.com/DutchCodingCompany/filament-socialite
 */

namespace Modules\User\Actions\Socialite;

// use DutchCodingCompany\FilamentSocialite\FilamentSocialite;
use Laravel\Socialite\Contracts\User as SocialiteUserContract;
use Modules\User\Models\SocialiteUser;
use Modules\User\Models\SsoProvider;
use Modules\Xot\Contracts\UserContract;
use Spatie\QueueableAction\QueueableAction;

/**
 * @see docs/contracts/create-socialite-user-action.md
 *
 * @contract docs/contracts/create-socialite-user-action.md
 */
class CreateSocialiteUserAction
{
    use QueueableAction;

    public function __construct(
        private readonly SocialiteUser $socialiteUserModel,
    ) {}

    /**
     * Execute the action.
     */
    public function execute(string $provider, SocialiteUserContract $oauthUser, UserContract $user): SocialiteUser
    {
        $providerId = $oauthUser->getId();
        $email = $oauthUser->getEmail();
        $attributes = [
            'user_id' => $user->getKey(),
            // Nome provider salvato canonico, come sso_providers.name:
            // il lookup del login successivo lo ritrova senza dipendere
            // da maiuscole o bordi del chiamante (#122, tredicesimo giro).
            'provider' => SsoProvider::normalizeProviderName($provider),
            // Spazi ai bordi non sono parte dell'identita' provider: salvati
            // cosi', il login successivo con l'id pulito non ritrovava il
            // collegamento (#122, undicesimo giro).
            'provider_id' => is_string($providerId) ? SsoProvider::trimUnicodeBorders($providerId) : $providerId,
            'name' => $oauthUser->getName(),
            // 'nickname' => $oauthUser->getNickname(),
            'email' => is_string($email) ? SsoProvider::normalizeEmail($email) : $email,
            'avatar' => $oauthUser->getAvatar(),
        ];

        return $this->socialiteUserModel->create(attributes: $attributes);
    }
}
