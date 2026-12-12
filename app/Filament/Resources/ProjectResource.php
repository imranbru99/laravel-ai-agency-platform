<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages\ManageProjects;
use App\Models\Project;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static string|BackedEnum|null $navigationIcon = 'heroicon-o-rocket-launch';

    protected static string|UnitEnum|null $navigationGroup = 'Delivery & Billing';

    protected static ?int $navigationSort = 1;

    public static function canAccess(): bool
    {
        return auth()->user()?->can('manage_projects') ?? false;
    }

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->required()->unique(ignoreRecord: true),
            TextInput::make('title')->required(),
            Select::make('client_user_id')->relationship('client', 'email')->searchable()->preload()->required(),
            Select::make('manager_user_id')->relationship('manager', 'name')->searchable()->preload(),
            Select::make('status')->options([
                'discovery' => 'Discovery',
                'in_progress' => 'In Progress',
                'review' => 'Client Review',
                'completed' => 'Completed',
                'on_hold' => 'On Hold',
            ])->default('discovery'),
            TextInput::make('progress_percent')->numeric()->minValue(0)->maxValue(100)->default(0),
            TextInput::make('budget_amount')->numeric()->default(0),
            TextInput::make('currency')->default(setting('currency.code', 'USD')),
            DatePicker::make('starts_at'),
            DatePicker::make('due_at'),
            Textarea::make('description')->rows(3),
            Repeater::make('milestones')->relationship()->schema([
                TextInput::make('title')->required(),
                Select::make('status')->options(['pending' => 'Pending', 'in_progress' => 'In Progress', 'completed' => 'Completed'])->default('pending'),
                TextInput::make('amount')->numeric()->default(0),
                DatePicker::make('due_at'),
            ])->columns(4),
            Repeater::make('tasks')->relationship()->schema([
                TextInput::make('title')->required(),
                Select::make('status')->options(['todo' => 'To Do', 'in_progress' => 'In Progress', 'review' => 'Review', 'done' => 'Done'])->default('todo'),
                TextInput::make('estimated_hours')->numeric(),
            ])->columns(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('code')->searchable(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('client.name')->label('Client'),
                TextColumn::make('status')->badge(),
                TextColumn::make('progress_percent')->suffix('%'),
                TextColumn::make('budget_amount')->money(fn (Project $r) => $r->currency),
                TextColumn::make('due_at')->date(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()]);
    }

    public static function getPages(): array
    {
        return ['index' => ManageProjects::route('/')];
    }
}
