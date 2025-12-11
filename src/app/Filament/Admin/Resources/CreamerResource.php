<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CreamerResource\Pages;
use App\Models\Creamer;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CreamerResource extends Resource
{
    protected static ?string $model = Creamer::class;

    protected static ?string $navigationGroup = 'Dreamy Content';
    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Creamer';
    protected static ?string $pluralLabel = 'Creamer';
    protected static ?int $navigationSort = -48;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255),

                TextInput::make('size')
                    ->required()
                    ->maxLength(255),

                TextInput::make('detail_size')
                    ->label('Detail Size')
                    ->required()
                    ->maxLength(255),

                TextInput::make('expired')
                    ->required()
                    ->label('Expired Date')
                    ->maxLength(255),

                Textarea::make('product_details')
                    ->label('Product Details')
                    ->required(),

                TextInput::make('ingredients')
                    ->required()
                    ->label('Ingredients')
                    ->maxLength(255),

                Textarea::make('product_characteristics')
                    ->label('Product Characteristics')
                    ->required(),

                FileUpload::make('image')
                    ->image()
                    ->directory('creamers')
                    ->label('Product Image'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('size'),
                TextColumn::make('detail_size')->label('Detail Size'),
                TextColumn::make('expired')->label('Expired Date'),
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCreamers::route('/'),
            'create' => Pages\CreateCreamer::route('/create'),
            'edit' => Pages\EditCreamer::route('/{record}/edit'),
        ];
    }
}
