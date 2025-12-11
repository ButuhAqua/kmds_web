<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CompanysProspectusResource\Pages;
use App\Models\CompanysProspectus;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class CompanysProspectusResource extends Resource
{
    protected static ?string $model = CompanysProspectus::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';
    protected static ?string $navigationGroup = 'Investor Relation Content';
    protected static ?string $navigationLabel = 'Companys Prospectus';
    protected static ?string $pluralLabel = 'Companys Prospectus';
    protected static ?int $navigationSort = -26;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('big_title')
                    ->label('Judul Besar')
                    ->nullable()
                    ->maxLength(255),
                Forms\Components\TextInput::make('small_title')
                    ->label('Judul Kecil')
                    ->required()
                    ->maxLength(255),
                Forms\Components\RichEditor::make('description')
                    ->label('Deskripsi')
                    ->required()
                    ->columnSpanFull(),
                Forms\Components\FileUpload::make('file_path')
                    ->label('Upload File (PDF)')
                    ->directory('companysprospectus')
                    ->acceptedFileTypes(['application/pdf'])
                    ->nullable(),
                Forms\Components\TextInput::make('download_title')
                    ->label('Teks Download')
                    ->required()
                    ->maxLength(255),
                Forms\Components\FileUpload::make('image_path')
                    ->label('Upload Gambar')
                    ->directory('companysprospectus')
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
            'index' => Pages\ListCompanysProspectuses::route('/'),
            'create' => Pages\CreateCompanysProspectus::route('/create'),
            'edit' => Pages\EditCompanysProspectus::route('/{record}/edit'),
        ];
    }
}
