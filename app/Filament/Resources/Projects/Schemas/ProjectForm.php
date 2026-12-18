<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProjectForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Project')
                    ->description('Shown on the Projects list and at the top of the project\'s own page.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->required()
                            ->maxLength(255)
                            ->helperText('The project\'s name, as visitors see it.')
                            ->live(onBlur: true)
                            ->afterStateUpdated(function (Set $set, ?string $state, string $operation): void {
                                if ($operation === 'create') {
                                    $set('slug', Str::slug($state ?? ''));
                                }
                            }),
                        TextInput::make('slug')
                            ->label('Web address')
                            ->prefix('/projects/')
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
                        TextInput::make('year')
                            ->integer()
                            ->minValue(1990)
                            ->maxValue(2100)
                            ->helperText('Optional. When you built it.'),
                        TagsInput::make('tech')
                            ->placeholder('Add, then press Enter')
                            ->helperText('Optional. Languages, frameworks and tools, shown in this order.'),
                        TextInput::make('live_url')
                            ->label('Live site')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255)
                            ->helperText('Optional. Full address starting with https://'),
                        TextInput::make('repo_url')
                            ->label('Code')
                            ->url()
                            ->rule('url:http,https')
                            ->maxLength(255)
                            ->helperText('Optional. Link to the repository, for example on GitHub.'),
                        Toggle::make('is_published')
                            ->label('Published')
                            ->helperText('Drafts never appear on the public site.'),
                    ]),
                Section::make('Write-up')
                    ->description('Markdown: ## for headings, - for lists, ``` for code. Optional. Shown on the project\'s own page: the problem, what you built and the result.')
                    ->schema([
                        MarkdownEditor::make('body')
                            ->hiddenLabel()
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
