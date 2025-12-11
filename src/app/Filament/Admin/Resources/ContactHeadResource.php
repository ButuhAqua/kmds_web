<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ContactHeadResource\Pages;
use App\Filament\Admin\Resources\ContactHeadResource\RelationManagers;
use App\Models\ContactHead;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;

class ContactHeadResource extends Resource
{
    protected static ?string $model = ContactHead::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Contact Content';
    protected static ?string $navigationLabel = 'Contact Head';
    protected static ?string $pluralLabel = 'Contact Head';
    protected static ?int $navigationSort = -16;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('title_comp')
                    ->label('Title Component')
                    ->required()
                    ->maxLength(255),
                Textarea::make('desc') // Pastikan menggunakan Textarea yang benar
                    ->label('Description')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('title_comp')
                    ->label('Title')
                    ->searchable(),
                Tables\Columns\TextColumn::make('desc')
                    ->label('Description'),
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
            'index' => Pages\ListContactHeads::route('/'),
            'create' => Pages\CreateContactHead::route('/create'),
            'edit' => Pages\EditContactHead::route('/{record}/edit'),
        ];
    }
}
