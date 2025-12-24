<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Filament\Resources\VehicleResource\RelationManagers;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';
    
    protected static ?string $navigationLabel = 'Kendaraan';
    
    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama')
                    ->required()
                    ->maxLength(255)
                    ->label('Nama Kendaraan'),
                Forms\Components\TextInput::make('plat_nomor')
                    ->required()
                    ->maxLength(20)
                    ->label('Plat Nomor'),
                Forms\Components\Select::make('jenis')
                    ->required()
                    ->options([
                        'angkutan_orang' => 'Angkutan Orang',
                        'angkutan_barang' => 'Angkutan Barang',
                    ])
                    ->native(false)
                    ->label('Jenis Kendaraan'),
                Forms\Components\Select::make('asal')
                    ->required()
                    ->options([
                        'milik_sendiri' => 'Milik Sendiri',
                        'sewa' => 'Sewa',
                    ])
                    ->native(false)
                    ->label('Asal Kendaraan'),
                Forms\Components\Select::make('region_id')
                    ->relationship('region', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Region'),
                Forms\Components\TextInput::make('konsumsi_bbm')
                    ->numeric()
                    ->suffix('L/100km')
                    ->label('Konsumsi BBM'),
                Forms\Components\DatePicker::make('jadwal_service_terakhir')
                    ->label('Service Terakhir')
                    ->maxDate(now()),
                Forms\Components\DatePicker::make('jadwal_service_berikutnya')
                    ->label('Service Berikutnya')
                    ->minDate(now()),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'tersedia' => 'Tersedia',
                        'digunakan' => 'Digunakan',
                        'maintenance' => 'Maintenance',
                    ])
                    ->default('tersedia')
                    ->native(false),
                Forms\Components\Textarea::make('keterangan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama')
                    ->searchable(),
                Tables\Columns\TextColumn::make('plat_nomor')
                    ->label('Plat Nomor')
                    ->searchable(),
                Tables\Columns\TextColumn::make('jenis')
                    ->label('Jenis')
                    ->badge()
                    ->colors([
                        'primary' => 'angkutan_orang',
                        'success' => 'angkutan_barang',
                    ])
                    ->formatStateUsing(fn (string $state): string => str_replace('_', ' ', ucwords($state, '_')))
                    ->searchable(),
                Tables\Columns\TextColumn::make('asal')
                    ->label('Kepemilikan')
                    ->badge()
                    ->colors([
                        'info' => 'milik_sendiri',
                        'warning' => 'sewa',
                    ])
                    ->formatStateUsing(fn (string $state): string => str_replace('_', ' ', ucwords($state, '_')))
                    ->searchable(),
                Tables\Columns\TextColumn::make('region.nama')
                    ->label('Region')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('konsumsi_bbm')
                    ->label('Konsumsi BBM')
                    ->suffix(' L/100km')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('jadwal_service_terakhir')
                    ->label('Service Terakhir')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\TextColumn::make('jadwal_service_berikutnya')
                    ->label('Service Berikutnya')
                    ->date('d M Y')
                    ->sortable(),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'success' => 'tersedia',
                        'warning' => 'digunakan',
                        'danger' => 'maintenance',
                    ])
                    ->icons([
                        'heroicon-o-check-circle' => 'tersedia',
                        'heroicon-o-play-circle' => 'digunakan',
                        'heroicon-o-wrench' => 'maintenance',
                    ]),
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
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
