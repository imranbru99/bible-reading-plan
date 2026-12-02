<?php

namespace App\Filament\Desk;

use App\Filament\Desk\PlanDayResource\Pages;
use App\Models\PlanDay;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class PlanDayResource extends Resource
{
    protected static ?string $model = PlanDay::class;

    protected static ?string $navigationIcon = 'heroicon-o-queue-list';

    protected static ?string $navigationLabel = 'Plan';

    protected static ?string $modelLabel = 'Bible Reading Plan';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('plan_name')->label('Plan')->required()->maxLength(180),
                Forms\Components\DatePicker::make('due_on')->label('Due'),
                Forms\Components\TextInput::make('chapters')->label('Chapters')->required()->maxLength(180),
                Forms\Components\TextInput::make('day_no')->label('Day number')->numeric(),
                Forms\Components\Toggle::make('read_done')->label('Read'),
                Forms\Components\TextInput::make('reader')->label('Reader')->required()->maxLength(180),
                Forms\Components\Textarea::make('margin')->label('Margin')->rows(4)->columnSpanFull(),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('plan_name')->label('Plan')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('due_on')->label('Due')->date()->sortable(),
                Tables\Columns\TextColumn::make('chapters')->label('Chapters')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('day_no')->label('Day number')->searchable()->sortable(),
                Tables\Columns\IconColumn::make('read_done')->label('Read')->boolean(),
                Tables\Columns\TextColumn::make('reader')->label('Reader')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('margin')->label('Margin')->limit(40)->toggleable(),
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
