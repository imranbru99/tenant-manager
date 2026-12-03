<?php

namespace App\Filament\Books;

use App\Filament\Books\TenantManagerRecordResource\Pages;
use App\Models\TenantManagerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class TenantManagerRecordResource extends Resource
{
    protected static ?string $model = TenantManagerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Tenant Manager';

    protected static ?string $modelLabel = 'Tenant Manager';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('lease_code')->label('Lease')->required()->maxLength(180),
                Forms\Components\TextInput::make('tenant_name')->label('Tenant')->required()->maxLength(180),
                Forms\Components\TextInput::make('due_day')->label('Due day')->numeric(),
                Forms\Components\Textarea::make('lease_note')->label('Lease note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('asking_price')->label('Asking price')->numeric(),
                Forms\Components\TextInput::make('agent_name')->label('Agent')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('lease_code')->label('Lease')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('tenant_name')->label('Tenant')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_day')->label('Due day')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('lease_note')->label('Lease note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('asking_price')->label('Asking price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('agent_name')->label('Agent')->searchable()->sortable(),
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
