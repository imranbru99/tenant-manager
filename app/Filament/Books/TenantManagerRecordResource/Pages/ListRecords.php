<?php

namespace App\Filament\Books\TenantManagerRecordResource\Pages;

use App\Filament\Books\TenantManagerRecordResource;
use Filament\Resources\Pages\ListRecords as BasePage;

class ListRecords extends BasePage
{
    protected static string $resource = TenantManagerRecordResource::class;
}
