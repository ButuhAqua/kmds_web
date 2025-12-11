<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TipsResource\Pages;
use App\Models\Tips;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TipsResource extends Resource
{
    protected static ?string $model = Tips::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    protected static ?string $navigationGroup = 'Tips Content';
    protected static ?string $navigationLabel = 'Tips Page';
    protected static ?string $pluralLabel = 'Tips Page';
    protected static ?int $navigationSort = -34;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link')
                    ->label('Link')
                    ->required(),

                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->directory('tips')
                    ->required(),

                TextInput::make('title')
                    ->label('Title Recipe')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public'),
                TextColumn::make('title')->searchable()->label('Recipe'),
                TextColumn::make('link')->label('Link'),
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
            'index' => Pages\ListTips::route('/'),
            'create' => Pages\CreateTips::route('/create'),
            'edit' => Pages\EditTips::route('/{record}/edit'),
        ];
    }
}
