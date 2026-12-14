<?php

namespace App\Filament\Resources\HeroVideos\Schemas;

use App\Models\HeroVideo;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class HeroVideoForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('ভিডিও ফাইল ও কভার ছবি (Video & Poster)')
                    ->description('হোমপেজের হিরো সেকশনে সরাসরি ভিডিও ফাইল আপলোড করুন।')
                    ->components([
                        FileUpload::make('video_path')
                            ->label('ভিডিও ফাইল আপলোড (.mp4 / .webm / .mov)')
                            ->helperText('👉 সরাসরি কম্পিউটার থেকে MP4, WebM বা MOV ভিডিও আপলোড করুন (সর্বোচ্চ 100 MB)।')
                            ->acceptedFileTypes(['video/mp4', 'video/webm', 'video/quicktime'])
                            ->disk('public')
                            ->directory('hero-videos')
                            ->maxSize(102400)
                            ->downloadable()
                            ->openable()
                            ->afterStateHydrated(function (FileUpload $component, $state) {
                                if (is_string($state) && (str_starts_with($state, 'http://') || str_starts_with($state, 'https://'))) {
                                    $component->state([]);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state))
                            ->required(fn (?HeroVideo $record) => blank($record?->video_path))
                            ->columnSpanFull(),

                        FileUpload::make('poster_image')
                            ->label('কভার ছবি / থাম্বনেইল (Poster Thumbnail)')
                            ->helperText('👉 ভিডিও প্লে হওয়ার আগে যে ছবিটি দেখা যাবে (ঐচ্ছিক)।')
                            ->image()
                            ->disk('public')
                            ->directory('hero-videos/posters')
                            ->maxSize(4096)
                            ->afterStateHydrated(function (FileUpload $component, $state) {
                                if (is_string($state) && (str_starts_with($state, 'http://') || str_starts_with($state, 'https://') || str_starts_with($state, 'image/'))) {
                                    $component->state([]);
                                }
                            })
                            ->dehydrated(fn ($state) => filled($state))
                            ->columnSpanFull(),
                    ]),

                Section::make('ভিডিও টেক্সট ও ব্যাজ (Video Overlay & Captions)')
                    ->description('ভিডিওর ওপর যে শিরোনাম ও তথ্য প্রদর্শিত হবে।')
                    ->components([
                        Grid::make(2)->schema([
                            TextInput::make('title')
                                ->label('ভিডিওর শিরোনাম (Overlay Title)')
                                ->default('Watch our workflow')
                                ->placeholder('e.g. Watch our workflow')
                                ->required(),

                            TextInput::make('badge_text')
                                ->label('কোয়ালিটি ব্যাজ (Badge Text)')
                                ->default('99.8% Precision')
                                ->placeholder('e.g. 99.8% Precision'),
                        ]),

                        TextInput::make('sub_caption')
                            ->label('সংক্ষিপ্ত বিবরণ (Sub-caption)')
                            ->default('See how we label data with precision & strict SLAs')
                            ->placeholder('e.g. See how we label data with precision & strict SLAs')
                            ->columnSpanFull(),

                        Toggle::make('is_active')
                            ->label('হোমপেজে প্রদর্শিত হবে (Active on Homepage)')
                            ->helperText('চালু রাখলে হোমপেজের হিরো সেকশনে এই ভিডিওটি লাইভ থাকবে।')
                            ->default(true),
                    ]),
            ]);
    }
}
