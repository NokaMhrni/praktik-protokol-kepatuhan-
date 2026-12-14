<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Enums\Peran;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make()
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('name')
                            ->label('Nama')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('email')
                            ->email()
                            ->required()
                            ->unique(ignoreRecord: true),
                        Select::make('peran')
                            ->options(Peran::class)
                            ->default(Peran::Staf)
                            ->required(),
                        TextInput::make('jabatan')
                            ->maxLength(255),
                        TextInput::make('password')
                            ->label('Kata sandi')
                            ->password()
                            ->revealable()
                            ->rule(Password::min(12)->mixedCase()->numbers())
                            ->required(fn (string $operation) => $operation === 'create')
                            ->dehydrated(fn ($state) => filled($state))
                            ->helperText('Minimal 12 karakter, huruf besar dan kecil, dan angka. Kosongkan bila tidak diubah.'),
                    ]),
            ]);
    }
}
