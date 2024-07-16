<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Tests extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.tests';

    protected static ?string $navigationGroup = 'Management';
}
