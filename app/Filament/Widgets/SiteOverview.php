<?php

namespace App\Filament\Widgets;

use App\Filament\Pages\EditCv;
use App\Filament\Resources\Notes\NoteResource;
use App\Filament\Resources\Projects\ProjectResource;
use App\Models\Cv;
use App\Models\Note;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * The site's state at a glance, each card linking to where it is changed.
 */
class SiteOverview extends StatsOverviewWidget
{
    protected ?string $pollingInterval = null;

    protected int|array|null $columns = 2;

    /**
     * @return array<Stat>
     */
    protected function getStats(): array
    {
        $cv = Cv::current();
        $gaps = substr_count(json_encode($cv->attributesToArray()), 'TODO');

        return [
            Stat::make('Site', $cv->is_published ? 'Published' : 'Draft')
                ->description($cv->is_published ? 'Visitors see the site' : 'Visitors see Coming soon')
                ->color($cv->is_published ? 'success' : 'warning')
                ->url(EditCv::getUrl()),
            $this->countStat('Projects', Project::class, ProjectResource::getUrl()),
            $this->countStat('Notes', Note::class, NoteResource::getUrl()),
            Stat::make('CV gaps', $gaps ?: 'None')
                ->description($gaps ? Str::plural('TODO marker', $gaps).' left to fill in' : 'Nothing left to fill in')
                ->color($gaps ? 'warning' : 'success')
                ->url(EditCv::getUrl()),
        ];
    }

    /**
     * Published items, with the drafts underneath.
     *
     * @param  class-string<Model>  $model
     */
    private function countStat(string $label, string $model, string $url): Stat
    {
        $drafts = $model::query()->where('is_published', false)->count();

        return Stat::make($label, $model::query()->where('is_published', true)->count().' published')
            ->description($drafts.' '.Str::plural('draft', $drafts))
            ->url($url);
    }
}
