<?php

namespace App\Filament\Resources\PembelianResource\Pages;

use App\Filament\Resources\PembelianResource;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms;
use Filament\Forms\Components\Wizard;
use Filament\Forms\Get;
use Filament\Forms\Set;
use App\Models\Pembelian;
use App\Models\Barang;

class CreatePembelian extends CreateRecord
{
    protected static string $resource = PembelianResource::class;

    protected function getFormSchema(): array
    {
        return [

            Wizard::make([

                // ======================
                // STEP 1: DATA PEMBELIAN
                // ======================
                Wizard\Step::make('Data Pembelian')
                    ->schema([

                        Forms\Components\TextInput::make('kode_pembelian')
                            ->label('Kode Pembelian')
                            ->default(function () {
                                $last = Pembelian::latest('id')->first();
                                $number = $last ? ((int) substr($last->kode_pembelian, 3)) + 1 : 1;
                                return 'PB-' . str_pad($number, 8, '0', STR_PAD_LEFT);
                            })
                            ->disabled()
                            ->dehydrated(),

                        Forms\Components\DatePicker::make('tanggal')
                            ->required(),

                        Forms\Components\Select::make('supplier_id')
                            ->relationship('supplier', 'nama')
                            ->searchable()
                            ->required(),

                        Forms\Components\Textarea::make('keterangan')
                            ->columnSpanFull(),
                    ]),

                // ======================
                // STEP 2: DETAIL BARANG
                // ======================
                Wizard\Step::make('Detail Barang')
                    ->schema([

                        Forms\Components\Repeater::make('pembelianBarang')
                            ->relationship()
                            ->schema([

                                Forms\Components\Select::make('barang_id')
                                    ->relationship('barang', 'nama_barang')
                                    ->searchable()
                                    ->required(),

                                Forms\Components\TextInput::make('jumlah')
                                    ->numeric()
                                    ->required()
                                    ->reactive()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        $subtotal = (int)$get('jumlah') * (int)$get('harga');
                                        $set('subtotal', $subtotal);

                                        // 🔥 update total
                                        $total = collect($get('../../pembelianBarang') ?? [])
                                            ->sum(fn ($item) => (int) ($item['subtotal'] ?? 0));

                                        $set('../../total', $total);
                                    }),

                                Forms\Components\TextInput::make('harga')
                                    ->numeric()
                                    ->required()
                                    ->prefix('Rp')
                                    ->reactive()
                                    ->afterStateUpdated(function (Get $get, Set $set) {
                                        $subtotal = (int)$get('jumlah') * (int)$get('harga');
                                        $set('subtotal', $subtotal);

                                        // 🔥 update total
                                        $total = collect($get('../../pembelianBarang') ?? [])
                                            ->sum(fn ($item) => (int) ($item['subtotal'] ?? 0));

                                        $set('../../total', $total);
                                    }),

                                Forms\Components\TextInput::make('subtotal')
                                    ->numeric()
                                    ->prefix('Rp')
                                    ->disabled()
                                    ->formatStateUsing(fn ($state) => number_format((int)$state, 0, ',', '.'))
                                    ->dehydrated(),

                            ])
                            ->columns(4)
                            ->live()
                            ->required(),

                    ]),

                // ======================
                // STEP 3: RINGKASAN
                // ======================
                Wizard\Step::make('Ringkasan')
                    ->schema([

                        Forms\Components\TextInput::make('total')
                            ->label('Total')
                            ->numeric()
                            ->prefix('Rp')
                            ->disabled()
                            ->formatStateUsing(fn ($state) => number_format((int)$state, 0, ',', '.'))
                            ->dehydrated(),

                    ]),

            ])
        ];
    }

    // ======================
    // 🔥 TAMBAH STOK OTOMATIS
    // ======================
    protected function afterCreate(): void
    {
        foreach ($this->record->pembelianBarang as $item) {
            $barang = Barang::find($item->barang_id);

            if ($barang) {
                $barang->stok += $item->jumlah;
                $barang->save();
            }
        }
    }
}
