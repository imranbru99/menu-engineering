<?php

namespace App\Filament\Books;

use App\Filament\Books\MenuEngineeringRecordResource\Pages;
use App\Models\MenuEngineeringRecord;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class MenuEngineeringRecordResource extends Resource
{
    protected static ?string $model = MenuEngineeringRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    protected static ?string $navigationLabel = 'Menu Engineering';

    protected static ?string $modelLabel = 'Menu Engineering';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\TextInput::make('dish_name')->label('Dish')->required()->maxLength(180),
                Forms\Components\Select::make('course_name')->label('Course')->options(['starter' => 'Starter', 'main' => 'Main', 'side' => 'Side', 'dessert' => 'Dessert'])->required(),
                Forms\Components\TextInput::make('menu_price')->label('Menu price')->numeric(),
                Forms\Components\Textarea::make('recipe_note')->label('Recipe note')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('ticket_no')->label('Ticket')->required()->maxLength(180),
                Forms\Components\DateTimePicker::make('window_start')->label('Window start'),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('dish_name')->label('Dish')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('course_name')->label('Course')->badge()->searchable(),
                Tables\Columns\TextColumn::make('menu_price')->label('Menu price')->searchable()->sortable(),
                Tables\Columns\TextColumn::make('recipe_note')->label('Recipe note')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('ticket_no')->label('Ticket')->searchable()->sortable(),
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
