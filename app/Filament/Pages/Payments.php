<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class Payments extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static string $view = 'filament.pages.payments';

    protected static ?string $navigationGroup = 'Transaction';
}
