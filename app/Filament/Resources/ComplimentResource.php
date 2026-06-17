<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ComplimentResource\Pages;
use App\Models\Compliment;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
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

class ComplimentResource extends Resource
{
    protected static ?string $model = Compliment::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChatBubbleLeftRight;

    protected static string|UnitEnum|null $navigationGroup = 'Aura';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('sender_id')
                ->relationship('sender', 'username')
                ->searchable(),
            Select::make('receiver_id')
                ->relationship('receiver', 'username')
                ->searchable()
                ->required(),
            Textarea::make('message')->required()->columnSpanFull(),
            Toggle::make('is_anonymous'),
            TextInput::make('category'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sender.username')->label('Sender')->placeholder('Anonymous'),
                TextColumn::make('receiver.username')->label('Receiver'),
                TextColumn::make('message')->limit(50),
                IconColumn::make('is_anonymous')->boolean(),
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
            'index' => Pages\ListCompliments::route('/'),
            'create' => Pages\CreateCompliment::route('/create'),
            'edit' => Pages\EditCompliment::route('/{record}/edit'),
        ];
    }
}
