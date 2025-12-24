<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ApprovalResource\Pages;
use App\Filament\Resources\ApprovalResource\RelationManagers;
use App\Models\Approval;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Notifications\Notification;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ApprovalResource extends Resource
{
    protected static ?string $model = Approval::class;

    protected static ?string $navigationIcon = 'heroicon-o-check-circle';
    
    protected static ?string $navigationLabel = 'Approval';
    
    protected static ?int $navigationSort = 2;
    
    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('approver_id', auth()->id())
            ->where('status', 'pending')
            ->count() ?: null;
    }
    
    public static function getNavigationBadgeColor(): ?string
    {
        return 'warning';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Informasi Booking')
                    ->schema([
                        Forms\Components\Placeholder::make('booking_info')
                            ->label('Detail Booking')
                            ->content(fn ($record) => 
                                "Kendaraan: {$record->booking->vehicle->nama} ({$record->booking->vehicle->plat_nomor})\n" .
                                "Driver: {$record->booking->driver->nama}\n" .
                                "Pemohon: {$record->booking->user->name}\n" .
                                "Tujuan: {$record->booking->tujuan}\n" .
                                "Periode: {$record->booking->tgl_mulai->format('d M Y H:i')} - {$record->booking->tgl_selesai->format('d M Y H:i')}"
                            ),
                    ]),
                    
                Forms\Components\Section::make('Approval')
                    ->schema([
                        Forms\Components\Select::make('status')
                            ->options([
                                'pending' => 'Pending',
                                'disetujui' => 'Disetujui',
                                'ditolak' => 'Ditolak',
                            ])
                            ->required()
                            ->native(false),
                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan')
                            ->rows(3)
                            ->helperText('Berikan catatan untuk keputusan approval Anda'),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => 
                $query->where('approver_id', auth()->id())
            )
            ->columns([
                Tables\Columns\TextColumn::make('booking.id')
                    ->label('ID Booking')
                    ->sortable(),
                Tables\Columns\TextColumn::make('booking.user.name')
                    ->label('Pemohon')
                    ->searchable(),
                Tables\Columns\TextColumn::make('booking.vehicle.nama')
                    ->label('Kendaraan')
                    ->searchable(),
                Tables\Columns\TextColumn::make('booking.tgl_mulai')
                    ->label('Tanggal Mulai')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
                Tables\Columns\TextColumn::make('level')
                    ->label('Level')
                    ->badge()
                    ->colors([
                        'primary' => 1,
                        'success' => 2,
                    ]),
                Tables\Columns\BadgeColumn::make('status')
                    ->label('Status')
                    ->colors([
                        'warning' => 'pending',
                        'success' => 'disetujui',
                        'danger' => 'ditolak',
                    ]),
                Tables\Columns\TextColumn::make('tanggal_approval')
                    ->label('Tanggal Approval')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'pending' => 'Pending',
                        'disetujui' => 'Disetujui',
                        'ditolak' => 'Ditolak',
                    ]),
                Tables\Filters\SelectFilter::make('level')
                    ->options([
                        1 => 'Level 1',
                        2 => 'Level 2',
                    ]),
            ])
            ->actions([
                Tables\Actions\Action::make('approve')
                    ->label('Approve')
                    ->icon('heroicon-o-check')
                    ->color('success')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('catatan')
                            ->label('Catatan Approval')
                            ->rows(3),
                    ])
                    ->action(function (Approval $record, array $data) {
                        // Check if level 1, or if level 2 whether level 1 is approved
                        if ($record->level == 2) {
                            $level1 = $record->booking->level1Approval()->first();
                            if (!$level1 || $level1->status !== 'disetujui') {
                                Notification::make()
                                    ->danger()
                                    ->title('Gagal!')
                                    ->body('Approval Level 1 harus disetujui terlebih dahulu')
                                    ->send();
                                return;
                            }
                        }
                        
                        $record->update([
                            'status' => 'disetujui',
                            'catatan' => $data['catatan'] ?? null,
                            'tanggal_approval' => now(),
                        ]);
                        
                        // If this is level 2 approval and approved, update booking status
                        if ($record->level == 2) {
                            $record->booking->update(['status' => 'disetujui']);
                        }
                        
                        activity()
                            ->performedOn($record->booking)
                            ->causedBy(auth()->user())
                            ->log("Booking disetujui oleh {$record->approver->name} (Level {$record->level})");
                        
                        Notification::make()
                            ->success()
                            ->title('Berhasil!')
                            ->body('Booking berhasil disetujui')
                            ->send();
                    }),
                    
                Tables\Actions\Action::make('reject')
                    ->label('Reject')
                    ->icon('heroicon-o-x-mark')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->visible(fn ($record) => $record->status === 'pending')
                    ->form([
                        Forms\Components\Textarea::make('catatan')
                            ->label('Alasan Penolakan')
                            ->required()
                            ->rows(3),
                    ])
                    ->action(function (Approval $record, array $data) {
                        $record->update([
                            'status' => 'ditolak',
                            'catatan' => $data['catatan'],
                            'tanggal_approval' => now(),
                        ]);
                        
                        // Update booking status to rejected
                        $record->booking->update(['status' => 'ditolak']);
                        
                        activity()
                            ->performedOn($record->booking)
                            ->causedBy(auth()->user())
                            ->log("Booking ditolak oleh {$record->approver->name} (Level {$record->level})");
                        
                        Notification::make()
                            ->success()
                            ->title('Booking Ditolak')
                            ->body('Booking berhasil ditolak')
                            ->send();
                    }),
                    
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                //
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListApprovals::route('/'),
            'view' => Pages\ViewApproval::route('/{record}'),
        ];
    }
}
