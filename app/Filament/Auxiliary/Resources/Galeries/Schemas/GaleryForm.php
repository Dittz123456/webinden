<?php

namespace App\Filament\Auxiliary\Resources\Galeries\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;

class GaleryForm
{
    public static function schema(): array
    {
        return [
            Section::make('Informasi Galeri')
                ->description('Isi informasi utama galeri di bawah ini.')
                ->icon('heroicon-o-photo')
                ->columns(2)
                ->schema([
                    TextInput::make('title')
                        ->label('Judul')
                        ->required()
                        ->maxLength(255)
                        ->placeholder('Masukkan judul galeri')
                        ->columnSpanFull(),

                    Textarea::make('description')
                        ->label('Deskripsi')
                        ->rows(4)
                        ->placeholder('Masukkan deskripsi galeri')
                        ->columnSpanFull(),

                    Select::make('category')
                        ->label('Kategori')
                        ->options([
                            'foto'    => 'Foto',
                            'video'   => 'Video',
                            'desain'  => 'Desain',
                            'lainnya' => 'Lainnya',
                        ])
                        ->searchable()
                        ->required(),

                    Toggle::make('is_published')
                        ->label('Publikasikan')
                        ->default(false)
                        ->inline(false),
                ]),

            Section::make('Media')
                ->description('Unggah gambar atau media untuk galeri.')
                ->icon('heroicon-o-folder-open')
                ->schema([
                    FileUpload::make('images')
                        ->label('Gambar')
                        ->image()
                        ->multiple()
                        ->reorderable()
                        ->maxFiles(10)
                        ->maxSize(5120)
                        ->directory('galeries')
                        ->imageEditor()
                        ->columnSpanFull(),

                    FileUpload::make('thumbnail')
                        ->label('Thumbnail')
                        ->image()
                        ->maxSize(2048)
                        ->directory('galeries/thumbnails')
                        ->imageEditor()
                        ->columnSpanFull(),
                ]),
        ];
    }
}
