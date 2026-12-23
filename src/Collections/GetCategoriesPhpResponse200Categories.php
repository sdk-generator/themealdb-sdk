<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections;

use \TheMealDbSDK\DTOs\Categories\Get\Response200\Categories\Item;
use \TypedArray\TypedCollection;

final class GetCategoriesPhpResponse200Categories extends TypedCollection
{
    protected Item $type;
}
