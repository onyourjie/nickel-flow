<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BookingResource\Pages;
use App\Filament\Resources\BookingResource\RelationManagers;
use App\Models\Booking;
use App\Exports\BookingsExport;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use Maatwebsite\Excel\Facades\Excel;

class BookingResource extends Resource
{
    protected static ?string $model = Booking::class;

    protected static ?string $navigationIcon = 'heroicon-o-calendar';
    
    protected static ?string $navigationLabel = 'Booking Kendaraan';
    
    protected static ?string $modelLabel = 'Booking';
    
    protected static ?string $pluralModelLabel = 'Bookings';
    
    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Pemohon')
                    ->default(auth()->id()),
                Forms\Components\Select::make('vehicle_id')
                    ->relationship('vehicle', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Kendaraan'),
                Forms\Components\Select::make('driver_id')
                    ->relationship('driver', 'nama')
                    ->required()
                    ->searchable()
                    ->preload()
                    ->label('Driver'),
                Forms\Components\DateTimePicker::make('tgl_mulai')
                    ->required()
                    ->label('Tanggal Mulai')
                    ->minDate(now())
                    ->seconds(false)
                    ->native(false)
                    ->displayFormat('d/m/Y, H:i'),
                Forms\Components\DateTimePicker::make('tgl_selesai')
                    ->required()
                    ->label('Tanggal Selesai')
                    ->after('tgl_mulai')
                    ->seconds(false)
                    ->native(false)
                    ->displayFormat('d/m/Y, H:i'),
                Forms\Components\TextInput::make('tujuan')
                    ->required()
                    ->maxLength(255)
                    ->label('Tujuan'),
                Forms\Components\Textarea::make('keperluan')
                    ->columnSpanFull()
                    ->rows(3)
                    ->label('Keperluan'),
                Forms\Components\TextInput::make('bbm_awal')
                    ->numeric()
                    ->suffix('L')
                    ->label('BBM Awal'),
                Forms\Components\TextInput::make('bbm_akhir')
                    ->numeric()
                    ->suffix('L')
                    ->label('BBM Akhir'),
                Forms\Components\TextInput::make('km_awal')
                    ->numeric()
                    ->suffix('km')
                    ->label('KM Awal'),
                Forms\Components\TextInput::make('km_akhir')
                    ->numeric()
                    ->suffix('km')
                    ->label('KM Akhir'),
                Forms\Components\Select::make('status')
                    ->required()
                    ->options([
                        'pending' => 'Pending',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                    ])
                    ->default('pending')
                    ->native(false),
                Forms\Components\Textarea::make('catatan')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id')
                    ->label('ID')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Pemohon')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle.nama')
                    ->label('Kendaraan')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('vehicle.plat_nomor')
                    ->label('No. Plat')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('driver.nama')
                    ->label('Driver')
                    ->sortable()
                    ->searchable(),
                Tables\Columns\TextColumn::make('tgl_mulai')
                    ->label('Tanggal Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tgl_selesai')
                    ->label('Tanggal Selesai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('tujuan')
                    ->label('Tujuan')
                    ->searchable()
                    ->limit(30),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'disetujui',
                        'danger' => 'ditolak',
                        'info' => 'selesai',
                    ])
                    ->icons([
                        'heroicon-o-clock' => 'pending',
                        'heroicon-o-check-circle' => 'disetujui',
                        'heroicon-o-x-circle' => 'ditolak',
                        'heroicon-o-check-badge' => 'selesai',
                    ]),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        'pending' => 'Pending',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                        'selesai' => 'Selesai',
                    ]),
                Tables\Filters\SelectFilter::make('vehicle_id')
                    ->label('Kendaraan')
                    ->relationship('vehicle', 'nama')
                    ->searchable()
                    ->preload(),
                Tables\Filters\SelectFilter::make('driver_id')
                    ->label('Driver')
                    ->relationship('driver', 'nama')
                    ->searchable()
                    ->preload(),
                Tables\Filters\Filter::make('tgl_mulai')
                    ->form([
                        Forms\Components\DatePicker::make('dari')
                            ->label('Dari Tanggal'),
                        Forms\Components\DatePicker::make('sampai')
                            ->label('Sampai Tanggal'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['dari'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tgl_mulai', '>=', $date),
                            )
                            ->when(
                                $data['sampai'],
                                fn (Builder $query, $date): Builder => $query->whereDate('tgl_mulai', '<=', $date),
                            );
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->headerActions([
                Tables\Actions\Action::make('export')
                    ->label('Export Excel')
                    ->icon('heroicon-o-arrow-down-tray')
                    ->color('success')
                    ->action(function ($livewire) {
                        $query = $livewire->getFilteredTableQuery();
                        
                        return Excel::download(
                            new BookingsExport($query),
                            'laporan-booking-' . now()->format('Y-m-d-His') . '.xlsx'
                        );
                    }),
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
            'index' => Pages\ListBookings::route('/'),
            'create' => Pages\CreateBooking::route('/create'),
            'edit' => Pages\EditBooking::route('/{record}/edit'),
        ];
    }
}
