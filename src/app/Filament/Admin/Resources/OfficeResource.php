<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OfficeResource\Pages;
use App\Filament\Admin\Resources\OfficeResource\RelationManagers;
use App\Models\Office;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\FileUpload;
use Filament\Tables\Columns\TextColumn;

class OfficeResource extends Resource
{
    protected static ?string $model = Office::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office';
    protected static ?string $navigationGroup = 'Comp. Profile Content';
    protected static ?string $navigationLabel = 'Company Profile Office';
    protected static ?string $pluralLabel = 'Company Profile Office';
    protected static ?int $navigationSort = -17;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('komitmen_mutu')->label('Komitmen Mutu')->required(),
            
                // Fields for Office 1
                FileUpload::make('image_office1')->disk('public')->nullable()->label('Image Office 1'),
                TextInput::make('name_office1')->label('Name Office 1')->nullable(),
                TextInput::make('location_office1')->label('Location Office 1')->nullable(),
                Textarea::make('address_office1')->label('Address Office 1')->nullable(),
                TextInput::make('tel_office1')->label('Tel Office 1')->nullable(),
                TextInput::make('fax_office1')->label('Fax Office 1')->nullable(),
                TextInput::make('link_ig_office1')->label('Instagram Link Office 1')->nullable(),
                TextInput::make('link_fb_office1')->label('Facebook Link Office 1')->nullable(),
                TextInput::make('link_yt_office1')->label('YouTube Link Office 1')->nullable(),
                TextInput::make('link_wa_office1')->label('WhatsApp Link Office 1')->nullable(),

                // Image Logo ISO
                FileUpload::make('image_logo_iso')->disk('public')->nullable()->label('Logo ISO Image'),

                // Fields for Office 2
                FileUpload::make('image_office2')->disk('public')->nullable()->label('Image Office 2'),
                TextInput::make('name_office2')->label('Name Office 2')->nullable(),
                TextInput::make('location_office2')->label('Location Office 2')->nullable(),
                Textarea::make('address_office2')->label('Address Office 2')->nullable(),
                TextInput::make('tel_office2')->label('Tel Office 2')->nullable(),
                TextInput::make('fax_office2')->label('Fax Office 2')->nullable(),
                TextInput::make('link_ig_office2')->label('Instagram Link Office 2')->nullable(),
                TextInput::make('link_fb_office2')->label('Facebook Link Office 2')->nullable(),
                TextInput::make('link_yt_office2')->label('YouTube Link Office 2')->nullable(),
                TextInput::make('link_wa_office2')->label('WhatsApp Link Office 2')->nullable(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name_office1'),
                TextColumn::make('location_office1'),
                TextColumn::make('tel_office1'),
                TextColumn::make('fax_office1'),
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
            'index' => Pages\ListOffices::route('/'),
            'create' => Pages\CreateOffice::route('/create'),
            'edit' => Pages\EditOffice::route('/{record}/edit'),
        ];
    }
}
