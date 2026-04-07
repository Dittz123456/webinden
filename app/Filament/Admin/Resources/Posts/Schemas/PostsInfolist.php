<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Schemas\Components\Section;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class PostsInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Post')
                    ->schema([
                        TextEntry::make('judul')
                            ->label('Judul Post'),

                        TextEntry::make('kategori.judul')
                            ->label('Kategori'),

                        TextEntry::make('status')
                            ->label('Status')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'published' => 'success',
                                'draft'     => 'warning',
                                default     => 'gray',
                            }),

                        TextEntry::make('konten')
                            ->label('Konten')
                            ->columnSpanFull(),

                        TextEntry::make('created_at')
                            ->label('Dibuat')
                            ->dateTime('d F Y'),
                    ])
                    ->columns(2),

                Section::make('Foto-foto')
                    ->schema([
                        ImageEntry::make('fotos.file')
                            ->label('Foto')
                            ->disk('public')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
