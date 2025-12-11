<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SizesNonCreamerResource\Pages;
use App\Models\SizesNonCreamer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SizesNonCreamerResource extends Resource
{
    protected static ?string $model = SizesNonCreamer::class;

    protected static ?string $navigationGroup = 'Dreamy Content';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Sizes Non Creamer';
    protected static ?int $navigationSort = -49;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('size')
                    ->required()
                    ->maxLength(255),

                TextInput::make('detail_size')
                    ->required()
                    ->maxLength(255),

                FileUpload::make('image')
                    ->directory('sizesnoncreamer')
                    ->label('Product Image')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('size'),
                TextColumn::make('detail_size')->label('Detail Size'),
                ImageColumn::make('image')->label('Image'),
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
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSizesNonCreamers::route('/'),
            'create' => Pages\CreateSizesNonCreamer::route('/create'),
            'edit' => Pages\EditSizesNonCreamer::route('/{record}/edit'),
        ];
    }
}
