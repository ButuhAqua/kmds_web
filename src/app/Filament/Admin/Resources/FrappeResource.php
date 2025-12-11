<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\FrappeResource\Pages;
use App\Models\Category;
use App\Models\Frappe;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class FrappeResource extends Resource
{
    protected static ?string $model = Frappe::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Monin Content';
    protected static ?string $navigationLabel = 'Powder';
    protected static ?string $pluralLabel = 'Powder';
    protected static ?int $navigationSort = -56;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                    ->required()
                    ->maxLength(255)
                    ->label('Product Name'),
                Select::make('category_id')
                    ->label('Category')
                    ->options(Category::pluck('name', 'id'))
                    ->searchable()
                    ->preload()
                    ->required(),
                FileUpload::make('image')
                    ->image()
                    ->directory('products') // Simpan di folder storage/app/public/products
                    ->label('Product Image')
                    ->required(),
                FileUpload::make('popup_image') // Menambahkan input gambar popup
                    ->image()
                    ->directory('popup_images') // Simpan di folder storage/app/public/popup_images
                    ->label('Popup Image')
                    ->nullable(), // Gambar popup bisa tidak diisi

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
                TextColumn::make('category.name')
                    ->sortable()
                    ->label('Category'),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y H:i'),
                ImageColumn::make('image')
                    ->label('Product Image'),
                ImageColumn::make('popup_image') // Menambahkan kolom untuk gambar popup
                    ->label('Popup Image'),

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
            'index' => Pages\ListFrappes::route('/'),
            'create' => Pages\CreateFrappe::route('/create'),
            'edit' => Pages\EditFrappe::route('/{record}/edit'),
        ];
    }
}
