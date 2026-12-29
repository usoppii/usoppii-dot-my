<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Notes\NoteResource;
use App\Filament\Resources\Projects\ProjectResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard as BaseDashboard;
use Filament\Support\Icons\Heroicon;

class Dashboard extends BaseDashboard
{
    /**
     * Shortcuts to the public site and to new content.
     *
     * @return array<Action>
     */
    protected function getHeaderActions(): array
    {
        return [
            Action::make('viewSite')
                ->label('View site')
                ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                ->color('gray')
                ->url(config('app.url'))
                ->openUrlInNewTab(),
            Action::make('newProject')
                ->label('New project')
                ->color('gray')
                ->url(ProjectResource::getUrl('create')),
            Action::make('newNote')
                ->label('New note')
                ->url(NoteResource::getUrl('create')),
        ];
    }
}
