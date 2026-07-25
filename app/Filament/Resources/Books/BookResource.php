<?php

namespace App\Filament\Resources\Books;

use App\Filament\Resources\Books\Pages\CreateBook;
use App\Filament\Resources\Books\Pages\EditBook;
use App\Filament\Resources\Books\Pages\ListBooks;
use App\Filament\Resources\Books\Schemas\BookForm;
use App\Filament\Resources\Books\Tables\BooksTable;
use App\Models\Book;
use BackedEnum;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BookResource extends Resource
{
    protected static ?string $model = Book::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    protected static ?string $recordTitleAttribute = 'Book';

    public static function form(Schema $schema): Schema
    {
         return $schema->schema([
        TextInput::make('title')
            ->label('Judul')
            ->required()
            ->maxLength(255),

        TextInput::make('author')
            ->label('Penulis')
            ->required()
            ->maxLength(255),

        TextInput::make('category')
            ->label('Kategori')
            ->required()
            ->maxLength(255),

        TextInput::make('publication_year')
            ->label('Tahun Terbit')
            ->required()
            ->numeric()
            ->minValue(1000)
            ->maxValue((int) date('Y')),

        TextInput::make('stock')
            ->label('Stok')
            ->required()
            ->numeric()
            ->minValue(0),

        FileUpload::make('cover')
            ->label('Sampul')
            ->image()
            ->directory('covers')
            ->nullable(),
    ]);
}

    public static function table(Table $table): Table
    {
       return $table
        ->columns([
            ImageColumn::make('cover')
                ->label('Sampul'),

            TextColumn::make('title')
                ->label('Judul')
                ->searchable(),

            TextColumn::make('author')
                ->label('Penulis')
                ->searchable(),

            TextColumn::make('category')
                ->label('Kategori'),

            TextColumn::make('publication_year')
                ->label('Tahun'),
            TextColumn::make('stock')
                ->label('Stok')
                ->sortable(),
        ])
        
        ->actions([
            EditAction::make(),
            DeleteAction::make(),
        ])
        ->bulkActions([
            BulkActionGroup::make([
                DeleteBulkAction::make(),
            ]),
        ]);

}

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBooks::route('/'),
            'create' => CreateBook::route('/create'),
            'edit' => EditBook::route('/{record}/edit'),
        ];
    }
}
