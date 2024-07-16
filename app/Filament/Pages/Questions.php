<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Questions extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.questions';

    protected static ?string $navigationGroup = 'Management';
}
