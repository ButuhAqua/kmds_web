<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\IPilot4Resource\Pages;
use App\Models\IPilot4;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class IPilot4Resource extends Resource
{
    protected static ?string $model = IPilot4::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'I Pilot Content';
    protected static ?string $navigationLabel = 'I Pilot Page 4';
    protected static ?string $pluralLabel = 'I Pilot Page 4';
    protected static ?int $navigationSort = -41;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')->required()->maxLength(255),
                Textarea::make('feature_of_product')->required(),
                Textarea::make('product_dimensions')->maxLength(255),
                Textarea::make('product_specification'),
                FileUpload::make('image1')
                    ->image()
                    ->directory('ipilots4/images1'),
                FileUpload::make('image2')
                    ->image()
                    ->directory('ipilots4/images2'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('feature_of_product')->limit(50),
                TextColumn::make('product_dimensions')->limit(30),
                TextColumn::make('product_specification')->limit(50),
                ImageColumn::make('image1')->circular(),
                ImageColumn::make('image2')->circular(),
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
            'index' => Pages\ListIPilot4s::route('/'),
            'create' => Pages\CreateIPilot4::route('/create'),
            'edit' => Pages\EditIPilot4::route('/{record}/edit'),
        ];
    }
}
