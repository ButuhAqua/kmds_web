<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\NewsResource\Pages;
use App\Filament\Admin\Resources\NewsResource\RelationManagers;
use App\Models\News;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class NewsResource extends Resource
{
    protected static ?string $model = News::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
    protected static ?string $navigationGroup = 'Event Content';
    protected static ?string $navigationLabel = 'Event';
    protected static ?string $pluralLabel = 'Event';
    protected static ?int $navigationSort = -28;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('event_year')
                    ->required()
                    ->label('Event Year'),
                Forms\Components\TextInput::make('event_name')
                    ->required()
                    ->label('Event Name'),
                Forms\Components\Textarea::make('event_schedule')
                    ->required()
                    ->label('Event Schedule'),
                Forms\Components\TextInput::make('ig_text')
                    ->label('Instagram Text'),
                Forms\Components\TextInput::make('ig_link')
                    ->label('Instagram Link'),
                Forms\Components\TextInput::make('regis_text')
                    ->label('Registration Text'),
                Forms\Components\Select::make('regis_link_type')
                    ->label('Registration Link Type')
                    ->options([
                        'file' => 'File Upload',
                        'text' => 'Text Link',
                    ])
                    ->reactive()  // Menjadikan input ini reaktif terhadap perubahan
                    ->afterStateUpdated(function ($state, $get, $set) {
                        if ($state === 'file') {
                            // Reset text jika file dipilih
                            $set('regis_link', null); // Kosongkan input untuk link text
                        } else {
                            // Reset file jika text dipilih
                            $set('regis_link_file', null); // Kosongkan input untuk file
                        }
                    }),

                
                    Forms\Components\TextInput::make('regis_link')
                    ->label('Registration Link')
                    ->visible(fn (callable $get) => $get('regis_link_type') === 'text'), // Tampilkan hanya jika jenis link adalah 'text'                
                
                    Forms\Components\FileUpload::make('regis_link_file')
                    ->label('Upload Registration File')
                    ->visible(fn (callable $get) => $get('regis_link_type') === 'file'), // Tampilkan hanya jika jenis link adalah 'file'
                
                
                Forms\Components\TextInput::make('rr_text')
                    ->label('R&R Text'),
                Forms\Components\FileUpload::make('rr_link')
                    ->label('R&R Link'),
                Forms\Components\TextInput::make('recipe_text')
                    ->label('Recipe Text'),
                Forms\Components\TextInput::make('recipe_link')
                    ->label('Recipe Link'),
                Forms\Components\TextInput::make('download_text')
                    ->label('Download Text'),
                Forms\Components\FileUpload::make('download_link')
                    ->label('Download Link'),
                Forms\Components\FileUpload::make('cover_image')
                    ->label('Cover Image')
                    ->image(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('event_year')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('event_name')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('event_schedule')
                    ->sortable()
                    ->searchable(),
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
            'index' => Pages\ListNews::route('/'),
            'create' => Pages\CreateNews::route('/create'),
            'edit' => Pages\EditNews::route('/{record}/edit'),
        ];
    }
}
