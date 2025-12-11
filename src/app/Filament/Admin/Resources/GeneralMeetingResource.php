<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\GeneralMeetingResource\Pages;
use App\Models\GeneralMeeting;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class GeneralMeetingResource extends Resource
{
    protected static ?string $model = GeneralMeeting::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationGroup = 'Investor Relation Content';
    protected static ?string $navigationLabel = 'General Meeting';
    protected static ?string $pluralLabel = 'General Meeting';
    protected static ?int $navigationSort = -22;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('big_title')
                    ->label('Judul Besar')
                    ->required()
                    ->maxLength(255),
                TextInput::make('small_title')
                    ->label('Judul Kecil')
                    ->required()
                    ->maxLength(255),
                RichEditor::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                FileUpload::make('file_path')
                    ->label('Upload File (PDF)')
                    ->directory('financialreport')
                    ->acceptedFileTypes(['application/pdf'])
                    ->nullable(),
                TextInput::make('download_title')
                    ->label('Teks Download')
                    ->required()
                    ->maxLength(255),
                FileUpload::make('image_path')
                    ->label('Upload Gambar')
                    ->directory('financialreport')
                    ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('big_title')
                    ->label('Judul Besar')
                    ->limit(30)
                    ->searchable(),
                Tables\Columns\TextColumn::make('small_title')
                    ->label('Judul Kecil')
                    ->limit(30)
                    ->searchable(),
                Tables\Columns\TextColumn::make('file_path')
                    ->label('File PDF')
                    ->limit(30),
                Tables\Columns\ImageColumn::make('image_path')
                    ->label('Image'),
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
            'index' => Pages\ListGeneralMeetings::route('/'),
            'create' => Pages\CreateGeneralMeeting::route('/create'),
            'edit' => Pages\EditGeneralMeeting::route('/{record}/edit'),
        ];
    }
}
