<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NoncreamerResource\Pages;
use App\Models\Noncreamer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NoncreamerResource extends Resource
{
    protected static ?string $model = Noncreamer::class;

    protected static ?string $navigationGroup = 'Dreamy Content';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Non Creamer';
    protected static ?int $navigationSort = -50;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('expired')
                    ->required()
                    ->label('Expired Date')
                    ->maxLength(255),

                TextInput::make('ingredients')
                    ->required()
                    ->label('Ingredients')
                    ->maxLength(255),

                Textarea::make('product_details')
                    ->label('Product Details')
                    ->required(),

                Textarea::make('product_characteristics')
                    ->label('Product Characteristics')
                    ->required(),

                FileUpload::make('image')
                    ->image()
                    ->directory('noncreamers')
                    ->label('Image Non Creamer')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('expired')->label('Expired Date'),
                TextColumn::make('ingredients')->label('Ingredients'),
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListNoncreamers::route('/'),
            'create' => Pages\CreateNoncreamer::route('/create'),
            'edit' => Pages\EditNoncreamer::route('/{record}/edit'),
        ];
    }
}
