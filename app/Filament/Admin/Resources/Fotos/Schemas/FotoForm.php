<?php

namespace App\Filament\Admin\Resources\Fotos\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FotoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')
                ->label('Judul')
                ->required()
                ->maxLength(255),

            Select::make('galeri_id')
                ->label('Galeri')
                ->relationship('galeri', 'judul')
                ->searchable()
                ->preload()
                ->required(),

            FileUpload::make('gambar')
                ->label('Gambar')
                ->image()
                ->directory('fotos')
                ->required(),

            Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(4)
                ->maxLength(500),
        ]);
    }
}
