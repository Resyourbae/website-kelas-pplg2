<?php

namespace App\Filament\Resources\Siswas\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TextArea;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;

class SiswaForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Info Siswa')
                    ->schema([
                        TextInput::make('nama_siswa')
                            ->label('Nama Siswa')
                            ->required()
                            ->maxLength(100),

                        Select::make('status')
                            ->label('Status / Jabatan')
                            ->options([
                                'Murid Biasa'      => 'Murid Biasa',
                                'Ketua Kelas'      => 'Ketua Kelas',
                                'Wakil Ketua Kelas'      => 'Wakil Ketua',
                                'Sekretaris' => 'Sekretaris',
                                'Bendahara'  => 'Bendahara',
                                'Guru'       => 'Guru / Wali',
                            ])
                            ->default('murid')
                            ->required(),

                        TextArea::make('quotes')
                            ->label('Quotes')
                            ->rows(3)
                            ->columnSpanFull(),

                        FileUpload::make('foto')
                            ->label('Foto Siswa')
                            ->image()
                            ->disk('public')
                            ->directory('siswa')
                            ->visibility('public')
                            ->imagePreviewHeight(200)
                            ->loadingIndicatorPosition('left')
                            ->required(),
                    ])
                    ->columns(2),
            ]);
    }
}
