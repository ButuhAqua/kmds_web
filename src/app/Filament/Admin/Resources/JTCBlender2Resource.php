<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JTCBlender2Resource\Pages;
use App\Models\JTCBlender2;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JTCBlender2Resource extends Resource
{
    protected static ?string $model = JTCBlender2::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'JTC Blender Content';
    protected static ?string $navigationLabel = 'JTC Blender Page 2';
    protected static ?string $pluralLabel = 'JTC Blender 2';
    protected static ?int $navigationSort = -46;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()->maxLength(255),
                Textarea::make('feature_of_product')
                    ->label('Feature of Product')->required(),
                TextInput::make('product_dimensions')
                    ->label('Product Dimensions')->nullable(),
                TextInput::make('packing')
                    ->nullable(),
                Textarea::make('product_specification')
                    ->label('Product Specification')->nullable(),
                FileUpload::make('image1')
                    ->image()
                    ->directory('jtc_blenders2')
                    ->nullable(),
                FileUpload::make('image2')
                    ->image()
                    ->directory('jtc_blenders2')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('feature_of_product')->label('Feature')->limit(50),
                TextColumn::make('product_dimensions')->label('Dimensions')->sortable(),
                TextColumn::make('packing')->sortable(),
                TextColumn::make('created_at')->dateTime()->label('Created'),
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
            'index' => Pages\ListJTCBlender2s::route('/'),
            'create' => Pages\CreateJTCBlender2::route('/create'),
            'edit' => Pages\EditJTCBlender2::route('/{record}/edit'),
        ];
    }
}
