<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProdukResource\Pages;
use App\Models\Produk;
use App\Models\Kategori;
use Filament\Forms;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Form;
use Filament\Tables\Table;
use Filament\Resources\Resource;
use Filament\Tables;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class ProdukResource extends Resource
{
    protected static ?string $model = Produk::class;
    protected static ?string $navigationIcon = 'heroicon-o-shopping-bag';
    protected static ?string $navigationLabel = 'Produk';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Select::make('kategori_id')
                ->label('Kategori')
                ->options(fn () => Kategori::query()->pluck('nama', 'id'))
                ->searchable()
                ->required(),
            TextInput::make('nama')->required()->live(onBlur: true),
            Textarea::make('deskripsi')->rows(4),
            TextInput::make('harga')->numeric()->required()->minValue(0),
            TextInput::make('diskon_persen')->label('Diskon (%)')->numeric()->minValue(0)->maxValue(100)->default(0),
            TextInput::make('stok')->numeric()->minValue(0)->default(0),
            Toggle::make('is_digital')->label('Produk Digital')->helperText('Jika aktif, pengiriman dilakukan secara digital.'),

            Repeater::make('images')
                ->relationship()
                ->label('Gambar Produk (maks 5)')
                ->schema([
                    FileUpload::make('path')
                        ->directory('produk')
                        ->image()
                        ->imageEditor()
                        ->imagePreviewHeight('150')
                        ->maxSize(4096)
                        ->required(),
                ])
                ->minItems(0)
                ->maxItems(5)
                ->orderable('urutan')
                ->collapsible(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('kategori.nama')->label('Kategori')->sortable(),
                Tables\Columns\TextColumn::make('harga')->money('IDR'),
                Tables\Columns\TextColumn::make('diskon_persen')->label('Diskon (%)'),
                Tables\Columns\TextColumn::make('stok'),
                Tables\Columns\TextColumn::make('seller.name')->label('Penjual'),
            ])
            ->filters([
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getEloquentQuery(): Builder
    {
        $query = parent::getEloquentQuery();
        // Only show products owned by current user for sellers; super admin sees all
        if (Auth::check() && ! Auth::user()->is_super_admin) {
            $query->where('user_id', Auth::id());
        }
        return $query;
    }

    public static function mutateFormDataBeforeCreate(array $data): array
    {
        // Enforce seller profile completeness
        if (Auth::check() && !Auth::user()->is_super_admin) {
            $u = Auth::user();
            if (!($u->seller_store_address && $u->seller_expedition && ($u->seller_bank || $u->seller_ewallet))) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'nama' => 'Lengkapi profil penjual terlebih dahulu (alamat toko, ekspedisi, dan salah satu metode pembayaran).',
                ]);
            }
        }
        $data['user_id'] = Auth::id();
        if (empty($data['slug']) && !empty($data['nama'])) {
            $data['slug'] = Str::slug($data['nama']);
        }
        return $data;
    }

    public static function mutateFormDataBeforeSave(array $data): array
    {
        if (!isset($data['user_id'])) {
            $data['user_id'] = Auth::id();
        }
        if (empty($data['slug']) && !empty($data['nama'])) {
            $data['slug'] = Str::slug($data['nama']);
        }
        return $data;
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProduks::route('/'),
            'create' => Pages\CreateProduk::route('/create'),
            'edit' => Pages\EditProduk::route('/{record}/edit'),
        ];
    }

    public static function getNavigationGroup(): ?string
    {
        return auth()->check() && auth()->user()->is_super_admin ? 'Manajemen' : 'Penjual';
    }
}



