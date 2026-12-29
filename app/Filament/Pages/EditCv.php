<?php

namespace App\Filament\Pages;

use App\Models\Cv;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class EditCv extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedIdentification;

    protected static ?string $navigationLabel = 'CV';

    protected static ?int $navigationSort = 1;

    protected static ?string $title = 'CV';

    protected static ?string $slug = 'cv';

    /**
     * @var array<string, mixed>|null
     */
    public ?array $data = [];

    public function mount(): void
    {
        $this->form->fill(Cv::current()->attributesToArray());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->columns(1)
            ->components([
                Section::make('Site')
                    ->schema([
                        TextInput::make('site_name')
                            ->label('Site name')
                            ->required()
                            ->maxLength(100)
                            ->helperText('Shown at the top left of every page and as the site\'s name in link previews, for example "usoppii.my". Your real name goes under About you.'),
                        Toggle::make('is_published')
                            ->label('Site published')
                            ->helperText('Off: visitors see a Coming soon page. You still see the whole site while signed in.'),
                    ]),
                Section::make('About you')
                    ->description('The top of the CV page. The site name, not your name, appears in page titles and the footer.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Full name')
                            ->required()
                            ->maxLength(255)
                            ->helperText('Your full name, as recruiters should see it.'),
                        TextInput::make('title')
                            ->label('Job title')
                            ->required()
                            ->maxLength(255)
                            ->helperText('For example "Backend Developer".'),
                        TextInput::make('location')
                            ->maxLength(255)
                            ->helperText('Optional. City and country.'),
                        Textarea::make('summary')
                            ->required()
                            ->maxLength(300)
                            ->rows(3)
                            ->helperText('One or two sentences on what you do and the role you want. Also shown in search results and link previews.')
                            ->columnSpanFull(),
                        FileUpload::make('photo')
                            ->label('Photo')
                            ->image()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('cv')
                            ->imageAspectRatio('1:1')
                            ->automaticallyCropImagesToAspectRatio()
                            ->automaticallyResizeImagesMode('cover')
                            ->automaticallyResizeImagesToWidth('600')
                            ->automaticallyResizeImagesToHeight('600')
                            ->helperText('Optional. A clear head-and-shoulders photo, PNG, JPEG or WebP, up to 4 MB. It is cropped to a square from the centre.'),
                        FileUpload::make('photo_casual')
                            ->label('Casual photo')
                            ->image()
                            ->acceptedFileTypes(['image/png', 'image/jpeg', 'image/webp'])
                            ->maxSize(4096)
                            ->disk('public')
                            ->directory('cv')
                            ->imageAspectRatio('1:1')
                            ->automaticallyCropImagesToAspectRatio()
                            ->automaticallyResizeImagesMode('cover')
                            ->automaticallyResizeImagesToWidth('600')
                            ->automaticallyResizeImagesToHeight('600')
                            ->helperText('Optional. Shown when visitors hover over or tap your photo. Needs the main photo too.'),
                    ]),
                Section::make('Contact links')
                    ->description('Shown under your summary, and in every page footer when they have an address.')
                    ->schema([
                        Repeater::make('links')
                            ->hiddenLabel()
                            ->reorderableWithButtons()
                            ->addActionLabel('Add link')
                            ->columns(3)
                            ->schema([
                                TextInput::make('label')
                                    ->required()
                                    ->maxLength(50)
                                    ->helperText('For example "GitHub".'),
                                TextInput::make('text')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('What visitors see, such as your username.'),
                                TextInput::make('url')
                                    ->label('Address')
                                    ->regex('/^(https?:\/\/[^\s]+|mailto:[^\s@]+@[^\s@]+)$/i')
                                    ->validationMessages(['regex' => 'Use a full https:// address or mailto: followed by an email address.'])
                                    ->maxLength(255)
                                    ->helperText('Optional. https://… or mailto:you@example.com. Without one, the text shows unlinked.'),
                            ]),
                    ]),
                Section::make('Experience')
                    ->description('Put your newest job first; the CV shows them in this order. Each job lists its highlights as bullet points.')
                    ->schema([
                        Repeater::make('experience')
                            ->hiddenLabel()
                            ->reorderableWithButtons()
                            ->collapsible()
                            ->itemLabel(fn (array $state): ?string => $state['role'] ?? null)
                            ->addActionLabel('Add job')
                            ->columns(2)
                            ->schema([
                                TextInput::make('role')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('Your job title there.'),
                                TextInput::make('company')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('The employer, or "Freelance".'),
                                TextInput::make('start')
                                    ->required()
                                    ->maxLength(50)
                                    ->helperText('For example "Mar 2024".'),
                                TextInput::make('end')
                                    ->required()
                                    ->maxLength(50)
                                    ->helperText('For example "Present".'),
                                Repeater::make('highlights')
                                    ->simple(TextInput::make('text')->required()->maxLength(300))
                                    ->reorderableWithButtons()
                                    ->addActionLabel('Add highlight')
                                    ->helperText('Something you built or improved, with the result.')
                                    ->columnSpanFull(),
                            ]),
                    ]),
                Section::make('Skills')
                    ->description('Grouped, so recruiters can scan them quickly. Shown in this order.')
                    ->schema([
                        Repeater::make('skills')
                            ->hiddenLabel()
                            ->reorderableWithButtons()
                            ->addActionLabel('Add skill group')
                            ->columns(2)
                            ->schema([
                                TextInput::make('group')
                                    ->required()
                                    ->maxLength(100)
                                    ->helperText('For example "Backend".'),
                                TagsInput::make('items')
                                    ->label('Skills')
                                    ->required()
                                    ->placeholder('Add, then press Enter')
                                    ->helperText('Shown in this order.'),
                            ]),
                    ]),
                Section::make('Education')
                    ->description('Degrees, diplomas and courses worth listing, newest first.')
                    ->schema([
                        Repeater::make('education')
                            ->hiddenLabel()
                            ->reorderableWithButtons()
                            ->addActionLabel('Add qualification')
                            ->columns(2)
                            ->schema([
                                TextInput::make('qualification')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('For example "BSc Computer Science".'),
                                TextInput::make('school')
                                    ->required()
                                    ->maxLength(255)
                                    ->helperText('The university, college or course provider.'),
                                TextInput::make('start')
                                    ->required()
                                    ->maxLength(50)
                                    ->helperText('For example "2019".'),
                                TextInput::make('end')
                                    ->required()
                                    ->maxLength(50)
                                    ->helperText('For example "2022", or "Expected 2027".'),
                            ]),
                    ]),
                Section::make('Footer')
                    ->description('Small print at the bottom of every page. Leave a field empty to hide it. To add a link, select the words and press the link button.')
                    ->schema([
                        RichEditor::make('footer_credit')
                            ->label('Credit')
                            ->toolbarButtons([['bold', 'italic', 'link'], ['undo', 'redo']])
                            ->helperText('Tools, fonts and help behind the site. Once the code is public, add a "Source code" link.'),
                        RichEditor::make('footer_disclaimer')
                            ->label('Disclaimer')
                            ->toolbarButtons([['bold', 'italic', 'link'], ['undo', 'redo']])
                            ->helperText('Short and plain, for example that opinions are your own.'),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema
            ->components([
                Form::make([EmbeddedSchema::make('form')])
                    ->id('form')
                    ->livewireSubmitHandler('save')
                    ->footer([
                        Actions::make([
                            Action::make('save')
                                ->label('Save')
                                ->submit('save')
                                ->keyBindings(['mod+s']),
                        ])->key('form-actions'),
                    ]),
            ]);
    }

    /**
     * Validate the form and save it to the one CV row. Changes are live at once.
     */
    public function save(): void
    {
        Cv::current()->update($this->form->getState());

        Notification::make()
            ->success()
            ->title('Saved. The CV page is updated.')
            ->send();
    }
}
