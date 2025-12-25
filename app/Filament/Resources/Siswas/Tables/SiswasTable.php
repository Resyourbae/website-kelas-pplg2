<?php

namespace App\Filament\Resources\Siswas\Tables;

use Filament\Tables\Table;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Actions\EditAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\BulkActionGroup;

class SiswasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->label('Foto')
                    ->disk('public')
                    ->circular()
                    ->height(50),

                TextColumn::make('nama_siswa')
                    ->label('Nama')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->icon(fn (string $state) => match ($state) {
                        'ketua'      => 'heroicon-o-star',
                        'wakil'      => 'heroicon-o-star',
                        'sekretaris' => 'heroicon-o-pencil',
                        'bendahara'  => 'heroicon-o-banknotes',
                        'guru'       => 'heroicon-o-academic-cap',
                        default      => 'heroicon-o-user',
                    })
                    ->color(fn (string $state): string => match ($state) {
                        'ketua'      => 'danger',
                        'wakil'      => 'warning',
                        'sekretaris' => 'info',
                        'bendahara'  => 'success',
                        'guru'       => 'primary',
                        default      => 'gray',
                    })
                    ->formatStateUsing(fn ($state) => match ($state) {
                        'Murid Biasa'      => 'Murid Biasa',
                        'Ketua Kelas'      => 'Ketua Kelas',
                        'Wakil Ketua Kelas'      => 'Wakil Ketua',
                        'Sekretaris' => 'Sekretaris',
                        'Bendahara'  => 'Bendahara',
                        'Guru'       => 'Guru',
                    }),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
