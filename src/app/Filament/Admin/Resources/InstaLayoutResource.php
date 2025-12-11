<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\InstaLayoutResource\Pages;
use App\Models\InstaLayout;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class InstaLayoutResource extends Resource
{
    protected static ?string $model = InstaLayout::class;

    protected static ?string $navigationIcon = 'heroicon-o-camera';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $navigationLabel = 'InstaLayout Homepage';
    protected static ?string $pluralLabel = 'InstaLayout Homepage';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link')
                    ->label('Instagram Post Link')
                    ->required()
                    ->url()
                    ->placeholder('https://www.instagram.com/p/xyz123/')
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('link')->label('Instagram Link')->limit(50),
                TextColumn::make('created_at')->dateTime('d M Y'),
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
            'index' => Pages\ListInstaLayouts::route('/'),
            'create' => Pages\CreateInstaLayout::route('/create'),
            'edit' => Pages\EditInstaLayout::route('/{record}/edit'),
        ];
    }
}
