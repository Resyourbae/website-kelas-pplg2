<?php

namespace App\Filament\Resources\Galeris\Schemas;

use Filament\Schemas\Schema;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;

class GaleriForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make("input galeri")
                ->schema([
                    TextInput::make('judul')
                    ->label('Judul')
                    ->placeholder('Masukkan Judul')
                    ->required(),
                    Select::make('kegiatan_id')
                    ->label('Kegiatan')
                    ->relationship('kegiatan','judul')
                    ->required(),
                    FileUpload::make('foto')
                    ->label('Foto')
                    ->image()
                    ->disk('public')
                    ->directory('galeri')
                    ->imagePreviewHeight(500)
                    ->required(),
                ])
            ]);
    }
}
