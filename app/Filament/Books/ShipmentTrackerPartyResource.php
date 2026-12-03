<?php

namespace App\Filament\Books;

use App\Filament\Books\ShipmentTrackerPartyResource\Pages;
use App\Models\ShipmentTrackerParty;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShipmentTrackerPartyResource extends Resource
{
    protected static ?string $model = ShipmentTrackerParty::class;

    protected static ?string $navigationIcon = 'heroicon-o-users';

    protected static ?string $navigationLabel = 'Accounts · Shipment Tracker';

    protected static ?string $modelLabel = 'Accounts · Shipment Tracker';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('account_name')->label('Account')->required()->maxLength(180),
                Forms\Components\TextInput::make('contact_name')->label('Contact')->required()->maxLength(180),
                Forms\Components\Toggle::make('credit_ok')->label('Credit ok'),
                Forms\Components\TextInput::make('reference_code')->label('Reference')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('account_name')->label('Account')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('contact_name')->label('Contact')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('credit_ok')->label('Credit ok')->boolean(),
                Tables\Columns\TextColumn::make('reference_code')->label('Reference')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('window_start')->label('Window start')->date()->sortable(),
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
