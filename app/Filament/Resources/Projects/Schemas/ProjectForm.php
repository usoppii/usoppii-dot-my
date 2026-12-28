<?php

namespace App\Filament\Resources\Projects\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Repeater;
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
                            ->helperText('Filled in from the title. Letters, numbers and dashes only. If you change it later, old links redirect to the new address.'),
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
                        Toggle::make('is_featured')
                            ->label('Show on CV')
                            ->helperText('Lists it under Selected projects on the CV page, once published. If more than 3 are on, the first 3 in the projects list show.'),
                    ]),
                Section::make('Screenshots')
                    ->description('Optional, up to 6. Shown on the project\'s own page in this order, above the write-up.')
                    ->schema([
                        Repeater::make('screenshots')
                            ->hiddenLabel()
                            ->defaultItems(0)
                            ->maxItems(6)
                            ->reorderableWithButtons()
                            ->grid(2)
                            ->addActionLabel('Add screenshot')
                            ->schema([
                                FileUpload::make('path')
                                    ->label('Image')
                                    ->required()
                                    ->image()
                                    ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                                    ->maxSize(4096)
                                    ->disk('public')
                                    ->directory('projects')
                                    ->automaticallyResizeImagesMode('contain')
                                    ->automaticallyResizeImagesToWidth('1600')
                                    ->automaticallyUpscaleImagesWhenResizing(false)
                                    ->helperText('PNG, JPEG or WebP, up to 4 MB. Wide images are shrunk to 1600 px.'),
                                TextInput::make('alt')
                                    ->label('Description')
                                    ->required()
                                    ->maxLength(200)
                                    ->helperText('What the screenshot shows, for example "Checkout page on a phone". Read out by screen readers.'),
                            ]),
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
