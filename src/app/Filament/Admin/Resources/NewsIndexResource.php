<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NewsIndexResource\Pages;
use App\Models\NewsIndex;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class NewsIndexResource extends Resource
{
    protected static ?string $model = NewsIndex::class;

    protected static ?string $navigationIcon = 'heroicon-o-folder';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $navigationLabel = 'News Homepage';
    protected static ?string $pluralLabel = 'News Homepage';
    protected static ?int $navigationSort = -64;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('image')
                    ->directory('news-images')
                    ->image()
                    ->required()
                    ->label('Image'),
                TextInput::make('title_h3')
                    ->required()
                    ->label('Title (H3)'),
                Textarea::make('caption_span')
                    ->required()
                    ->label('Caption (Span)'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Image'),
                TextColumn::make('title_h3')->label('Title'),
                TextColumn::make('caption_span')->limit(50)->label('Caption'),
                TextColumn::make('created_at')->dateTime()->label('Created At'),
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
            'index' => Pages\ListNewsIndices::route('/'),
            'create' => Pages\CreateNewsIndex::route('/create'),
            'edit' => Pages\EditNewsIndex::route('/{record}/edit'),
        ];
    }
}
