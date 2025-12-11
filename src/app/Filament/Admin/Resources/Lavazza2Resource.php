<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\Lavazza2Resource\Pages;
use App\Models\Lavazza2;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class Lavazza2Resource extends Resource
{
    protected static ?string $model = Lavazza2::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Lavazza Content';
    protected static ?string $navigationLabel = 'Lavazza Page 2';
    protected static ?string $pluralLabel = 'Lavazza Page 2';
    protected static ?int $navigationSort = -54;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Name'),
                TextInput::make('size')
                    ->required()
                    ->maxLength(255)
                    ->label('Size'),
                TextInput::make('description')
                    ->required()
                    ->maxLength(255)
                    ->label('Description'),
                TextInput::make('case_quantity')
                    ->required()
                    ->maxLength(255)
                    ->label('Case Quantity'),
                FileUpload::make('image')
                    ->image()
                    ->directory('lavazza_images')
                    ->label('Image')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id')
                    ->sortable()
                    ->label('ID'),
                TextColumn::make('name')
                    ->searchable()
                    ->sortable()
                    ->label('Name'),
                TextColumn::make('size')
                    ->sortable()
                    ->label('Size'),
                TextColumn::make('description')
                    ->sortable()
                    ->label('Description'),
                TextColumn::make('case_quantity')
                    ->sortable()
                    ->label('Case Quantity'),
                ImageColumn::make('image')
                    ->label('Image'),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y H:i'),
            ])
            ->filters([
                // Tambahkan filter jika diperlukan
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
            // Tambahkan relasi jika ada
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLavazza2s::route('/'),
            'create' => Pages\CreateLavazza2::route('/create'),
            'edit' => Pages\EditLavazza2::route('/{record}/edit'),
        ];
    }
}
