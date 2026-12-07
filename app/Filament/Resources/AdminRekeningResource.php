<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AdminRekeningResource\Pages;
use App\Filament\Resources\AdminRekeningResource\RelationManagers;
use App\Models\AdminRekening;
use Filament\Facades\Filament;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Illuminate\Support\Facades\Auth;

class AdminRekeningResource extends Resource
{
    protected static ?string $model = AdminRekening::class;

    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';
    protected static ?string $navigationGroup = 'Personal';
    protected static ?string $navigationLabel = 'Rekening';
    protected static ?int $navigationSort = 9;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('admin_id')
                ->relationship('admin', 'name')
                ->default(fn () => Auth::guard('admin')->id())
                ->disabled()
                ->dehydrated(),
                Forms\Components\TextInput::make('nomor_rekening')
                    ->required()
                    ->maxLength(255),
                Forms\Components\Select::make('jenis_rekening')
                    ->options([
                        'rekening' => 'Rekening',
                        'ewallet' => 'E Wallet',
                    ])
                    ->label('Jenis Rekening')
                    ->required(),
                Forms\Components\TextInput::make('rekening_bank')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('atas_nama')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('admin.name')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nomor_rekening')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis_rekening')
                    ->searchable(),
                Tables\Columns\TextColumn::make('rekening_bank')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('atas_nama')
                    ->searchable()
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
            'index' => Pages\ListAdminRekenings::route('/'),
            'create' => Pages\CreateAdminRekening::route('/create'),
            'edit' => Pages\EditAdminRekening::route('/{record}/edit'),
        ];
    }
}
