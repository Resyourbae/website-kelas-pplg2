<?php

namespace App\Filament\Resources\Kelas\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\DatePicker;
class KelasForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('input Kelas')
                ->schema([
                    TextInput::make('nama_kelas')
                    ->required(),
                    TextInput::make('walikelas')
                    ->required(),
                    FileUpload::make('foto_kelas')
                    ->image()
                    ->disk('public')
                    ->directory('kelas')
                    ->imagePreviewHeight(200)
                    ->nullable(),
                    TextInput::make('motto')
                    ->required(),
                    TextInput::make('angkatan')
                    ->required(),
                ])
            ]);
    }
}
