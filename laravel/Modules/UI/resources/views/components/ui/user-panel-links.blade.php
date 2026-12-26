<?php

declare(strict_types=1);

use Modules\UI\Actions\Panel\ListUserPanelLinksAction;

$links = app(ListUserPanelLinksAction::class)->execute(auth()->user());
?>
@if ($links !== [])
    <div class="my-1 border-t border-gray-200 pt-1 dark:border-gray-700" role="group" aria-labelledby="user-panel-links-title">
        <p id="user-panel-links-title" class="px-3 pb-1 pt-2 text-xs font-semibold uppercase tracking-wide text-gray-500 dark:text-gray-400">{{ __('ui::auth.user_dropdown.panels') }}</p>
        <div class="max-h-60 overflow-y-auto">
            @foreach ($links as $link)
                <a href="{{ $link->url }}" class="block rounded-lg px-3 py-2 text-gray-700 focus-visible:outline focus-visible:outline-2 focus-visible:-outline-offset-2 focus-visible:outline-blue-600 hover:bg-gray-100 dark:text-white/80 dark:hover:bg-gray-800">{{ $link->label }}</a>
            @endforeach
        </div>
    </div>
@endif
