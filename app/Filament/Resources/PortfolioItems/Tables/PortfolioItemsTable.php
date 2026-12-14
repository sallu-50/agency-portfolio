<?php

namespace App\Filament\Resources\PortfolioItems\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class PortfolioItemsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('image')
                    ->label('ছবি')
                    ->getStateUsing(fn ($record) => $record->image_url)
                    ->square(),

                TextColumn::make('title')
                    ->label('প্রজেক্টের শিরোনাম (Title)')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->limit(50),

                TextColumn::make('category')
                    ->label('ক্যাটেগরি (Category)')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'Computer Vision' => 'success',
                        'NLP & LLM', 'NLP & Text' => 'info',
                        'Audio & Speech', 'Audio Transcription' => 'warning',
                        'Data Collection' => 'primary',
                        'Healthcare AI' => 'danger',
                        default => 'gray',
                    })
                    ->searchable()
                    ->sortable(),

                ToggleColumn::make('is_active')
                    ->label('লাইভ (Live)')
                    ->sortable(),
            ])
            ->defaultSort('sort_order', 'asc')
            ->filters([
                SelectFilter::make('category')
                    ->options([
                        'Computer Vision' => 'Computer Vision',
                        'NLP & LLM' => 'NLP & LLM',
                        'Audio & Speech' => 'Audio & Speech',
                        'Data Collection' => 'Data Collection',
                        'LiDAR & 3D' => 'LiDAR & 3D',
                        'Healthcare AI' => 'Healthcare AI',
                    ]),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
