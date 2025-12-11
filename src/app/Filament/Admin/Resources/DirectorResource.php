<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\DirectorResource\Pages;
use App\Filament\Admin\Resources\DirectorResource\RelationManagers;
use App\Models\Director;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;

class DirectorResource extends Resource
{
    protected static ?string $model = Director::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Comp. Management Content';
    protected static ?string $navigationLabel = 'Dewan Direktur';
    protected static ?string $pluralLabel = 'Dewan Direktur';
    protected static ?int $navigationSort = -19;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('division')->nullable(),
                FileUpload::make('image')->disk('public')->required()->image(),
                TextInput::make('name')->required(),
                TextInput::make('jabatan')->required()->label('Jabatan'),
                Textarea::make('short_description')->required()->label('Deskripsi Singkat'),
                Textarea::make('previous_positions')->required()->label('Pengantar Portofolio'),
                Repeater::make('position_period')
                    ->label('Riwayat Jabatan')
                    ->schema([
                        TextInput::make('period')->nullable()->label('Periode'),
                        TextInput::make('detail')->required()->label('Detail Jabatan & Perusahaan'),
                    ])
                    ->collapsible()
                    ->reorderable()
                    ->grid(1)
                    ->addActionLabel('Tambah Jabatan')
                    ->columnSpanFull(),
                ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')->disk('public')->label('Foto'),
                TextColumn::make('name')->searchable(),
                TextColumn::make('jabatan'),
                TextColumn::make('division'),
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
            'index' => Pages\ListDirectors::route('/'),
            'create' => Pages\CreateDirector::route('/create'),
            'edit' => Pages\EditDirector::route('/{record}/edit'),
        ];
    }
}
