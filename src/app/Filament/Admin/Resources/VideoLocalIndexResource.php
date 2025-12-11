<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\VideoLocalIndexResource\Pages;
use App\Models\VideoLocalIndex;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VideoLocalIndexResource extends Resource
{
    protected static ?string $model = VideoLocalIndex::class;

    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $navigationIcon = 'heroicon-o-film';
    protected static ?string $pluralLabel = 'Video Local Homepage';
    protected static ?string $navigationLabel = 'Video Local Homepage';
    protected static ?int $navigationSort = -67;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')
                ->label('Title')
                ->required(),
                TextInput::make('video_url')
                    ->label('YouTube Embed URL')
                    ->required()
                    ->url(),
                ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')->sortable()->searchable(),
                TextColumn::make('video_url')->label('Video URL')->sortable(),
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
            'index' => Pages\ListVideoLocalIndices::route('/'),
            'create' => Pages\CreateVideoLocalIndex::route('/create'),
            'edit' => Pages\EditVideoLocalIndex::route('/{record}/edit'),
        ];
    }
}
