<?php

namespace App\Filament\Resources\Notes\Tables;

use App\Models\Note;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class NotesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('title')
                    ->description(fn (Note $record): string => '/notes/'.$record->slug)
                    ->searchable(['title', 'summary']),
                TextColumn::make('category')
                    ->placeholder('None')
                    ->sortable(),
                TextColumn::make('published_at')
                    ->label('Date')
                    ->date('j M Y')
                    ->sortable(),
                ToggleColumn::make('is_published')
                    ->label('Published'),
                TextColumn::make('updated_at')
                    ->label('Updated')
                    ->since(),
            ])
            ->filters([
                TernaryFilter::make('is_published')
                    ->label('Status')
                    ->placeholder('All')
                    ->trueLabel('Published')
                    ->falseLabel('Draft'),
                SelectFilter::make('category')
                    ->options(fn (): array => Note::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category', 'category')->all()),
            ])
            ->recordActions([
                Action::make('viewOnSite')
                    ->label('View on site')
                    ->icon(Heroicon::OutlinedArrowTopRightOnSquare)
                    ->color('gray')
                    ->url(fn (Note $record): string => route('notes.show', $record))
                    ->openUrlInNewTab(),
                EditAction::make(),
            ]);
    }
}
