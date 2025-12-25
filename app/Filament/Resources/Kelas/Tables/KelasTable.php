<?php

namespace App\Filament\Resources\Kelas\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Table;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;

class KelasTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto_kelas')
                ->label('Foto Kelas')
                ->disk('public')
                ->circular()
                ->visibility('public'),

                TextColumn::make('nama_kelas')
                ->searchable()
                ->label('Nama Kelas'),

                TextColumn::make('walikelas')
                ->searchable()
                ->label('Wali Kelas'),

                TextColumn::make('angkatan')
                ->searchable()
                ->label('Angkatan'),

                TextColumn::make('motto')
                ->searchable()
                ->label('Motto'),
            ])
            ->filters([
                //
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
