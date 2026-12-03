<?php

namespace App\Filament\Books;

use App\Filament\Books\ShipmentTrackerRecordResource\Pages;
use App\Models\ShipmentTrackerRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ShipmentTrackerRecordResource extends Resource
{
    protected static ?string $model = ShipmentTrackerRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Shipment Tracker';

    protected static ?string $modelLabel = 'Shipment Tracker';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('waybill_no')->label('Waybill')->required()->maxLength(180),
                Forms\Components\TextInput::make('consignee')->label('Consignee')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('departed_at')->label('Departed'),
                Forms\Components\TextInput::make('lane_name')->label('Lane')->required()->maxLength(180),
                Forms\Components\Toggle::make('delivered')->label('Delivered'),
                Forms\Components\TextInput::make('external_ref')->label('External reference')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('waybill_no')->label('Waybill')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('consignee')->label('Consignee')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('departed_at')->label('Departed')->date()->sortable(),
                Tables\Columns\TextColumn::make('lane_name')->label('Lane')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('delivered')->label('Delivered')->boolean(),
                Tables\Columns\TextColumn::make('external_ref')->label('External reference')->searchable()->sortable(),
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
