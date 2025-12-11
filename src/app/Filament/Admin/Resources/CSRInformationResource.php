<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CSRInformationResource\Pages;
use App\Models\CSRInformation;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CSRInformationResource extends Resource
{
    protected static ?string $model = CSRInformation::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-currency-dollar';

    protected static ?string $navigationGroup = 'Investor Relation Content';

    protected static ?int $navigationSort = -21;

    protected static ?string $navigationLabel = 'CSR Information';

    protected static ?string $pluralLabel = 'CSR Information';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('tahun_csr')
                    ->nullable()
                    ->maxLength(255),
                TextInput::make('judul_csr')
                    ->required()
                    ->maxLength(255),
                Textarea::make('deskripsi')
                    ->required()
                    ->maxLength(65535),
                FileUpload::make('gambar_utama')
                    ->required()
                    ->directory('csr/gambar-utama'),
                FileUpload::make('gambar_pendukung')
                    ->required()
                    ->directory('csr/gambar-pendukung'),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('tahun_csr')->sortable()->searchable(),
                TextColumn::make('judul_csr')->sortable()->searchable(),
                TextColumn::make('deskripsi')->limit(50),
                ImageColumn::make('gambar_utama'),
                ImageColumn::make('gambar_pendukung'),
                TextColumn::make('created_at')->dateTime()->sortable(),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListCSRInformation::route('/'),
            'create' => Pages\CreateCSRInformation::route('/create'),
            'edit' => Pages\EditCSRInformation::route('/{record}/edit'),
        ];
    }
}
