<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections;

use \TheMealDbSDK\DTO\GetCategoriesPhpResponse200CategoriesItem;
use \TypedArray\TypedCollection;

final class GetCategoriesPhpResponse200Categories extends TypedCollection
{
    protected GetCategoriesPhpResponse200CategoriesItem $type;
}
