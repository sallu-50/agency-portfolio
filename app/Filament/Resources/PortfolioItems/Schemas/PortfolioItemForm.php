<?php

namespace App\Filament\Resources\PortfolioItems\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class PortfolioItemForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('প্রজেক্টের তথ্য (Portfolio Project)')
                    ->description('এই তথ্যগুলো ওয়েবসাইটের Case Studies / Portfolio পেজে প্রদর্শিত হবে।')
                    ->components([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('প্রজেক্টের শিরোনাম (Title)')
                                ->placeholder('e.g. Autonomous Vehicle 3D LiDAR Annotation')
                                ->required()
                                ->maxLength(255),

                            Select::make('category')
                                ->label('ক্যাটেগরি (Category)')
                                ->options([
                                    'Computer Vision' => 'Computer Vision',
                                    'NLP & LLM' => 'NLP & LLM',
                                    'Audio & Speech' => 'Audio & Speech',
                                    'Data Collection' => 'Data Collection',
                                    'LiDAR & 3D' => 'LiDAR & 3D',
                                    'Healthcare AI' => 'Healthcare AI',
                                ])
                                ->required()
                                ->default('Computer Vision'),
                        ]),

                        FileUpload::make('image')
                            ->label('প্রজেক্টের ছবি (Image Upload)')
                            ->helperText('👉 প্রজেক্ট কার্ডে দেখানোর জন্য একটি ছবি আপলোড করুন।')
                            ->image()
                            ->disk('public')
                            ->directory('portfolio')
                            ->afterStateHydrated(function (FileUpload $component, $state) {
                                if (is_string($state) && (str_starts_with($state, 'http://') || str_starts_with($state, 'https://') || str_starts_with($state, 'image/'))) {
                                    $component->state([]);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpanFull(),

                        TextInput::make('case_study_url')
                            ->label('প্রজেক্ট লিঙ্ক (External Link - ঐচ্ছিক)')
                            ->url()
                            ->placeholder('https://...')
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('বিস্তারিত বিবরণ (Description)')
                            ->placeholder('প্রজেক্টের কাজ ও ফলাফল সম্পর্কে সংক্ষিপ্ত বিবরণ লিখুন...')
                            ->rows(4)
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('ওয়েবসাইটে লাইভ থাকবে (Live on Website)')
                            ->default(true),
                    ]),
            ]);
    }
}
