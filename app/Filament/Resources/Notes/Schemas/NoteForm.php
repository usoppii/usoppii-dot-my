<?php

namespace App\Filament\Resources\Notes\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class NoteForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Note')
                    ->description('Shown on the Notes list and at the top of the note\'s own page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->helperText('The note\'s headline, as visitors see it.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state, string $operation): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Web address')
                            ->prefix('/notes/')
                            ->required()
                            ->maxLength(255)
                            ->alphaDash()
                            ->unique(ignoreRecord: true)
                            ->helperText('Filled in from the title. Letters, numbers and dashes only. Changing it later breaks old links.'),
                        TextInput::make('summary')
                            ->required()
                            ->maxLength(200)
                            ->helperText('One line, shown on the list and in search results.')
                            ->columnSpanFull(),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->helperText('Drafts never appear on the public site.'),
                        DatePicker::make('published_at')
                            ->label('Date')
                            ->native(false)
                            ->displayFormat('j M Y')
                            ->helperText('Set to today when you first publish. Change it to keep an older note\'s real date.'),
                    ]),
                Section::make('Text')
                    ->description('Markdown: ## for headings, - for lists, ``` for code. The note itself, shown on its own page.')
                    ->schema([
                        MarkdownEditor::make('body')
                            ->hiddenLabel()
                            ->required()
                            ->fileAttachments(false)
                            ->toolbarButtons([
                                ['heading', 'bold', 'italic', 'link'],
                                ['bulletList', 'orderedList', 'blockquote', 'codeBlock'],
                                ['undo', 'redo'],
                            ]),
                    ]),
            ]);
    }
}
