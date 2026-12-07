<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProductResource\Pages;
use App\Filament\Resources\ProductResource\RelationManagers;
use App\Models\Product;
use Filament\Forms;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProductResource extends Resource
{
    protected static ?string $model = Product::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-storefront';
    protected static ?string $navigationGroup = 'Management';
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('mitra_id')
                    ->relationship('mitra', 'name')
                    ->preload()
                    ->searchable()
                    ->required(),
                Forms\Components\Select::make('catalog_id')
                    ->relationship('catalog', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\TextInput::make('name')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('stock')
                    ->numeric(),
                Forms\Components\Select::make('available')
                    ->options([
                        'tersedia' => 'tersedia',
                        'tidak tersedia' => 'tidak tersedia'
                    ])->placeholder('Pilih status...')
                    ->default('tersedia'),
                Forms\Components\TextInput::make('harga')
                    ->numeric(),
                Forms\Components\Textarea::make('deskripsi')
                ->maxLength(255),
                Forms\Components\FileUpload::make('gambar')
                    ->image()
                    ->downloadable()
                    ->maxSize(5128)
                    ->directory('product_images'),
                Repeater::make('colors')
                    ->relationship()
                    ->schema([
                        TextInput::make('color')
                            ->required(),
                        FileUpload::make('photo')
                            ->image()
                            ->downloadable()
                            ->maxSize(5128)
                            ->directory('product_images')
                            ->columnSpanFull(),
                    ])->columns(1),
                Repeater::make('sizes')
                    ->relationship()
                    ->schema([
                        TextInput::make('size')
                            ->required(),
                    ])->columns(1),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('mitra.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('catalog.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('name')
                    ->searchable(),
                Tables\Columns\ImageColumn::make('gambar')
                    ->searchable(),
                Tables\Columns\TextColumn::make('stock')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('harga')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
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
            'index' => Pages\ListProducts::route('/'),
            'create' => Pages\CreateProduct::route('/create'),
            'view' => Pages\ViewProduct::route('/{record}'),
            'edit' => Pages\EditProduct::route('/{record}/edit'),
        ];
    }
}
