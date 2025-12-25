<?php

namespace App\Filament\Resources\Pesans\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;

class PesanForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                 Section::make('Detail Pesan')
                    ->schema([
                        TextInput::make('nama')
                            ->label('Nama Pengirim')
                            ->disabled(),

                        TextInput::make('email')
                            ->label('Email')
                            ->disabled(),

                        Textarea::make('isi_pesan')
                            ->label('Isi Pesan')
                            ->rows(5)
                            ->disabled(),

                        Toggle::make('is_published')
                            ->label('Tampilkan di Website')
                            ->helperText('Aktifkan jika pesan layak ditampilkan')
                            ->default(false),
                    ])
                    ->columns(2),
            ]);
    }
}
