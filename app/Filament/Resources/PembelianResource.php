<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PembelianResource\Pages;
use App\Models\Pembelian;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Components\Wizard\Step;

class PembelianResource extends Resource
{
    protected static ?string $model = Pembelian::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-cart';
    protected static ?string $navigationLabel = 'Pembelian';
    protected static ?string $pluralModelLabel = 'Pembelian';
    protected static ?string $modelLabel = 'Pembelian';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Wizard::make([

                    
                    Step::make('Data Pembelian')
                        ->schema([

                            Forms\Components\TextInput::make('kode_pembelian')
                                ->label('Kode Pembelian')
                                ->default(function () {
                                    $last = \App\Models\Pembelian::latest('id')->first();
                                    $number = $last ? ((int) substr($last->kode_pembelian, 3)) + 1 : 1;

                                    return 'PB-' . str_pad($number, 8, '0', STR_PAD_LEFT);
                                })
                                ->disabled()
                                ->dehydrated(),

                            Forms\Components\DatePicker::make('tanggal')
                                ->required(),

                            Forms\Components\Select::make('supplier_id')
                                ->label('Supplier')
                                ->relationship('supplier', 'nama')
                                ->searchable()
                                ->required(),

                            Forms\Components\Textarea::make('keterangan')
                                ->columnSpanFull(),

                        ])->columns(2),

                    
                    Step::make('Detail Barang')
                        ->schema([

                            Forms\Components\Repeater::make('pembelianBarang')
                                ->label('Detail Barang')
                                ->relationship()
                                ->schema([

                                    Forms\Components\Select::make('barang_id')
                                        ->label('Barang')
                                        ->relationship('barang', 'nama_barang')
                                        ->searchable()
                                        ->required(),

                                    Forms\Components\TextInput::make('jumlah')
                                        ->numeric()
                                        ->required()
                                        ->reactive()
                                        ->afterStateUpdated(function ($state, callable $set, $get) {
                                            $subtotal = $state * $get('harga');
                                            $set('subtotal', $subtotal);

                                            $total = collect($get('../../pembelianBarang') ?? [])
                                                ->sum(fn ($item) => (int) ($item['subtotal'] ?? 0));

                                            $set('../../total', $total);
                                        }),

                                    Forms\Components\TextInput::make('harga')
                                        ->label('Harga')
                                        ->numeric()
                                        ->required()
                                        ->prefix('Rp')
                                        ->reactive()
                                        ->afterStateUpdated(function ($state, callable $set, $get) {
                                            $subtotal = $state * $get('jumlah');
                                            $set('subtotal', $subtotal);

                                            $total = collect($get('../../pembelianBarang') ?? [])
                                                ->sum(fn ($item) => (int) ($item['subtotal'] ?? 0));

                                            $set('../../total', $total);
                                        }),

                                    Forms\Components\TextInput::make('subtotal')
                                        ->label('Subtotal')
                                        ->numeric()
                                        ->prefix('Rp')
                                        ->disabled()
                                        ->formatStateUsing(fn ($state) => number_format((int) $state, 0, ',', '.'))
                                        ->dehydrated(),

                                ])
                                ->columns(4)
                                ->live(),

                        ]),


                    Step::make('Total')
                        ->schema([

                            Forms\Components\TextInput::make('total')
                                ->label('Total')
                                ->numeric()
                                ->prefix('Rp')
                                ->disabled()
                                ->formatStateUsing(fn ($state) => number_format((int) $state, 0, ',', '.'))
                                ->dehydrated(),

                        ]),

                ])
                ->columnSpanFull(), // 🔥 biar lebar full kayak gambar

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\TextColumn::make('kode_pembelian')
                    ->label('Kode'),

                Tables\Columns\TextColumn::make('tanggal')
                    ->date(),

                Tables\Columns\TextColumn::make('supplier.nama')
                    ->label('Supplier'),

                Tables\Columns\TextColumn::make('total')
                    ->money('IDR'),

                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime(),

            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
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
            'index' => Pages\ListPembelians::route('/'),
            'create' => Pages\CreatePembelian::route('/create'),
            'edit' => Pages\EditPembelian::route('/{record}/edit'),
        ];
    }
}
