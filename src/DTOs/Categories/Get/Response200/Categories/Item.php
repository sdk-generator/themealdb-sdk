<?php
declare(strict_types=1);

namespace TheMealDbSDK\DTOs\Categories\Get\Response200\Categories;

use \SDKRuntime\Models\DTO;

final class Item extends DTO
{
    public string $idCategory;

    public string $strCategory;

    public string $strCategoryDescription;

    public string $strCategoryThumb;
}
