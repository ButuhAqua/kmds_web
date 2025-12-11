<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DescribeCompIndexResource\Pages;
use App\Models\DescribeCompIndex;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class DescribeCompIndexResource extends Resource
{
    protected static ?string $model = DescribeCompIndex::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Homepage Content';
    protected static ?string $navigationLabel = 'Describe Comp Homepage';
    protected static ?string $pluralLabel = 'Describe Comp Homepage';
    protected static ?int $navigationSort = -63;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                FileUpload::make('image')
                    ->directory('describe-comp')
                    ->image()
                    ->required(),
                TextInput::make('title_h3')
                    ->required()
                    ->label('Title (H3)'),
                TextInput::make('subtitle_h4')
                    ->required()
                    ->label('Subtitle (H4)'),
                Textarea::make('description_p')
                    ->required()
                    ->label('Description (P)'),
                TextInput::make('link_ig')->label('Instagram')->url(),
                TextInput::make('link_fb')->label('Facebook')->url(),
                TextInput::make('link_yt')->label('YouTube')->url(),
                TextInput::make('link_wa')->label('WhatsApp')->url(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->label('Image'),
                TextColumn::make('title_h3')->label('H3'),
                TextColumn::make('subtitle_h4')->label('H4'),
                TextColumn::make('link_ig')->limit(20),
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
            'index' => Pages\ListDescribeCompIndices::route('/'),
            'create' => Pages\CreateDescribeCompIndex::route('/create'),
            'edit' => Pages\EditDescribeCompIndex::route('/{record}/edit'),
        ];
    }
}
