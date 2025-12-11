<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TipsInner3Resource\Pages;
use App\Models\TipsInner3;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TipsInner3Resource extends Resource
{
    protected static ?string $model = TipsInner3::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    protected static ?string $navigationGroup = 'Tips Content';
    protected static ?string $navigationLabel = 'Tips Inner Page 3';
    protected static ?string $pluralLabel = 'Tips Inner Page 3';
    protected static ?int $navigationSort = -31;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                    ->required()
                    ->maxLength(255),

                TextInput::make('capacity')
                    ->maxLength(255),

                Textarea::make('ingredients')
                    ->rows(5)
                    ->placeholder('Pisahkan tiap bahan dengan enter'),

                TextInput::make('garnish')
                    ->maxLength(255)
                    ->placeholder('Contoh: Mint Sprig, Lemon Peel'),

                Textarea::make('instruction')
                    ->rows(6)
                    ->placeholder('Pisahkan tiap langkah dengan enter'),

                FileUpload::make('image')
                    ->directory('tipsinner3')
                    ->disk('public')
                    ->visibility('public')
                    ->image()
                    ->imagePreviewHeight('150'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('capacity'),
                ImageColumn::make('image')->disk('public')->height(50),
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
            'index' => Pages\ListTipsInner3s::route('/'),
            'create' => Pages\CreateTipsInner3::route('/create'),
            'edit' => Pages\EditTipsInner3::route('/{record}/edit'),
        ];
    }
}
