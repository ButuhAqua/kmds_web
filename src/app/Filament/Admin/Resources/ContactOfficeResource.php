<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\ContactOfficeResource\Pages;
use App\Filament\Admin\Resources\ContactOfficeResource\RelationManagers;
use App\Models\ContactOffice;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;

class ContactOfficeResource extends Resource
{
    protected static ?string $model = ContactOffice::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Contact Content';
    protected static ?string $navigationLabel = 'Contact Office';
    protected static ?string $pluralLabel = 'Contact Office';
    protected static ?int $navigationSort = -15;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('office_name')
                    ->label('Office Name')
                    ->required()
                    ->maxLength(255),
                TextArea::make('address')
                    ->label('Address')
                    ->nullable(),
                Forms\Components\TextInput::make('working_hours')
                    ->label('Working Hours')
                    ->nullable(),
                Forms\Components\TextInput::make('office_phone')
                    ->label('Office Phone')
                    ->nullable(),
                Forms\Components\TextInput::make('retail_phone')
                    ->label('Retail Phone')
                    ->nullable(),
                Forms\Components\TextInput::make('email')
                    ->label('Email')
                    ->email()
                    ->nullable(),
                Forms\Components\TextInput::make('tokped_link')
                    ->label('Tokopedia Link')
                    ->url()
                    ->nullable(),
                Forms\Components\TextInput::make('whatsapp_number')
                    ->label('WhatsApp Number')
                    ->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('office_name')->label('Office Name'),
                Tables\Columns\TextColumn::make('address')->label('Address'),
                Tables\Columns\TextColumn::make('working_hours')->label('Working Hours'),
                Tables\Columns\TextColumn::make('office_phone')->label('Office Phone'),
                Tables\Columns\TextColumn::make('retail_phone')->label('Retail Phone'),
                Tables\Columns\TextColumn::make('email')->label('Email'),
                Tables\Columns\TextColumn::make('whatsapp_number')->label('WhatsApp Number'),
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
            'index' => Pages\ListContactOffices::route('/'),
            'create' => Pages\CreateContactOffice::route('/create'),
            'edit' => Pages\EditContactOffice::route('/{record}/edit'),
        ];
    }
}
