<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTO;

use \SDKRuntime\Models\DTO;

final class GetCategoriesPhpResponse200CategoriesItem extends DTO
{
    public string $idCategory;

    public string $strCategory;

    public string $strCategoryDescription;

    public string $strCategoryThumb;
}
