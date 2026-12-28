<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTOs\Categories\Get;

use \SDKRuntime\Models\DTO;
use \TheMealDbSDK\Collections\Categories\Get\Response200\Categories;

final class Response200 extends DTO
{
    public Categories $categories;
}
