<?php

namespace App\Filament\Resources\Notes\Tables;

use App\Models\Note;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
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
                    ->searchable(),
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
            ->recordActions([
                EditAction::make(),
            ]);
    }
}
