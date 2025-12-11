<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\InfoIndexResource\Pages;
use App\Models\InfoIndex;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InfoIndexResource extends Resource
{
    protected static ?string $model = InfoIndex::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $navigationLabel = 'Info Homepage';
    protected static ?string $pluralLabel = 'Info Homepage';
    protected static ?int $navigationSort = -62;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('link')
                    ->label('Link (a href)')
                    ->nullable(),
                FileUpload::make('image')
                    ->directory('info-index')
                    ->image()
                    ->required()
                    ->label('Image'),
                TextInput::make('title_h2')
                    ->required()
                    ->label('Title (H2)'),
                Textarea::make('description_span')
                    ->required()
                    ->label('Description (Span)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')->label('Image'),
                Tables\Columns\TextColumn::make('title_h2')->label('Title (H2)'),
                Tables\Columns\TextColumn::make('link')->label('Link')->limit(30),
                Tables\Columns\TextColumn::make('created_at')->dateTime()->label('Created'),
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
            'index' => Pages\ListInfoIndices::route('/'),
            'create' => Pages\CreateInfoIndex::route('/create'),
            'edit' => Pages\EditInfoIndex::route('/{record}/edit'),
        ];
    }
}
