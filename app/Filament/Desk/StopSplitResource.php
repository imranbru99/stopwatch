<?php

namespace App\Filament\Desk;

use App\Filament\Desk\StopSplitResource\Pages;
use App\Models\StopSplit;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class StopSplitResource extends Resource
{
    protected static ?string $model = StopSplit::class;

    protected static ?string $navigationIcon = 'heroicon-o-clock';

    protected static ?string $navigationLabel = 'Splits';

    protected static ?string $modelLabel = 'Stopwatch';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('label')->label('Label')->required()->maxLength(180),
                Forms\Components\TextInput::make('seconds')->label('Seconds')->numeric(),
                Forms\Components\DatePicker::make('on_date')->label('Date'),
                Forms\Components\Textarea::make('split_note')->label('Split')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('label')->label('Label')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('seconds')->label('Seconds')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('on_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('split_note')->label('Split')->limit(40)->toggleable(),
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
