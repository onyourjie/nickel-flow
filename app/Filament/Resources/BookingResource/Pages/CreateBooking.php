<?php

namespace App\Filament\Resources\BookingResource\Pages;

use App\Filament\Resources\BookingResource;
use App\Models\Approval;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use Filament\Forms;

class CreateBooking extends CreateRecord
{
    protected static string $resource = BookingResource::class;
    
    protected function mutateFormDataBeforeCreate(array $data): array
    {
        // Store approvers temporarily
        $this->approverLevel1 = $data['approver_level_1'] ?? null;
        $this->approverLevel2 = $data['approver_level_2'] ?? null;
        
        // Remove from booking data as they are not part of bookings table
        unset($data['approver_level_1'], $data['approver_level_2']);
        
        // Set default status and user
        $data['status'] = 'pending';
        $data['user_id'] = auth()->id();
        
        return $data;
    }
    
    protected function afterCreate(): void
    {
        // Create approval records for both levels
        if (isset($this->approverLevel1)) {
            Approval::create([
                'booking_id' => $this->record->id,
                'approver_id' => $this->approverLevel1,
                'level' => 1,
                'status' => 'pending',
            ]);
        }
        
        if (isset($this->approverLevel2)) {
            Approval::create([
                'booking_id' => $this->record->id,
                'approver_id' => $this->approverLevel2,
                'level' => 2,
                'status' => 'pending',
            ]);
        }
        
        // Log activity
        activity()
            ->performedOn($this->record)
            ->causedBy(auth()->user())
            ->log('Booking dibuat dan menunggu approval');
    }
    
    protected function getFormSchema(): array
    {
        return [
            Forms\Components\Section::make('Informasi Pemohon')
                ->schema([
                    Forms\Components\TextInput::make('user_name')
                        ->label('Pemohon')
                        ->default(auth()->user()->name)
                        ->disabled(),
                ])->columns(1),
                
            Forms\Components\Section::make('Informasi Kendaraan & Driver')
                ->schema([
                    Forms\Components\Select::make('vehicle_id')
                        ->relationship('vehicle', 'nama')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->label('Kendaraan')
                        ->helperText('Pilih kendaraan yang akan digunakan'),
                    Forms\Components\Select::make('driver_id')
                        ->relationship('driver', 'nama')
                        ->required()
                        ->searchable()
                        ->preload()
                        ->label('Driver')
                        ->helperText('Pilih driver yang akan mengendarai'),
                ])->columns(2),
                
            Forms\Components\Section::make('Jadwal Pemakaian')
                ->schema([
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
                ])->columns(2),
                
            Forms\Components\Section::make('Detail Pemakaian')
                ->schema([
                    Forms\Components\TextInput::make('tujuan')
                        ->required()
                        ->maxLength(255)
                        ->label('Tujuan'),
                    Forms\Components\Textarea::make('keperluan')
                        ->rows(3)
                        ->label('Keperluan')
                        ->helperText('Jelaskan keperluan penggunaan kendaraan'),
                ])->columns(1),
            
            Forms\Components\Section::make('Approver (Pihak Yang Menyetujui)')
                ->description('Pilih 2 approver yang akan menyetujui booking ini secara berjenjang')
                ->schema([
                    Forms\Components\Select::make('approver_level_1')
                        ->label('Approver Level 1 (Manager)')
                        ->options(function () {
                            return \App\Models\User::whereHas('roles', function ($query) {
                                $query->where('name', 'manager');
                            })->pluck('name', 'id');
                        })
                        ->required()
                        ->searchable()
                        ->helperText('Pilih manager yang akan menyetujui booking ini (Level 1)'),
                    Forms\Components\Select::make('approver_level_2')
                        ->label('Approver Level 2 (Director)')
                        ->options(function () {
                            return \App\Models\User::whereHas('roles', function ($query) {
                                $query->where('name', 'director');
                            })->pluck('name', 'id');
                        })
                        ->required()
                        ->searchable()
                        ->helperText('Pilih director yang akan menyetujui booking ini (Level 2)'),
                ])
                ->columns(2),
                
            Forms\Components\Section::make('Catatan')
                ->schema([
                    Forms\Components\Textarea::make('catatan')
                        ->rows(3)
                        ->label('Catatan'),
                ])->columns(1),
        ];
    }
}
