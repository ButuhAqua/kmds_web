<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FAQStrawmeResource\Pages;
use App\Models\FAQStrawme;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FAQStrawmeResource extends Resource
{
    protected static ?string $model = FAQStrawme::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'FAQ Content';
    protected static ?string $navigationLabel = 'FAQ Strawme';
    protected static ?string $pluralLabel = 'FAQ Strawme';
    protected static ?int $navigationSort = -6;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('question')
                    ->label('Pertanyaan')
                    ->required(),

                Textarea::make('answer')
                    ->label('Jawaban')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('question')->label('Pertanyaan')->searchable(),
                TextColumn::make('answer')->label('Jawaban'),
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
            'index' => Pages\ListFAQStrawmes::route('/'),
            'create' => Pages\CreateFAQStrawme::route('/create'),
            'edit' => Pages\EditFAQStrawme::route('/{record}/edit'),
        ];
    }
}
