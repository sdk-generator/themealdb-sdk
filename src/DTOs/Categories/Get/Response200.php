<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTOs\Categories\Get;

use \SDKRuntime\Models\DTO;
use \TheMealDbSDK\Collections\GetCategoriesPhpResponse200Categories;

final class Response200 extends DTO
{
    public GetCategoriesPhpResponse200Categories $categories;
}
