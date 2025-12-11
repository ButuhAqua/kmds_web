<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\MoninResource\Pages;
use App\Filament\Admin\Resources\MoninResource\RelationManagers;
use App\Models\Monin;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class MoninResource extends Resource
{
    protected static ?string $model = Monin::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationGroup = 'Monin Content';
    protected static ?string $navigationLabel = 'Sub Product Monin';
    protected static ?string $pluralLabel = 'Sub Product Monin';
    protected static ?int $navigationSort = -60;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('title')->required()->maxLength(255),
                TextInput::make('link')->required(),
                FileUpload::make('image')
                    ->image()
                    ->directory('monins')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public')->label('Image'),
                TextColumn::make('title'),
                TextColumn::make('link'),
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
            'index' => Pages\ListMonins::route('/'),
            'create' => Pages\CreateMonin::route('/create'),
            'edit' => Pages\EditMonin::route('/{record}/edit'),
        ];
    }
}
