<?php

namespace App\Filament\Desk;

use App\Filament\Desk\ProgressPageResource\Pages;
use App\Models\ProgressPage;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;

class ProgressPageResource extends Resource
{
    protected static ?string $model = ProgressPage::class;

    protected static ?string $navigationIcon = 'heroicon-o-book-open';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $modelLabel = 'Progress Journal';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
                Forms\Components\DatePicker::make('for_date')->label('Date'),
                Forms\Components\Textarea::make('moved')->label('Moved')->rows(4)->columnSpanFull(),
                Forms\Components\Textarea::make('stuck')->label('Stuck')->rows(4)->columnSpanFull(),
                Forms\Components\TextInput::make('number')->label('Number')->required()->maxLength(180),
        ])->columns(2);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('for_date')->label('Date')->date()->sortable(),
                Tables\Columns\TextColumn::make('moved')->label('Moved')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('stuck')->label('Stuck')->limit(40)->toggleable(),
                Tables\Columns\TextColumn::make('number')->label('Number')->searchable()->sortable(),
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
