<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\TipsTitleResource\Pages;
use App\Models\TipsTitle;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TipsTitleResource extends Resource
{
    protected static ?string $model = TipsTitle::class;

    protected static ?string $navigationIcon = 'heroicon-o-light-bulb';
    protected static ?string $navigationGroup = 'Tips Content';
    protected static ?string $navigationLabel = 'Tips Title';
    protected static ?string $pluralLabel = 'Tips Title';
    protected static ?int $navigationSort = -35;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('image')
                    ->label('Image')
                    ->image()
                    ->directory('tips-title-images')
                    ->required(),
                TextInput::make('title')
                    ->label('Judul (H3)')
                    ->required()
                    ->maxLength(255),
                TextInput::make('desc')
                    ->label('Deskripsi (H4)')
                    ->required()
                    ->maxLength(255), // sesuaikan jika Anda ingin panjang lebih besar
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Image')->circular(),
                TextColumn::make('title')->label('Judul'),
                TextColumn::make('desc')->label('Deskripsi'),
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
            'index' => Pages\ListTipsTitles::route('/'),
            'create' => Pages\CreateTipsTitle::route('/create'),
            'edit' => Pages\EditTipsTitle::route('/{record}/edit'),
        ];
    }
}
