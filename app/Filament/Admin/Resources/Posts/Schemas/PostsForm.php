<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PostsForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Post')
                    ->schema([
                        TextInput::make('judul')
                            ->label('Judul Post')
                            ->required()
                            ->maxLength(255),

                        Select::make('kategori_id')
                            ->label('Kategori')
                            ->relationship('kategori', 'nama')
                            ->required(),

                        Select::make('status')
                            ->label('Status')
                            ->options([
                                'draft'     => 'Draft',
                                'published' => 'Published',
                            ])
                            ->default('draft')
                            ->required(),

                      Textarea::make('isi')  // konten -> isi
                            ->label('Konten')
                            ->rows(5)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Upload Foto')
                    ->schema([
                        FileUpload::make('fotos')
                            ->label('Foto-foto')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->maxFiles(10)
                            ->disk('public')
                            ->directory('fotos')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
