<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StaffCardResource\Pages;
use App\Models\StaffCard;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StaffCardResource extends Resource
{
    protected static ?string $model = StaffCard::class;

    protected static ?string $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Directory';

    protected static ?string $modelLabel = 'Employee Directory';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('name')->label('Name')->required()->maxLength(180),
                Forms\Components\TextInput::make('role')->label('Role')->required()->maxLength(180),
                Forms\Components\TextInput::make('desk')->label('Desk')->required()->maxLength(180),
                Forms\Components\DatePicker::make('joined_on')->label('Joined'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Name')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('role')->label('Role')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('desk')->label('Desk')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('joined_on')->label('Joined')->date()->sortable(),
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
