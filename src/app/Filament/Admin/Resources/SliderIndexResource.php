<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SliderIndexResource\Pages;
use App\Models\SliderIndex;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SliderIndexResource extends Resource
{
    protected static ?string $model = SliderIndex::class;

    protected static ?string $navigationIcon = 'heroicon-o-photo';
    protected static ?string $navigationLabel = 'Slider Homepage';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $pluralLabel = 'Slider Homepage';
    protected static ?int $navigationSort = -68;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('image')
                    ->directory('sliders')
                    ->image()
                    ->required(),
                TextInput::make('title')
                    ->label('Heading (h2)')
                    ->required(),
                TextInput::make('description')
                    ->label('Paragraph (p)')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Slider Image'),
                TextColumn::make('title')->label('H2 Text'),
                TextColumn::make('description')->label('Paragraph Text'),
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
            'index' => Pages\ListSliderIndices::route('/'),
            'create' => Pages\CreateSliderIndex::route('/create'),
            'edit' => Pages\EditSliderIndex::route('/{record}/edit'),
        ];
    }
}
