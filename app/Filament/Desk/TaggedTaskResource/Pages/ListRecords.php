<?php

namespace App\Filament\Desk\TaggedTaskResource\Pages;

use App\Filament\Desk\TaggedTaskResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = TaggedTaskResource::class;
}
