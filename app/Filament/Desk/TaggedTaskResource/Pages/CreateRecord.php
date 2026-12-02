<?php

namespace App\Filament\Desk\TaggedTaskResource\Pages;

use App\Filament\Desk\TaggedTaskResource;
use Filament\Resources\Pages\CreateRecord as BasePage;

class CreateRecord extends BasePage
{
    protected static string $resource = TaggedTaskResource::class;
}
