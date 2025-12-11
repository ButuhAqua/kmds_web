<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RecipeVideoResource\Pages;
use App\Models\RecipeVideo;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecipeVideoResource extends Resource
{
    protected static ?string $model = RecipeVideo::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';
    protected static ?string $navigationLabel = 'Recipe Video Title';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $pluralLabel = 'Recipe Video Title';
    protected static ?int $navigationSort = -66;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title_h3')
                    ->required()
                    ->maxLength(255),
                TextInput::make('subtitle_h5')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_h3')->sortable()->searchable(),
                TextColumn::make('subtitle_h5')->sortable()->searchable(),
                TextColumn::make('created_at')->dateTime(),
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
            'index' => Pages\ListRecipeVideos::route('/'),
            'create' => Pages\CreateRecipeVideo::route('/create'),
            'edit' => Pages\EditRecipeVideo::route('/{record}/edit'),
        ];
    }
}
