<?php

declare(strict_types=1);

namespace Modules\User\Actions\Auth;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Modules\Xot\Datas\JsonResponseData;
use Spatie\QueueableAction\QueueableAction;
use Webmozart\Assert\Assert;

/**
 * Ingresso della rotta GET /api/v2/user: dati dell'utente autenticato.
 */
class GetLoggedUserViaApiAction
{
    use QueueableAction;

    public function execute(Request $request): JsonResponse
    {
        Assert::notNull($user = $request->user());

        return JsonResponseData::from([
            'message' => 'logged user',
            'data' => $user->toArray(),
        ])->response();
    }
}
