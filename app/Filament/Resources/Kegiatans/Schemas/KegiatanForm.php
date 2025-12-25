<?php

namespace App\Filament\Resources\Kegiatans\Schemas;

use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Textarea;

class KegiatanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('input Kegiatan')
                ->schema([
                    TextInput::make('judul')
                    ->placeholder('Masukkan Judul')
                    ->required(),
                    DatePicker::make('tanggal')
                    ->placeholder('Masukkan Tanggal')
                    ->native(false)
                    ->required(),
                    Textarea::make('deskripsi')
                    ->placeholder('Masukkan Deskripsi')
                    ->required(),
                ])
            ]);
    }
}
