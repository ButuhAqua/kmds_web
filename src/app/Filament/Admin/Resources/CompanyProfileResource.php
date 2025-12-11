<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\CompanyProfileResource\Pages;
use App\Filament\Admin\Resources\CompanyProfileResource\RelationManagers;
use App\Models\CompanyProfile;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Textarea;

class CompanyProfileResource extends Resource
{
    protected static ?string $model = CompanyProfile::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $navigationGroup = 'Comp. Profile Content';
    protected static ?string $navigationLabel = 'Company Profile';
    protected static ?string $pluralLabel = 'Company Profile';
    protected static ?int $navigationSort = -18;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Textarea::make('company_history')
                    ->label('Sejarah Perusahaan')
                    ->required(),
                Textarea::make('vision')
                    ->label('Visi')
                    ->required(),
                Textarea::make('mission')
                    ->label('Misi')
                    ->required(),
                Textarea::make('quality_policy')
                    ->label('Kebijakan Mutu')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('company_history')->limit(50),
                Tables\Columns\TextColumn::make('vision')->limit(50),
                Tables\Columns\TextColumn::make('mission')->limit(50),
                Tables\Columns\TextColumn::make('quality_policy')->limit(50),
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
            'index' => Pages\ListCompanyProfiles::route('/'),
            'create' => Pages\CreateCompanyProfile::route('/create'),
            'edit' => Pages\EditCompanyProfile::route('/{record}/edit'),
        ];
    }
}
