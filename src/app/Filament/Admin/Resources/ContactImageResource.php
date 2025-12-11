<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ContactImageResource\Pages;
use App\Filament\Admin\Resources\ContactImageResource\RelationManagers;
use App\Models\ContactImage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ContactImageResource extends Resource
{
    protected static ?string $model = ContactImage::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Contact Content';
    protected static ?string $navigationLabel = 'Contact Image';
    protected static ?string $pluralLabel = 'Contact Image';
    protected static ?int $navigationSort = -14;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\FileUpload::make('image')
                ->label('Contact Image')
                ->image()
                ->disk('public')
                ->directory('contact_images')
                ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('image')
                ->label('Image')
                ->disk('public')
                ->url(fn (ContactImage $record) => $record->imageUrl)
                ->size(50),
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
            'index' => Pages\ListContactImages::route('/'),
            'create' => Pages\CreateContactImage::route('/create'),
            'edit' => Pages\EditContactImage::route('/{record}/edit'),
        ];
    }
}
