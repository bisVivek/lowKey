<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UserResource\Pages;
use App\Models\User;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class UserResource extends Resource
{
    protected static ?string $model = User::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static string|UnitEnum|null $navigationGroup = 'Aura';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('username')->required()->maxLength(30),
            TextInput::make('full_name')->required()->maxLength(100),
            TextInput::make('email')->email()->required()->maxLength(255),
            Textarea::make('bio')->maxLength(500)->columnSpanFull(),
            TextInput::make('aura_score')->numeric()->default(0),
            TextInput::make('current_streak')->numeric()->default(0),
            Toggle::make('is_admin')->label('Admin'),
            Toggle::make('is_banned')->label('Banned'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('username')->searchable()->sortable(),
                TextColumn::make('full_name')->searchable(),
                TextColumn::make('email')->searchable(),
                TextColumn::make('aura_score')->sortable(),
                TextColumn::make('current_streak')->sortable(),
                IconColumn::make('is_admin')->boolean()->label('Admin'),
                IconColumn::make('is_banned')->boolean()->label('Banned'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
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
            'index' => Pages\ListUsers::route('/'),
            'create' => Pages\CreateUser::route('/create'),
            'edit' => Pages\EditUser::route('/{record}/edit'),
        ];
    }
}
