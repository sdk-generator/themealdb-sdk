<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections;

use \TheMealDbSDK\DTOs\Search\Meals\Item;
use \TypedArray\TypedCollection;

final class SearchMeals extends TypedCollection
{
    protected Item $type;
}
