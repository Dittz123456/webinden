<?php

namespace App\Filament\Admin\Resources\Profils\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class ProfilForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('judul')
                ->label('Judul')
                ->required()
                ->maxLength(255),

            RichEditor::make('isi')
                ->label('Isi')
                ->required()
                ->columnSpanFull(),
        ]);
    }
}
