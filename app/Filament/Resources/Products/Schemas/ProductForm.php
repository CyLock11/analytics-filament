<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('category_id')
                ->label('Categoría')
                ->relationship('category', 'name')
                ->searchable()
                ->preload()
                ->required(),

            TextInput::make('name')
                ->label('Nombre')
                ->required()
                ->maxLength(255),

            TextInput::make('slug')
                ->label('Slug')
                ->required()
                ->maxLength(255)
                ->unique(ignoreRecord: true),

            Textarea::make('description')
                ->label('Descripción')
                ->rows(4)
                ->columnSpanFull(),

            TextInput::make('price')
                ->label('Precio')
                ->numeric()
                ->minValue(0)
                ->prefix('€')
                ->required(),

            TextInput::make('stock')
                ->label('Stock')
                ->integer()
                ->minValue(0)
                ->default(0)
                ->required(),

            FileUpload::make('image_path')
                ->label('Foto del producto')
                ->image()
                ->disk('public')
                ->directory('products')
                ->visibility('public')
                ->preventFilePathTampering()
                ->maxSize(4096),

            Toggle::make('is_active')
                ->label('Visible en tienda')
                ->default(true)
                ->required(),
        ]);
    }
}