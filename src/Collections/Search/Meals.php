<?php
declare(strict_types=1);

namespace TheMealDbSDK\Collections\Search;

use \TheMealDbSDK\DTOs\Search\Meals\Item;
use \TypedArray\TypedCollection;

final class Meals extends TypedCollection
{
    protected Item $type;
}
