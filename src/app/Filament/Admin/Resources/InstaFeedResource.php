<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\InstaFeedResource\Pages;
use App\Models\InstaFeed;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstaFeedResource extends Resource
{
    protected static ?string $model = InstaFeed::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera';
    protected static ?string $navigationGroup = 'InstaFeed Content';
    protected static ?string $navigationLabel = 'InstaFeed Page 1';
    protected static ?string $pluralLabel = 'InstaFeed Page 1';
    protected static ?int $navigationSort = -30;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link')
                    ->required()
                    ->url()
                    ->label('Instagram Post URL'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('link')->label('Post URL'),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListInstaFeeds::route('/'),
            'create' => Pages\CreateInstaFeed::route('/create'),
            'edit' => Pages\EditInstaFeed::route('/{record}/edit'),
        ];
    }
}
