<?php

namespace App\Filament\Desk;

use App\Filament\Desk\InvoiceDraftResource\Pages;
use App\Models\InvoiceDraft;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class InvoiceDraftResource extends Resource
{
    protected static ?string $model = InvoiceDraft::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationLabel = 'Invoices';

    protected static ?string $modelLabel = 'Invoice Generator';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('client')->label('Client')->required()->maxLength(180),
                Forms\Components\TextInput::make('number')->label('Number')->required()->maxLength(180),
                Forms\Components\TextInput::make('total')->label('Total')->numeric(),
                Forms\Components\Toggle::make('sent')->label('Sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('client')->label('Client')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('number')->label('Number')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('total')->label('Total')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('sent')->label('Sent')->boolean(),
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
