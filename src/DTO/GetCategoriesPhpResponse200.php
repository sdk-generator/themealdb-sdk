<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTO;

use \SDKRuntime\Models\DTO;
use \TheMealDbSDK\Collections\GetCategoriesPhpResponse200Categories;

final class GetCategoriesPhpResponse200 extends DTO
{
    public GetCategoriesPhpResponse200Categories $categories;
}
