<?php

namespace App\Filament\Resources\Teams\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Schemas\Components\Section;
use Filament\Forms\Components\Select;
use Filament\Schemas\Schema;

class TeamForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                FileUpload::make('image')
                    ->image()
                    ->directory('images/teammembers')
                    ->disk('public')
                    ->required(),
                TextInput::make('name')
                    ->required(),
                Textarea::make('designation')
                    ->required()
                    ->columnSpanFull(),
                 Section::make('Relations')         
                    ->description('Select member for this role')
                    ->schema([

                        Select::make('member_id')
                            ->label('Member')
                            ->relationship('member', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                            

                       
                               
                            
                    ])
                    ->columns(2),

                    ]);
    }
}
