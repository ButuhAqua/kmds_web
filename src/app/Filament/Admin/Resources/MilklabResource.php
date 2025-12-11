<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MilklabResource\Pages;
use App\Models\Milklab;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class MilklabResource extends Resource
{
    protected static ?string $model = Milklab::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Milklab Content';
    protected static ?string $navigationLabel = 'Milklab';
    protected static ?string $pluralLabel = 'Milklab';
    protected static ?int $navigationSort = -52;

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
                Textarea::make('description')
                    ->required()
                    ->rows(5)
                    ->label('Description')
                    ->helperText('Pisahkan setiap paragraf dengan baris baru'), // Tambahkan petunjuk input
                Textarea::make('product_info')
                    ->required()
                    ->rows(5)
                    ->label('Product Info')
                    ->helperText('Pisahkan setiap poin dengan baris baru'),
                FileUpload::make('image')
                    ->image()
                    ->directory('milklab_images')
                    ->label('Image')
                    ->nullable(),
                ColorPicker::make('color_code')
                    ->label('Text Color')
                    ->nullable()
                    ->helperText('Warna teks untuk menampilkan nama produk'),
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
                ImageColumn::make('image')
                    ->label('Image'),
                TextColumn::make('name')
                    ->label('Name')
                    ->formatStateUsing(fn ($state, $record) => "<span style='color: {$record->color_code}'>$state</span>")
                    ->html()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime('d M Y H:i'),
            ])
            ->filters([])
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
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMilklabs::route('/'),
            'create' => Pages\CreateMilklab::route('/create'),
            'edit' => Pages\EditMilklab::route('/{record}/edit'),
        ];
    }
}
