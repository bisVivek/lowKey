<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MoodPostResource\Pages;
use App\Models\MoodPost;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class MoodPostResource extends Resource
{
    protected static ?string $model = MoodPost::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedFaceSmile;

    protected static string|UnitEnum|null $navigationGroup = 'Aura';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('user_id')
                ->relationship('user', 'username')
                ->searchable()
                ->required(),
            TextInput::make('mood')->required(),
            TextInput::make('category'),
            TextInput::make('intensity')->numeric()->minValue(1)->maxValue(10)->default(5),
            Textarea::make('note')->columnSpanFull(),
            DatePicker::make('mood_date')->required(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.username')->searchable()->sortable(),
                TextColumn::make('mood')->badge(),
                TextColumn::make('category'),
                TextColumn::make('intensity'),
                TextColumn::make('likes_count')->sortable(),
                TextColumn::make('reactions_count')->sortable(),
                TextColumn::make('mood_date')->date()->sortable(),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->defaultSort('created_at', 'desc')
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMoodPosts::route('/'),
            'create' => Pages\CreateMoodPost::route('/create'),
            'edit' => Pages\EditMoodPost::route('/{record}/edit'),
        ];
    }
}
