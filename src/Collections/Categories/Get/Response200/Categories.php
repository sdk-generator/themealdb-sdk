<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections\Categories\Get\Response200;

use \TheMealDbSDK\DTOs\Categories\Get\Response200\Categories\Item;
use \TypedArray\TypedCollection;

final class Categories extends TypedCollection
{
    protected Item $type;
}
