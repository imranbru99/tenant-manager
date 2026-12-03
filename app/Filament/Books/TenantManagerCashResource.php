<?php

namespace App\Filament\Books;

use App\Filament\Books\TenantManagerCashResource\Pages;
use App\Models\TenantManagerCash;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TenantManagerCashResource extends Resource
{
    protected static ?string $model = TenantManagerCash::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationLabel = 'Money · Harbortable';

    protected static ?string $modelLabel = 'Money · Harbortable';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('currency_code')->label('Currency')->required()->maxLength(180),
                Forms\Components\TextInput::make('late_fee')->label('Late fee')->numeric(),
                Forms\Components\Textarea::make('money_note')->label('Money note')->rows(4)->columnSpanFull(),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\DatePicker::make('chase_on')->label('Chase on'),
                Forms\Components\Toggle::make('receipt_sent')->label('Receipt sent'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('currency_code')->label('Currency')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('late_fee')->label('Late fee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('money_note')->label('Money note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('chase_on')->label('Chase on')->date()->sortable(),
                Tables\Columns\IconColumn::make('receipt_sent')->label('Receipt sent')->boolean(),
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
