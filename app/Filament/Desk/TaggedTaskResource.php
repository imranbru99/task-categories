<?php

namespace App\Filament\Desk;

use App\Filament\Desk\TaggedTaskResource\Pages;
use App\Models\TaggedTask;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TaggedTaskResource extends Resource
{
    protected static ?string $model = TaggedTask::class;

    protected static ?string $navigationIcon = 'heroicon-o-tag';

    protected static ?string $navigationLabel = 'Tags';

    protected static ?string $modelLabel = 'Task Categories';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('task')->label('Task')->required()->maxLength(180),
                Forms\Components\TextInput::make('category')->label('Category')->required()->maxLength(180),
                Forms\Components\TextInput::make('color_word')->label('Color word')->required()->maxLength(180),
                Forms\Components\Toggle::make('default_cat')->label('Default category'),
                Forms\Components\Textarea::make('rule')->label('Filing rule')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('task')->label('Task')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('category')->label('Category')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('color_word')->label('Color word')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('default_cat')->label('Default category')->boolean(),
                Tables\Columns\TextColumn::make('rule')->label('Filing rule')->limit(40)->toggleable(),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListRecords::route('/'),
            'create' => Pages\CreateRecord::route('/create'),
            'edit' => Pages\EditRecord::route('/{record}/edit'),
        ];
    }
}
