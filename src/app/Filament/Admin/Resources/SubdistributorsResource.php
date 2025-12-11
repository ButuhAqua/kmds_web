<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\SubdistributorsResource\Pages;
use App\Filament\Admin\Resources\SubdistributorsResource\RelationManagers;
use App\Models\Subdistributors;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;

class SubdistributorsResource extends Resource
{
    protected static ?string $model = Subdistributors::class;

    protected static ?string $navigationIcon = 'heroicon-o-information-circle';
    protected static ?string $navigationGroup = 'Contact Content';
    protected static ?string $navigationLabel = 'Contact Subdistributor';
    protected static ?string $pluralLabel = 'Contact Subdistributor';
    protected static ?int $navigationSort = -13;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('kota')
                ->label('City')
                ->required()
                ->maxLength(255),
            Forms\Components\TextInput::make('nama_pt')
                ->label('Company Name')
                ->required()
                ->maxLength(255),
            TextArea::make('alamat')
                ->label('Address')
                ->required(),
            Forms\Components\TextInput::make('nomor_telp1')
                ->label('Phone Number 1')
                ->required(),
            Forms\Components\TextInput::make('nomor_telp2')
                ->label('Phone Number 2'),
            Forms\Components\TextInput::make('email1')
                ->label('Email 1')
                ->email()
                ->required(),
            Forms\Components\TextInput::make('email2')
                ->label('Email 2')
                ->email(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('kota')->label('City'),
                Tables\Columns\TextColumn::make('nama_pt')->label('Company Name'),
                Tables\Columns\TextColumn::make('alamat')->label('Address'),
                Tables\Columns\TextColumn::make('nomor_telp1')->label('Phone Number 1'),
                Tables\Columns\TextColumn::make('nomor_telp2')->label('Phone Number 2'),
                Tables\Columns\TextColumn::make('email1')->label('Email 1'),
                Tables\Columns\TextColumn::make('email2')->label('Email 2'),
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
            'index' => Pages\ListSubdistributors::route('/'),
            'create' => Pages\CreateSubdistributors::route('/create'),
            'edit' => Pages\EditSubdistributors::route('/{record}/edit'),
        ];
    }
}
