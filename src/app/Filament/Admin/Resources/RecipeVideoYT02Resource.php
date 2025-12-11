<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\RecipeVideoYT02Resource\Pages;
use App\Models\RecipeVideoYT02;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RecipeVideoYT02Resource extends Resource
{
    protected static ?string $model = RecipeVideoYT02::class;

    protected static ?string $navigationIcon = 'heroicon-o-film';
    protected static ?string $navigationGroup = 'Recipe Video Content';
    protected static ?string $navigationLabel = 'Recipe Video YT Page 2';
    protected static ?string $pluralLabel = 'Recipe Video YT Page 2';
    protected static ?int $navigationSort = -36;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link_youtube')
                    ->required()
                    ->url()
                    ->label('YouTube Embed Link'),
                TextInput::make('title_h3')
                    ->required()
                    ->label('Title (H3)'),
                TextInput::make('caption_span')
                    ->required()
                    ->label('Caption (Span)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title_h3')->label('Title'),
                TextColumn::make('caption_span')->label('Caption'),
                TextColumn::make('link_youtube')->label('YouTube Link')->limit(40),
                TextColumn::make('created_at')->dateTime()->sortable(),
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
            'index' => Pages\ListRecipeVideoYT02S::route('/'),
            'create' => Pages\CreateRecipeVideoYT02::route('/create'),
            'edit' => Pages\EditRecipeVideoYT02::route('/{record}/edit'),
        ];
    }
}
