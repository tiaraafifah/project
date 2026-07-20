<?php

namespace App\Filament\Admin\Resources;

use App\Filament\Admin\Resources\OrderResource\Pages;
use App\Filament\Admin\Resources\OrderResource\RelationManagers;
use App\Models\Order;
use App\Models\ProductVariant;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Get;
use Filament\Forms\Set;

class OrderResource extends Resource
{
    protected static ?string $model = Order::class;

    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Orders';
    protected static ?string $modelLabel = 'Orders';
    protected static ?string $pluralModelLabel = 'Orders';
    protected static ?string $navigationGroup = 'Transaksi';

    public static function form(Form $form): Form
{
    return $form
        ->schema([
            Hidden::make('user_id')
                ->default(fn () => auth()->id())
                ->dehydrated(),

            Hidden::make('order_code')
                ->default(fn () => 'ORD-' . now()->format('YmdHis'))
                ->dehydrated(),

            TextInput::make('customer_name')
                ->label('Nama Pelanggan')
                ->placeholder('Masukkan nama pelanggan')
                ->required()
                ->maxLength(255),

            Textarea::make('shipping_address')
                ->label('Alamat Pengiriman')
                ->placeholder('Masukkan alamat lengkap pelanggan')
                ->required()
                ->columnSpanFull(),

            Repeater::make('items')
                ->label('Produk Pesanan')
                ->relationship('items')
                ->schema([
                    Select::make('product_variant_id')
                        ->label('Produk')
                        ->placeholder('Pilih produk')
                        ->options(function () {
                            return ProductVariant::with('product')
                                ->get()
                                ->mapWithKeys(function ($variant) {
                                    $label = $variant->product->name
                                        . ' - ' . $variant->size
                                        . ' - Rp ' . number_format($variant->price, 0, ',', '.');

                                    return [$variant->id => $label];
                                })
                                ->toArray();
                        })
                        ->searchable()
                        ->preload()
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                            $variant = ProductVariant::find($state);

                            $price = $variant?->price ?? 0;
                            $quantity = (int) ($get('quantity') ?: 1);

                            $set('price', $price);
                            $set('subtotal', $price * $quantity);
                        }),

                    TextInput::make('quantity')
                        ->label('Jumlah')
                        ->numeric()
                        ->default(1)
                        ->minValue(1)
                        ->required()
                        ->live()
                        ->afterStateUpdated(function ($state, Set $set, Get $get) {
                            $price = (float) ($get('price') ?: 0);
                            $quantity = (int) ($state ?: 1);

                            $set('subtotal', $price * $quantity);
                        }),

                    TextInput::make('price')
                        ->label('Harga')
                        ->numeric()
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated()
                        ->required(),

                    TextInput::make('subtotal')
                        ->label('Subtotal')
                        ->numeric()
                        ->prefix('Rp')
                        ->disabled()
                        ->dehydrated()
                        ->required(),
                ])
                ->columns(4)
                ->defaultItems(1)
                ->required()
                ->columnSpanFull(),

            Select::make('courier')
                ->label('Kurir')
                ->placeholder('Pilih kurir')
                ->options([
                    'jne_regular' => 'JNE Regular - Rp 15.000',
                    'sicepat_regular' => 'SiCepat Regular - Rp 14.000',
                    'jnt_regular' => 'J&T Regular - Rp 13.000',
                    'anteraja_regular' => 'AnterAja Regular - Rp 12.000',
                    'grab_same_day' => 'Grab Same Day - Rp 25.000',
                ])
                ->searchable()
                ->required()
                ->live()
                ->afterStateUpdated(function (?string $state, Set $set) {
                    $shippingCosts = [
                        'jne_regular' => 15000,
                        'sicepat_regular' => 14000,
                        'jnt_regular' => 13000,
                        'anteraja_regular' => 12000,
                        'grab_same_day' => 25000,
                    ];

                    $set('shipping_cost', $shippingCosts[$state] ?? 0);
                }),

            Hidden::make('shipping_cost')
                ->default(0)
                ->dehydrated(),

            TextColumn::make('total_pembayaran')
                ->default(0)
                ->dehydrated(),

            Hidden::make('status')
                ->default('menunggu_pembayaran')
                ->dehydrated(),
                
            ]);
    }

    public static function table(Table $table): Table
{
    return $table
        ->columns([
            TextColumn::make('order_code')
                ->label('Kode Pesanan')
                ->searchable()
                ->sortable(),

            TextColumn::make('jumlah_produk')
                ->label('Jumlah Produk')
                ->getStateUsing(function (Order $record) {
                    return $record->jumlah_produk;
                }),

            TextColumn::make('total_pembayaran')
                ->label('Total Pembayaran')
                ->getStateUsing(function (Order $record) {
                    return $record->total_pembayaran;
                })
                ->formatStateUsing(function ($state) {
                    return 'Rp ' . number_format($state, 0, ',', '.');
                }),

            TextColumn::make('status')
                ->label('Status Pesanan')
                ->badge()
                ->formatStateUsing(fn (?string $state): string => match ($state) {
                    'menunggu_pembayaran' => 'Menunggu Pembayaran',
                    'diproses' => 'Diproses',
                    'dikirim' => 'Dikirim',
                    'selesai' => 'Selesai',
                    'dibatalkan' => 'Dibatalkan',
                    'kadaluarsa' => 'Kadaluarsa',
                    default => $state ?? '-',
                })
                ->color(fn (?string $state): string => match ($state) {
                    'menunggu_pembayaran' => 'warning',
                    'diproses' => 'info',
                    'dikirim' => 'primary',
                    'selesai' => 'success',
                    'dibatalkan' => 'danger',
                    'kadaluarsa' => 'gray',
                    default => 'gray',
                }),
        ])
        ->filters([
            //
        ])
        ->actions([
            Tables\Actions\EditAction::make(),
            Tables\Actions\DeleteAction::make(),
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
            'index' => Pages\ListOrders::route('/'),
            'create' => Pages\CreateOrder::route('/create'),
            'edit' => Pages\EditOrder::route('/{record}/edit'),
        ];
    }
}
