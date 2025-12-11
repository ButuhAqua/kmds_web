<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\LinkYTResource\Pages;
use App\Models\LinkYT;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class LinkYTResource extends Resource
{
    protected static ?string $model = LinkYT::class;

    protected static ?string $navigationGroup = 'Dreamy Content';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Link Youtube';
    protected static ?int $navigationSort = -51;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link_1')
                    ->label('YouTube Link 1')
                    ->url()
                    ->required(),

                TextInput::make('link_2')
                    ->label('YouTube Link 2')
                    ->url()
                    ->required(),

                TextInput::make('link_3')
                    ->label('YouTube Link 3')
                    ->url()
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('link_1')->label('YouTube Link 1')->limit(40)->url(fn ($record) => $record->link_1, true),
                TextColumn::make('link_2')->label('YouTube Link 2')->limit(40)->url(fn ($record) => $record->link_2, true),
                TextColumn::make('link_3')->label('YouTube Link 3')->limit(40)->url(fn ($record) => $record->link_3, true),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLinkYTS::route('/'),
            'create' => Pages\CreateLinkYT::route('/create'),
            'edit' => Pages\EditLinkYT::route('/{record}/edit'),
        ];
    }
}
