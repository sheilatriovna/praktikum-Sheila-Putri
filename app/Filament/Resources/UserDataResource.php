<?php

namespace App\Filament\Resources;

use App\Models\UserData;
use Filament\Forms;
use Filament\Tables;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;

// FORM
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;

// TABLE
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;

// PAGES
use App\Filament\Resources\UserDataResource\Pages;

class UserDataResource extends Resource
{
    protected static ?string $model = UserData::class;

    protected static ?string $navigationLabel = 'Users';
    protected static ?string $navigationGroup = 'Master Data';
    protected static ?string $navigationIcon = 'heroicon-o-users';

    // ================= FORM =================
    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('jabatan')
                    ->required(),

                TextInput::make('nama')
                    ->required(),

                TextInput::make('email')
                    ->email()
                    ->required(),

                TextInput::make('password')
                    ->password()
                    ->required()
                    ->dehydrateStateUsing(fn ($state) => bcrypt($state)),

                DatePicker::make('tanggal_masuk')
                    ->default(now())
                    ->required(),

                FileUpload::make('e_ktp')
                    ->image()
                    ->directory('ektp')
                    ->required(),
            ]);
    }

    // ================= TABLE =================
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('id_user')->label('ID')->searchable(),

                TextColumn::make('jabatan')
                    ->searchable(),

                TextColumn::make('nama')
                    ->searchable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->searchable(),

                TextColumn::make('tanggal_masuk')
                    ->date()
                    ->label('Tanggal Masuk'),

                ImageColumn::make('e_ktp')
                    ->label('E-KTP')
                    ->circular(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    // ================= PAGES =================
    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUserData::route('/'),
            'create' => Pages\CreateUserData::route('/create'),
            'edit' => Pages\EditUserData::route('/{record}/edit'),
        ];
    }
}
