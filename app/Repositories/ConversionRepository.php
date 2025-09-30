<?php
namespace App\Repositories;

use App\Models\Conversion;

class ConversionRepository implements ConversionRepositoryInterface
{
    public function create(array $data): Conversion
    {
        return Conversion::create($data);
    }
}
