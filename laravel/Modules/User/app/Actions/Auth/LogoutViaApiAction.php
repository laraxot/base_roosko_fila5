<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\User\Actions\Socialite\LogoutUserAction;
use Modules\Xot\Contracts\UserContract;
use Modules\Xot\Datas\JsonResponseData;
use Spatie\QueueableAction\QueueableAction;

/**
 * Ingresso della rotta GET /api/v2/logout: revoca i token dell'utente autenticato.
 */
class LogoutViaApiAction
{
    use QueueableAction;

    public function execute(Request $request): JsonResponse
    {
        $user = $request->user();
        if (! $user instanceof UserContract) {
            throw new \InvalidArgumentException('L\'utente deve implementare l\'interfaccia UserContract');
        }

        app(LogoutUserAction::class)->execute($user);

        $userId = $user->getAuthIdentifier();
        if (! \is_string($userId) && ! \is_int($userId)) {
            throw new \UnexpectedValueException('['.__LINE__.']['.class_basename($this).']');
        }

        // Messaggio stabile per i client API (contratto JSON, non stringa di interfaccia).
        // Solo l'id dell'utente: mai l'intera sessione.
        return JsonResponseData::from([
            'message' => 'Successfully logged out.',
            'data' => ['user_id' => (string) $userId],
        ])->response();
    }
}
