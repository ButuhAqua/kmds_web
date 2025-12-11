<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\JTCBlenderResource\Pages;
use App\Models\JTCBlender;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class JTCBlenderResource extends Resource
{
    protected static ?string $model = JTCBlender::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'JTC Blender Content';
    protected static ?string $navigationLabel = 'JTC Blender Page 1';
    protected static ?string $pluralLabel = 'JTC Blender';
    protected static ?int $navigationSort = -47;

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
                    ->directory('jtc_blenders')
                    ->nullable(),
                FileUpload::make('image2')
                    ->image()
                    ->directory('jtc_blenders')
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListJTCBlenders::route('/'),
            'create' => Pages\CreateJTCBlender::route('/create'),
            'edit' => Pages\EditJTCBlender::route('/{record}/edit'),
        ];
    }
}
