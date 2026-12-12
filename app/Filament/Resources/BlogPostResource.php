<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BlogPostResource\Pages\ManageBlogPosts;
use App\Models\BlogPost;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TagsInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class BlogPostResource extends Resource
{
    protected static ?string $model = BlogPost::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-newspaper';

    protected static string|UnitEnum|null $navigationGroup = 'Catalog & Content';

    protected static ?int $navigationSort = 7;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_cms') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('slug')->required()->unique(ignoreRecord: true),
            Select::make('blog_category_id')->relationship('category', 'slug')->preload(),
            TextInput::make('title.en')->label('Title (EN)')->required(),
            TextInput::make('title.bn')->label('Title (BN)'),
            Textarea::make('excerpt.en')->label('Excerpt (EN)')->required()->rows(2),
            RichEditor::make('content.en')->label('Content (EN)')->required(),
            RichEditor::make('content.bn')->label('Content (BN)'),
            TagsInput::make('tags'),
            TextInput::make('read_time_minutes')->numeric()->default(5),
            Toggle::make('is_published')->default(false),
            Toggle::make('is_sample')->default(false),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title.en')->label('Title')->searchable(),
                TextColumn::make('category.name.en')->badge(),
                IconColumn::make('is_published')->boolean(),
                IconColumn::make('is_sample')->boolean(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageBlogPosts::route('/')];
    }
}
