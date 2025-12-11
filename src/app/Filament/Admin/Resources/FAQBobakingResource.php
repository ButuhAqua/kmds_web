<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FAQBobakingResource\Pages;
use App\Models\FAQBobaking;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FAQBobakingResource extends Resource
{
    protected static ?string $model = FAQBobaking::class;

    protected static ?string $navigationIcon = 'heroicon-o-question-mark-circle';
    protected static ?string $navigationGroup = 'FAQ Content';
    protected static ?string $navigationLabel = 'FAQ Bobaking';
    protected static ?string $pluralLabel = 'FAQ Bobaking';
    protected static ?int $navigationSort = -9;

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
            'index' => Pages\ListFAQBobakings::route('/'),
            'create' => Pages\CreateFAQBobaking::route('/create'),
            'edit' => Pages\EditFAQBobaking::route('/{record}/edit'),
        ];
    }
}
