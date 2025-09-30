<?php
namespace App\Repositories;

use App\Models\Conversion;

interface ConversionRepositoryInterface
{
    public function create(array $data): Conversion;
}
