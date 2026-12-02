<?php

namespace App\Filament\Resources\Payments\Tables;

use App\Models\Payment;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PaymentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('submitted_at', 'desc')
            ->columns([
                TextColumn::make('order.order_number')
                    ->label('No. Pesanan')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('bankAccount.bank_name')
                    ->label('Bank Tujuan'),
                TextColumn::make('amount')
                    ->label('Nominal')
                    ->money('IDR')
                    ->sortable(),
                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                        default => $state,
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'approved' => 'success',
                        'waiting_verification' => 'warning',
                        'rejected' => 'danger',
                        default => 'gray',
                    }),
                TextColumn::make('submitted_at')
                    ->label('Dikirim')
                    ->dateTime('d M Y H:i')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->options([
                        'waiting_verification' => 'Menunggu Verifikasi',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ]),
            ])
            ->recordActions([
                Action::make('view_proof')
                    ->label('Lihat Bukti')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('gray')
                    ->visible(fn (Payment $record): bool => filled($record->proof_path))
                    ->url(fn (Payment $record): string => asset('storage/' . ltrim((string) $record->proof_path, '/')), shouldOpenInNewTab: true),
                Action::make('approve')
                    ->label('Setujui')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Payment $record): bool => $record->status !== 'approved')
                    ->requiresConfirmation()
                    ->action(function (Payment $record): void {
                        $record->update([
                            'status' => 'approved',
                            'verified_at' => now(),
                        ]);
                        $record->order?->update([
                            'payment_status' => 'approved',
                            'production_status' => 'processing',
                            'admin_confirmed_at' => now(),
                        ]);
                    }),
                Action::make('reject')
                    ->label('Tolak')
                    ->icon(Heroicon::OutlinedXCircle)
                    ->color('danger')
                    ->visible(fn (Payment $record): bool => $record->status !== 'rejected')
                    ->requiresConfirmation()
                    ->action(function (Payment $record): void {
                        $record->update([
                            'status' => 'rejected',
                            'verified_at' => now(),
                        ]);
                        $record->order?->update([
                            'payment_status' => 'rejected',
                        ]);
                    }),
                EditAction::make(),
            ]);
    }
}
